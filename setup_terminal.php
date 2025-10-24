<?php
/**
 * Terminal Portfolio Kurulum Scripti
 * Bu dosya yeni veritabanını oluşturur ve gerekli tabloları kurar.
 */

require_once 'config/config.php';

echo "<h1>Terminal Portfolio Kurulum</h1>";
echo "<p>Yeni veritabanı kurulumu başlatılıyor...</p>";

try {
    // Önce mevcut veritabanını sil (eğer varsa)
    $pdo = new PDO("mysql:host=localhost;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Eski veritabanını sil
    $pdo->exec("DROP DATABASE IF EXISTS portfolio_terminal");
    echo "<p style='color: orange;'>⚠️ Eski veritabanı temizlendi</p>";
    
    // Yeni veritabanını oluştur
    $pdo->exec("CREATE DATABASE portfolio_terminal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✓ Yeni veritabanı oluşturuldu: portfolio_terminal</p>";
    
    // Veritabanını seç
    $pdo->exec("USE portfolio_terminal");
    
    // SQL dosyasını oku ve çalıştır
    $sql = file_get_contents('database/terminal_schema.sql');
    
    if (!$sql) {
        throw new Exception("SQL dosyası okunamadı!");
    }
    
    // SQL komutlarını ayır ve çalıştır
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement) && !preg_match('/^(CREATE DATABASE|USE)/i', $statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "<p style='color: green;'>✓ Veritabanı tabloları oluşturuldu</p>";
    echo "<p style='color: green;'>✓ Varsayılan veriler eklendi</p>";
    
    // Tabloları kontrol et
    $tables = ['site_settings', 'projects', 'blog_posts', 'contact_messages', 'terminal_commands', 'terminal_command_history'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table}");
        $stmt->execute();
        $count = $stmt->fetchColumn();
        echo "<p style='color: green;'>✓ {$table} tablosu hazır ({$count} kayıt)</p>";
    }
    
    // Terminal komutları kontrolü
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM terminal_commands");
    $stmt->execute();
    $commandCount = $stmt->fetchColumn();
    
    echo "<p style='color: green;'>✓ Terminal komutları hazır ({$commandCount} komut)</p>";
    
    // Projeler kontrolü
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM projects");
    $stmt->execute();
    $projectCount = $stmt->fetchColumn();
    
    echo "<p style='color: green;'>✓ Örnek projeler eklendi ({$projectCount} proje)</p>";
    
    // Blog yazıları kontrolü
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts");
    $stmt->execute();
    $blogCount = $stmt->fetchColumn();
    
    echo "<p style='color: green;'>✓ Blog yazıları eklendi ({$blogCount} yazı)</p>";
    
    echo "<h2>🎉 Kurulum Başarıyla Tamamlandı!</h2>";
    echo "<p><strong>Terminal bölümü artık kullanıma hazır.</strong></p>";
    echo "<p>Ana sayfaya giderek terminal bölümünü test edebilirsiniz.</p>";
    echo "<p><a href='index.php' style='color: #00e5ff; text-decoration: none; font-weight: bold;'>🚀 Ana Sayfaya Git →</a></p>";
    
    echo "<h3>📋 Test Komutları:</h3>";
    echo "<ul>";
    echo "<li><code>help</code> - Komut listesi</li>";
    echo "<li><code>about</code> - Hakkımda bilgi</li>";
    echo "<li><code>projects</code> - Projelerimi göster</li>";
    echo "<li><code>contact</code> - İletişim bilgileri</li>";
    echo "<li><code>blog</code> - Blog yazılarım</li>";
    echo "<li><code>skills</code> - Teknolojik yeteneklerim</li>";
    echo "<li><code>version</code> - Terminal sürümü</li>";
    echo "<li><code>clear</code> - Terminali temizle</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Hata: " . $e->getMessage() . "</p>";
    echo "<p>Lütfen veritabanı ayarlarınızı kontrol edin.</p>";
    echo "<p>MySQL servisinin çalıştığından emin olun.</p>";
}
?>

<style>
body {
    font-family: 'JetBrains Mono', monospace;
    background: #0a0c10;
    color: #e0e0e0;
    padding: 2rem;
    line-height: 1.6;
    max-width: 800px;
    margin: 0 auto;
}

h1 {
    color: #00e5ff;
    text-shadow: 0 0 10px rgba(0, 229, 255, 0.5);
    border-bottom: 2px solid #00e5ff;
    padding-bottom: 1rem;
}

h2 {
    color: #ff0080;
    margin-top: 2rem;
}

h3 {
    color: #00e5ff;
    margin-top: 1.5rem;
}

a {
    color: #00e5ff;
    text-decoration: none;
    transition: all 0.3s ease;
    padding: 0.5rem 1rem;
    background: rgba(0, 229, 255, 0.1);
    border-radius: 4px;
    display: inline-block;
    margin: 0.5rem 0;
}

a:hover {
    text-shadow: 0 0 5px rgba(0, 229, 255, 0.8);
    background: rgba(0, 229, 255, 0.2);
}

code {
    background: rgba(0, 229, 255, 0.1);
    color: #00e5ff;
    padding: 0.2rem 0.5rem;
    border-radius: 3px;
    font-family: 'JetBrains Mono', monospace;
}

ul {
    background: rgba(0, 229, 255, 0.05);
    padding: 1rem;
    border-radius: 8px;
    border-left: 3px solid #00e5ff;
}

li {
    margin: 0.5rem 0;
}
</style>
