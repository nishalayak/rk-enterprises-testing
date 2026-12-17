<?php
$pageTitle = "Product Catalogues & E-Books";
require_once 'includes/header.php';
require_once 'includes/catalogue_data.php';

$driveCategories = getRkeCatalogueCategories();
$totalDriveCatalogues = getRkeTotalDriveCatalogues();

$dbCatalogues = [];
try {
    $dbCatalogues = $pdo->query("SELECT * FROM catalogues ORDER BY created_at DESC")->fetchAll();
} catch (Throwable $e) {
    $dbCatalogues = [];
}

$requestedCat = isset($_GET['category']) ? trim(strtolower($_GET['category'])) : 'all';
$validCats = array_merge(['all', 'uploaded'], array_keys($driveCategories));
if (!in_array($requestedCat, $validCats, true)) {
    $requestedCat = 'all';
}

$totalAll = $totalDriveCatalogues + count($dbCatalogues);
?>

<section class="page-banner">
    <div class="container">
        <h1>Digital E-Books &amp; Product Catalogues</h1>
        <p>Browse <?= $totalAll ?>+ fabric catalogues across 8 uniform categories. Preview online or download PDFs instantly.</p>
        <div style="margin-top: 22px; display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
            <a href="<?= e(getRkeDriveFolderUrl(RKE_DRIVE_ROOT_FOLDER_ID)) ?>" target="_blank" rel="noopener" class="btn btn-gold btn-sm">
                <i class="fa-brands fa-google-drive"></i> Open E-Books Online (Google Drive)
            </a>
            <a href="contact.php#enquiryForm" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-swatchbook"></i> Request Physical Shade Card
            </a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Search & Filter Controls -->
        <div class="cat-toolbar reveal">
            <div class="cat-search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="catalogueSearch" class="cat-search-input" placeholder="Search catalogues, mills (Mafatlal, S.Kumars, Sangam, Wocky Tocky)..." aria-label="Search catalogues">
            </div>
            <div class="cat-count-status" id="catalogueCountStatus">
                Showing <strong id="visibleCatalogueCount"><?= $totalAll ?></strong> catalogues
            </div>
        </div>

        <div class="cat-tabs cat-tabs-page reveal" id="catalogueFilterTabs" role="tablist" aria-label="Filter Catalogues by Category">
            <button type="button" class="cat-tab <?= $requestedCat === 'all' ? 'active' : '' ?>" data-cat-filter="all">
                <i class="fa-solid fa-border-all"></i> All (<?= $totalAll ?>)
            </button>
            <?php if (!empty($dbCatalogues)): ?>
                <button type="button" class="cat-tab <?= $requestedCat === 'uploaded' ? 'active' : '' ?>" data-cat-filter="uploaded">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Admin Uploads (<?= count($dbCatalogues) ?>)
                </button>
            <?php endif; ?>
            <?php foreach ($driveCategories as $slug => $cat): ?>
                <button type="button" class="cat-tab <?= $requestedCat === $slug ? 'active' : '' ?>"
                    data-cat-filter="<?= e($slug) ?>"
                    data-folder-url="<?= e(getRkeDriveFolderUrl($cat['folder_id'])) ?>"
                    data-folder-name="<?= e($cat['name']) ?>">
                    <i class="<?= e($cat['icon']) ?>"></i> <?= e($cat['name']) ?> (<?= count($cat['items']) ?>)
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Active Category Drive Link Banner -->
        <div class="drive-strip reveal" id="activeDriveStrip">
            <div class="drive-strip-info">
                <i class="fa-brands fa-google-drive"></i>
                <div>
                    <strong id="driveStripTitle">E BOOKS ONLINE — Complete Uniform Catalogue Drive</strong>
                    <span id="driveStripSub">Direct access to official PDF brochures, shade cards &amp; mill lookbooks.</span>
                </div>
            </div>
            <a href="<?= e(getRkeDriveFolderUrl(RKE_DRIVE_ROOT_FOLDER_ID)) ?>" id="driveStripLink" target="_blank" rel="noopener" class="btn btn-navy btn-sm">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Drive Folder
            </a>
        </div>

        <!-- Admin-Uploaded Catalogues (Database) -->
        <?php if (!empty($dbCatalogues)): ?>
            <div class="catalogue-block" id="uploadedCataloguesBlock">
                <h2 class="cat-block-title"><i class="fa-solid fa-cloud-arrow-up"></i> Featured &amp; Uploaded Brochures</h2>
                <div class="catalogue-grid">
                    <?php foreach ($dbCatalogues as $cat): ?>
                        <?php
                        $searchBlob = strtolower($cat['title'] . ' ' . $cat['category'] . ' ' . ($cat['description'] ?? ''));
                        ?>
                        <div class="cat-card reveal js-cat-item" data-category="uploaded" data-search="<?= e($searchBlob) ?>">
                            <div class="cat-cover">
                                <img src="uploads/catalogues/images/<?= e($cat['cover_image']) ?>" alt="<?= e($cat['title']) ?>">
                                <div class="cat-overlay">
                                    <span class="cat-badge"><?= e($cat['category']) ?></span>
                                </div>
                            </div>
                            <div class="cat-body">
                                <div>
                                    <h3><?= e($cat['title']) ?></h3>
                                    <p><?= e($cat['description'] ?: 'Click to preview or download the complete PDF brochure.') ?></p>
                                </div>
                                <div class="cat-footer">
                                    <a href="uploads/catalogues/pdfs/<?= e($cat['pdf_file']) ?>" target="_blank" rel="noopener" class="btn btn-navy btn-sm">
                                        <i class="fa-regular fa-eye"></i> View
                                    </a>
                                    <a href="download_catalogue.php?id=<?= (int)$cat['id'] ?>" class="btn btn-gold btn-sm">
                                        <i class="fa-solid fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Google Drive E-Books Catalogues -->
        <div class="ebook-cards-grid ebook-cards-library" id="driveCatalogueGrid">
            <?php foreach ($driveCategories as $slug => $cat): ?>
                <?php foreach ($cat['items'] as $item): ?>
                    <?php
                    $searchBlob = strtolower($item['title'] . ' ' . $item['file_name'] . ' ' . $item['brand'] . ' ' . $cat['name']);
                    ?>
                    <div class="ebook-card js-cat-item" data-category="<?= e($slug) ?>" data-search="<?= e($searchBlob) ?>">
                        <div class="ebook-card-top">
                            <span class="ebook-cat-pill" style="--cat-accent: <?= e($cat['accent']) ?>;">
                                <i class="<?= e($cat['icon']) ?>"></i> <?= e($cat['name']) ?>
                            </span>
                            <span class="ebook-type-badge"><?= e($item['type']) ?> &middot; <?= e($item['size']) ?></span>
                        </div>
                        <div class="ebook-card-body">
                            <h4><?= e($item['title']) ?></h4>
                            <p class="ebook-brand"><i class="fa-solid fa-tag"></i> <?= e($item['brand']) ?></p>
                            <p class="ebook-filename" title="<?= e($item['file_name']) ?>"><?= e($item['file_name']) ?></p>
                        </div>
                        <div class="ebook-card-actions">
                            <?php if ($item['type'] === 'PDF' || $item['type'] === 'JPG'): ?>
                                <button type="button" class="btn btn-navy btn-sm js-preview-ebook"
                                    data-title="<?= e($item['title']) ?>"
                                    data-preview-url="<?= e(getRkeDrivePreviewUrl($item['id'])) ?>"
                                    data-download-url="<?= e(getRkeDriveDownloadUrl($item['id'])) ?>">
                                    <i class="fa-regular fa-eye"></i> Preview
                                </button>
                            <?php else: ?>
                                <a href="<?= e(getRkeDriveViewUrl($item['id'])) ?>" target="_blank" rel="noopener" class="btn btn-navy btn-sm">
                                    <i class="fa-solid fa-folder-open"></i> Open
                                </a>
                            <?php endif; ?>
                            <a href="<?= e(getRkeDriveDownloadUrl($item['id'])) ?>" target="_blank" rel="noopener" class="btn btn-gold btn-sm">
                                <i class="fa-solid fa-download"></i> Download
                            </a>
                            <a href="<?= e(getRkeDriveViewUrl($item['id'])) ?>" target="_blank" rel="noopener" class="ebook-ext-btn" title="Open in Google Drive">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>

        <!-- Empty Search State -->
        <div class="cat-empty-state is-hidden" id="catalogueEmptyState">
            <i class="fa-regular fa-folder-open"></i>
            <h3>No Matching Catalogues Found</h3>
            <p>Try a different keyword or reset the category filter to view all <?= $totalAll ?> catalogues.</p>
            <button type="button" class="btn btn-navy btn-sm" id="resetCatalogueFilter">Reset Filters</button>
        </div>
    </div>
</section>

<script>
    window.RKE_INITIAL_CATEGORY = <?= json_encode($requestedCat) ?>;
    window.RKE_ROOT_DRIVE_URL = <?= json_encode(getRkeDriveFolderUrl(RKE_DRIVE_ROOT_FOLDER_ID)) ?>;
</script>

<?php require_once 'includes/footer.php'; ?>
