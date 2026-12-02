<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $siswa = $this->route('siswa');

        return [
            'nis' => [
                'required', 'string', 'max:30', 'alpha_num',
                Rule::unique('siswa', 'nis')->ignore($siswa?->id),
                Rule::unique('users', 'username')->ignore($siswa?->user_id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'nama_wali' => ['nullable', 'string', 'max:100'],
            'telepon_wali' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'potongan' => ['required', 'integer', 'min:0', 'max:100000000'],
            'keterangan_potongan' => ['nullable', 'required_unless:potongan,0', 'string', 'max:255'],
            'aktif' => ['required', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['nis' => 'NIS', 'kelas_id' => 'kelas', 'keterangan_potongan' => 'keterangan potongan'];
    }
}
