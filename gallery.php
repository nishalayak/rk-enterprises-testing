<?php
$pageTitle = "Project Gallery";
require_once 'includes/header.php';

$gallery = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
$categories = array_unique(array_column($gallery, 'category'));
?>

<section class="page-banner">
    <div class="container">
        <h1>Our Project Gallery</h1>
        <p>A glimpse of our completed installations, product range, and happy workspaces.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($gallery)): ?>
            <div class="filter-bar">
                <button class="filter-btn active" data-filter="all">All</button>
                <?php foreach ($categories as $category): ?>
                    <button class="filter-btn" data-filter="<?= e($category) ?>"><?= e($category) ?></button>
                <?php endforeach; ?>
            </div>

            <div class="gallery-grid">
                <?php foreach ($gallery as $item): ?>
                    <div class="gallery-item reveal" data-category="<?= e($item['category']) ?>">
                        <img src="uploads/gallery/<?= e($item['image_path']) ?>" alt="<?= e($item['title']) ?>">
                        <div class="gallery-caption">
                            <span><?= e($item['category']) ?></span>
                            <h4><?= e($item['title']) ?></h4>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding: 60px 20px; background:#fff; border-radius:16px; border:1px solid var(--border);">
                <i class="fa-regular fa-images" style="font-size:3rem; color:var(--gold-hover); margin-bottom:14px;"></i>
                <h3>Gallery Updating Soon</h3>
                <p style="color:var(--muted); margin-top:8px;">Images uploaded via the Admin Panel will appear here automatically.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="lightbox" id="lightbox">
    <button class="lightbox-close" id="closeLightbox">&times;</button>
    <img src="" alt="Preview" id="lightboxImg">
</div>

<?php require_once 'includes/footer.php'; ?>