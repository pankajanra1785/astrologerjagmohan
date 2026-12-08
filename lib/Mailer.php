<?php
declare(strict_types=1);

/**
 * Lightweight SMTP mailer (no Composer dependency).
 * Supports AUTH LOGIN over TLS/SSL when SMTP is configured.
 */
final class Mailer
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function isConfigured(): bool
    {
        return !empty($this->config['enabled']) && !empty($this->config['smtp_host']);
    }

    /**
     * @return array{ok:bool,error?:string}
     */
    public function send(string $to, string $subject, string $htmlBody, string $textBody = ''): array
    {
        if (!$this->isConfigured()) {
            // Fallback: PHP mail() if available — still report status honestly
            $headers = [
                'MIME-Version: 1.0',
                'Content-type: text/html; charset=UTF-8',
                'From: ' . ($this->config['from_name'] ?? 'Astrology') . ' <' . ($this->config['from_email'] ?? 'noreply@localhost') . '>',
            ];
            $ok = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $htmlBody, implode("\r\n", $headers));
            if ($ok) {
                return ['ok' => true];
            }
            return ['ok' => false, 'error' => 'Email is not configured. Configure SMTP in .env to send notifications.'];
        }

        if ($textBody === '') {
            $textBody = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], ["\n", "\n", "\n", "\n"], $htmlBody));
        }

        try {
            return $this->smtpSend($to, $subject, $htmlBody, $textBody);
        } catch (Throwable $e) {
            log_event('mail_error', ['error' => $e->getMessage()]);
            return ['ok' => false, 'error' => 'Email delivery failed. Booking may still be recorded locally.'];
        }
    }

    /**
     * @return array{ok:bool,error?:string}
     */
    private function smtpSend(string $to, string $subject, string $html, string $text): array
    {
        $host = $this->config['smtp_host'];
        $port = (int) $this->config['smtp_port'];
        $user = $this->config['smtp_user'];
        $pass = $this->config['smtp_pass'];
        $enc = strtolower((string) $this->config['smtp_encryption']);
        $fromEmail = $this->config['from_email'];
        $fromName = $this->config['from_name'];

        $remote = ($enc === 'ssl' ? 'ssl://' : '') . $host;
        $errno = 0;
        $errstr = '';
        $fp = @stream_socket_client($remote . ':' . $port, $errno, $errstr, 20, STREAM_CLIENT_CONNECT);
        if (!$fp) {
            return ['ok' => false, 'error' => 'Could not connect to SMTP server.'];
        }
        stream_set_timeout($fp, 20);

        $this->expect($fp, 220);
        $this->cmd($fp, 'EHLO localhost', 250);

        if ($enc === 'tls') {
            $this->cmd($fp, 'STARTTLS', 220);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($fp);
                return ['ok' => false, 'error' => 'SMTP TLS negotiation failed.'];
            }
            $this->cmd($fp, 'EHLO localhost', 250);
        }

        if ($user !== '') {
            $this->cmd($fp, 'AUTH LOGIN', 334);
            $this->cmd($fp, base64_encode($user), 334);
            $this->cmd($fp, base64_encode($pass), 235);
        }

        $this->cmd($fp, 'MAIL FROM:<' . $fromEmail . '>', 250);
        $this->cmd($fp, 'RCPT TO:<' . $to . '>', 250);
        $this->cmd($fp, 'DATA', 354);

        $boundary = 'b_' . bin2hex(random_bytes(8));
        $headers = [];
        $headers[] = 'From: ' . $this->encodeAddress($fromName, $fromEmail);
        $headers[] = 'To: <' . $to . '>';
        $headers[] = 'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=';
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-Type: multipart/alternative; boundary="' . $boundary . '"';
        $headers[] = 'Date: ' . date('r');
        $headers[] = 'Message-ID: <' . bin2hex(random_bytes(12)) . '@localhost>';

        $body = implode("\r\n", $headers) . "\r\n\r\n";
        $body .= '--' . $boundary . "\r\n";
        $body .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n" . $text . "\r\n";
        $body .= '--' . $boundary . "\r\n";
        $body .= "Content-Type: text/html; charset=UTF-8\r\n\r\n" . $html . "\r\n";
        $body .= '--' . $boundary . "--\r\n";
        $body .= ".\r\n";

        fwrite($fp, $body);
        $this->expect($fp, 250);
        $this->cmd($fp, 'QUIT', 221);
        fclose($fp);

        return ['ok' => true];
    }

    private function encodeAddress(string $name, string $email): string
    {
        return '=?UTF-8?B?' . base64_encode($name) . '?= <' . $email . '>';
    }

    private function cmd($fp, string $command, int $expectCode): void
    {
        fwrite($fp, $command . "\r\n");
        $this->expect($fp, $expectCode);
    }

    private function expect($fp, int $code): void
    {
        $response = '';
        while (($line = fgets($fp, 515)) !== false) {
            $response .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        if ((int) substr($response, 0, 3) !== $code) {
            throw new RuntimeException('Unexpected SMTP response: ' . trim($response));
        }
    }
}

/**
 * Build and send booking notification emails (no full birth details by default).
 *
 * @return array{business:array,customer:array}
 */
function send_booking_emails(array $booking): array
{
    $mailCfg = mail_config();
    $mailer = new Mailer($mailCfg);
    $site = site();
    $ref = e($booking['reference'] ?? '');
    $serviceName = e($booking['service_name'] ?? '');
    $amount = format_price((int) ($booking['amount_inr'] ?? 0));
    $status = e($booking['payment_status'] ?? '');
    $name = e($booking['customer']['name'] ?? '');
    $email = $booking['customer']['email'] ?? '';
    $phone = e($booking['customer']['phone'] ?? '');
    $method = e($booking['customer']['consultation_method'] ?? '');

    $businessHtml = '<h2>New Booking — ' . $ref . '</h2>'
        . '<p><strong>Service:</strong> ' . $serviceName . '</p>'
        . '<p><strong>Amount:</strong> ' . e($amount) . '</p>'
        . '<p><strong>Payment status:</strong> ' . $status . '</p>'
        . '<p><strong>Customer:</strong> ' . $name . '</p>'
        . '<p><strong>Phone:</strong> ' . $phone . '</p>'
        . '<p><strong>Email:</strong> ' . e($email) . '</p>'
        . '<p><strong>Preferred method:</strong> ' . $method . '</p>';

    if (!empty($mailCfg['include_birth_details']) && !empty($booking['astrology'])) {
        $businessHtml .= '<p><em>Birth details are stored in the protected booking file on the server.</em></p>';
    } else {
        $businessHtml .= '<p>Astrology details are stored securely in the server booking record (not emailed by default).</p>';
    }

    $customerHtml = '<p>Dear ' . $name . ',</p>'
        . '<p>Thank you for booking with ' . e($site['brand'] ?? 'Jagmohan Sapra') . '.</p>'
        . '<p><strong>Booking reference:</strong> ' . $ref . '<br>'
        . '<strong>Service:</strong> ' . $serviceName . '<br>'
        . '<strong>Amount:</strong> ' . e($amount) . '<br>'
        . '<strong>Payment status:</strong> ' . $status . '</p>'
        . '<p>Your consultation schedule and delivery method will be confirmed through phone, email, or WhatsApp using the contact details you provided.</p>'
        . '<p>WhatsApp: ' . e($site['phone'] ?? '') . '<br>Email: ' . e($site['email'] ?? '') . '</p>';

    $notifyTo = $mailCfg['notify_email'] ?? $site['email'];
    $businessResult = $mailer->send(
        (string) $notifyTo,
        'Booking ' . ($booking['reference'] ?? '') . ' — ' . ($booking['service_name'] ?? 'Consultation'),
        $businessHtml
    );

    $customerResult = ['ok' => false, 'error' => 'No customer email'];
    if (is_valid_email((string) $email)) {
        $customerResult = $mailer->send(
            (string) $email,
            'Booking confirmation ' . ($booking['reference'] ?? '') . ' — ' . ($site['name'] ?? 'Astrology'),
            $customerHtml
        );
    }

    return ['business' => $businessResult, 'customer' => $customerResult];
}
