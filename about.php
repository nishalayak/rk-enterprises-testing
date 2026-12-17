<?php
$pageTitle = "About Us";
require_once 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>About <?= e($company['name']) ?></h1>
        <p>Driven by quality, guided by integrity, and committed to long-term client success.</p>
    </div>
</section>

<section class="section">
    <div class="container about-grid">
        <div class="about-img-wrap">
            <img src="assets/images/abou-2.webp" alt="Our Team">
            <div class="about-exp-card">
                <strong>ISO Grade</strong>
                <span>Quality Standards</span>
            </div>
        </div>
        <div>
            <span class="section-tag">Our Story</span>
            <h2>Building Trust Since Over a Decade</h2>
            <p style="margin: 16px 0; color: var(--muted);">
                Founded with a vision to simplify procurement of premium architectural and industrial supplies, <?= e($company['name']) ?> has grown into one of the region's most dependable suppliers.
            </p>
            <p style="color: var(--muted);">
                Whether you are an architect designing a flagship commercial space, a contractor managing tight timelines, or a homeowner seeking refined quality, we bring curated catalogues and expert support to your doorstep.
            </p>
            <ul class="check-list">
                <li><i class="fa-solid fa-check"></i> Direct partnerships with leading manufacturers</li>
                <li><i class="fa-solid fa-check"></i> Dedicated quality inspection before every dispatch</li>
                <li><i class="fa-solid fa-check"></i> Customer-first approach with full after-sales assistance</li>
            </ul>
            <a href="contact.php" class="btn btn-gold">Partner With Us</a>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="products-grid">
            <div class="why-item" style="padding: 32px;">
                <i class="fa-solid fa-bullseye"></i>
                <h3>Our Mission</h3>
                <p style="margin-top: 10px;">To provide world-class products at honest prices while maintaining zero compromise on timelines and customer satisfaction.</p>
            </div>
            <div class="why-item" style="padding: 32px;">
                <i class="fa-solid fa-eye"></i>
                <h3>Our Vision</h3>
                <p style="margin-top: 10px;">To be the first-choice supply partner for modern infrastructure, interior design, and industrial businesses across India.</p>
            </div>
            <div class="why-item" style="padding: 32px;">
                <i class="fa-solid fa-handshake"></i>
                <h3>Our Core Values</h3>
                <p style="margin-top: 10px;">Integrity in commitments, precision in quality, continuous innovation, and respectful long-term relationships.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>