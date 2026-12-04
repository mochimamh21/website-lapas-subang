<?php
/**
 * Pengiriman email via SMTP (tanpa library eksternal).
 * Konfigurasi dari settings: smtp_host, smtp_port, smtp_user, smtp_pass,
 * smtp_secure, smtp_from, smtp_from_name, mail_enabled.
 */

function mail_enabled(): bool
{
    return (bool) setting('mail_enabled', '0') && setting('smtp_host') && setting('smtp_user');
}

/**
 * Kirim email HTML via SMTP. Mengembalikan [ok, message].
 */
function mail_send(string $to, string $subject, string $bodyHtml, ?string $replyTo = null): array
{
    if (!mail_enabled()) {
        return [false, 'Email belum dikonfigurasi.'];
    }

    $host   = (string) setting('smtp_host');
    $port   = (int) setting('smtp_port', 587);
    $user   = (string) setting('smtp_user');
    $pass   = (string) setting('smtp_pass');
    $secure = strtolower((string) setting('smtp_secure', 'tls'));
    $from   = (string) setting('smtp_from', $user);
    $name   = (string) setting('smtp_from_name', setting('site_name', 'Lapas Subang'));

    $transport = $secure === 'ssl' ? 'ssl://' : '';
    $fp = @stream_socket_client($transport . $host . ':' . $port, $errno, $errstr, 20, STREAM_CLIENT_CONNECT);

    if (!$fp) {
        return [false, "Koneksi SMTP gagal: {$errstr} ({$errno})"];
    }
    stream_set_timeout($fp, 20);

    $read = static function () use ($fp): string {
        $data = '';
        while ($line = fgets($fp, 515)) {
            $data .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };

    $cmd = static function (string $command, array $expect) use ($fp, $read): array {
        fwrite($fp, $command . "\r\n");
        $resp = $read();
        return [in_array((int) substr($resp, 0, 3), $expect, true), $resp];
    };

    $read();

    if ($secure !== 'ssl') {
        [$ok, $resp] = $cmd('EHLO ' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), [250]);
        if (!$ok) {
            fclose($fp);
            return [false, 'EHLO gagal: ' . trim($resp)];
        }
        if ($secure === 'tls') {
            [$ok, $resp] = $cmd('STARTTLS', [220]);
            if (!$ok) {
                fclose($fp);
                return [false, 'STARTTLS gagal: ' . trim($resp)];
            }
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($fp);
                return [false, 'Negosiasi TLS gagal.'];
            }
            $cmd('EHLO ' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), [250]);
        }
    }

    [$ok, $resp] = $cmd('AUTH LOGIN', [334]);
    if (!$ok) {
        fclose($fp);
        return [false, 'AUTH LOGIN gagal: ' . trim($resp)];
    }
    $cmd(base64_encode($user), [334]);
    [$ok, $resp] = $cmd(base64_encode($pass), [235]);
    if (!$ok) {
        fclose($fp);
        return [false, 'Autentikasi gagal. Periksa username/password SMTP.'];
    }

    [$ok, $resp] = $cmd('MAIL FROM:<' . $from . '>', [250]);
    if (!$ok) {
        fclose($fp);
        return [false, 'MAIL FROM ditolak: ' . trim($resp)];
    }
    [$ok, $resp] = $cmd('RCPT TO:<' . $to . '>', [250, 251]);
    if (!$ok) {
        fclose($fp);
        return [false, 'RCPT TO ditolak: ' . trim($resp)];
    }
    [$ok, $resp] = $cmd('DATA', [354]);
    if (!$ok) {
        fclose($fp);
        return [false, 'DATA ditolak: ' . trim($resp)];
    }

    $headers = [
        'From: =?UTF-8?B?' . base64_encode($name) . '?= <' . $from . '>',
        'To: <' . $to . '>',
        'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
        'Date: ' . date('r'),
    ];
    if ($replyTo) {
        $headers[] = 'Reply-To: <' . $replyTo . '>';
    }

    $data = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($bodyHtml), 76, "\r\n");

    [$ok, $resp] = $cmd($data . '.', [250]);
    fclose($fp);

    return $ok ? [true, 'Email terkirim.'] : [false, 'Pengiriman ditolak: ' . trim($resp)];
}

/**
 * Kirim email HTML dengan template dasar.
 */
function mail_send_template(string $to, string $subject, string $contentHtml): array
{
    $site = setting('site_name', 'Lapas Kelas IIA Subang');

    $html = '<!DOCTYPE html><html><head><meta charset="utf-8"></head>'
        . '<body style="margin:0;padding:0;background:#f2f4f7;font-family:Arial,sans-serif">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f4f7;padding:24px 0">'
        . '<tr><td align="center">'
        . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;max-width:600px">'
        . '<tr><td style="background:#0f254a;padding:20px 24px">'
        . '<div style="font-size:13px;letter-spacing:1px;color:#fed65b;font-weight:bold;text-transform:uppercase">' . e($site) . '</div>'
        . '<div style="font-size:11px;color:#c5c6cf">Kementerian Imigrasi dan Pemasyarakatan RI</div>'
        . '</td></tr>'
        . '<tr><td style="padding:24px;color:#191c1e;font-size:14px;line-height:1.6">' . $contentHtml . '</td></tr>'
        . '<tr><td style="background:#f7f9fc;padding:16px 24px;color:#64748b;font-size:11px;text-align:center">'
        . 'Email otomatis. Jangan balas pesan ini.<br>'
        . e(setting('contact_address', 'Jl. Veteran No. 1, Subang'))
        . '</td></tr>'
        . '</table></td></tr></table></body></html>';

    return mail_send($to, $subject, $html);
}

/**
 * Uji konfigurasi SMTP dengan mengirim email percobaan.
 */
function mail_test(string $to): array
{
    return mail_send_template(
        $to,
        'Uji Konfigurasi Email',
        '<p>Selamat, konfigurasi SMTP Anda <strong>berhasil</strong>.</p>'
        . '<p>Email ini dikirim otomatis oleh sistem ' . e(setting('site_name', 'Lapas Subang')) . '.</p>'
    );
}

/**
 * Bangun URL reset password.
 */
function password_reset_url(string $token): string
{
    return base_url('admin/reset-password.php?token=' . urlencode($token));
}

/**
 * Buat token reset password untuk pengguna (berlaku 60 menit).
 * Mengembalikan token mentah (hanya sekali tampil).
 */
function password_reset_create(int $userId): ?string
{
    $token = bin2hex(random_bytes(32));
    $hash  = hash('sha256', $token);

    // bersihkan token lama yang belum dipakai
    db_delete('password_resets', 'user_id = ? AND used_at IS NULL', [$userId]);

    db_insert('password_resets', [
        'user_id'    => $userId,
        'token_hash' => $hash,
        'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    return $token;
}

/**
 * Validasi token reset. Mengembalikan baris reset atau null.
 */
function password_reset_find(string $token): ?array
{
    if ($token === '' || strlen($token) !== 64) {
        return null;
    }

    $row = fetch_one(
        'SELECT * FROM password_resets WHERE token_hash = ? AND used_at IS NULL LIMIT 1',
        [hash('sha256', $token)]
    );

    if (!$row) {
        return null;
    }
    if (strtotime($row['expires_at']) < time()) {
        return null;
    }

    return $row;
}

/**
 * Tandai token sudah dipakai.
 */
function password_reset_consume(int $resetId): void
{
    db_update('password_resets', ['used_at' => date('Y-m-d H:i:s')], 'id = :wid', ['wid' => $resetId]);
}
