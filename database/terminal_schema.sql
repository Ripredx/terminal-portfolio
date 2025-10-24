-- Terminal Portfolio Veritabanı Şeması
CREATE DATABASE IF NOT EXISTS portfolio_terminal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_terminal;

-- Site ayarları tablosu
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Projeler tablosu
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    technologies TEXT,
    live_demo VARCHAR(255),
    source_code VARCHAR(255),
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blog yazıları tablosu
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    excerpt TEXT,
    content LONGTEXT,
    image VARCHAR(255),
    category VARCHAR(100),
    tags TEXT,
    author VARCHAR(100),
    url_slug VARCHAR(255) UNIQUE,
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- İletişim mesajları tablosu
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Terminal komutları tablosu
CREATE TABLE terminal_commands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    command_name VARCHAR(50) NOT NULL UNIQUE,
    command_description TEXT,
    command_output TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Terminal komut geçmişi tablosu
CREATE TABLE terminal_command_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    command VARCHAR(255) NOT NULL,
    output TEXT,
    user_ip VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Varsayılan site ayarları
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'Lütfi Seyrek'),
('site_description', 'Profesyonel yazılım geliştirici portföyü'),
('hero_name', 'Lütfi Seyrek'),
('hero_title', 'Full Stack Geliştirici'),
('hero_description', 'Akdeniz Üniversitesi Yönetim Bilişim Sistemleri öğrencisi. C#, HTML, CSS, Node.js, React, JavaScript, Flutter, Python, TypeScript, Java, Kotlin ve Go dillerinde geliştirme yapıyorum.'),
('about_text', 'Akdeniz Üniversitesi Yönetim Bilişim Sistemleri bölümünde öğrenim görmekteyim. Yazılım geliştirme alanında kendimi sürekli geliştirmeye çalışıyorum ve modern teknolojileri takip ediyorum.'),
('about_text2', 'Web geliştirme, mobil uygulama geliştirme ve veritabanı yönetimi konularında deneyim sahibiyim. Projelerimde kullanıcı deneyimini ön planda tutarak, temiz ve sürdürülebilir kod yazmaya özen gösteriyorum.'),
('contact_email', 'info@lutfi-seyrek.com'),
('contact_phone', '+90 555 123 45 67'),
('contact_address', 'Antalya, Türkiye'),
('social_github', 'https://github.com/lutfi-seyrek'),
('social_linkedin', 'https://linkedin.com/in/lutfi-seyrek'),
('social_twitter', 'https://twitter.com/lutfi_seyrek'),
('social_instagram', 'https://instagram.com/lutfi_seyrek');

-- Örnek projeler
INSERT INTO projects (title, description, image, technologies, live_demo, source_code, featured) VALUES
('E-Ticaret Platformu', 'Modern ve ölçeklenebilir bir e-ticaret platformu. Kullanıcı dostu arayüz ve gelişmiş yönetim paneli.', 'uploads/projects/ecommerce.jpg', 'React,Node.js,MongoDB,Redux', 'https://ecommerce-demo.com', 'https://github.com/username/ecommerce', TRUE),
('Task Yönetim Uygulaması', 'Ekipler için gerçek zamanlı task yönetim ve iş takip sistemi.', 'uploads/projects/taskmanager.jpg', 'Vue.js,Firebase,Tailwind CSS', 'https://task-manager-demo.com', 'https://github.com/username/task-manager', TRUE),
('Blog CMS', 'Modern blog yönetim sistemi. SEO dostu ve özelleştirilebilir tema desteği.', 'uploads/projects/blog-cms.jpg', 'Next.js,GraphQL,PostgreSQL', 'https://blog-cms-demo.com', 'https://github.com/username/blog-cms', FALSE),
('Terminal Portfolio', 'Etkileşimli terminal arayüzü ile portföy sitesi. Modern tasarım ve kullanıcı dostu deneyim.', 'uploads/projects/terminal-portfolio.jpg', 'PHP,JavaScript,CSS,MySQL', 'https://terminal-portfolio.com', 'https://github.com/username/terminal-portfolio', TRUE);

-- Örnek blog yazıları
INSERT INTO blog_posts (title, excerpt, content, image, category, tags, author, url_slug, status) VALUES
('Modern Web Geliştirme Trendleri 2024', '2024 yılında öne çıkan web geliştirme trendleri ve teknolojileri hakkında detaylı bir inceleme.', 'Web geliştirme dünyası sürekli değişiyor ve 2024 yılında da yeni trendler ortaya çıkıyor...', 'uploads/blog/web-trends.jpg', 'Teknoloji', 'Web Development,JavaScript,Trends', 'Lütfi Seyrek', 'modern-web-gelistirme-trendleri-2024', 'published'),
('React vs Vue: 2024 Karşılaştırması', 'İki popüler frontend framework\'ünün 2024 yılındaki durumları ve hangi projelerde tercih edilmeleri gerektiği.', 'React ve Vue.js, frontend geliştirme dünyasının en popüler framework\'leri arasında yer alıyor...', 'uploads/blog/react-vs-vue.jpg', 'Yazılım', 'React,Vue,Frontend', 'Lütfi Seyrek', 'react-vs-vue-2024', 'published'),
('UI/UX Tasarım İlkeleri', 'Etkili kullanıcı arayüzü ve deneyimi tasarımı için temel ilkeler ve best practice\'ler.', 'Kullanıcı deneyimi tasarımı, modern web uygulamalarının başarısında kritik rol oynuyor...', 'uploads/blog/ui-ux-principles.jpg', 'Tasarım', 'UI,UX,Design', 'Lütfi Seyrek', 'ui-ux-tasarim-ilkeleri', 'published'),
('Terminal Arayüzü Tasarımı', 'Modern web sitelerinde terminal arayüzü kullanımı ve kullanıcı deneyimi üzerine düşünceler.', 'Terminal arayüzü, geliştiriciler için tanıdık ve etkileşimli bir deneyim sunuyor...', 'uploads/blog/terminal-ui.jpg', 'Tasarım', 'Terminal,UI,UX,Design', 'Lütfi Seyrek', 'terminal-arayuzu-tasarimi', 'published');

-- Varsayılan terminal komutları
INSERT INTO terminal_commands (command_name, command_description, command_output, sort_order) VALUES
('help', 'Kullanılabilir komutları listeler', 'Kullanabileceğin komutlar:\n  <strong>about</strong> - Hakkımda bilgi\n  <strong>projects</strong> - Projelerimi gösterir\n  <strong>contact</strong> - İletişim bilgileri\n  <strong>blog</strong> - Blog yazılarımı listeler\n  <strong>skills</strong> - Teknolojik yeteneklerim\n  <strong>history</strong> - Komut geçmişini gösterir\n  <strong>version</strong> - Terminal sürüm bilgisi\n  <strong>whoami</strong> - Kullanıcı bilgisi\n  <strong>date</strong> - Tarih ve saat\n  <strong>pwd</strong> - Mevcut dizin\n  <strong>ls</strong> - Dosya listesi\n  <strong>clear</strong> - Terminali temizler\n  <strong>help</strong> - Bu listeyi gösterir', 1),
('about', 'Hakkımda bilgi gösterir', 'Ben <strong>Lütfi Seyrek</strong>, bir yazılım geliştiricisiyim.\n  Akdeniz Üniversitesi Yönetim Bilişim Sistemleri bölümünde öğrenim görmekteyim.\n  Frontend, backend ve mobil uygulama geliştirme konularında çalışıyorum.\n  Hedefim, teknolojiyle işe yarar ve estetik şeyler üretmek.', 2),
('projects', 'Projelerimi listeler', 'PROJECTS_LOADING', 3),
('contact', 'İletişim bilgilerimi gösterir', 'CONTACT_LOADING', 4),
('blog', 'Blog yazılarımı listeler', 'BLOG_LOADING', 5),
('skills', 'Teknolojik yeteneklerimi gösterir', 'SKILLS_LOADING', 6),
('history', 'Komut geçmişini gösterir', 'HISTORY_LOADING', 7),
('version', 'Terminal sürüm bilgisi', 'VERSION_LOADING', 8),
('clear', 'Terminali temizler', 'CLEAR_COMMAND', 9);
