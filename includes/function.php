<?php
// Fungsi untuk mendapatkan hostname komputer


// Fungsi untuk mendapatkan IP Address
function getIPAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Fungsi untuk mendapatkan hostname dari IP (simulasi)
function getHostnameFromIP($ip) {
    // Dalam implementasi nyata, Anda bisa menggunakan gethostbyaddr()
    // Tapi untuk demo, kita simpan hostname di database
    return gethostbyaddr($ip);
}
// Fungsi untuk format durasi
function formatDuration($seconds) {
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $seconds = $seconds % 60;
    return sprintf("%02d jam %02d menit %02d detik", $hours, $minutes, $seconds);
}
?>
