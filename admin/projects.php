<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$conn = $database->getConnection();
requireLogin();

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$project_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Proje ekleme/düzenleme
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $technologies = sanitize($_POST['technologies']);
    $live_demo = sanitize($_POST['live_demo']);
    $source_code = sanitize($_POST['source_code']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    if (empty($title) || empty($description)) {
        $_SESSION['error'] = 'Başlık ve açıklama gereklidir.';
    } else {
        try {
            // Resim yükleme
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $uploaded_image = uploadFile($_FILES['image'], '../uploads/projects/');
                if ($uploaded_image) {
                    $image = 'uploads/projects/' . $uploaded_image;
                }
            }
            
            if ($action === 'add') {
                $stmt = $conn->prepare("INSERT INTO projects (title, description, image, technologies, live_demo, source_code, featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $description, $image, $technologies, $live_demo, $source_code, $featured]);
                $_SESSION['success'] = 'Proje başarıyla eklendi.';
            } elseif ($action === 'edit' && $project_id > 0) {
                // Eski resmi sil
                $old_stmt = $conn->prepare("SELECT image FROM projects WHERE id = ?");
                $old_stmt->execute([$project_id]);
                $old_project = $old_stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($image && $old_project['image']) {
                    deleteFile($old_project['image'], '../');
                }
                
                if ($image) {
                    $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, image=?, technologies=?, live_demo=?, source_code=?, featured=? WHERE id=?");
                    $stmt->execute([$title, $description, $image, $technologies, $live_demo, $source_code, $featured, $project_id]);
                } else {
                    $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, technologies=?, live_demo=?, source_code=?, featured=? WHERE id=?");
                    $stmt->execute([$title, $description, $technologies, $live_demo, $source_code, $featured, $project_id]);
                }
                $_SESSION['success'] = 'Proje başarıyla güncellendi.';
            }
            
            redirect('projects.php');
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Bir hata oluştu: ' . $e->getMessage();
        }
    }
}

// Proje silme
if ($action === 'delete' && $project_id > 0) {
    try {
        // Resmi sil
        $stmt = $conn->prepare("SELECT image FROM projects WHERE id = ?");
        $stmt->execute([$project_id]);
        $project = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($project['image']) {
            deleteFile($project['image'], '../');
        }
        
        $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$project_id]);
        $_SESSION['success'] = 'Proje başarıyla silindi.';
        redirect('projects.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Proje silinirken hata oluştu: ' . $e->getMessage();
    }
}

// Proje düzenleme için veri al
$project = null;
if ($action === 'edit' && $project_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$project) {
        redirect('projects.php');
    }
}

// Projeleri listele
$stmt = $conn->prepare("SELECT * FROM projects ORDER BY created_at DESC");
$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proje Yönetimi | Admin Panel</title>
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
            min-height: 120px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: auto;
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
        
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .project-card {
            background: var(--background-light);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .project-card h3 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 1rem;
        }
        
        .project-card p {
            color: var(--text);
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .project-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .project-actions .btn {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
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
        
        .featured-badge {
            background: var(--primary);
            color: var(--background);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-family: var(--font-mono);
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1><i class="fas fa-project-diagram"></i> Proje Yönetimi</h1>
        <nav class="admin-nav">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="projects.php" class="active"><i class="fas fa-project-diagram"></i> Projeler</a>
            <a href="blog.php"><i class="fas fa-blog"></i> Blog</a>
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
        <!-- Proje Ekleme/Düzenleme Formu -->
        <div class="form-container">
            <h2><?php echo $action === 'add' ? 'Yeni Proje Ekle' : 'Proje Düzenle'; ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Proje Başlığı *</label>
                    <input type="text" id="title" name="title" value="<?php echo $project ? $project['title'] : ''; ?>" autocomplete="off" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Açıklama *</label>
                    <textarea id="description" name="description" required><?php echo $project ? $project['description'] : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image">Proje Resmi</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <?php if ($project && $project['image']): ?>
                    <p style="margin-top: 0.5rem; color: var(--text); opacity: 0.8;">
                        Mevcut resim: <a href="../<?php echo $project['image']; ?>" target="_blank"><?php echo basename($project['image']); ?></a>
                    </p>
                    <?php endif; ?>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="technologies">Teknolojiler (virgülle ayırın)</label>
                        <input type="text" id="technologies" name="technologies" value="<?php echo $project ? $project['technologies'] : ''; ?>" placeholder="React, Node.js, MongoDB">
                    </div>
                    
                    <div class="form-group">
                        <label for="live_demo">Canlı Demo URL</label>
                        <input type="url" id="live_demo" name="live_demo" value="<?php echo $project ? $project['live_demo'] : ''; ?>" placeholder="https://example.com">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="source_code">Kaynak Kod URL</label>
                    <input type="url" id="source_code" name="source_code" value="<?php echo $project ? $project['source_code'] : ''; ?>" placeholder="https://github.com/username/project">
                </div>
                
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="featured" name="featured" <?php echo ($project && $project['featured']) ? 'checked' : ''; ?>>
                        <label for="featured">Öne Çıkan Proje</label>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Proje Ekle' : 'Güncelle'; ?>
                    </button>
                    <a href="projects.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> İptal
                    </a>
                </div>
            </form>
        </div>
        <?php else: ?>
        <!-- Proje Listesi -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Projeler (<?php echo count($projects); ?>)</h2>
            <a href="projects.php?action=add" class="btn">
                <i class="fas fa-plus"></i> Yeni Proje Ekle
            </a>
        </div>
        
        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
            <div class="project-card">
                <?php if ($project['featured']): ?>
                <div style="margin-bottom: 1rem;">
                    <span class="featured-badge">Öne Çıkan</span>
                </div>
                <?php endif; ?>
                
                <h3><?php echo $project['title']; ?></h3>
                <p><?php echo truncateText($project['description'], 150); ?></p>
                
                <?php if ($project['technologies']): ?>
                <div style="margin-bottom: 1rem;">
                    <strong>Teknolojiler:</strong> <?php echo $project['technologies']; ?>
                </div>
                <?php endif; ?>
                
                <div class="project-actions">
                    <a href="projects.php?action=edit&id=<?php echo $project['id']; ?>" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Düzenle
                    </a>
                    <a href="projects.php?action=delete&id=<?php echo $project['id']; ?>" 
                       class="btn btn-danger" 
                       onclick="return confirm('Bu projeyi silmek istediğinizden emin misiniz?')">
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
