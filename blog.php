<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$conn = $database->getConnection();

// Site ayarlarını al
$settings = getSiteSettings();

// Blog yazılarını al
$blog_posts = getBlogPosts();

// Kategori filtresi
$category_filter = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';
$filtered_posts = $blog_posts;

if ($category_filter !== 'all') {
    $filtered_posts = array_filter($blog_posts, function($post) use ($category_filter) {
        return strtolower($post['category']) === strtolower($category_filter);
    });
}

// Kategorileri al
$categories = [];
foreach ($blog_posts as $post) {
    if (!in_array($post['category'], $categories)) {
        $categories[] = $post['category'];
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Blog yazıları - <?php echo isset($settings['site_name']) ? $settings['site_name'] : 'Lütfi Seyrek'; ?>">
    <meta name="keywords" content="blog, yazılım, teknoloji, web geliştirme, programlama">
    <meta name="author" content="<?php echo isset($settings['site_name']) ? $settings['site_name'] : 'Lütfi Seyrek'; ?>">
    <title>Blog | <?php echo isset($settings['site_name']) ? $settings['site_name'] : 'Lütfi Seyrek'; ?></title>
    <link rel="icon" type="image/png" href="public/assets/images/lutfi-seyrek-logo.png">
    <link rel="stylesheet" href="src/css/style.css">
    <link rel="stylesheet" href="src/css/animations.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Blog Özel Stilleri */
        .blog-hero {
            background: linear-gradient(135deg, var(--background) 0%, var(--background-light) 100%);
            padding: 8rem 2rem 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .blog-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(0, 229, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(121, 40, 202, 0.1) 0%, transparent 50%);
            animation: gradientMove 20s ease infinite alternate;
        }
        
        .blog-hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .blog-hero h1 {
            font-family: var(--font-mono);
            font-size: 3.5rem;
            color: var(--text-light);
            margin-bottom: 1rem;
            text-shadow: var(--neon-primary);
        }
        
        .blog-hero p {
            font-size: 1.2rem;
            color: var(--text);
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        
        .blog-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 2rem;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-family: var(--font-mono);
            font-size: 2rem;
            color: var(--primary);
            font-weight: 700;
        }
        
        .stat-label {
            color: var(--text);
            opacity: 0.8;
            font-size: 0.9rem;
        }
        
        .blog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .blog-filters {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 3rem 0;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 0.8rem 1.5rem;
            background: transparent;
            border: 1px solid rgba(0, 229, 255, 0.3);
            color: var(--text);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: var(--font-mono);
            font-weight: 500;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary);
            color: var(--background);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--neon-primary);
        }
        
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }
        
        .blog-card {
            background: var(--background-light);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 229, 255, 0.2);
            position: relative;
        }
        
        .blog-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--neon-primary);
            border-color: var(--primary);
        }
        
        .blog-card-image {
            width: 100%;
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        
        .blog-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .blog-card:hover .blog-card-image img {
            transform: scale(1.05);
        }
        
        .blog-card-category {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--primary);
            color: var(--background);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-family: var(--font-mono);
            font-weight: 600;
        }
        
        .blog-card-content {
            padding: 2rem;
        }
        
        .blog-card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: var(--text);
            opacity: 0.8;
        }
        
        .blog-card-date {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .blog-card-title {
            font-family: var(--font-mono);
            font-size: 1.4rem;
            color: var(--text-light);
            margin-bottom: 1rem;
            line-height: 1.4;
            transition: color 0.3s ease;
        }
        
        .blog-card:hover .blog-card-title {
            color: var(--primary);
        }
        
        .blog-card-excerpt {
            color: var(--text);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .blog-card-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .blog-tag {
            background: rgba(0, 229, 255, 0.1);
            color: var(--primary);
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-family: var(--font-mono);
        }
        
        .blog-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .read-more-btn {
            background: var(--primary);
            color: var(--background);
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-family: var(--font-mono);
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .read-more-btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--neon-primary);
        }
        
        .blog-author {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text);
            opacity: 0.8;
            font-size: 0.9rem;
        }
        
        .blog-pagination {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 3rem 0;
        }
        
        .pagination-btn {
            padding: 0.8rem 1.5rem;
            background: transparent;
            border: 1px solid rgba(0, 229, 255, 0.3);
            color: var(--text);
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-family: var(--font-mono);
        }
        
        .pagination-btn:hover {
            background: var(--primary);
            color: var(--background);
            border-color: var(--primary);
        }
        
        .pagination-btn.active {
            background: var(--primary);
            color: var(--background);
            border-color: var(--primary);
        }
        
        .no-posts {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text);
        }
        
        .no-posts i {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .no-posts h3 {
            font-family: var(--font-mono);
            color: var(--text-light);
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .blog-hero h1 {
                font-size: 2.5rem;
            }
            
            .blog-stats {
                flex-direction: column;
                gap: 1rem;
            }
            
            .blog-grid {
                grid-template-columns: 1fr;
            }
            
            .blog-filters {
                flex-direction: column;
                align-items: center;
            }
            
            .filter-btn {
                width: 200px;
                text-align: center;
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

    <!-- Blog Hero Section -->
    <section class="blog-hero">
        <div class="blog-hero-content">
            <h1><i class="fas fa-blog"></i> Blog</h1>
            <p>Teknoloji, yazılım geliştirme ve deneyimlerim hakkında yazılar</p>
            <div class="blog-stats">
                <div class="stat-item">
                    <div class="stat-number"><?php echo count($blog_posts); ?></div>
                    <div class="stat-label">Toplam Yazı</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo count($categories); ?></div>
                    <div class="stat-label">Kategori</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo count(array_filter($blog_posts, function($post) { return $post['status'] === 'published'; })); ?></div>
                    <div class="stat-label">Yayınlanmış</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Content -->
    <div class="blog-container">
        <!-- Blog Filters -->
        <div class="blog-filters">
            <button class="filter-btn <?php echo $category_filter === 'all' ? 'active' : ''; ?>" data-category="all">
                <i class="fas fa-th"></i> Tümü
            </button>
            <?php foreach ($categories as $category): ?>
            <button class="filter-btn <?php echo $category_filter === strtolower($category) ? 'active' : ''; ?>" data-category="<?php echo strtolower($category); ?>">
                <?php echo $category; ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Blog Posts Grid -->
        <?php if (!empty($filtered_posts)): ?>
        <div class="blog-grid">
            <?php foreach ($filtered_posts as $post): ?>
            <article class="blog-card" data-category="<?php echo strtolower($post['category']); ?>">
                <div class="blog-card-image">
                    <img src="<?php echo $post['image'] ? $post['image'] : 'public/assets/images/blog-placeholder.jpg'; ?>" alt="<?php echo $post['title']; ?>">
                    <div class="blog-card-category"><?php echo $post['category']; ?></div>
                </div>
                <div class="blog-card-content">
                    <div class="blog-card-meta">
                        <div class="blog-card-date">
                            <i class="fas fa-calendar"></i>
                            <?php echo formatDate($post['created_at']); ?>
                        </div>
                        <div class="blog-author">
                            <i class="fas fa-user"></i>
                            <?php echo $post['author']; ?>
                        </div>
                    </div>
                    <h3 class="blog-card-title"><?php echo $post['title']; ?></h3>
                    <p class="blog-card-excerpt"><?php echo $post['excerpt']; ?></p>
                    <div class="blog-card-tags">
                        <?php 
                        $tags = explode(',', $post['tags']);
                        foreach ($tags as $tag): 
                        ?>
                        <span class="blog-tag"><?php echo trim($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="blog-card-footer">
                        <a href="blog-post.php?id=<?php echo $post['id']; ?>" class="read-more-btn">
                            Devamını Oku <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="no-posts">
            <i class="fas fa-newspaper"></i>
            <h3>Henüz blog yazısı yok</h3>
            <p>Bu kategoride henüz yayınlanmış yazı bulunmuyor.</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> <?php echo isset($settings['site_name']) ? $settings['site_name'] : 'Lütfi Seyrek'; ?>. Tüm hakları saklıdır.</p>
    </footer>

    <script src="src/js/main.js"></script>
    <script>
        // Blog filtreleme
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const blogCards = document.querySelectorAll('.blog-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    
                    // Aktif butonu güncelle
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // URL'yi güncelle
                    const url = new URL(window.location);
                    if (category === 'all') {
                        url.searchParams.delete('category');
                    } else {
                        url.searchParams.set('category', category);
                    }
                    window.history.pushState({}, '', url);
                    
                    // Kartları filtrele
                    blogCards.forEach(card => {
                        if (category === 'all' || card.getAttribute('data-category') === category) {
                            card.style.display = 'block';
                            card.style.animation = 'fadeInUp 0.5s ease';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
