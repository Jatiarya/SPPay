import Alpine from "alpinejs";

if (!window.Alpine) {
    window.Alpine = Alpine;

    document.addEventListener("alpine:init", () => {
        Alpine.store("theme", {
            theme: "light",
            resolvedTheme: "light",
            init() {
                const savedTheme = localStorage.getItem("theme");
                this.theme = savedTheme === "dark" ? "dark" : "light";
                this.updateTheme();
            },
            set(value) {
                value = value === "dark" ? "dark" : "light";
                this.theme = value;
                localStorage.setItem("theme", value);
                this.updateTheme();
            },
            toggle() {
                this.set(this.resolvedTheme === "dark" ? "light" : "dark");
            },
            updateTheme() {
                const html = document.documentElement;
                const isDark = this.theme === "dark";
                html.classList.toggle("dark", isDark);
                this.resolvedTheme = isDark ? "dark" : "light";
                html.setAttribute("data-color-scheme", this.resolvedTheme);
                html.style.colorScheme = this.resolvedTheme;
            },
        });

        Alpine.store("sidebar", {
            isExpanded: true,
            isMobileOpen: false,
            isHovered: false,
            init() {
                const savedState = localStorage.getItem("sidebarExpanded");
                if (window.innerWidth >= 1280) {
                    this.isExpanded =
                        savedState === null ? true : savedState === "true";
                } else {
                    this.isExpanded = false;
                }
                window.addEventListener("resize", () => this.handleResize());
                document.addEventListener("keydown", (e) => {
                    if (e.key === "Escape" && this.isMobileOpen) {
                        this.setMobileOpen(false);
                    }
                });
            },
            handleResize() {
                if (window.innerWidth < 1280) {
                    this.isMobileOpen = false;
                } else {
                    this.isMobileOpen = false;
                    const savedState = localStorage.getItem("sidebarExpanded");
                    this.isExpanded =
                        savedState === null ? true : savedState === "true";
                }
            },
            toggleExpanded() {
                this.isExpanded = !this.isExpanded;
                this.isMobileOpen = false;
                if (window.innerWidth >= 1280) {
                    localStorage.setItem("sidebarExpanded", this.isExpanded);
                }
            },
            toggleMobileOpen() {
                this.isMobileOpen = !this.isMobileOpen;
            },
            setMobileOpen(val) {
                this.isMobileOpen = val;
            },
            setHovered(val) {
                if (window.innerWidth >= 1280 && !this.isExpanded) {
                    this.isHovered = val;
                }
            },
        });
    });

    Alpine.start();
}
