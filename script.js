// Hapus konfirmasi
function confirmDelete() {
    return confirm("Apakah Anda yakin ingin menghapus data ini?");
}

// Flash message otomatis hilang
setTimeout(() => {
    let alerts = document.querySelectorAll(".alert-success, .alert-danger");
    alerts.forEach(alert => alert.style.display = "none");
}, 3000);

// Dark mode toggle (opsional)
function toggleDarkMode() {
    document.body.classList.toggle("dark");

    // simpan di cookie
    let mode = document.body.classList.contains("dark") ? "dark" : "light";
    document.cookie = "theme=" + mode + "; path=/; max-age=31536000";
}

// Aktifkan tema dari cookie
(function() {
    let cookies = document.cookie.split(";").map(c => c.trim());
    cookies.forEach(cookie => {
        if (cookie.startsWith("theme=")) {
            let theme = cookie.split("=")[1];
            if (theme === "dark") {
                document.body.classList.add("dark");
            }
        }
    });
})();
