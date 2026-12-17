<?php
$pageTitle = "Home";
require_once 'includes/header.php';
require_once 'includes/catalogue_data.php';

$enquirySuccess = isset($_GET['enquiry']) && $_GET['enquiry'] === 'success';
$driveCategories = getRkeCatalogueCategories();
$totalDriveCatalogues = getRkeTotalDriveCatalogues();

$dbCatalogues = [];
try {
    $dbCatalogues = $pdo->query("SELECT * FROM catalogues ORDER BY created_at DESC LIMIT 6")->fetchAll();
} catch (Throwable $e) {
    $dbCatalogues = [];
}

// Pick one flagship e-book from each major category for the default "Featured" tab
$featuredHighlights = [];
foreach ($driveCategories as $slug => $cat) {
    if (!empty($cat['items'])) {
        $item = $cat['items'][0];
        $item['category_slug'] = $slug;
        $item['category_name'] = $cat['name'];
        $item['category_icon'] = $cat['icon'];
        $featuredHighlights[] = $item;
    }
}
?>

<!-- 1. Hero Carousel Section -->
<section class="hero-slider">
    <div class="hero-slide active">
        <div class="hero-bg" style="background-image: url('assets/images/carousel-1.webp');"></div>
        <div class="hero-overlay"></div>
    </div>

    <div class="hero-slide">
        <div class="hero-bg" style="background-image: url('assets/images/carousel-2.webp');"></div>
        <div class="hero-overlay"></div>
    </div>

    <div class="hero-slide">
        <div class="hero-bg" style="background-image: url('assets/images/carousel-3.webp');"></div>
        <div class="hero-overlay"></div>
    </div>

    <button type="button" class="slider-arrow slider-prev" id="prevSlide" aria-label="Previous Slide">
        <i class="fa-solid fa-chevron-left"></i>
    </button>
    <button type="button" class="slider-arrow slider-next" id="nextSlide" aria-label="Next Slide">
        <i class="fa-solid fa-chevron-right"></i>
    </button>

    <div class="slider-nav">
        <button type="button" class="slider-dot active" aria-label="Slide 1"></button>
        <button type="button" class="slider-dot" aria-label="Slide 2"></button>
        <button type="button" class="slider-dot" aria-label="Slide 3"></button>
    </div>
</section>

<!-- 2. Counter Section -->
<section class="counter-section">
    <div class="container">
        <div class="counter-grid reveal">
            <div class="counter-box">
                <div class="counter-num" data-target="45" data-suffix="+">0</div>
                <div class="counter-label">Years Since Estd. 1980</div>
            </div>
            <div class="counter-box">
                <div class="counter-num" data-target="<?= count($driveCategories) ?>" data-suffix="">0</div>
                <div class="counter-label">Uniform Fabric Categories</div>
            </div>
            <div class="counter-box">
                <div class="counter-num" data-target="<?= $totalDriveCatalogues ?>" data-suffix="+">0</div>
                <div class="counter-label">Digital E-Book Catalogues</div>
            </div>
            <div class="counter-box">
                <div class="counter-num" data-target="100" data-suffix="%">0</div>
                <div class="counter-label">Quality Assurance</div>
            </div>
        </div>
    </div>
</section>

<!-- 3. About Section -->
<section class="section">
    <div class="container about-grid">
        <div class="about-img-wrap reveal">
            <img src="assets/images/about.webp" alt="About <?= e($company['name']) ?> Fabric Mill &amp; Quality Check">
            <div class="about-exp-card">
                <strong>Estd. 1980</strong>
                <span>Quality Fabrics</span>
            </div>
        </div>
        <div class="reveal">
            <span class="section-tag">About <?= e($company['name']) ?></span>
            <h2>Threads of Tradition, Fabrics of Trust</h2>
            <p style="margin-top: 14px; color: var(--muted);">
                Established in 1980, <?= e($company['name']) ?> is a trusted name in uniform textiles, pure cottons, and premium blended weaves. From schools and colleges to hospitals, corporate houses, security agencies, and industrial workforces, we deliver durable fabrics backed by decades of textile expertise.
            </p>
            <ul class="check-list">
                <li><i class="fa-solid fa-circle-check"></i> Authorized collections from Mafatlal, S.Kumars, Sangam, Valji &amp; more</li>
                <li><i class="fa-solid fa-circle-check"></i> Colorfast, breathable &amp; long-lasting uniform weaves</li>
                <li><i class="fa-solid fa-circle-check"></i> Wholesale, institutional &amp; bulk order fulfillment</li>
                <li><i class="fa-solid fa-circle-check"></i> Instant digital e-books &amp; physical shade cards on request</li>
            </ul>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a href="about.php" class="btn btn-navy">Read Our Story <i class="fa-solid fa-arrow-right"></i></a>
                <a href="#catalogue-section" class="btn btn-gold">Browse E-Books <i class="fa-solid fa-book-open"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- 4. Sectors We Serve Section -->
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Industry Coverage</span>
            <h2>Uniform Fabrics For Every Sector</h2>
            <p>Supplying specialized shirting, suiting, uniform sarees, and protective fabrics tailored to every institution.</p>
        </div>
        <div class="areas-grid">
            <div class="area-card reveal">
                <i class="fa-solid fa-graduation-cap"></i>
                <h4>Schools &amp; Colleges</h4>
                <p>Checks, stripes, coordinates, plain shirting, and suiting designed for everyday student comfort.</p>
            </div>
            <div class="area-card reveal">
                <i class="fa-solid fa-briefcase"></i>
                <h4>Corporate &amp; Hospitality</h4>
                <p>Crisp executive shirting, formal suiting, and elegant uniform sarees for front-office teams.</p>
            </div>
            <div class="area-card reveal">
                <i class="fa-solid fa-hospital-user"></i>
                <h4>Hospitals &amp; Clinics</h4>
                <p>Hygienic, easy-care fabrics for doctors' coats, nursing uniforms, scrubs, and staff wear.</p>
            </div>
            <div class="area-card reveal">
                <i class="fa-solid fa-helmet-safety"></i>
                <h4>Workwear &amp; Security</h4>
                <p>High-tenacity fabrics engineered for factory floors, industrial shifts, and security personnel.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Digital E-Books & Catalogue Section -->
<section class="section" id="catalogue-section">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">E-Books Online Library</span>
            <h2>Explore Our Product Catalogues</h2>
            <p>Browse our 8 uniform &amp; textile categories with <?= $totalDriveCatalogues ?>+ digital e-books. Preview any catalogue online or download the PDF directly.</p>
        </div>

        <!-- 8 Category Directory Cards (Synced with E BOOKS ONLINE) -->
        <div class="cat-directory-grid">
            <?php foreach ($driveCategories as $slug => $cat): ?>
                <div class="cat-dir-card reveal">
                    <div class="cat-dir-top">
                        <div class="cat-dir-icon" style="--cat-accent: <?= e($cat['accent']) ?>;">
                            <i class="<?= e($cat['icon']) ?>"></i>
                        </div>
                        <span class="cat-dir-count"><?= count($cat['items']) ?> <?= count($cat['items']) === 1 ? 'Catalogue' : 'Catalogues' ?></span>
                    </div>
                    <h3><?= e($cat['name']) ?></h3>
                    <p><?= e($cat['description']) ?></p>
                    <ul class="cat-dir-preview">
                        <?php foreach (array_slice($cat['items'], 0, 3) as $previewItem): ?>
                            <li><i class="fa-solid fa-file-pdf"></i> <?= e($previewItem['title']) ?></li>
                        <?php endforeach; ?>
                        <?php if (count($cat['items']) > 3): ?>
                            <li class="more-link">+ <?= count($cat['items']) - 3 ?> more e-books in folder</li>
                        <?php endif; ?>
                    </ul>
                    <div class="cat-dir-actions">
                        <a href="catalogue.php?category=<?= e($slug) ?>" class="btn btn-navy btn-sm">
                            Browse All <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="<?= e(getRkeDriveFolderUrl($cat['folder_id'])) ?>" target="_blank" rel="noopener" class="cat-drive-link" title="Open <?= e($cat['name']) ?> Drive Folder">
                            <i class="fa-brands fa-google-drive"></i> Drive
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Interactive E-Books Quick Explorer -->
        <div class="ebook-showcase reveal">
            <div class="ebook-showcase-head">
                <div>
                    <span class="section-tag" style="margin-bottom:4px;">Instant Preview &amp; Download</span>
                    <h3>Quick Catalogue Explorer</h3>
                </div>
                <div class="ebook-head-actions">
                    <a href="catalogue.php" class="btn btn-gold btn-sm">
                        <i class="fa-solid fa-layer-group"></i> Full Library (<?= $totalDriveCatalogues + count($dbCatalogues) ?>)
                    </a>
                    <a href="<?= e(getRkeDriveFolderUrl(RKE_DRIVE_ROOT_FOLDER_ID)) ?>" target="_blank" rel="noopener" class="btn btn-navy btn-sm">
                        <i class="fa-brands fa-google-drive"></i> Open Drive Folder
                    </a>
                </div>
            </div>

            <div class="cat-tabs" id="homeCatalogueTabs" role="tablist" aria-label="Catalogue Categories">
                <button type="button" class="cat-tab active" data-home-cat="featured">
                    <i class="fa-solid fa-star"></i> Featured Picks
                </button>
                <?php if (!empty($dbCatalogues)): ?>
                    <button type="button" class="cat-tab" data-home-cat="uploaded">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Latest Uploads (<?= count($dbCatalogues) ?>)
                    </button>
                <?php endif; ?>
                <?php foreach ($driveCategories as $slug => $cat): ?>
                    <button type="button" class="cat-tab" data-home-cat="<?= e($slug) ?>">
                        <i class="<?= e($cat['icon']) ?>"></i> <?= e($cat['name']) ?> (<?= count($cat['items']) ?>)
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="ebook-cards-grid" id="homeCatalogueGrid">
                <!-- Featured Picks (shown by default) -->
                <?php foreach ($featuredHighlights as $item): ?>
                    <div class="ebook-card" data-home-panel="featured">
                        <div class="ebook-card-top">
                            <span class="ebook-cat-pill"><i class="<?= e($item['category_icon']) ?>"></i> <?= e($item['category_name']) ?></span>
                            <span class="ebook-type-badge"><?= e($item['type']) ?> &middot; <?= e($item['size']) ?></span>
                        </div>
                        <div class="ebook-card-body">
                            <h4><?= e($item['title']) ?></h4>
                            <p class="ebook-brand"><i class="fa-solid fa-tag"></i> <?= e($item['brand']) ?></p>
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
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Admin-Uploaded Database Catalogues -->
                <?php foreach ($dbCatalogues as $cat): ?>
                    <div class="ebook-card is-hidden" data-home-panel="uploaded">
                        <div class="ebook-card-top">
                            <span class="ebook-cat-pill"><i class="fa-solid fa-file-pdf"></i> <?= e($cat['category']) ?></span>
                            <span class="ebook-type-badge">PDF &middot; Uploaded</span>
                        </div>
                        <div class="ebook-card-body">
                            <h4><?= e($cat['title']) ?></h4>
                            <p class="ebook-brand"><?= e($cat['description'] ?: 'Official RK Enterprises uploaded PDF brochure.') ?></p>
                        </div>
                        <div class="ebook-card-actions">
                            <a href="uploads/catalogues/pdfs/<?= e($cat['pdf_file']) ?>" target="_blank" rel="noopener" class="btn btn-navy btn-sm">
                                <i class="fa-regular fa-eye"></i> View PDF
                            </a>
                            <a href="download_catalogue.php?id=<?= (int)$cat['id'] ?>" class="btn btn-gold btn-sm">
                                <i class="fa-solid fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Category-Specific Drive E-Books -->
                <?php foreach ($driveCategories as $slug => $cat): ?>
                    <?php foreach ($cat['items'] as $item): ?>
                        <div class="ebook-card is-hidden" data-home-panel="<?= e($slug) ?>">
                            <div class="ebook-card-top">
                                <span class="ebook-cat-pill"><i class="<?= e($cat['icon']) ?>"></i> <?= e($cat['name']) ?></span>
                                <span class="ebook-type-badge"><?= e($item['type']) ?> &middot; <?= e($item['size']) ?></span>
                            </div>
                            <div class="ebook-card-body">
                                <h4><?= e($item['title']) ?></h4>
                                <p class="ebook-brand"><i class="fa-solid fa-tag"></i> <?= e($item['brand']) ?></p>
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
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 6. Leading Mill Brands Section -->
<section class="section section-dark">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Authorized Mill Ranges</span>
            <h2>Featured Brands &amp; Collections</h2>
            <p>Curated uniform fabric e-books and shade cards from India's trusted textile mills.</p>
        </div>
        <div class="clients-grid reveal">
            <div class="client-box">MAFATLAL</div>
            <div class="client-box">S. KUMARS</div>
            <div class="client-box">SANGAM</div>
            <div class="client-box">WOCKY TOCKY</div>
            <div class="client-box">VALJI FABRICS</div>
            <div class="client-box">SPARSH</div>
        </div>
    </div>
</section>

<!-- 7. Why Choose Us + Call-To-Action Enquiry Form -->
<section class="section section-soft" id="why-cta">
    <div class="container why-grid">
        <div class="reveal">
            <span class="section-tag">Why Choose Us</span>
            <h2>The <?= e($company['name']) ?> Advantage</h2>
            <p style="margin-top: 10px; color: var(--muted);">Backed by 45+ years of fabric expertise, we deliver consistent shades, authentic mill quality, and dependable dispatch.</p>
            <div class="why-cards">
                <div class="why-item">
                    <i class="fa-solid fa-gem"></i>
                    <h4>Authentic Mill Quality</h4>
                    <p>Every roll and lot is checked for weave consistency and colorfastness.</p>
                </div>
                <div class="why-item">
                    <i class="fa-solid fa-truck-fast"></i>
                    <h4>Prompt Bulk Dispatch</h4>
                    <p>Well-stocked inventory ensuring smooth timelines for institutions and tailors.</p>
                </div>
                <div class="why-item">
                    <i class="fa-solid fa-tags"></i>
                    <h4>Wholesale Value Rates</h4>
                    <p>Direct mill sourcing guarantees competitive wholesale &amp; institutional pricing.</p>
                </div>
                <div class="why-item">
                    <i class="fa-solid fa-swatchbook"></i>
                    <h4>Shade Cards &amp; Samples</h4>
                    <p>Digital e-books and physical fabric swatches to simplify final selection.</p>
                </div>
            </div>
        </div>

        <div class="cta-form-card reveal">
            <h3>Get a Free Quote Today</h3>
            <p>Share your fabric or uniform requirement and our team will call you back shortly.</p>
            <?php if ($enquirySuccess): ?>
            <div class="alert alert-success">Thank you! Your enquiry has been submitted successfully.</div>
            <?php endif; ?>
            <form action="submit_enquiry.php" method="POST">
                <input type="hidden" name="source" value="Home CTA Form">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Your Full Name *" required>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" class="form-control" placeholder="Mobile / WhatsApp Number *" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email Address (Optional)">
                </div>
                <div class="form-group">
                    <select name="service_interest" class="form-control" required>
                        <option value="">Select Fabric / Uniform Category *</option>
                        <?php foreach ($driveCategories as $cat): ?>
                            <option value="<?= e($cat['name']) ?>"><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                        <option value="Bulk / Custom Requirement">Bulk / Custom Requirement</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="message" rows="3" class="form-control" placeholder="Tell us your fabric type, shade, or approximate meterage..."></textarea>
                </div>
                <button type="submit" class="btn btn-gold" style="width: 100%; justify-content: center;">
                    <i class="fa-solid fa-paper-plane"></i> Submit Enquiry
                </button>
            </form>
        </div>
    </div>
</section>

<!-- 8. FAQ Section -->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Have Questions?</span>
            <h2>Frequently Asked Questions</h2>
        </div>
        <div class="faq-wrap reveal">
            <div class="faq-item active">
                <button type="button" class="faq-q">Do you supply uniform fabrics in wholesale and institutional bulk? <i class="fa-solid fa-chevron-down"></i></button>
                <div class="faq-a">Yes, <?= e($company['name']) ?> supplies schools, colleges, hospitals, corporate houses, security agencies, garment manufacturers, and uniform tailors with bulk and repeat-lot consistency.</div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-q">How can I preview or download your digital e-book catalogues? <i class="fa-solid fa-chevron-down"></i></button>
                <div class="faq-a">You can preview or download any PDF directly from our Quick Catalogue Explorer above or visit the Catalogue page to filter all <?= $totalDriveCatalogues ?>+ e-books across 8 categories.</div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-q">Can we request physical shade cards or fabric swatches before ordering? <i class="fa-solid fa-chevron-down"></i></button>
                <div class="faq-a">Absolutely! Share your required category in the enquiry form or message us on WhatsApp and our team will arrange shade cards and swatches for approval.</div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-q">Which major textile mills and uniform brands do you carry? <i class="fa-solid fa-chevron-down"></i></button>
                <div class="faq-a">We feature curated collections from leading mills including Mafatlal, S.Kumars, Sangam, Wocky Tocky, Valji, Sparsh, and more across all 8 uniform segments.</div>
            </div>
        </div>
    </div>
</section>

<!-- 9. Testimonial Section -->
<section class="section section-soft">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Client Reviews</span>
            <h2>What Our Customers Say</h2>
        </div>
        <div class="testi-grid">
            <div class="testi-card reveal">
                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <p>"R.K. Enterprises has been our reliable uniform fabric partner for school seasons. Consistent shades and timely bulk stock make every academic year smooth."</p>
                <div class="testi-author"><strong>School Procurement Head</strong><span>Institutional Buyer</span></div>
            </div>
            <div class="testi-card reveal">
                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <p>"Having all Mafatlal, S.Kumars, and uniform saree e-books organized online made finalizing designs with our management committee effortless."</p>
                <div class="testi-author"><strong>Corporate Admin Team</strong><span>Enterprise Uniforms</span></div>
            </div>
            <div class="testi-card reveal">
                <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                <p>"Genuine fabrics, fair wholesale rates, and quick WhatsApp support whenever we need urgent hospital or workwear fabric dispatches."</p>
                <div class="testi-author"><strong>Garment &amp; Uniform Contractor</strong><span>Healthcare &amp; Industrial Supply</span></div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>