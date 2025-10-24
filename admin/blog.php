<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$conn = $database->getConnection();
requireLogin();

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Blog yazısı ekleme/düzenleme
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $excerpt = sanitize($_POST['excerpt']);
    $content = $_POST['content']; // HTML içerik olduğu için sanitize etmiyoruz
    $category = sanitize($_POST['category']);
    $tags = sanitize($_POST['tags']);
    $author = sanitize($_POST['author']);
    $status = sanitize($_POST['status']);
    
    if (empty($title) || empty($content)) {
        $_SESSION['error'] = 'Başlık ve içerik gereklidir.';
    } else {
        try {
            // URL slug oluştur
            $url_slug = generateSlug($title);
            
            // Resim yükleme
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $uploaded_image = uploadFile($_FILES['image'], '../uploads/blog/');
                if ($uploaded_image) {
                    $image = 'uploads/blog/' . $uploaded_image;
                }
            }
            
            if ($action === 'add') {
                $stmt = $conn->prepare("INSERT INTO blog_posts (title, excerpt, content, image, category, tags, author, url_slug, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $excerpt, $content, $image, $category, $tags, $author, $url_slug, $status]);
                $_SESSION['success'] = 'Blog yazısı başarıyla eklendi.';
            } elseif ($action === 'edit' && $post_id > 0) {
                // Eski resmi sil
                $old_stmt = $conn->prepare("SELECT image FROM blog_posts WHERE id = ?");
                $old_stmt->execute([$post_id]);
                $old_post = $old_stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($image && $old_post['image']) {
                    deleteFile($old_post['image'], '../');
                }
                
                if ($image) {
                    $stmt = $conn->prepare("UPDATE blog_posts SET title=?, excerpt=?, content=?, image=?, category=?, tags=?, author=?, url_slug=?, status=? WHERE id=?");
                    $stmt->execute([$title, $excerpt, $content, $image, $category, $tags, $author, $url_slug, $status, $post_id]);
                } else {
                    $stmt = $conn->prepare("UPDATE blog_posts SET title=?, excerpt=?, content=?, category=?, tags=?, author=?, url_slug=?, status=? WHERE id=?");
                    $stmt->execute([$title, $excerpt, $content, $category, $tags, $author, $url_slug, $status, $post_id]);
                }
                $_SESSION['success'] = 'Blog yazısı başarıyla güncellendi.';
            }
            
            redirect('blog.php');
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Bir hata oluştu: ' . $e->getMessage();
        }
    }
}

// Blog yazısı silme
if ($action === 'delete' && $post_id > 0) {
    try {
        // Resmi sil
        $stmt = $conn->prepare("SELECT image FROM blog_posts WHERE id = ?");
        $stmt->execute([$post_id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($post['image']) {
            deleteFile($post['image'], '../');
        }
        
        $stmt = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
        $stmt->execute([$post_id]);
        $_SESSION['success'] = 'Blog yazısı başarıyla silindi.';
        redirect('blog.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Blog yazısı silinirken hata oluştu: ' . $e->getMessage();
    }
}

// Blog yazısı düzenleme için veri al
$post = null;
if ($action === 'edit' && $post_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$post) {
        redirect('blog.php');
    }
}

// Blog yazılarını listele
$stmt = $conn->prepare("SELECT * FROM blog_posts ORDER BY created_at DESC");
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Yönetimi | Admin Panel</title>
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
        
        .form-container {
            background: var(--background-light);
            padding: 2rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
            margin-bottom: 2rem;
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
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 229, 255, 0.2);
            border-radius: 4px;
            color: var(--text);
            font-family: var(--font-mono);
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: var(--neon-primary);
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-group #content {
            min-height: 300px;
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
        
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .post-card {
            background: var(--background-light);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .post-card h3 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 1rem;
        }
        
        .post-card p {
            color: var(--text);
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .post-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: var(--text);
            opacity: 0.8;
        }
        
        .post-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .post-actions .btn {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-family: var(--font-mono);
        }
        
        .status-published {
            background: rgba(0, 255, 157, 0.1);
            color: var(--primary);
        }
        
        .status-draft {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text);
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
        <h1><i class="fas fa-blog"></i> Blog Yönetimi</h1>
        <nav class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="projects.php"><i class="fas fa-project-diagram"></i> Projeler</a>
            <a href="blog.php" class="active"><i class="fas fa-blog"></i> Blog</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Ayarlar</a>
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

        <?php if ($action === 'add' || $action === 'edit'): ?>
        <!-- Blog Yazısı Ekleme/Düzenleme Formu -->
        <div class="form-container">
            <h2><?php echo $action === 'add' ? 'Yeni Blog Yazısı' : 'Blog Yazısı Düzenle'; ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Başlık *</label>
                    <input type="text" id="title" name="title" value="<?php echo $post ? $post['title'] : ''; ?>" autocomplete="off" required>
                </div>
                
                <div class="form-group">
                    <label for="excerpt">Özet</label>
                    <textarea id="excerpt" name="excerpt" placeholder="Yazının kısa özeti..."><?php echo $post ? $post['excerpt'] : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="content">İçerik *</label>
                    <textarea id="content" name="content" required><?php echo $post ? $post['content'] : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image">Kapak Resmi</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <?php if ($post && $post['image']): ?>
                    <p style="margin-top: 0.5rem; color: var(--text); opacity: 0.8;">
                        Mevcut resim: <a href="../<?php echo $post['image']; ?>" target="_blank"><?php echo basename($post['image']); ?></a>
                    </p>
                    <?php endif; ?>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <input type="text" id="category" name="category" value="<?php echo $post ? $post['category'] : ''; ?>" placeholder="Teknoloji">
                    </div>
                    
                    <div class="form-group">
                        <label for="author">Yazar</label>
                        <input type="text" id="author" name="author" value="<?php echo $post ? $post['author'] : ''; ?>" placeholder="Lütfi Seyrek">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="tags">Etiketler (virgülle ayırın)</label>
                        <input type="text" id="tags" name="tags" value="<?php echo $post ? $post['tags'] : ''; ?>" placeholder="Web Development, JavaScript, React">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Durum</label>
                        <select id="status" name="status">
                            <option value="draft" <?php echo ($post && $post['status'] === 'draft') ? 'selected' : ''; ?>>Taslak</option>
                            <option value="published" <?php echo ($post && $post['status'] === 'published') ? 'selected' : ''; ?>>Yayınlandı</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Yazı Ekle' : 'Güncelle'; ?>
                    </button>
                    <a href="blog.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> İptal
                    </a>
                </div>
            </form>
        </div>
        <?php else: ?>
        <!-- Blog Yazıları Listesi -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Blog Yazıları (<?php echo count($posts); ?>)</h2>
            <a href="blog.php?action=add" class="btn">
                <i class="fas fa-plus"></i> Yeni Yazı Ekle
            </a>
        </div>
        
        <div class="posts-grid">
            <?php foreach ($posts as $post): ?>
            <div class="post-card">
                <div class="post-meta">
                    <span class="status-badge status-<?php echo $post['status']; ?>">
                        <?php echo $post['status'] === 'published' ? 'Yayınlandı' : 'Taslak'; ?>
                    </span>
                    <span><?php echo formatDate($post['created_at']); ?></span>
                </div>
                
                <h3><?php echo $post['title']; ?></h3>
                <p><?php echo truncateText($post['excerpt'] ? $post['excerpt'] : $post['content'], 150); ?></p>
                
                <?php if ($post['category']): ?>
                <div style="margin-bottom: 1rem;">
                    <strong>Kategori:</strong> <?php echo $post['category']; ?>
                </div>
                <?php endif; ?>
                
                <div class="post-actions">
                    <a href="blog.php?action=edit&id=<?php echo $post['id']; ?>" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Düzenle
                    </a>
                    <a href="blog.php?action=delete&id=<?php echo $post['id']; ?>" 
                       class="btn btn-danger" 
                       onclick="return confirm('Bu blog yazısını silmek istediğinizden emin misiniz?')">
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
