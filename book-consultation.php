<?php
declare(strict_types=1);

$seo = [
    'title' => 'Book Astrology Consultation Online | Jagmohan Sapra',
    'description' => 'Book a personalized astrology consultation or Kundli Matching online with Jagmohan Sapra. Secure Razorpay payment. Fees ₹1,100 / ₹2,100.',
    'path' => 'book-consultation',
];

$includeBookingJs = true;
require __DIR__ . '/includes/header.php';

$site = site();
$services = services_all();
$preselect = sanitize_string($_GET['service'] ?? '', 80);
$serviceOptions = [];
foreach ($services as $svc) {
    $serviceOptions[] = [
        'slug' => $svc['slug'],
        'name' => $svc['name'],
        'price' => service_price($svc),
        'fields' => $svc['fields'] ?? ['birth'],
        'requires_confirmation' => !empty($svc['requires_confirmation']),
    ];
}
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Book Consultation</span>
        </nav>
        <p class="eyebrow">Online Booking</p>
        <h1>Book Your Astrology Consultation</h1>
        <p class="page-hero__lead">Complete the steps below. The payable amount is confirmed by the server when you proceed to payment — not by the browser alone.</p>
    </div>
</section>

<section class="section booking-section">
    <div class="container booking-layout">
        <div class="booking-main">
            <ol class="booking-progress" id="booking-progress" aria-label="Booking progress">
                <li class="is-active" data-step="1"><span>1</span> Service</li>
                <li data-step="2"><span>2</span> Contact</li>
                <li data-step="3"><span>3</span> Details</li>
                <li data-step="4"><span>4</span> Review</li>
                <li data-step="5"><span>5</span> Payment</li>
            </ol>

            <form id="booking-form" class="booking-form card" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="booking_reference" id="booking_reference" value="">

                <!-- Step 1 -->
                <fieldset class="booking-step is-active" data-step="1" id="step-1">
                    <legend>Select Service</legend>
                    <div class="form-group">
                        <label for="service_slug">Consultation service <span class="req">*</span></label>
                        <select name="service_slug" id="service_slug" required>
                            <option value="">Choose a service…</option>
                            <?php foreach ($serviceOptions as $opt): ?>
                                <option
                                    value="<?= e($opt['slug']) ?>"
                                    data-price="<?= (int) $opt['price'] ?>"
                                    data-fields="<?= e(implode(',', $opt['fields'])) ?>"
                                    data-confirm="<?= $opt['requires_confirmation'] ? '1' : '0' ?>"
                                    <?= $preselect === $opt['slug'] ? 'selected' : '' ?>
                                ><?= e($opt['name']) ?> — <?= e(format_price($opt['price'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="fee-display" id="fee-display" aria-live="polite">
                        <span>Consultation fee</span>
                        <strong id="fee-amount"><?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?></strong>
                    </div>
                    <p class="form-hint" id="confirm-hint" hidden>This service may require confirmation after booking regarding schedule and approach.</p>
                    <div class="step-actions">
                        <button type="button" class="btn btn-gold" data-next>Continue</button>
                    </div>
                </fieldset>

                <!-- Step 2 -->
                <fieldset class="booking-step" data-step="2" id="step-2" hidden>
                    <legend>Customer Information</legend>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full name <span class="req">*</span></label>
                            <input type="text" name="full_name" id="full_name" autocomplete="name" required maxlength="120">
                        </div>
                        <div class="form-group">
                            <label for="mobile">Mobile number <span class="req">*</span></label>
                            <input type="tel" name="mobile" id="mobile" autocomplete="tel" required maxlength="20" inputmode="tel">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email address <span class="req">*</span></label>
                            <input type="email" name="email" id="email" autocomplete="email" required maxlength="160">
                        </div>
                        <div class="form-group">
                            <label for="whatsapp_number">WhatsApp number <span class="optional">(if different)</span></label>
                            <input type="tel" name="whatsapp_number" id="whatsapp_number" maxlength="20" inputmode="tel">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City <span class="optional">(optional)</span></label>
                            <input type="text" name="city" id="city" maxlength="80" autocomplete="address-level2">
                        </div>
                        <div class="form-group">
                            <label for="country">Country <span class="optional">(optional)</span></label>
                            <input type="text" name="country" id="country" maxlength="80" value="India" autocomplete="country-name">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="consultation_method">Preferred consultation method</label>
                            <select name="consultation_method" id="consultation_method">
                                <option value="phone">Phone</option>
                                <option value="online">Online</option>
                                <option value="either">Either (as confirmed)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="preferred_date">Preferred date <span class="optional">(subject to confirmation)</span></label>
                            <input type="date" name="preferred_date" id="preferred_date">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="preferred_time">Preferred time <span class="optional">(subject to confirmation)</span></label>
                        <input type="time" name="preferred_time" id="preferred_time">
                    </div>
                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost" data-prev>Back</button>
                        <button type="button" class="btn btn-gold" data-next>Continue</button>
                    </div>
                </fieldset>

                <!-- Step 3 -->
                <fieldset class="booking-step" data-step="3" id="step-3" hidden>
                    <legend>Astrology Details</legend>

                    <div class="field-group" data-fields="birth" id="fields-birth">
                        <h3 class="field-group-title">Birth details</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="dob">Date of birth</label>
                                <input type="date" name="dob" id="dob">
                            </div>
                            <div class="form-group">
                                <label for="tob">Time of birth</label>
                                <input type="time" name="tob" id="tob">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pob">Place of birth</label>
                            <input type="text" name="pob" id="pob" maxlength="160" placeholder="City, State / Country">
                        </div>
                        <div class="form-group">
                            <label for="birth_time_accuracy">Birth time accuracy</label>
                            <select name="birth_time_accuracy" id="birth_time_accuracy">
                                <option value="known">Known</option>
                                <option value="approximate">Approximate</option>
                                <option value="unknown">Unknown</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="main_question">Main question or consultation notes</label>
                            <textarea name="main_question" id="main_question" rows="4" maxlength="2000" placeholder="Share the main topics you wish to discuss."></textarea>
                        </div>
                    </div>

                    <div class="field-group" data-fields="kundli_matching" id="fields-kundli" hidden>
                        <h3 class="field-group-title">Person 1</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="p1_name">Name</label>
                                <input type="text" name="p1_name" id="p1_name" maxlength="120">
                            </div>
                            <div class="form-group">
                                <label for="p1_dob">Date of birth</label>
                                <input type="date" name="p1_dob" id="p1_dob">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="p1_tob">Time of birth</label>
                                <input type="time" name="p1_tob" id="p1_tob">
                            </div>
                            <div class="form-group">
                                <label for="p1_pob">Place of birth</label>
                                <input type="text" name="p1_pob" id="p1_pob" maxlength="160">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="p1_accuracy">Birth time accuracy</label>
                            <select name="p1_accuracy" id="p1_accuracy">
                                <option value="known">Known</option>
                                <option value="approximate">Approximate</option>
                                <option value="unknown">Unknown</option>
                            </select>
                        </div>

                        <h3 class="field-group-title">Person 2</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="p2_name">Name</label>
                                <input type="text" name="p2_name" id="p2_name" maxlength="120">
                            </div>
                            <div class="form-group">
                                <label for="p2_dob">Date of birth</label>
                                <input type="date" name="p2_dob" id="p2_dob">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="p2_tob">Time of birth</label>
                                <input type="time" name="p2_tob" id="p2_tob">
                            </div>
                            <div class="form-group">
                                <label for="p2_pob">Place of birth</label>
                                <input type="text" name="p2_pob" id="p2_pob" maxlength="160">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="p2_accuracy">Birth time accuracy</label>
                            <select name="p2_accuracy" id="p2_accuracy">
                                <option value="known">Known</option>
                                <option value="approximate">Approximate</option>
                                <option value="unknown">Unknown</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="matching_notes">Additional notes</label>
                            <textarea name="matching_notes" id="matching_notes" rows="3" maxlength="2000"></textarea>
                        </div>
                    </div>

                    <div class="field-group" data-fields="vastu" id="fields-vastu" hidden>
                        <h3 class="field-group-title">Vastu details</h3>
                        <div class="form-group">
                            <label for="property_location">Property location <span class="optional">(optional)</span></label>
                            <input type="text" name="property_location" id="property_location" maxlength="200">
                        </div>
                        <div class="form-group">
                            <label for="vastu_notes">Consultation notes</label>
                            <textarea name="vastu_notes" id="vastu_notes" rows="4" maxlength="2000"></textarea>
                        </div>
                    </div>

                    <div class="field-group" data-fields="prashna" id="fields-prashna" hidden>
                        <h3 class="field-group-title">Prashna question</h3>
                        <div class="form-group">
                            <label for="prashna_question">Your specific question</label>
                            <textarea name="prashna_question" id="prashna_question" rows="4" maxlength="2000"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="prashna_dob">Date of birth <span class="optional">(helpful if available)</span></label>
                            <input type="date" name="prashna_dob" id="prashna_dob">
                        </div>
                    </div>

                    <div class="field-group" data-fields="notes" id="fields-notes" hidden>
                        <div class="form-group">
                            <label for="general_notes">Consultation notes / preferred date window</label>
                            <textarea name="general_notes" id="general_notes" rows="4" maxlength="2000"></textarea>
                        </div>
                    </div>

                    <p class="form-hint">Birth details are not placed in payment URLs or public pages. Share only what is needed for the selected service.</p>

                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost" data-prev>Back</button>
                        <button type="button" class="btn btn-gold" data-next>Continue</button>
                    </div>
                </fieldset>

                <!-- Step 4 -->
                <fieldset class="booking-step" data-step="4" id="step-4" hidden>
                    <legend>Review &amp; Consent</legend>
                    <div class="review-box" id="review-box" aria-live="polite"></div>
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" name="accept_privacy" id="accept_privacy" value="1" required>
                            I have read and accept the <a href="<?= e(url('privacy-policy.php')) ?>" target="_blank" rel="noopener">Privacy Policy</a>.
                        </label>
                    </div>
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" name="accept_terms" id="accept_terms" value="1" required>
                            I accept the <a href="<?= e(url('terms.php')) ?>" target="_blank" rel="noopener">Terms &amp; Conditions</a> and <a href="<?= e(url('refund-policy.php')) ?>" target="_blank" rel="noopener">Cancellation &amp; Refund Policy</a>.
                        </label>
                    </div>
                    <div class="step-actions">
                        <button type="button" class="btn btn-ghost" data-prev>Back</button>
                        <button type="button" class="btn btn-gold" data-next>Continue to Payment</button>
                    </div>
                </fieldset>

                <!-- Step 5 -->
                <fieldset class="booking-step" data-step="5" id="step-5" hidden>
                    <legend>Secure Payment</legend>
                    <div class="payment-panel">
                        <p>You are about to pay:</p>
                        <p class="payment-amount" id="payment-amount-display"><?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?></p>
                        <p class="form-hint">Payment is processed by Razorpay. Your booking is marked paid only after server-side signature verification.</p>
                        <div id="payment-status" class="payment-status" role="status" aria-live="polite"></div>
                        <div class="step-actions">
                            <button type="button" class="btn btn-ghost" data-prev>Back</button>
                            <button type="button" class="btn btn-gold btn-lg" id="pay-button">
                                <span class="btn-label">Proceed to Secure Payment</span>
                                <span class="btn-loading" hidden>Processing…</span>
                            </button>
                        </div>
                        <?php if (empty(razorpay_config()['enabled'])): ?>
                            <p class="alert alert-warn">Razorpay credentials are not configured yet. Add test keys to <code>.env</code> to enable checkout. You can still validate the form steps.</p>
                        <?php endif; ?>
                    </div>
                </fieldset>
            </form>
        </div>

        <aside class="booking-aside">
            <div class="aside-card sticky-card">
                <h2>Need help?</h2>
                <p>Questions before booking? Message on WhatsApp — birth details are not required in the chat message.</p>
                <a class="btn btn-outline-gold btn-block" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp <?= e($site['phone'] ?? '') ?></a>
                <ul class="aside-list">
                    <li>Standard consultation: <?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?></li>
                    <li>Kundli Matching: <?= e(format_price((int) ($site['kundli_matching_fee'] ?? 2100))) ?></li>
                    <li>Schedule confirmed after payment verification</li>
                </ul>
            </div>
        </aside>
    </div>
</section>

<script>
window.BOOKING_SERVICES = <?= json_encode($serviceOptions, JSON_UNESCAPED_UNICODE) ?>;
window.BOOKING_API = {
    createOrder: <?= json_encode(url('api/create-order.php')) ?>,
    verifyPayment: <?= json_encode(url('api/verify-payment.php')) ?>,
    successPage: <?= json_encode(url('payment-success.php')) ?>,
    failedPage: <?= json_encode(url('payment-failed.php')) ?>
};
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
