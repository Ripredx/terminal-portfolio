<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$conn = $database->getConnection();

// Site ayarlarını al
$settings = getSiteSettings();

// Blog yazısı ID'sini al
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($post_id <= 0) {
    header('Location: blog.php');
    exit();
}

// Blog yazısını al
$stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ? AND status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    header('Location: blog.php');
    exit();
}

// İlgili yazıları al (aynı kategoriden)
$stmt = $conn->prepare("SELECT * FROM blog_posts WHERE category = ? AND id != ? AND status = 'published' ORDER BY created_at DESC LIMIT 3");
$stmt->execute([$post['category'], $post_id]);
$related_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $post['excerpt']; ?>">
    <meta name="keywords" content="<?php echo $post['tags']; ?>">
    <meta name="author" content="<?php echo $post['author']; ?>">
    <title><?php echo $post['title']; ?> | Blog</title>
    <link rel="icon" type="image/png" href="public/assets/images/lutfi-seyrek-logo.png">
    <link rel="stylesheet" href="src/css/style.css">
    <link rel="stylesheet" href="src/css/animations.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Blog Post Özel Stilleri */
        .blog-post-hero {
            background: linear-gradient(135deg, var(--background) 0%, var(--background-light) 100%);
            padding: 8rem 2rem 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .blog-post-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(0, 229, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(121, 40, 202, 0.1) 0%, transparent 50%);
        }
        
        .blog-post-hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .blog-post-meta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text);
            opacity: 0.8;
        }
        
        .blog-post-category {
            background: var(--primary);
            color: var(--background);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-family: var(--font-mono);
            font-weight: 600;
        }
        
        .blog-post-title {
            font-family: var(--font-mono);
            font-size: 3rem;
            color: var(--text-light);
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .blog-post-excerpt {
            font-size: 1.2rem;
            color: var(--text);
            opacity: 0.9;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .blog-post-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .blog-post-content {
            background: var(--background-light);
            border-radius: 12px;
            padding: 3rem;
            margin: 2rem 0;
            border: 1px solid rgba(0, 229, 255, 0.2);
            position: relative;
        }
        
        .blog-post-image {
            width: 100%;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .blog-post-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .blog-post-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text);
        }
        
        .blog-post-text h2,
        .blog-post-text h3,
        .blog-post-text h4 {
            color: var(--text-light);
            margin: 2rem 0 1rem;
            font-family: var(--font-mono);
        }
        
        .blog-post-text h2 {
            font-size: 2rem;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.5rem;
        }
        
        .blog-post-text h3 {
            font-size: 1.5rem;
        }
        
        .blog-post-text h4 {
            font-size: 1.3rem;
        }
        
        .blog-post-text p {
            margin-bottom: 1.5rem;
        }
        
        .blog-post-text ul,
        .blog-post-text ol {
            margin: 1rem 0;
            padding-left: 2rem;
        }
        
        .blog-post-text li {
            margin-bottom: 0.5rem;
        }
        
        .blog-post-text code {
            background: rgba(0, 229, 255, 0.1);
            color: var(--primary);
            padding: 0.2rem 0.5rem;
            border-radius: 3px;
            font-family: var(--font-mono);
            font-size: 0.9rem;
        }
        
        .blog-post-text pre {
            background: var(--background);
            padding: 1.5rem;
            border-radius: 8px;
            overflow-x: auto;
            margin: 1.5rem 0;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .blog-post-text pre code {
            background: none;
            color: var(--text);
            padding: 0;
        }
        
        .blog-post-text blockquote {
            border-left: 4px solid var(--primary);
            padding-left: 1.5rem;
            margin: 1.5rem 0;
            font-style: italic;
            color: var(--text);
            opacity: 0.9;
        }
        
        .blog-post-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 2rem 0;
            padding: 1.5rem;
            background: rgba(0, 229, 255, 0.05);
            border-radius: 8px;
        }
        
        .blog-tag {
            background: rgba(0, 229, 255, 0.1);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-family: var(--font-mono);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .blog-tag:hover {
            background: var(--primary);
            color: var(--background);
        }
        
        .blog-post-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 3rem 0;
            padding: 2rem;
            background: var(--background-light);
            border-radius: 12px;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .nav-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 1.5rem;
            background: var(--primary);
            color: var(--background);
            text-decoration: none;
            border-radius: 25px;
            font-family: var(--font-mono);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .nav-btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--neon-primary);
        }
        
        .nav-btn.secondary {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }
        
        .nav-btn.secondary:hover {
            background: var(--primary);
            color: var(--background);
        }
        
        .related-posts {
            margin: 4rem 0;
        }
        
        .related-posts h3 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .related-card {
            background: var(--background-light);
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--neon-primary);
        }
        
        .related-card-image {
            width: 100%;
            height: 150px;
            overflow: hidden;
        }
        
        .related-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .related-card-content {
            padding: 1.5rem;
        }
        
        .related-card-title {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        
        .related-card-excerpt {
            color: var(--text);
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .back-to-blog {
            text-align: center;
            margin: 2rem 0;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            text-decoration: none;
            border-radius: 25px;
            font-family: var(--font-mono);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            background: var(--primary);
            color: var(--background);
            transform: translateY(-2px);
            box-shadow: var(--neon-primary);
        }
        
        @media (max-width: 768px) {
            .blog-post-title {
                font-size: 2rem;
            }
            
            .blog-post-meta {
                flex-direction: column;
                gap: 1rem;
            }
            
            .blog-post-content {
                padding: 2rem 1.5rem;
            }
            
            .blog-post-navigation {
                flex-direction: column;
                gap: 1rem;
            }
            
            .related-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <nav class="nav-container">
            <div class="nav-left">
                <a href="index.php" class="logo">
                    <img src="public/assets/images/lutfi-seyrek-logo.png" alt="<?php echo isset($settings['site_name']) ? $settings['site_name'] : 'Lütfi Seyrek'; ?> Logo">
                </a>
            </div>
            <div class="nav-right">
                <div class="nav-links">
                    <a href="index.php" class="nav-link">Ana Sayfa</a>
                    <a href="blog.php" class="nav-link active">Blog</a>
                </div>
                <div class="nav-actions">
                    <a href="index.php#contact" class="nav-cta btn primary">İletişime Geç</a>
                </div>
            </div>
            <button class="mobile-menu-toggle" aria-label="Mobil menüyü aç/kapat">
                <i class="fas fa-bars"></i>
            </button>
        </nav>
        <div class="mobile-menu">
            <a href="index.php" class="mobile-link">Ana Sayfa</a>
            <a href="blog.php" class="mobile-link active">Blog</a>
        </div>
    </header>

    <!-- Blog Post Hero -->
    <section class="blog-post-hero">
        <div class="blog-post-hero-content">
            <div class="blog-post-meta">
                <div class="meta-item">
                    <i class="fas fa-calendar"></i>
                    <?php echo formatDate($post['created_at']); ?>
                </div>
                <div class="meta-item">
                    <i class="fas fa-user"></i>
                    <?php echo $post['author']; ?>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <?php echo ceil(str_word_count($post['content']) / 200); ?> dk okuma
                </div>
            </div>
            <div class="blog-post-category"><?php echo $post['category']; ?></div>
            <h1 class="blog-post-title"><?php echo $post['title']; ?></h1>
            <p class="blog-post-excerpt"><?php echo $post['excerpt']; ?></p>
        </div>
    </section>

    <!-- Blog Post Content -->
    <div class="blog-post-container">
        <div class="blog-post-content">
            <?php if ($post['image']): ?>
            <div class="blog-post-image">
                <img src="<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>">
            </div>
            <?php endif; ?>
            
            <div class="blog-post-text">
                <?php echo nl2br($post['content']); ?>
            </div>
            
            <div class="blog-post-tags">
                <span style="color: var(--text); opacity: 0.8; margin-right: 1rem;">Etiketler:</span>
                <?php 
                $tags = explode(',', $post['tags']);
                foreach ($tags as $tag): 
                ?>
                <a href="blog.php?category=<?php echo urlencode(trim($tag)); ?>" class="blog-tag"><?php echo trim($tag); ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Navigation -->
        <div class="blog-post-navigation">
            <a href="blog.php" class="nav-btn secondary">
                <i class="fas fa-arrow-left"></i> Blog'a Dön
            </a>
            <a href="index.php#contact" class="nav-btn">
                İletişime Geç <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <!-- Related Posts -->
        <?php if (!empty($related_posts)): ?>
        <div class="related-posts">
            <h3><i class="fas fa-newspaper"></i> İlgili Yazılar</h3>
            <div class="related-grid">
                <?php foreach ($related_posts as $related): ?>
                <article class="related-card">
                    <div class="related-card-image">
                        <img src="<?php echo $related['image'] ? $related['image'] : 'public/assets/images/blog-placeholder.jpg'; ?>" alt="<?php echo $related['title']; ?>">
                    </div>
                    <div class="related-card-content">
                        <h4 class="related-card-title"><?php echo $related['title']; ?></h4>
                        <p class="related-card-excerpt"><?php echo truncateText($related['excerpt'], 100); ?></p>
                        <a href="blog-post.php?id=<?php echo $related['id']; ?>" class="read-more-btn" style="margin-top: 1rem; display: inline-block;">
                            Devamını Oku <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> <?php echo isset($settings['site_name']) ? $settings['site_name'] : 'Lütfi Seyrek'; ?>. Tüm hakları saklıdır.</p>
    </footer>

    <script src="src/js/main.js"></script>
</body>
</html>
