<?php
// Genel yardımcı fonksiyonlar

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('admin/login.php');
    }
}

function uploadFile($file, $target_dir = 'uploads/') {
    require_once 'image-optimizer.php';
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        return false;
    }
    
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    $optimized_file = $target_dir . 'optimized_' . $new_filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        // Resmi optimize et
        if (ImageOptimizer::optimizeImage($target_file, $optimized_file)) {
            // Orijinal dosyayı sil, optimize edilmiş dosyayı kullan
            unlink($target_file);
            rename($optimized_file, $target_file);
        }
        
        return $new_filename;
    }
    
    return false;
}

function deleteFile($filename, $directory = 'uploads/') {
    $file_path = $directory . $filename;
    if (file_exists($file_path)) {
        return unlink($file_path);
    }
    return false;
}

function formatDate($date) {
    return date('d.m.Y', strtotime($date));
}

function truncateText($text, $length = 150) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

function generateSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function getProjects($limit = null) {
    global $conn;
    
    $sql = "SELECT * FROM projects ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getBlogPosts($limit = null) {
    global $conn;
    
    $sql = "SELECT * FROM blog_posts ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSiteSettings() {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM site_settings");
    $stmt->execute();
    $settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $result = [];
    foreach ($settings as $setting) {
        $result[$setting['setting_key']] = $setting['setting_value'];
    }
    
    return $result;
}
?>
