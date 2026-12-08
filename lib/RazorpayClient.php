<?php
declare(strict_types=1);

/**
 * Minimal Razorpay API client using cURL.
 * Secrets never leave the server.
 */
final class RazorpayClient
{
    private string $keyId;
    private string $keySecret;
    private string $apiBase;

    public function __construct(array $config)
    {
        $this->keyId = (string) ($config['key_id'] ?? '');
        $this->keySecret = (string) ($config['key_secret'] ?? '');
        $this->apiBase = rtrim((string) ($config['api_base'] ?? 'https://api.razorpay.com/v1'), '/');
    }

    public function isConfigured(): bool
    {
        return $this->keyId !== '' && $this->keySecret !== '';
    }

    public function getKeyId(): string
    {
        return $this->keyId;
    }

    /**
     * @return array{ok:bool,data?:array,error?:string,http_code?:int}
     */
    public function createOrder(int $amountPaise, string $currency, string $receipt, array $notes = []): array
    {
        // Never put birth details in notes
        $safeNotes = [];
        foreach ($notes as $k => $v) {
            if (in_array($k, ['service_slug', 'booking_ref', 'customer_name'], true)) {
                $safeNotes[$k] = mb_substr((string) $v, 0, 100);
            }
        }

        return $this->request('POST', '/orders', [
            'amount' => $amountPaise,
            'currency' => $currency,
            'receipt' => $receipt,
            'payment_capture' => 1,
            'notes' => $safeNotes,
        ]);
    }

    public function fetchPayment(string $paymentId): array
    {
        return $this->request('GET', '/payments/' . rawurlencode($paymentId));
    }

    public function verifyPaymentSignature(string $orderId, string $paymentId, string $signature): bool
    {
        $payload = $orderId . '|' . $paymentId;
        $expected = hash_hmac('sha256', $payload, $this->keySecret);
        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(string $body, string $signature, string $webhookSecret): bool
    {
        if ($webhookSecret === '' || $signature === '') {
            return false;
        }
        $expected = hash_hmac('sha256', $body, $webhookSecret);
        return hash_equals($expected, $signature);
    }

    /**
     * @return array{ok:bool,data?:array,error?:string,http_code?:int}
     */
    private function request(string $method, string $path, ?array $body = null): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'Razorpay is not configured. Add Key ID and Key Secret to .env.'];
        }

        $url = $this->apiBase . $path;
        $ch = curl_init($url);
        if ($ch === false) {
            return ['ok' => false, 'error' => 'Unable to initialize payment request.'];
        }

        $headers = [
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($this->keyId . ':' . $this->keySecret),
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
        ]);

        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            log_event('razorpay_curl_error', ['error' => $curlError]);
            return ['ok' => false, 'error' => 'Payment gateway temporarily unavailable.', 'http_code' => 0];
        }

        $data = json_decode($response, true);
        if (!is_array($data)) {
            return ['ok' => false, 'error' => 'Invalid response from payment gateway.', 'http_code' => $httpCode];
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            return ['ok' => true, 'data' => $data, 'http_code' => $httpCode];
        }

        // Never expose API secrets or raw gateway dumps to clients
        $msg = $data['error']['description'] ?? 'Payment order could not be created.';
        log_event('razorpay_api_error', ['http_code' => $httpCode, 'message' => $msg]);
        return ['ok' => false, 'error' => 'Unable to create payment order. Please try again.', 'http_code' => $httpCode];
    }
}
