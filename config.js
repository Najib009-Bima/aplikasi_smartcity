// Konfigurasi aplikasi
let API_BASE_URL = "http://localhost/app_reputasi/api"; // Default untuk web browser / XAMPP

if (window.Capacitor && window.Capacitor.isNativePlatform()) {
    // Sedang berjalan di dalam APK (Android Emulator)
    API_BASE_URL = "http://10.0.2.2/app_reputasi/api";
} else if (window.location.protocol === "http:" || window.location.protocol === "https:") {
    // Jika diakses melalui server (misal: XAMPP atau IP jaringan)
    const host = window.location.host;
    API_BASE_URL = window.location.protocol + "//" + host + "/app_reputasi/api";
}
