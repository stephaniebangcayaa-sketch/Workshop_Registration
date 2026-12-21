<?php
// Email delivery without external libraries: SMTP, or the Brevo HTTPS API.
// Settings come from config.php, else environment variables (MAIL_TRANSPORT, SMTP_HOST, ...).

function mail_setting($key, $default = '')
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = file_exists(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : [];
    }
    if (isset($cfg[$key]) && $cfg[$key] !== '') {
        return $cfg[$key];
    }
    $env = getenv(strtoupper($key));
    return ($env !== false && $env !== '') ? $env : $default;
}

function mail_configured()
{
    $t = mail_setting('mail_transport');
    if (!filter_var(mail_setting('mail_from'), FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    return ($t === 'smtp' && mail_setting('smtp_host') !== '') || ($t === 'brevo' && mail_setting('brevo_api_key') !== '');
}

// Returns null on success, otherwise the error message.
function send_mail($to, $subject, $body)
{
    if (preg_match('/@(.+\.)?example\.(com|org|net)$/i', $to)) {
        return 'Sample address (example.com) cannot receive email; not sent.';
    }
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return 'Invalid email address.';
    }
    try {
        mail_setting('mail_transport') === 'brevo' ? brevo_send($to, $subject, $body) : smtp_send($to, $subject, $body);
        return null;
    } catch (RuntimeException $e) {
        return mb_substr($e->getMessage(), 0, 500);
    }
}

function brevo_send($to, $subject, $body)
{
    $ctx = stream_context_create(['http' => [
        'method'        => 'POST',
        'header'        => "Content-Type: application/json\r\napi-key: " . mail_setting('brevo_api_key') . "\r\n",
        'content'       => json_encode([
            'sender'      => ['email' => mail_setting('mail_from'), 'name' => mail_setting('mail_from_name', 'Workshop Secretariat')],
            'to'          => [['email' => $to]],
            'subject'     => $subject,
            'textContent' => $body,
        ]),
        'timeout'       => 15,
        'ignore_errors' => true,
    ]]);
    $response = @file_get_contents('https://api.brevo.com/v3/smtp/email', false, $ctx);
    $status = isset($http_response_header[0]) ? $http_response_header[0] : '';
    if ($response === false || !preg_match('/\s2\d\d\s/', $status . ' ')) {
        throw new RuntimeException('Email API error: ' . ($status ?: 'no connection') . ' ' . $response);
    }
}

function smtp_send($to, $subject, $body)
{
    static $down = null; // don't retry a dead server once per recipient
    if ($down !== null) {
        throw new RuntimeException($down);
    }
    $secure = mail_setting('smtp_secure', 'tls');
    $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://') . mail_setting('smtp_host') . ':' . (int) mail_setting('smtp_port', 587), $errno, $errstr, 10);
    if (!$fp) {
        $down = "Cannot connect to SMTP server: $errstr";
        throw new RuntimeException($down);
    }
    stream_set_timeout($fp, 15);
    $cmd = function ($line, $expect) use ($fp) {
        if ($line !== null) {
            fwrite($fp, $line . "\r\n");
        }
        $reply = '';
        while (($part = fgets($fp, 1024)) !== false) {
            $reply .= $part;
            if (isset($part[3]) && $part[3] === ' ') {
                break;
            }
        }
        if ((int) substr($reply, 0, 3) !== $expect) {
            throw new RuntimeException('SMTP error: ' . (trim($reply) ?: 'no reply'));
        }
    };
    try {
        $from = mail_setting('mail_from');
        $cmd(null, 220);
        $cmd('EHLO localhost', 250);
        if ($secure === 'tls') {
            $cmd('STARTTLS', 220);
            if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('SMTP TLS negotiation failed.');
            }
            $cmd('EHLO localhost', 250);
        }
        if (mail_setting('smtp_user') !== '') {
            $cmd('AUTH LOGIN', 334);
            $cmd(base64_encode(mail_setting('smtp_user')), 334);
            $cmd(base64_encode(mail_setting('smtp_pass')), 235);
        }
        $cmd("MAIL FROM:<$from>", 250);
        $cmd("RCPT TO:<$to>", 250);
        $cmd('DATA', 354);
        $enc = function ($s) {
            return '=?UTF-8?B?' . base64_encode(str_replace(["\r", "\n"], ' ', $s)) . '?=';
        };
        $headers = [
            'Date: ' . date('r'),
            'From: ' . $enc(mail_setting('mail_from_name', 'Workshop Secretariat')) . " <$from>",
            "To: <$to>",
            'Subject: ' . $enc($subject),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];
        $cmd(implode("\r\n", $headers) . "\r\n\r\n" . rtrim(chunk_split(base64_encode($body))) . "\r\n.", 250);
        fwrite($fp, "QUIT\r\n");
    } finally {
        fclose($fp);
    }
}
