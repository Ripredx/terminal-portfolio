<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['error'] = 'Tüm alanları doldurunuz.';
        redirect('index.php?page=contact');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Geçerli bir e-posta adresi giriniz.';
        redirect('index.php?page=contact');
    }
    
    try {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        
        $_SESSION['success'] = 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağım.';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Mesaj gönderilirken bir hata oluştu. Lütfen tekrar deneyiniz.';
    }
    
    redirect('index.php?page=contact');
} else {
    redirect('index.php');
}
?>
