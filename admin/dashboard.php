<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$conn = $database->getConnection();
requireLogin();

// İstatistikleri al
$stats = [];

// Toplam proje sayısı
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM projects");
$stmt->execute();
$stats['projects'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Toplam blog yazısı sayısı
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM blog_posts");
$stmt->execute();
$stats['blog_posts'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Yeni mesaj sayısı
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'");
$stmt->execute();
$stats['new_messages'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Son projeler
$stmt = $conn->prepare("SELECT * FROM projects ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recent_projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Son blog yazıları
$stmt = $conn->prepare("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recent_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Son mesajlar
$stmt = $conn->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recent_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin Panel</title>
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: var(--background-light);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
            text-align: center;
        }
        
        .stat-card i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1rem;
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
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        .dashboard-section {
            background: var(--background-light);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .dashboard-section h3 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .item-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .item-list li {
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(0, 229, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .item-list li:last-child {
            border-bottom: none;
        }
        
        .item-title {
            color: var(--text-light);
            font-weight: 500;
        }
        
        .item-date {
            color: var(--text);
            opacity: 0.7;
            font-size: 0.9rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: var(--primary);
            color: var(--background);
            text-decoration: none;
            border-radius: 4px;
            font-family: var(--font-mono);
            font-weight: 600;
            transition: all 0.3s ease;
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
        
        .logout-btn {
            background: var(--accent);
            color: var(--background);
        }
        
        .logout-btn:hover {
            background: rgba(255, 0, 128, 0.8);
        }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .admin-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
        <nav class="admin-nav">
            <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="projects.php"><i class="fas fa-project-diagram"></i> Projeler</a>
            <a href="blog.php"><i class="fas fa-blog"></i> Blog</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Ayarlar</a>
            <a href="messages.php"><i class="fas fa-envelope"></i> Mesajlar</a>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Çıkış</a>
        </nav>
    </header>

    <div class="admin-container">
        <!-- İstatistikler -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-project-diagram"></i>
                <h3><?php echo $stats['projects']; ?></h3>
                <p>Toplam Proje</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-blog"></i>
                <h3><?php echo $stats['blog_posts']; ?></h3>
                <p>Blog Yazısı</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-envelope"></i>
                <h3><?php echo $stats['new_messages']; ?></h3>
                <p>Yeni Mesaj</p>
            </div>
        </div>

        <!-- Dashboard İçeriği -->
        <div class="dashboard-grid">
            <!-- Son Projeler -->
            <div class="dashboard-section">
                <h3><i class="fas fa-project-diagram"></i> Son Projeler</h3>
                <ul class="item-list">
                    <?php foreach ($recent_projects as $project): ?>
                    <li>
                        <div>
                            <div class="item-title"><?php echo $project['title']; ?></div>
                            <div class="item-date"><?php echo formatDate($project['created_at']); ?></div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div style="margin-top: 1rem;">
                    <a href="projects.php" class="btn">Tüm Projeler</a>
                </div>
            </div>

            <!-- Son Blog Yazıları -->
            <div class="dashboard-section">
                <h3><i class="fas fa-blog"></i> Son Blog Yazıları</h3>
                <ul class="item-list">
                    <?php foreach ($recent_posts as $post): ?>
                    <li>
                        <div>
                            <div class="item-title"><?php echo $post['title']; ?></div>
                            <div class="item-date"><?php echo formatDate($post['created_at']); ?></div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div style="margin-top: 1rem;">
                    <a href="blog.php" class="btn">Tüm Yazılar</a>
                </div>
            </div>

            <!-- Son Mesajlar -->
            <div class="dashboard-section">
                <h3><i class="fas fa-envelope"></i> Son Mesajlar</h3>
                <ul class="item-list">
                    <?php foreach ($recent_messages as $message): ?>
                    <li>
                        <div>
                            <div class="item-title"><?php echo $message['name']; ?> - <?php echo $message['subject']; ?></div>
                            <div class="item-date"><?php echo formatDate($message['created_at']); ?></div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div style="margin-top: 1rem;">
                    <a href="messages.php" class="btn">Tüm Mesajlar</a>
                </div>
            </div>

            <!-- Hızlı İşlemler -->
            <div class="dashboard-section">
                <h3><i class="fas fa-bolt"></i> Hızlı İşlemler</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <a href="projects.php?action=add" class="btn">
                        <i class="fas fa-plus"></i> Yeni Proje Ekle
                    </a>
                    <a href="blog.php?action=add" class="btn">
                        <i class="fas fa-plus"></i> Yeni Blog Yazısı
                    </a>
                    <a href="settings.php" class="btn btn-secondary">
                        <i class="fas fa-cog"></i> Site Ayarları
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
