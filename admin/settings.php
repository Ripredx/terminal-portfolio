<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$conn = $database->getConnection();
requireLogin();

// Ayarları güncelle
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        foreach ($_POST as $key => $value) {
            if ($key !== 'submit') {
                $value = sanitize($value);
                
                // Mevcut ayarı kontrol et
                $stmt = $conn->prepare("SELECT id FROM site_settings WHERE setting_key = ?");
                $stmt->execute([$key]);
                
                if ($stmt->fetch()) {
                    // Güncelle
                    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
                    $stmt->execute([$value, $key]);
                } else {
                    // Yeni ekle
                    $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
                    $stmt->execute([$key, $value]);
                }
            }
        }
        
        $_SESSION['success'] = 'Ayarlar başarıyla güncellendi.';
        redirect('settings.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Ayarlar güncellenirken hata oluştu: ' . $e->getMessage();
    }
}

// Mevcut ayarları al
$settings = getSiteSettings();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Ayarları | Admin Panel</title>
    <link rel="stylesheet" href="../src/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: var(--background);
            margin: 0;
            padding: 0;
        }
        
        .admin-header {
            background: var(--background-light);
            padding: 1rem 2rem;
            border-bottom: 1px solid rgba(0, 229, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-header h1 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin: 0;
        }
        
        .admin-nav {
            display: flex;
            gap: 1rem;
        }
        
        .admin-nav a {
            color: var(--text);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .admin-nav a:hover,
        .admin-nav a.active {
            background: rgba(0, 229, 255, 0.1);
            color: var(--primary);
        }
        
        .admin-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .form-container {
            background: var(--background-light);
            padding: 2rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h3 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-light);
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 229, 255, 0.2);
            border-radius: 4px;
            color: var(--text);
            font-family: var(--font-mono);
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: var(--neon-primary);
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: var(--primary);
            color: var(--background);
            text-decoration: none;
            border: none;
            border-radius: 4px;
            font-family: var(--font-mono);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--neon-primary);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: rgba(0, 255, 157, 0.1);
            color: var(--primary);
            border: 1px solid rgba(0, 255, 157, 0.2);
        }
        
        .alert-error {
            background: rgba(255, 0, 128, 0.1);
            color: var(--accent);
            border: 1px solid rgba(255, 0, 128, 0.2);
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1><i class="fas fa-cog"></i> Site Ayarları</h1>
        <nav class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="projects.php"><i class="fas fa-project-diagram"></i> Projeler</a>
            <a href="blog.php"><i class="fas fa-blog"></i> Blog</a>
            <a href="settings.php" class="active"><i class="fas fa-cog"></i> Ayarlar</a>
            <a href="messages.php"><i class="fas fa-envelope"></i> Mesajlar</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Çıkış</a>
        </nav>
    </header>

    <div class="admin-container">
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
        <?php endif; ?>

        <div class="form-container">
            <h2>Site Ayarları</h2>
            <form method="POST">
                <!-- Genel Ayarlar -->
                <div class="form-section">
                    <h3><i class="fas fa-globe"></i> Genel Ayarlar</h3>
                    
                    <div class="form-group">
                        <label for="site_name">Site Adı</label>
                        <input type="text" id="site_name" name="site_name" value="<?php echo isset($settings['site_name']) ? $settings['site_name'] : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="site_description">Site Açıklaması</label>
                        <textarea id="site_description" name="site_description"><?php echo isset($settings['site_description']) ? $settings['site_description'] : ''; ?></textarea>
                    </div>
                </div>

                <!-- Hero Bölümü -->
                <div class="form-section">
                    <h3><i class="fas fa-star"></i> Ana Sayfa Hero Bölümü</h3>
                    
                    <div class="form-group">
                        <label for="hero_name">Hero İsmi</label>
                        <input type="text" id="hero_name" name="hero_name" value="<?php echo isset($settings['hero_name']) ? $settings['hero_name'] : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="hero_title">Hero Başlığı</label>
                        <input type="text" id="hero_title" name="hero_title" value="<?php echo isset($settings['hero_title']) ? $settings['hero_title'] : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="hero_description">Hero Açıklaması</label>
                        <textarea id="hero_description" name="hero_description"><?php echo isset($settings['hero_description']) ? $settings['hero_description'] : ''; ?></textarea>
                    </div>
                </div>

                <!-- Hakkımda Bölümü -->
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Hakkımda Bölümü</h3>
                    
                    <div class="form-group">
                        <label for="about_text">Hakkımda Metni 1</label>
                        <textarea id="about_text" name="about_text"><?php echo isset($settings['about_text']) ? $settings['about_text'] : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="about_text2">Hakkımda Metni 2</label>
                        <textarea id="about_text2" name="about_text2"><?php echo isset($settings['about_text2']) ? $settings['about_text2'] : ''; ?></textarea>
                    </div>
                </div>

                <!-- İletişim Bilgileri -->
                <div class="form-section">
                    <h3><i class="fas fa-envelope"></i> İletişim Bilgileri</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_email">E-posta</label>
                            <input type="email" id="contact_email" name="contact_email" value="<?php echo isset($settings['contact_email']) ? $settings['contact_email'] : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_phone">Telefon</label>
                            <input type="text" id="contact_phone" name="contact_phone" value="<?php echo isset($settings['contact_phone']) ? $settings['contact_phone'] : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_address">Adres</label>
                        <input type="text" id="contact_address" name="contact_address" value="<?php echo isset($settings['contact_address']) ? $settings['contact_address'] : ''; ?>">
                    </div>
                </div>

                <!-- Sosyal Medya -->
                <div class="form-section">
                    <h3><i class="fas fa-share-alt"></i> Sosyal Medya Hesapları</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="social_github">GitHub</label>
                            <input type="url" id="social_github" name="social_github" value="<?php echo isset($settings['social_github']) ? $settings['social_github'] : ''; ?>" placeholder="https://github.com/username">
                        </div>
                        
                        <div class="form-group">
                            <label for="social_linkedin">LinkedIn</label>
                            <input type="url" id="social_linkedin" name="social_linkedin" value="<?php echo isset($settings['social_linkedin']) ? $settings['social_linkedin'] : ''; ?>" placeholder="https://linkedin.com/in/username">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="social_twitter">Twitter</label>
                            <input type="url" id="social_twitter" name="social_twitter" value="<?php echo isset($settings['social_twitter']) ? $settings['social_twitter'] : ''; ?>" placeholder="https://twitter.com/username">
                        </div>
                        
                        <div class="form-group">
                            <label for="social_instagram">Instagram</label>
                            <input type="url" id="social_instagram" name="social_instagram" value="<?php echo isset($settings['social_instagram']) ? $settings['social_instagram'] : ''; ?>" placeholder="https://instagram.com/username">
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" name="submit" class="btn">
                        <i class="fas fa-save"></i> Ayarları Kaydet
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
