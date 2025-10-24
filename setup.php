<?php
/**
 * Portföy Sitesi Kurulum Scripti
 * Bu dosya veritabanını oluşturur ve gerekli tabloları kurar.
 */

require_once 'config/config.php';
require_once 'config/database.php';

echo "<h1>Portföy Sitesi Kurulum</h1>";
echo "<p>Veritabanı kurulumu başlatılıyor...</p>";

try {
    // Veritabanı bağlantısı
    $database = new Database();
    $conn = $database->getConnection();
    
    if (!$conn) {
        throw new Exception("Veritabanı bağlantısı kurulamadı!");
    }
    
    echo "<p style='color: green;'>✓ Veritabanı bağlantısı başarılı</p>";
    
    // SQL dosyasını oku ve çalıştır
    $sql = file_get_contents('database/schema.sql');
    
    if (!$sql) {
        throw new Exception("SQL dosyası okunamadı!");
    }
    
    // SQL komutlarını ayır ve çalıştır
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $conn->exec($statement);
        }
    }
    
    echo "<p style='color: green;'>✓ Veritabanı tabloları oluşturuldu</p>";
    echo "<p style='color: green;'>✓ Varsayılan veriler eklendi</p>";
    
    // Terminal komutları kontrolü
    $stmt = $conn->prepare("SELECT COUNT(*) FROM terminal_commands");
    $stmt->execute();
    $commandCount = $stmt->fetchColumn();
    
    echo "<p style='color: green;'>✓ Terminal komutları hazır ({$commandCount} komut)</p>";
    
    // Projeler kontrolü
    $stmt = $conn->prepare("SELECT COUNT(*) FROM projects");
    $stmt->execute();
    $projectCount = $stmt->fetchColumn();
    
    echo "<p style='color: green;'>✓ Örnek projeler eklendi ({$projectCount} proje)</p>";
    
    // Blog yazıları kontrolü
    $stmt = $conn->prepare("SELECT COUNT(*) FROM blog_posts");
    $stmt->execute();
    $blogCount = $stmt->fetchColumn();
    
    echo "<p style='color: green;'>✓ Blog yazıları eklendi ({$blogCount} yazı)</p>";
    
    echo "<h2>Kurulum Tamamlandı!</h2>";
    echo "<p><strong>Terminal bölümü artık kullanıma hazır.</strong></p>";
    echo "<p>Ana sayfaya giderek terminal bölümünü test edebilirsiniz.</p>";
    echo "<p><a href='index.php' style='color: #00e5ff; text-decoration: none; font-weight: bold;'>Ana Sayfaya Git →</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Hata: " . $e->getMessage() . "</p>";
    echo "<p>Lütfen veritabanı ayarlarınızı kontrol edin.</p>";
}
?>

<style>
body {
    font-family: 'JetBrains Mono', monospace;
    background: #0a0c10;
    color: #e0e0e0;
    padding: 2rem;
    line-height: 1.6;
}

h1 {
    color: #00e5ff;
    text-shadow: 0 0 10px rgba(0, 229, 255, 0.5);
}

h2 {
    color: #ff0080;
    margin-top: 2rem;
}

a {
    color: #00e5ff;
    text-decoration: none;
    transition: all 0.3s ease;
}

a:hover {
    text-shadow: 0 0 5px rgba(0, 229, 255, 0.8);
}
</style>
