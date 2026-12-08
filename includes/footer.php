<?php
declare(strict_types=1);
$site = site();
$services = services_all();
$groupedLocations = locations_by_city();
?>
    </main>

    <footer class="site-footer site-footer--premium">
        <div class="footer-ornament" aria-hidden="true"></div>
        <div class="container footer-grid footer-grid--premium">
            <div class="footer-brand">
                <a class="footer-brand__logo" href="<?= e(url('index.php')) ?>">
                    <span class="footer-brand__avatar-wrap" aria-hidden="true">
                        <img
                            class="footer-brand__avatar"
                            src="<?= e(asset('images/1.png')) ?>"
                            srcset="<?= e(asset('images/1.png')) ?> 1x, <?= e(asset('images/1.png')) ?> 2x"
                            alt=""
                            width="64"
                            height="64"
                            loading="lazy"
                            decoding="async"
                            onerror="this.onerror=null;this.src='<?= e(asset('images1.png')) ?>';this.removeAttribute('srcset');"
                        >
                        <span class="footer-brand__avatar-ring"></span>
                    </span>
                    <span class="footer-brand__text">
                        <span class="footer-brand__kicker">Astrologer</span>
                        <span class="footer-title"><?= e($site['name'] ?? 'Jagmohan Sapra') ?></span>
                    </span>
                </a>
                <p class="footer-tagline">Vedic Astrologer · Mohali, Punjab</p>
                <p class="footer-location"><?= e($site['location'] ?? '') ?></p>
                <ul class="footer-contact">
                    <li><a href="tel:<?= e(preg_replace('/\s+/', '', $site['phone'] ?? '')) ?>"><?= e($site['phone'] ?? '') ?></a></li>
                    <li><a href="mailto:<?= e($site['email'] ?? '') ?>"><?= e($site['email'] ?? '') ?></a></li>
                    <li><a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a></li>
                </ul>
                <div class="footer-cta-row">
                    <a class="btn btn-gold btn-sm" href="<?= e(url('book-consultation.php')) ?>">Book Now</a>
                    <a class="btn btn-outline-gold btn-sm" href="<?= e(url('locations/')) ?>">All Locations</a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Explore</h3>
                <ul>
                    <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                    <li><a href="<?= e(url('about.php')) ?>">About</a></li>
                    <li><a href="<?= e(url('services.php')) ?>">All Services</a></li>
                    <li><a href="<?= e(url('kundli-matching.php')) ?>">Kundli Matching</a></li>
                    <li><a href="<?= e(url('locations/')) ?>">Locations</a></li>
                    <li><a href="<?= e(url('contact.php')) ?>">Contact</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Book</h3>
                <ul>
                    <li><a href="<?= e(url('book-consultation.php')) ?>">Consultation — <?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?></a></li>
                    <li><a href="<?= e(url('book-consultation.php?service=horoscope-matching-kundli-milan')) ?>">Kundli Matching — <?= e(format_price((int) ($site['kundli_matching_fee'] ?? 2100))) ?></a></li>
                    <?php foreach (array_slice($services, 0, 6) as $svc): ?>
                        <li><a href="<?= e(url('services/' . $svc['slug'] . '.php')) ?>"><?= e($svc['short_name'] ?? $svc['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Policies</h3>
                <ul>
                    <li><a href="<?= e(url('privacy-policy.php')) ?>">Privacy Policy</a></li>
                    <li><a href="<?= e(url('terms.php')) ?>">Terms &amp; Conditions</a></li>
                    <li><a href="<?= e(url('refund-policy.php')) ?>">Cancellation &amp; Refund Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-locations">
            <div class="container">
                <div class="footer-locations__head">
                    <h3>Astrology Consultation Areas</h3>
                    <p>Serving Mohali, Kharar, Zirakpur, Panchkula &amp; Chandigarh — <?= count(locations_all()) ?> local pages</p>
                </div>
                <?php foreach ($groupedLocations as $city => $locs): ?>
                    <div class="footer-loc-group">
                        <h4><?= e($city) ?></h4>
                        <div class="footer-loc-links">
                            <?php foreach ($locs as $loc): ?>
                                <a href="<?= e(location_url($loc['slug'])) ?>"><?= e($loc['short_name'] ?? $loc['name']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?= (int) ($site['year'] ?? date('Y')) ?> <?= e($site['brand'] ?? 'Jagmohan Sapra') ?>. All rights reserved.</p>
                <p class="footer-disclaimer">Astrology consultations offer traditional interpretive guidance and do not replace medical, legal, or financial advice.</p>
            </div>
        </div>
    </footer>

    <div class="mobile-sticky-cta" id="mobile-sticky-cta">
        <a href="<?= e(url('book-consultation.php')) ?>" class="btn btn-gold">Book — <?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?></a>
        <a href="<?= e(whatsapp_url()) ?>" class="btn btn-outline-gold" target="_blank" rel="noopener noreferrer">WhatsApp</a>
    </div>

    <script>
        window.JAGMOHAN = {
            baseUrl: <?= json_encode(site()['base_url'] ?? '') ?>,
            currency: 'INR',
            razorpayKey: <?= json_encode(!empty(razorpay_config()['enabled']) ? (razorpay_config()['key_id'] ?? '') : '') ?>,
            razorpayEnabled: <?= !empty(razorpay_config()['enabled']) ? 'true' : 'false' ?>
        };
    </script>
    <script src="<?= e(asset('js/main.js')) ?>" defer></script>
    <?php if (!empty($includeBookingJs)): ?>
    <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
    <script src="<?= e(asset('js/booking.js')) ?>" defer></script>
    <script src="<?= e(asset('js/payment.js')) ?>" defer></script>
    <?php endif; ?>
</body>
</html>
