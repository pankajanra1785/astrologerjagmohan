# Astrologer Jagmohan Sapra — Premium Astrology Consultation Website

Production-ready, database-free PHP website for personalized Vedic astrology consultations based in Mohali, Punjab, India.

**Stack:** PHP 8.0+ · HTML5 · CSS3 · Vanilla JS · Razorpay Checkout · SMTP mailer  
**No** WordPress, Laravel, MySQL, or build tools required.

---

## Quick start (XAMPP / local PHP)

1. Place this project at `C:\xampp\htdocs\jagmohan` (already the case if you opened this workspace).
2. Start **Apache** in XAMPP.
3. Copy environment template:
   ```bash
   copy .env.example .env
   ```
4. Open: [http://localhost/jagmohan/](http://localhost/jagmohan/)

### PHP built-in server (alternative)

From the project root:

```bash
php -S localhost:8080
```

Then open `http://localhost:8080` and set in `.env`:

```env
APP_BASE_URL=http://localhost:8080
```

---

## Where to change business details

| What | File |
|------|------|
| Name, phone, WhatsApp, email, location, fees display | `config/site.php` |
| Service catalogue (all 22 services) | `config/services.php` |
| Canonical prices (server-side) | `config/pricing.php` |
| Razorpay keys (via env) | `.env` → loaded by `config/razorpay.php` |
| SMTP / mail | `.env` → loaded by `config/mail.php` |

Fees used for payment are **never** trusted from the browser. `api/create-order.php` resolves amount from `config/services.php` + `config/pricing.php`.

- Standard consultation: **₹1,100** (110000 paise)
- Kundli Matching: **₹2,100** (210000 paise)

---

## Configure Razorpay Test Mode

1. Create a Razorpay account and open **Test Mode**.
2. Copy **Key ID** and **Key Secret** from the Razorpay Dashboard.
3. Put them in `.env`:
   ```env
   RAZORPAY_MODE=test
   RAZORPAY_KEY_ID=rzp_test_xxxx
   RAZORPAY_KEY_SECRET=xxxx
   ```
4. Reload the booking page. The “Proceed to Secure Payment” button opens Razorpay Checkout.
5. Use Razorpay [test cards](https://razorpay.com/docs/payments/payments/test-card-upi-details/) to simulate success/failure.

### Verify payments

Flow:

1. Browser submits booking → `api/create-order.php` (CSRF + validation + server price).
2. Server creates Razorpay order via cURL.
3. Checkout completes → `api/verify-payment.php` checks HMAC signature with **Key Secret**.
4. Only then is the booking marked `paid` in `storage/bookings/`.
5. Success page alone is **not** proof of payment.

### Webhooks (recommended)

1. In Razorpay Dashboard → Webhooks, add:
   `https://your-domain.com/jagmohan/api/payment-webhook.php`
2. Subscribe at least to `payment.captured` and `payment.failed`.
3. Set `RAZORPAY_WEBHOOK_SECRET` in `.env`.
4. Handler verifies `X-Razorpay-Signature` before updating bookings (idempotent).

### Switch to Live Mode safely

1. Complete Razorpay KYC / activation.
2. Switch Dashboard to **Live Mode** and create **live** keys.
3. Update `.env`:
   ```env
   RAZORPAY_MODE=live
   RAZORPAY_KEY_ID=rzp_live_xxxx
   RAZORPAY_KEY_SECRET=xxxx
   RAZORPAY_WEBHOOK_SECRET=xxxx
   ```
4. Point webhooks to the live URL (HTTPS required).
5. Run a small real payment end-to-end.
6. Never commit `.env` or put the Key Secret / Webhook Secret in HTML or JavaScript.

---

## Configure SMTP (booking emails)

Set in `.env`:

```env
SMTP_HOST=smtp.yourprovider.com
SMTP_PORT=587
SMTP_USER=...
SMTP_PASS=...
SMTP_ENCRYPTION=tls
MAIL_FROM=astrojm.sapra@gmail.com
MAIL_FROM_NAME=Jagmohan Sapra Astrology
MAIL_NOTIFY=astrojm.sapra@gmail.com
MAIL_INCLUDE_BIRTH_DETAILS=false
```

When payment is verified:

- Business notification → `MAIL_NOTIFY`
- Customer confirmation → customer email

If SMTP is not configured, the site still saves the booking under `storage/bookings/` and shows an honest message that email may be unavailable. Birth details are **not** emailed by default.

---

## Booking storage (no database)

Paid/initiated bookings are stored as JSON files in:

```text
storage/bookings/
```

Protected by `.htaccess` (`Require all denied`). On hosts with `public_html`, move `storage/` and secrets **outside** the web root when possible and update `STORAGE_PATH` in `includes/bootstrap.php`.

---

## WhatsApp

Number normalized to `919814831223` (`wa.me`). Reusable helper: `whatsapp_url()` in `includes/functions.php`. Prefill messages do **not** include submitted birth details.

---

## Images

Generated assets live in `assets/images/` as `.webp` (JPG sources kept for editing).

| File | Purpose |
|------|---------|
| `hero-astrology.webp` | Homepage hero |
| `astrology-consultation.webp` | Consultation visuals |
| `kundli-analysis.webp` | Chart / Kundli |
| `marriage-matching.webp` | Matching / relationships |
| `career-guidance.webp` | Career |
| `wealth-guidance.webp` | Wealth |
| `vastu-consultation.webp` | Vastu |
| `gemstone-consultation.webp` | Gemstones |
| `muhurta-calendar.webp` | Muhurat |
| `about-astrologer.webp` | Neutral spiritual placeholder — **replace with real portrait** |
| `og-astrology.webp` | Open Graph |
| `assets/icons/favicon.svg` | Favicon |

Replace `about-astrologer.webp` with the astrologer’s actual photograph. Do not invent identity imagery.

To regenerate WebP after replacing JPGs:

```bash
php scripts/convert-images-webp.php
```

---

## Pages

- Home · About · Services · Service details (22) · Book Consultation · Kundli Matching  
- Payment Success · Payment Failed · Contact · Privacy · Terms · Refund · 404  

---

## Security notes

- CSRF tokens on booking and enquiry forms  
- Output escaping (`e()`)  
- Server-side price resolution  
- Razorpay signature + webhook verification  
- Rate limiting on public endpoints  
- Secrets via `.env` (gitignored)  
- Sensitive paths blocked in `.htaccess`  

Before launch: review Privacy, Terms, and Refund policy text with the business owner / legal counsel. Enable HTTPS.

---

## Testimonials

Hidden by default (`show_testimonials => false` in `config/site.php`). Enable only after verified client testimonials are added.

---

## External requirements before go-live

1. Razorpay Test (then Live) credentials  
2. SMTP credentials for reliable email  
3. Production domain with PHP enabled (upload files to `public_html` / domain root, or keep folder name)  
4. Leave `APP_BASE_URL` empty (auto-detect) OR set `https://your-domain.com` — never leave a `localhost` URL on live  
5. Real portrait photo  
6. Customize refund policy placeholders  
7. Optional: move `storage/` outside web root on shared hosting  
8. `.htaccess` works for both `/jagmohan/` (XAMPP) and domain root (live) without editing

---

## PHP syntax check

```bash
php -l index.php
php -l api/create-order.php
php -l api/verify-payment.php
php -l api/payment-webhook.php
```

Or lint all PHP files (PowerShell):

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```
