<?php
// Site ayarları
define('SITE_NAME', 'Lütfi Seyrek');
define('SITE_DESCRIPTION', 'Profesyonel yazılım geliştirici portföyü');
define('SITE_URL', 'http://localhost/portfoy-site');

// Admin ayarları
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123'); // Güvenlik için değiştirin

// Dosya yolları
define('UPLOAD_PATH', 'uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Veritabanı ayarları
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfoy_site');
define('DB_USER', 'root');
define('DB_PASS', '');

// Session ayarları
session_start();

// Hata raporlama (production'da kapatın)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
