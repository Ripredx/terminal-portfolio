<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    echo json_encode(['error' => 'Veritabanı bağlantısı kurulamadı']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$command = isset($_GET['command']) ? sanitize($_GET['command']) : '';

try {
    switch ($method) {
        case 'GET':
            if ($command) {
                handleCommand($conn, $command);
            } else {
                echo json_encode(['error' => 'Komut belirtilmedi']);
            }
            break;
            
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            $command = isset($data['command']) ? sanitize($data['command']) : '';
            if ($command) {
                handleCommand($conn, $command);
            } else {
                echo json_encode(['error' => 'Komut belirtilmedi']);
            }
            break;
            
        default:
            echo json_encode(['error' => 'Desteklenmeyen HTTP metodu']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Sunucu hatası: ' . $e->getMessage()]);
}

function handleCommand($conn, $command) {
    $command = strtolower(trim($command));
    
    switch ($command) {
        case 'help':
        case 'yardım':
            echo json_encode(['output' => getHelpText()]);
            break;
            
        case 'about':
        case 'hakkımda':
            echo json_encode(['output' => getAboutText($conn)]);
            break;
            
        case 'projects':
        case 'projeler':
            echo json_encode(['output' => getProjectsText($conn)]);
            break;
            
        case 'contact':
        case 'iletişim':
            echo json_encode(['output' => getContactText($conn)]);
            break;
            
        case 'blog':
            echo json_encode(['output' => getBlogText($conn)]);
            break;
            
            
        case 'clear':
        case 'temizle':
            echo json_encode(['output' => 'CLEAR_COMMAND', 'action' => 'clear']);
            break;
            
        default:
            echo json_encode(['output' => "Komut bulunamadı: <strong>{$command}</strong><br>Komut listesi için 'yardım' yazın."]);
    }
    
    // Komut geçmişine kaydet
    saveCommandHistory($conn, $command);
}

function getHelpText() {
    return 'Kullanabileceğin komutlar:<br>
  <strong>hakkımda</strong> - Hakkımda bilgi<br>
  <strong>projeler</strong> - Projelerimi gösterir<br>
  <strong>iletişim</strong> - İletişim bilgileri<br>
  <strong>blog</strong> - Blog yazılarımı listeler<br>
  <strong>temizle</strong> - Terminali temizler<br>
  <strong>yardım</strong> - Bu listeyi gösterir';
}

function getAboutText($conn) {
    $settings = getSiteSettings();
    
    $name = isset($settings['hero_name']) ? $settings['hero_name'] : 'Lütfi Seyrek';
    $title = isset($settings['hero_title']) ? $settings['hero_title'] : 'Full Stack Geliştirici';
    $description = isset($settings['about_text']) ? $settings['about_text'] : 'Yazılım geliştirici';
    
    return "Ben <strong>{$name}</strong>, bir yazılım geliştiricisiyim.<br>
  {$title}<br>
  {$description}<br>
  Hedefim, teknolojiyle işe yarar ve estetik şeyler üretmek.<br><br>
  <strong>Yeteneklerim:</strong><br>
  <span style='color: #00ff88;'>Frontend:</span> HTML5, CSS3, JavaScript, React, Vue.js<br>
  <span style='color: #00ff88;'>Backend:</span> Node.js, PHP, Python, Java<br>
  <span style='color: #00ff88;'>Database:</span> MySQL, MongoDB, PostgreSQL<br>
  <span style='color: #00ff88;'>Tools:</span> Git, Docker, AWS, Linux<br><br>
  <button class=\"terminal-show-btn\" onclick=\"terminal.showSection('about')\">👤 Hakkımda Bölümünü Göster</button>";
}

function getProjectsText($conn) {
    $projects = getProjects(4);
    $output = '';
    
    if (!empty($projects)) {
        foreach ($projects as $index => $project) {
            $output .= '[' . ($index + 1) . '] ' . $project['title'] . ' - ' . $project['technologies'] . '<br>';
        }
        $output .= '<br><button class="terminal-show-btn" onclick="terminal.showSection(\'projects\')">📁 Projeleri Göster</button>';
    } else {
        $output = 'Henüz proje eklenmemiş.';
    }
    
    return $output;
}

function getContactText($conn) {
    $settings = getSiteSettings();
    
    $email = isset($settings['contact_email']) ? $settings['contact_email'] : 'info@lutfi-seyrek.com';
    $phone = isset($settings['contact_phone']) ? $settings['contact_phone'] : '+90 555 123 45 67';
    $address = isset($settings['contact_address']) ? $settings['contact_address'] : 'Antalya, Türkiye';
    $github = isset($settings['social_github']) ? $settings['social_github'] : '#';
    $linkedin = isset($settings['social_linkedin']) ? $settings['social_linkedin'] : '#';
    
    return "E-posta: <a href=\"mailto:{$email}\" class=\"terminal-link\">{$email}</a><br>
  Telefon: <a href=\"tel:{$phone}\" class=\"terminal-link\">{$phone}</a><br>
  Konum: {$address}<br>
  GitHub: <a href=\"{$github}\" class=\"terminal-link\" target=\"_blank\">{$github}</a><br>
  LinkedIn: <a href=\"{$linkedin}\" class=\"terminal-link\" target=\"_blank\">{$linkedin}</a><br>
  <br>
  <button class=\"terminal-show-btn\" onclick=\"terminal.showSection('contact')\">📞 İletişim Bölümünü Göster</button>";
}

function getBlogText($conn) {
    $blog_posts = getBlogPosts(3);
    $output = '';
    
    if (!empty($blog_posts)) {
        foreach ($blog_posts as $index => $post) {
            $output .= '[' . ($index + 1) . '] ' . $post['title'] . '<br>';
        }
        $output .= '<br><button class="terminal-show-btn" onclick="terminal.showSection(\'blog\')">📝 Blog Yazılarını Göster</button>';
    } else {
        $output = 'Henüz blog yazısı eklenmemiş.';
    }
    
    return $output;
}

function getSkillsText() {
    return 'Frontend: HTML5, CSS3, JavaScript, React, Vue.js<br>
  Backend: Node.js, PHP, Python, Java<br>
  Database: MySQL, MongoDB, PostgreSQL<br>
  Mobile: Flutter, React Native<br>
  Tools: Git, Docker, AWS, Linux<br>
  <br>
  <button class="terminal-show-btn" onclick="terminal.showSection(\'skills\')">⚡ Yeteneklerimi Göster</button>';
}

function saveCommandHistory($conn, $command) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    try {
        $stmt = $conn->prepare("INSERT INTO terminal_command_history (command, user_ip) VALUES (?, ?)");
        $stmt->execute([$command, $ip]);
    } catch (Exception $e) {
        // Hata durumunda sessizce devam et
        error_log("Terminal history save error: " . $e->getMessage());
    }
}
?>
