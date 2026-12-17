<?php
$pageTitle = "Contact Us";
require_once 'includes/header.php';
$success = isset($_GET['enquiry']) && $_GET['enquiry'] === 'success';
?>

<section class="page-banner">
    <div class="container">
        <h1>Contact <?= e($company['name']) ?></h1>
        <p>Reach out to our team for product inquiries, dealership, or bulk pricing.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-info-cards">
            <div class="info-card">
                <i class="fa-solid fa-location-dot"></i>
                <div>
                    <h4>Office &amp; Warehouse</h4>
                    <p style="color:var(--muted);"><?= e($company['address']) ?></p>
                </div>
            </div>
            <div class="info-card">
                <i class="fa-solid fa-phone"></i>
                <div>
                    <h4>Call / WhatsApp</h4>
                    <p><a href="tel:<?= e($company['phone_raw']) ?>"><?= e($company['phone']) ?></a></p>
                </div>
            </div>
            <div class="info-card">
                <i class="fa-solid fa-envelope"></i>
                <div>
                    <h4>Email Us</h4>
                    <p><a href="mailto:<?= e($company['email']) ?>"><?= e($company['email']) ?></a></p>
                </div>
            </div>
            <div class="info-card">
                <i class="fa-regular fa-clock"></i>
                <div>
                    <h4>Working Hours</h4>
                    <p style="color:var(--muted);"><?= e($company['hours']) ?></p>
                </div>
            </div>

            <div style="border-radius:14px; overflow:hidden; border:1px solid var(--border); height:220px;">
                <iframe src="<?= e($company['google_map_embed']) ?>" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <div class="contact-form-box" id="enquiryForm">
            <span class="section-tag">Send Message</span>
            <h2 style="margin-bottom: 10px;">Request a Callback</h2>
            <p style="color:var(--muted); margin-bottom: 24px;">Fill in your details below and we will get back to you promptly.</p>

            <?php if ($success): ?>
                <div class="alert alert-success">Thank you! Your message has been received. Our team will contact you shortly.</div>
            <?php endif; ?>

            <form action="submit_enquiry.php" method="POST">
                <input type="hidden" name="source" value="Contact Page">
                <div class="form-group">
                    <label style="font-weight:600; display:block; margin-bottom:6px;">Full Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label style="font-weight:600; display:block; margin-bottom:6px;">Phone / WhatsApp *</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label style="font-weight:600; display:block; margin-bottom:6px;">Email Address</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="form-group">
                    <label style="font-weight:600; display:block; margin-bottom:6px;">Product / Service Interest</label>
                    <input type="text" name="service_interest" class="form-control" placeholder="e.g. Wall Panels, Bulk Order">
                </div>
                <div class="form-group">
                    <label style="font-weight:600; display:block; margin-bottom:6px;">Message *</label>
                    <textarea name="message" rows="4" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-gold" style="width:100%; justify-content:center;">
                    <i class="fa-solid fa-paper-plane"></i> Send Enquiry
                </button>
            </form>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>