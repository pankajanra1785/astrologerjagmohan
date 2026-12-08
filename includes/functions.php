<?php
declare(strict_types=1);

/**
 * Shared helpers: escaping, URLs, pricing, CSRF, WhatsApp, storage, validation.
 */

function site(): array
{
    return $GLOBALS['site'] ?? [];
}

function pricing(): array
{
    return $GLOBALS['pricing'] ?? [];
}

function services_all(): array
{
    return $GLOBALS['services'] ?? [];
}

function razorpay_config(): array
{
    return $GLOBALS['razorpay'] ?? [];
}

function mail_config(): array
{
    return $GLOBALS['mail_config'] ?? [];
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function detect_base_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $dir = dirname($script);

    // Climb out of known app subfolders so assets always resolve from project root.
    // e.g. /jagmohn/locations/index.php → /jagmohn
    //      /jagmohn/services/foo.php    → /jagmohn
    //      /jagmohn/api/create-order.php → /jagmohn
    while (preg_match('#/(api|services|locations)$#', $dir)) {
        $parent = dirname($dir);
        if ($parent === $dir) {
            break;
        }
        $dir = $parent;
    }

    if ($dir === '/' || $dir === '\\' || $dir === '.') {
        $dir = '';
    }

    return rtrim($scheme . '://' . $host . $dir, '/');
}

function url(string $path = ''): string
{
    $base = rtrim((string) (site()['base_url'] ?? ''), '/');

    $query = '';
    $hash = '';
    if (str_contains($path, '#')) {
        [$path, $hash] = explode('#', $path, 2);
        $hash = '#' . $hash;
    }
    if (str_contains($path, '?')) {
        [$path, $query] = explode('?', $path, 2);
        $query = '?' . $query;
    }

    $path = ltrim(str_replace('\\', '/', $path), '/');

    // Home — never expose index.php in public URLs
    if ($path === '' || $path === 'index.php' || $path === 'index') {
        return $base . '/' . ltrim($query . $hash, '/');
    }

    // Keep API endpoints and static assets as real file paths
    if (preg_match('#^(api/|assets/)#i', $path)) {
        return $base . '/' . $path . $query . $hash;
    }

    if ($path === 'sitemap.php' || $path === 'sitemap.xml') {
        return $base . '/sitemap.xml' . $query . $hash;
    }
    if ($path === 'robots.php' || $path === 'robots.txt') {
        return $base . '/robots.txt' . $query . $hash;
    }

    // Public pages: strip .php for clean SEO URLs
    if (str_ends_with($path, '.php')) {
        $path = substr($path, 0, -4);
    }

    // Location URLs always use trailing slash
    if ($path === 'locations' || preg_match('#^locations/[a-z0-9-]+$#', $path)) {
        $path .= '/';
    }

    return $base . '/' . $path . $query . $hash;
}

function asset(string $path): string
{
    $rel = 'assets/' . ltrim($path, '/');
    $file = ROOT_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
    $url = url($rel);
    if (is_readable($file)) {
        $url .= (str_contains($url, '?') ? '&' : '?') . 'v=' . (string) filemtime($file);
    }
    return $url;
}

function current_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    return $path;
}

function is_active(string $needle): bool
{
    $path = current_path();
    $base = parse_url(site()['base_url'] ?? '', PHP_URL_PATH) ?: '';
    if ($base && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base)) ?: '/';
    }
    $path = '/' . ltrim($path, '/');
    $needle = preg_replace('/\.php$/i', '', $needle) ?? $needle;
    $needle = trim($needle, '/');

    if ($needle === '' || $needle === 'index') {
        $norm = rtrim($path, '/') ?: '/';
        return $norm === '/';
    }

    return str_contains($path, $needle);
}

function get_service(string $slug): ?array
{
    foreach (services_all() as $service) {
        if (($service['slug'] ?? '') === $slug) {
            return $service;
        }
    }
    return null;
}

function service_price(array $service): int
{
    $pricing = pricing();
    $slug = $service['slug'] ?? '';
    $kundliSlugs = $pricing['kundli_matching_slugs'] ?? [];
    if (in_array($slug, $kundliSlugs, true) || ($service['category'] ?? '') === 'matching') {
        return (int) ($pricing['kundli_matching'] ?? 2100);
    }
    if (isset($service['price']) && is_int($service['price'])) {
        return (int) $service['price'];
    }
    return (int) ($pricing['default_consultation'] ?? 1100);
}

function price_in_paise(int $rupees): int
{
    return $rupees * (int) (pricing()['paise_multiplier'] ?? 100);
}

function format_price(int $rupees): string
{
    $symbol = site()['currency_symbol'] ?? '₹';
    return $symbol . number_format($rupees, 0, '.', ',');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if ($token === null || $token === '' || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function whatsapp_url(string $message = ''): string
{
    $number = preg_replace('/\D+/', '', site()['whatsapp'] ?? '919814831223');
    $default = 'Hello Jagmohan Sapra Ji, I would like to enquire about an astrology consultation.';
    $text = $message !== '' ? $message : $default;
    return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
}

function whatsapp_kundli_url(): string
{
    return whatsapp_url('Hello Jagmohan Sapra Ji, I would like to enquire about Kundli Matching / Marriage Matching.');
}

function generate_booking_ref(): string
{
    return 'JM' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
}

function sanitize_string(?string $value, int $max = 500): string
{
    $value = trim((string) $value);
    $value = strip_tags($value);
    if (mb_strlen($value) > $max) {
        $value = mb_substr($value, 0, $max);
    }
    return $value;
}

function sanitize_phone(?string $value): string
{
    $digits = preg_replace('/[^\d+]/', '', (string) $value);
    return substr((string) $digits, 0, 20);
}

function is_valid_email(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function is_valid_phone(string $phone): bool
{
    $digits = preg_replace('/\D+/', '', $phone);
    return strlen($digits) >= 10 && strlen($digits) <= 15;
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function rate_limit(string $key, int $max = 10, int $windowSeconds = 600): bool
{
    $dir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    $file = $dir . DIRECTORY_SEPARATOR . 'rate_' . hash('sha256', $key) . '.json';
    $now = time();
    $data = ['hits' => []];
    if (is_readable($file)) {
        $raw = file_get_contents($file);
        $decoded = json_decode((string) $raw, true);
        if (is_array($decoded)) {
            $data = $decoded;
        }
    }
    $hits = array_values(array_filter($data['hits'] ?? [], static function ($t) use ($now, $windowSeconds) {
        return ($now - (int) $t) < $windowSeconds;
    }));
    if (count($hits) >= $max) {
        return false;
    }
    $hits[] = $now;
    file_put_contents($file, json_encode(['hits' => $hits]), LOCK_EX);
    return true;
}

function storage_booking_path(string $ref): string
{
    $dir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'bookings';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    // Prevent path traversal
    $safe = preg_replace('/[^A-Za-z0-9_-]/', '', $ref);
    return $dir . DIRECTORY_SEPARATOR . $safe . '.json';
}

function save_booking(array $booking): bool
{
    $ref = $booking['reference'] ?? '';
    if ($ref === '') {
        return false;
    }
    $path = storage_booking_path($ref);
    $booking['updated_at'] = date('c');
    if (empty($booking['created_at'])) {
        $booking['created_at'] = date('c');
    }
    $json = json_encode($booking, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($path, $json, LOCK_EX) !== false;
}

function load_booking(string $ref): ?array
{
    $path = storage_booking_path($ref);
    if (!is_readable($path)) {
        return null;
    }
    $data = json_decode((string) file_get_contents($path), true);
    return is_array($data) ? $data : null;
}

function find_booking_by_order_id(string $orderId): ?array
{
    $dir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'bookings';
    if (!is_dir($dir)) {
        return null;
    }
    foreach (glob($dir . DIRECTORY_SEPARATOR . '*.json') ?: [] as $file) {
        $data = json_decode((string) file_get_contents($file), true);
        if (is_array($data) && ($data['razorpay_order_id'] ?? '') === $orderId) {
            return $data;
        }
    }
    return null;
}

function find_booking_by_payment_id(string $paymentId): ?array
{
    $dir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'bookings';
    if (!is_dir($dir)) {
        return null;
    }
    foreach (glob($dir . DIRECTORY_SEPARATOR . '*.json') ?: [] as $file) {
        $data = json_decode((string) file_get_contents($file), true);
        if (is_array($data) && ($data['razorpay_payment_id'] ?? '') === $paymentId) {
            return $data;
        }
    }
    return null;
}

function log_event(string $message, array $context = []): void
{
    $dir = STORAGE_PATH . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    // Strip sensitive keys
    foreach (['dob', 'tob', 'pob', 'person1', 'person2', 'birth_details', 'notes'] as $sensitive) {
        unset($context[$sensitive]);
    }
    $line = date('c') . ' ' . $message;
    if ($context) {
        $line .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
    }
    file_put_contents($dir . DIRECTORY_SEPARATOR . 'app.log', $line . PHP_EOL, FILE_APPEND | LOCK_EX);
}

function redirect(string $path): void
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . url($path));
    }
    exit;
}

function page_title(?string $title = null): string
{
    $brand = site()['brand'] ?? 'Jagmohan Sapra';
    if ($title === null || $title === '') {
        return $brand . ' | Vedic Astrology Consultation';
    }
    return $title;
}

/**
 * Resolve service fee server-side from slug only.
 */
function resolve_fee_for_slug(string $slug): ?array
{
    $service = get_service($slug);
    if (!$service) {
        return null;
    }
    $amount = service_price($service);
    return [
        'service' => $service,
        'amount_inr' => $amount,
        'amount_paise' => price_in_paise($amount),
    ];
}

function booking_process_steps(): array
{
    return [
        'Choose your service and review the listed fee.',
        'Fill in your contact details and relevant astrology information.',
        'Complete secure online payment via Razorpay.',
        'Receive booking confirmation. Consultation schedule and delivery method will be confirmed through phone, email, or WhatsApp.',
    ];
}

function locations_all(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $rows = require CONFIG_PATH . DIRECTORY_SEPARATOR . 'locations.php';
    $cached = [];
    foreach ($rows as $i => $row) {
        $name = $row['name'] ?? '';
        $city = $row['city'] ?? 'Mohali';
        $short = $row['short_name'] ?? $name;
        $cached[] = array_merge($row, [
            'primary_keyword' => 'Astrologer in ' . $name,
            'secondary_keywords' => [
                'Vedic astrologer in ' . $name,
                'Best astrologer near ' . $short,
                'Kundli consultation in ' . $city,
                'Online astrology consultation ' . $name,
                'Marriage matching astrologer ' . $city,
            ],
            'sort' => $i + 1,
        ]);
    }
    return $cached;
}

function get_location(string $slug): ?array
{
    foreach (locations_all() as $loc) {
        if (($loc['slug'] ?? '') === $slug) {
            return $loc;
        }
    }
    return null;
}

function location_url(string $slug): string
{
    return url('locations/' . ltrim($slug, '/') . '/');
}

function locations_by_city(): array
{
    $grouped = [];
    foreach (locations_all() as $loc) {
        $city = $loc['city'] ?? 'Other';
        if (!isset($grouped[$city])) {
            $grouped[$city] = [];
        }
        $grouped[$city][] = $loc;
    }
    return $grouped;
}

/**
 * Parse Instagram post/reel URL → shortcode + type for embed / local video.
 * Supports: /p/, /reel/, /reels/, /tv/ and plain shortcodes.
 *
 * @return array{code:string,type:string,url:string}|null
 */
function parse_instagram_url(string $input): ?array
{
    $input = trim($input);
    if ($input === '') {
        return null;
    }

    // Already a shortcode only
    if (preg_match('/^[A-Za-z0-9_-]{5,20}$/', $input)) {
        return [
            'code' => $input,
            'type' => 'p',
            'url' => 'https://www.instagram.com/p/' . $input . '/',
        ];
    }

    if (!preg_match('#instagram\.com#i', $input) && !preg_match('#instagr\.am#i', $input)) {
        return null;
    }

    if (!preg_match('#https?://#i', $input)) {
        $input = 'https://' . ltrim($input, '/');
    }

    if (preg_match('#instagram\.com/(?:[\w.]+/)?(p|reel|reels|tv)/([A-Za-z0-9_-]+)#i', $input, $m)) {
        $type = strtolower($m[1]);
        if ($type === 'reels') {
            $type = 'reel';
        }
        $code = $m[2];
        $path = $type === 'reel' ? 'reel' : ($type === 'tv' ? 'tv' : 'p');
        return [
            'code' => $code,
            'type' => $path,
            'url' => 'https://www.instagram.com/' . $path . '/' . $code . '/',
        ];
    }

    return null;
}

function instagram_embed_url(string $code, string $type = 'p'): string
{
    $type = in_array($type, ['p', 'reel', 'tv'], true) ? $type : 'p';
    return 'https://www.instagram.com/' . $type . '/' . rawurlencode($code) . '/embed';
}

function nearby_locations(array $location, int $limit = 8): array
{
    $all = locations_all();
    $sameCity = [];
    $others = [];
    foreach ($all as $loc) {
        if (($loc['slug'] ?? '') === ($location['slug'] ?? '')) {
            continue;
        }
        if (($loc['city'] ?? '') === ($location['city'] ?? '')) {
            $sameCity[] = $loc;
        } else {
            $others[] = $loc;
        }
    }
    $pool = array_merge($sameCity, $others);
    return array_slice($pool, 0, $limit);
}
