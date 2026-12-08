<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$seo = [
    'title' => 'Contact Astrologer Jagmohan Sapra | Mohali',
    'description' => 'Contact Jagmohan Sapra in Mohali for astrology consultation enquiries. Phone/WhatsApp +91 98148 31223 · Email astrojm.sapra@gmail.com.',
    'path' => 'contact',
];

$formMessage = '';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $formError = 'Invalid security token. Please refresh and try again.';
    } elseif (!rate_limit('enquiry:' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'), 5, 600)) {
        $formError = 'Too many requests. Please try again later or use WhatsApp.';
    } else {
        $name = sanitize_string($_POST['name'] ?? '', 120);
        $email = sanitize_string($_POST['email'] ?? '', 160);
        $phone = sanitize_phone($_POST['phone'] ?? '');
        $message = sanitize_string($_POST['message'] ?? '', 2000);
        $honeypot = sanitize_string($_POST['website'] ?? '', 100);

        if ($honeypot !== '') {
            $formMessage = 'Thank you. Your message has been received.';
        } elseif ($name === '' || !is_valid_email($email) || !is_valid_phone($phone) || $message === '') {
            $formError = 'Please complete all required fields with valid details.';
        } else {
            require_once ROOT_PATH . '/lib/Mailer.php';
            $mailer = new Mailer(mail_config());
            $html = '<h2>Website enquiry</h2>'
                . '<p><strong>Name:</strong> ' . e($name) . '</p>'
                . '<p><strong>Email:</strong> ' . e($email) . '</p>'
                . '<p><strong>Phone:</strong> ' . e($phone) . '</p>'
                . '<p><strong>Message:</strong><br>' . nl2br(e($message)) . '</p>';
            $result = $mailer->send(site()['email'], 'Website enquiry from ' . $name, $html);
            if ($result['ok']) {
                $formMessage = 'Thank you. Your enquiry has been sent. You may also message on WhatsApp for a quicker response.';
            } else {
                // Store enquiry locally if email fails
                $ref = 'ENQ' . date('ymdHis');
                save_booking([
                    'reference' => $ref,
                    'type' => 'enquiry',
                    'payment_status' => 'n/a',
                    'customer' => ['name' => $name, 'email' => $email, 'phone' => $phone],
                    'message' => $message,
                    'service_name' => 'Contact enquiry',
                    'amount_inr' => 0,
                ]);
                $formMessage = 'Your enquiry has been recorded. Email delivery may be unavailable on this server — please also reach out on WhatsApp: ' . (site()['phone'] ?? '') . '.';
                log_event('enquiry_stored_without_email', ['ref' => $ref]);
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
$site = site();
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Contact</span>
        </nav>
        <p class="eyebrow">Get in Touch</p>
        <h1>Contact Us</h1>
        <p class="page-hero__lead">Reach Jagmohan Sapra for consultation enquiries. For booking with payment, use the online booking form.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-cards">
            <article class="contact-card">
                <h2>Phone / WhatsApp</h2>
                <p><a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer"><?= e($site['phone'] ?? '') ?></a></p>
            </article>
            
<article class="contact-card">
    <h2>Phone / WhatsApp</h2>
    <p>
        <a href="https://wa.me/+91 9780315917" target="_blank" rel="noopener noreferrer">
            +91 9780315917
        </a>
    </p>
</article>

            <article class="contact-card">
                <h2>Email</h2>
                <p><a href="mailto:<?= e($site['email'] ?? '') ?>"><?= e($site['email'] ?? '') ?></a></p>
            </article>
            <article class="contact-card">
                <h2>Location</h2>
                <p><?= e($site['location'] ?? '') ?></p>
            </article>
            <article class="contact-card">
                <h2>Book Online</h2>
                <p><a class="btn btn-gold btn-sm" href="<?= e(url('book-consultation.php')) ?>">Book Consultation</a></p>
            </article>
        </div>

        <div class="contact-form-wrap card">
            <h2>Send an Enquiry</h2>
            <p class="form-hint">This form is for general enquiries. It does not complete payment or confirm a paid booking.</p>

            <?php if ($formMessage): ?>
                <div class="alert alert-success" role="status"><?= e($formMessage) ?></div>
            <?php endif; ?>
            <?php if ($formError): ?>
                <div class="alert alert-error" role="alert"><?= e($formError) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('contact.php')) ?>" class="contact-form" novalidate>
                <?= csrf_field() ?>
                <div class="hp-field" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="name">Full name <span class="req">*</span></label>
                    <input type="text" name="name" id="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email" name="email" id="email" required maxlength="160" value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Phone <span class="req">*</span></label>
                    <input type="tel" name="phone" id="phone" required maxlength="20" value="<?= e($_POST['phone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="message">Message <span class="req">*</span></label>
                    <textarea name="message" id="message" rows="5" required maxlength="2000"><?= e($_POST['message'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-gold">Send Enquiry</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
