<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class SiswaImporter
{
    public function __construct(private AuditLogger $audit) {}

    /**
     * @return array{berhasil: int, dilewati: array<int, string>, akun: array<int, array{nis: string, nama: string, password: string}>}
     */
    public function import(UploadedFile $file, bool $updateJikaAda = false): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $rows = match ($ext) {
            'csv', 'txt' => $this->bacaCsv($file->getRealPath()),
            'xlsx' => $this->bacaXlsx($file->getRealPath()),
            default => throw new RuntimeException('Format file tidak didukung. Gunakan file .xlsx atau .csv.'),
        };

        if (count($rows) < 2) {
            throw new RuntimeException('File kosong atau hanya berisi baris header.');
        }

        $header = array_map(fn($h) => $this->normalisasiHeader((string) $h), $rows[0]);
        $wajib = ['nis', 'nama', 'kelas'];
        $kurang = array_diff($wajib, $header);

        if ($kurang !== []) {
            throw new RuntimeException('Kolom wajib tidak ditemukan di header: ' . implode(', ', $kurang) . '.');
        }

        // Peta kelas: "X-A" (lowercase) => id
        $petaKelas = Kelas::all()
            ->mapWithKeys(fn(Kelas $k) => [mb_strtolower(trim($k->nama)) => $k->id])
            ->all();

        $berhasil = 0;
        $dilewati = [];
        $akunBaru = [];

        foreach (array_slice($rows, 1) as $index => $rawRow) {
            $barisKe = $index + 2;

            // Lewati baris yang sepenuhnya kosong
            if (implode('', array_map('trim', $rawRow)) === '') {
                continue;
            }

            $item = [];
            foreach ($header as $colIdx => $colName) {
                if ($colName !== '') {
                    $item[$colName] = trim((string) ($rawRow[$colIdx] ?? ''));
                }
            }

            $nis = $item['nis'] ?? '';
            $nama = $item['nama'] ?? '';
            $namaKelas = $item['kelas'] ?? '';

            if ($nis === '' || $nama === '' || $namaKelas === '') {
                $dilewati[] = "Baris {$barisKe}: NIS, nama, dan kelas wajib diisi.";
                continue;
            }

            if (! preg_match('/^[A-Za-z0-9._-]+$/', $nis) || strlen($nis) > 30) {
                $dilewati[] = "Baris {$barisKe} ({$nis}): Format NIS tidak valid (maks 30 karakter huruf/angka).";
                continue;
            }

            $kelasId = $petaKelas[mb_strtolower($namaKelas)] ?? null;
            if (! $kelasId) {
                $dilewati[] = "Baris {$barisKe} ({$nis}): Kelas '{$namaKelas}' tidak ditemukan di master kelas.";
                continue;
            }

            $potongan = (int) preg_replace('/[^0-9]/', '', $item['potongan'] ?? '0');
            $aktifRaw = mb_strtolower($item['aktif'] ?? '1');
            $aktif = ! in_array($aktifRaw, ['0', 'tidak', 'no', 'nonaktif', 'false'], true);
            $namaWali = ($item['nama_wali'] ?? '') !== '' ? $item['nama_wali'] : null;
            $teleponWali = ($item['telepon_wali'] ?? '') !== '' ? $item['telepon_wali'] : null;
            $ketPotongan = ($item['keterangan_potongan'] ?? '') !== '' ? $item['keterangan_potongan'] : null;

            $siswaEksis = Siswa::where('nis', $nis)->first();

            if ($siswaEksis) {
                if (! $updateJikaAda) {
                    $dilewati[] = "Baris {$barisKe} ({$nis}): NIS sudah terdaftar.";
                    continue;
                }

                DB::transaction(function () use ($siswaEksis, $kelasId, $nama, $namaWali, $teleponWali, $potongan, $ketPotongan, $aktif) {
                    $siswaEksis->update([
                        'kelas_id' => $kelasId,
                        'nama' => $nama,
                        'nama_wali' => $namaWali,
                        'telepon_wali' => $teleponWali,
                        'potongan' => $potongan,
                        'keterangan_potongan' => $ketPotongan,
                        'aktif' => $aktif,
                    ]);

                    $siswaEksis->user->forceFill([
                        'name' => $nama,
                        'is_active' => $aktif,
                    ])->save();
                });

                $berhasil++;
                continue;
            }

            if (User::where('username', $nis)->exists()) {
                $dilewati[] = "Baris {$barisKe} ({$nis}): Username '{$nis}' sudah dipakai akun lain.";
                continue;
            }

            $passwordSementara = $nis;

            DB::transaction(function () use ($nis, $nama, $kelasId, $namaWali, $teleponWali, $potongan, $ketPotongan, $aktif, $passwordSementara) {
                $user = new User([
                    'name' => $nama,
                    'username' => $nis,
                    'password' => $passwordSementara,
                ]);
                $user->forceFill([
                    'role' => Role::Siswa,
                    'is_active' => $aktif,
                    'must_change_password' => true,
                ])->save();

                $siswa = new Siswa([
                    'kelas_id' => $kelasId,
                    'nis' => $nis,
                    'nama' => $nama,
                    'nama_wali' => $namaWali,
                    'telepon_wali' => $teleponWali,
                    'potongan' => $potongan,
                    'keterangan_potongan' => $ketPotongan,
                    'aktif' => $aktif,
                ]);
                $siswa->user()->associate($user);
                $siswa->save();
            });

            $berhasil++;
            $akunBaru[] = [
                'nis' => $nis,
                'nama' => $nama,
                'password' => $passwordSementara,
            ];
        }

        if ($berhasil > 0) {
            $this->audit->catat(
                'siswa.diimpor',
                "Mengimpor {$berhasil} data siswa dari file {$file->getClientOriginalName()}",
                null,
                ['berhasil' => $berhasil, 'dilewati' => count($dilewati)]
            );
        }

        return [
            'berhasil' => $berhasil,
            'dilewati' => $dilewati,
            'akun' => $akunBaru,
        ];
    }

    private function normalisasiHeader(string $header): string
    {
        $clean = preg_replace('/^\xEF\xBB\xBF/', '', trim($header)); // Hapus UTF-8 BOM
        $clean = mb_strtolower((string) $clean);
        $clean = str_replace([' ', '-'], '_', $clean);

        return match ($clean) {
            'nama_siswa', 'nama_lengkap' => 'nama',
            'nama_kelas' => 'kelas',
            'wali', 'orang_tua', 'nama_ortu' => 'nama_wali',
            'no_hp', 'telepon', 'hp_wali', 'no_hp_wali', 'wa_wali' => 'telepon_wali',
            'diskon', 'potongan_spp' => 'potongan',
            'keterangan' => 'keterangan_potongan',
            'status' => 'aktif',
            default => $clean,
        };
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function bacaCsv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if (! $handle) {
            throw new RuntimeException('Gagal membuka file CSV.');
        }

        $firstLine = fgets($handle) ?: '';
        rewind($handle);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = $data;
        }
        fclose($handle);

        return $rows;
    }

    /**
     * Pembaca XLSX native PHP menggunakan ZipArchive + SimpleXML.
     *
     * @return array<int, array<int, string>>
     */
    private function bacaXlsx(string $path): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak aktif. Silakan unggah dalam format .csv.');
        }

        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File .xlsx tidak valid atau rusak.');
        }

        $sharedStrings = [];
        if (($ssXml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $xml = @simplexml_load_string($ssXml);
            if ($xml instanceof SimpleXMLElement) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) $run->t;
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new RuntimeException('Worksheet pertama tidak ditemukan di dalam file .xlsx.');
        }

        $sheet = @simplexml_load_string($sheetXml);
        if (! $sheet instanceof SimpleXMLElement || ! isset($sheet->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($sheet->sheetData->row as $row) {
            $rowData = [];
            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                $colLetters = preg_replace('/[0-9]/', '', $ref);
                $colIndex = $this->kolomHurufKeIndex($colLetters);

                $type = (string) $cell['t'];
                $value = '';

                if ($type === 's') {
                    $idx = (int) $cell->v;
                    $value = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) ($cell->is->t ?? '');
                } else {
                    $value = (string) ($cell->v ?? '');
                }

                $rowData[$colIndex] = $value;
            }

            if ($rowData !== []) {
                $maxCol = max(array_keys($rowData));
                $filled = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $filled[] = $rowData[$i] ?? '';
                }
                $rows[] = $filled;
            }
        }

        return $rows;
    }

    private function kolomHurufKeIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0, $len = strlen($letters); $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }

        return max(0, $index - 1);
    }
}
