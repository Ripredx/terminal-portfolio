<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$conn = $database->getConnection();
requireLogin();

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Mesaj durumunu güncelle
if ($action === 'mark_read' && $message_id > 0) {
    try {
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $stmt->execute([$message_id]);
        $_SESSION['success'] = 'Mesaj okundu olarak işaretlendi.';
        redirect('messages.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Mesaj güncellenirken hata oluştu: ' . $e->getMessage();
    }
}

// Mesaj silme
if ($action === 'delete' && $message_id > 0) {
    try {
        $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$message_id]);
        $_SESSION['success'] = 'Mesaj başarıyla silindi.';
        redirect('messages.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Mesaj silinirken hata oluştu: ' . $e->getMessage();
    }
}

// Tüm mesajları okundu olarak işaretle
if ($action === 'mark_all_read') {
    try {
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE status = 'new'");
        $stmt->execute();
        $_SESSION['success'] = 'Tüm mesajlar okundu olarak işaretlendi.';
        redirect('messages.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Mesajlar güncellenirken hata oluştu: ' . $e->getMessage();
    }
}

// Mesaj detayı
$message = null;
if ($action === 'view' && $message_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM contact_messages WHERE id = ?");
    $stmt->execute([$message_id]);
    $message = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$message) {
        redirect('messages.php');
    }
    
    // Mesajı okundu olarak işaretle
    if ($message['status'] === 'new') {
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $stmt->execute([$message_id]);
    }
}

// Mesajları listele
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$where_clause = '';
$params = [];

if ($filter === 'new') {
    $where_clause = 'WHERE status = "new"';
} elseif ($filter === 'read') {
    $where_clause = 'WHERE status = "read"';
}

$stmt = $conn->prepare("SELECT * FROM contact_messages $where_clause ORDER BY created_at DESC");
$stmt->execute($params);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// İstatistikler
$stats = [];
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM contact_messages");
$stmt->execute();
$stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'");
$stmt->execute();
$stats['new'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'read'");
$stmt->execute();
$stats['read'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesaj Yönetimi | Admin Panel</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: var(--background-light);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
            text-align: center;
        }
        
        .stat-card h3 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }
        
        .stat-card p {
            color: var(--text);
            opacity: 0.8;
        }
        
        .filter-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .filter-tab {
            padding: 0.5rem 1rem;
            background: var(--background-light);
            border: 1px solid rgba(0, 229, 255, 0.2);
            border-radius: 4px;
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .filter-tab:hover,
        .filter-tab.active {
            background: rgba(0, 229, 255, 0.1);
            color: var(--primary);
        }
        
        .messages-grid {
            display: grid;
            gap: 1rem;
        }
        
        .message-card {
            background: var(--background-light);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .message-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--neon-primary);
        }
        
        .message-card.unread {
            border-left: 4px solid var(--primary);
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        
        .message-title {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }
        
        .message-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.9rem;
            color: var(--text);
            opacity: 0.8;
        }
        
        .message-content {
            color: var(--text);
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .message-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: var(--primary);
            color: var(--background);
            text-decoration: none;
            border: none;
            border-radius: 4px;
            font-family: var(--font-mono);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--neon-primary);
        }
        
        .btn-secondary {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-danger {
            background: var(--accent);
            color: var(--background);
        }
        
        .btn-danger:hover {
            background: rgba(255, 0, 128, 0.8);
        }
        
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-family: var(--font-mono);
        }
        
        .status-new {
            background: rgba(0, 255, 157, 0.1);
            color: var(--primary);
        }
        
        .status-read {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text);
        }
        
        .message-detail {
            background: var(--background-light);
            padding: 2rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .message-detail h3 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 1rem;
        }
        
        .message-detail .meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1rem;
            background: rgba(0, 229, 255, 0.05);
            border-radius: 4px;
        }
        
        .message-detail .meta-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .message-detail .meta-label {
            font-size: 0.9rem;
            color: var(--text);
            opacity: 0.8;
        }
        
        .message-detail .meta-value {
            color: var(--text-light);
            font-weight: 500;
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
        
        @media (max-width: 768px) {
            .message-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .message-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .message-detail .meta {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1><i class="fas fa-envelope"></i> Mesaj Yönetimi</h1>
        <nav class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="projects.php"><i class="fas fa-project-diagram"></i> Projeler</a>
            <a href="blog.php"><i class="fas fa-blog"></i> Blog</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Ayarlar</a>
            <a href="messages.php" class="active"><i class="fas fa-envelope"></i> Mesajlar</a>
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

        <?php if ($action === 'view' && $message): ?>
        <!-- Mesaj Detayı -->
        <div class="message-detail">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Mesaj Detayı</h2>
                <a href="messages.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Geri Dön
                </a>
            </div>
            
            <div class="meta">
                <div class="meta-item">
                    <div class="meta-label">Gönderen</div>
                    <div class="meta-value"><?php echo $message['name']; ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">E-posta</div>
                    <div class="meta-value"><?php echo $message['email']; ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Konu</div>
                    <div class="meta-value"><?php echo $message['subject']; ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Tarih</div>
                    <div class="meta-value"><?php echo formatDate($message['created_at']); ?></div>
                </div>
            </div>
            
            <h3>Mesaj İçeriği</h3>
            <div class="message-content" style="white-space: pre-wrap;"><?php echo $message['message']; ?></div>
            
            <div class="message-actions" style="margin-top: 2rem;">
                <a href="mailto:<?php echo $message['email']; ?>?subject=Re: <?php echo $message['subject']; ?>" class="btn">
                    <i class="fas fa-reply"></i> Yanıtla
                </a>
                <a href="messages.php?action=delete&id=<?php echo $message['id']; ?>" 
                   class="btn btn-danger" 
                   onclick="return confirm('Bu mesajı silmek istediğinizden emin misiniz?')">
                    <i class="fas fa-trash"></i> Sil
                </a>
            </div>
        </div>
        <?php else: ?>
        <!-- Mesaj Listesi -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $stats['total']; ?></h3>
                <p>Toplam Mesaj</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['new']; ?></h3>
                <p>Yeni Mesaj</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['read']; ?></h3>
                <p>Okunmuş Mesaj</p>
            </div>
        </div>

        <div class="filter-tabs">
            <a href="messages.php" class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">
                Tümü (<?php echo $stats['total']; ?>)
            </a>
            <a href="messages.php?filter=new" class="filter-tab <?php echo $filter === 'new' ? 'active' : ''; ?>">
                Yeni (<?php echo $stats['new']; ?>)
            </a>
            <a href="messages.php?filter=read" class="filter-tab <?php echo $filter === 'read' ? 'active' : ''; ?>">
                Okunmuş (<?php echo $stats['read']; ?>)
            </a>
            <?php if ($stats['new'] > 0): ?>
            <a href="messages.php?action=mark_all_read" class="btn btn-secondary">
                <i class="fas fa-check-double"></i> Tümünü Okundu İşaretle
            </a>
            <?php endif; ?>
        </div>

        <div class="messages-grid">
            <?php foreach ($messages as $msg): ?>
            <div class="message-card <?php echo $msg['status'] === 'new' ? 'unread' : ''; ?>">
                <div class="message-header">
                    <div>
                        <div class="message-title"><?php echo $msg['subject']; ?></div>
                        <div class="message-meta">
                            <span><i class="fas fa-user"></i> <?php echo $msg['name']; ?></span>
                            <span><i class="fas fa-envelope"></i> <?php echo $msg['email']; ?></span>
                            <span><i class="fas fa-clock"></i> <?php echo formatDate($msg['created_at']); ?></span>
                        </div>
                    </div>
                    <span class="status-badge status-<?php echo $msg['status']; ?>">
                        <?php echo $msg['status'] === 'new' ? 'Yeni' : 'Okunmuş'; ?>
                    </span>
                </div>
                
                <div class="message-content">
                    <?php echo truncateText($msg['message'], 200); ?>
                </div>
                
                <div class="message-actions">
                    <a href="messages.php?action=view&id=<?php echo $msg['id']; ?>" class="btn">
                        <i class="fas fa-eye"></i> Görüntüle
                    </a>
                    <a href="mailto:<?php echo $msg['email']; ?>?subject=Re: <?php echo $msg['subject']; ?>" class="btn btn-secondary">
                        <i class="fas fa-reply"></i> Yanıtla
                    </a>
                    <a href="messages.php?action=delete&id=<?php echo $msg['id']; ?>" 
                       class="btn btn-danger" 
                       onclick="return confirm('Bu mesajı silmek istediğinizden emin misiniz?')">
                        <i class="fas fa-trash"></i> Sil
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
