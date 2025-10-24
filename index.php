<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$conn = $database->getConnection();

// Site ayarlarını al
$settings = getSiteSettings();

// Projeleri al
$projects = getProjects(6);

// Blog yazılarını al
$blog_posts = getBlogPosts(3);

// Sayfa parametresi
$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($settings['site_description']) ? $settings['site_description'] : 'Profesyonel yazılım geliştirici portföyü'; ?>">
    <meta name="keywords" content="yazılım geliştirici, web geliştirme, full stack developer, portföy, projeler">
    <meta name="author" content="<?php echo isset($settings['site_name']) ? $settings['site_name'] : 'Lütfi Seyrek'; ?>">
    <title><?php echo isset($settings['site_name']) ? $settings['site_name'] : 'Lütfi Seyrek'; ?> | Portföy</title>
    <link rel="icon" type="image/png" href="public/assets/images/lutfi-seyrek-logo.png">
    <link rel="stylesheet" href="src/css/style.css">
    <link rel="stylesheet" href="src/css/animations.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <!-- Desktop Logo -->
    <div class="desktop-logo"></div>

    <?php
    // Ana sayfa içeriği
    if ($page === 'contact') {
        // İletişim sayfası içeriği
        ?>
        <!-- Contact Section -->
        <section class="contact" id="contact">
            <div class="container">
                <h2>İletişim</h2>
                <div class="contact-content">
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo isset($settings['contact_email']) ? $settings['contact_email'] : 'info@lutfi-seyrek.com'; ?>"><?php echo isset($settings['contact_email']) ? $settings['contact_email'] : 'info@lutfi-seyrek.com'; ?></a>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?php echo isset($settings['contact_phone']) ? $settings['contact_phone'] : '+90 555 123 45 67'; ?>"><?php echo isset($settings['contact_phone']) ? $settings['contact_phone'] : '+90 555 123 45 67'; ?></a>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php echo isset($settings['contact_address']) ? $settings['contact_address'] : 'Antalya, Türkiye'; ?></span>
                        </div>
                        <div class="social-links">
                            <a href="<?php echo isset($settings['social_github']) ? $settings['social_github'] : '#'; ?>" target="_blank"><i class="fab fa-github"></i></a>
                            <a href="<?php echo isset($settings['social_linkedin']) ? $settings['social_linkedin'] : '#'; ?>" target="_blank"><i class="fab fa-linkedin"></i></a>
                            <a href="<?php echo isset($settings['social_twitter']) ? $settings['social_twitter'] : '#'; ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                            <a href="<?php echo isset($settings['social_instagram']) ? $settings['social_instagram'] : '#'; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="contact-form">
                        <h3>Mesaj Gönder</h3>
                        <form action="contact-handler.php" method="POST">
                            <div class="form-group">
                                <label for="name">Ad Soyad</label>
                                <input type="text" id="name" name="name" autocomplete="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">E-posta</label>
                                <input type="email" id="email" name="email" autocomplete="email" required>
                            </div>
                            <div class="form-group">
                                <label for="subject">Konu</label>
                                <input type="text" id="subject" name="subject" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Mesaj</label>
                                <textarea id="message" name="message" required></textarea>
                            </div>
                            <button type="submit" class="btn primary">Mesaj Gönder</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <?php
    } else {
        // Ana sayfa içeriği
        ?>
        <!-- Ana Terminal Desktop Shortcut -->
        <div class="terminal-launcher">
            <div class="desktop-shortcut" onclick="terminal.openMainTerminal()">
                <div class="shortcut-icon">
                    <div class="terminal-icon">
                        <div class="terminal-screen">
                            <div class="terminal-line-icon"></div>
                            <div class="terminal-line-icon"></div>
                            <div class="terminal-line-icon"></div>
                        </div>
                    </div>
                </div>
                <div class="shortcut-label">Terminal.exe</div>
            </div>
        </div>

        <!-- Basit Linux Taskbar -->
        <div class="simple-taskbar">
            <div class="taskbar-content">
                <div class="taskbar-left">
                    <button class="terminal-launch-btn" onclick="terminal.openMainTerminal()">
                        🖥️ Terminal
                    </button>
                </div>
                <div class="taskbar-center">
                    <div class="time-display" id="time-display"></div>
                </div>
                <div class="taskbar-right">
                    <div class="copyright">© 2025 Lütfi Seyrek. Tüm hakları saklıdır.</div>
                </div>
            </div>
        </div>

        <!-- Ana Terminal Penceresi -->
        <div class="main-terminal-window" id="main-terminal" style="display: none;">
            <div class="terminal-window-header">
                <div class="terminal-window-title">Ana Terminal - visitor@portfolio:~$</div>
                <button class="terminal-window-close" onclick="terminal.closeMainTerminal()">×</button>
            </div>
            <div class="terminal-window-body">
                <div class="terminal-welcome">
                    <div class="terminal-line">Hoş geldiniz! Terminal komutlarını kullanarak siteyi keşfedin.</div>
                    <div class="terminal-line">(c) 2025 Lütfi Seyrek. Tüm hakları saklıdır.</div>
                    <div class="terminal-line">Komut listesi için 'yardım' yazın.</div>
                    <div class="terminal-line">Merhaba, Ben <span class="highlight"><?php echo isset($settings['hero_name']) ? $settings['hero_name'] : 'Lütfi Seyrek'; ?></span></div>
                    <div class="terminal-line"><?php echo isset($settings['hero_title']) ? $settings['hero_title'] : 'Full Stack Geliştirici'; ?></div>
                    <div class="terminal-line"><?php echo isset($settings['hero_description']) ? $settings['hero_description'] : 'Akdeniz Üniversitesi Yönetim Bilişim Sistemleri öğrencisi. C#, HTML, CSS, Node.js, React, JavaScript, Flutter, Python, TypeScript, Java, Kotlin ve Go dillerinde geliştirme yapıyorum.'; ?></div>
                    <div class="terminal-line">Kullanılabilir komutlar: yardım, hakkımda, projeler, iletişim, blog</div>
                </div>
                <div class="terminal-output" id="terminal-output"></div>
                <div class="terminal-input-line">
                    <span class="terminal-prompt">visitor@portfolio:~$&nbsp;</span>
                    <input type="text" id="terminal-input" class="terminal-input" autocomplete="off" aria-label="terminal command input">
                    <span class="terminal-cursor"></span>
                </div>
            </div>
        </div>


        <!-- Diğer bölümler terminal komutları ile yüklenecek -->
        <?php
    }
    ?>

    <!-- Footer -->


    <script src="src/js/main.js"></script>
</body>

</html>
