<?php
/**
 * Integrasi WhatsApp via Fonnte (https://fonnte.com).
 * Token disimpan di settings dengan kunci `fonnte_token`.
 */

/**
 * Cek apakah integrasi WA aktif.
 */
function wa_enabled(): bool
{
    return (bool) setting('fonnte_enabled', '0') && setting('fonnte_token');
}

/**
 * Normalisasi nomor Indonesia ke format 62xxxxxxxxxx.
 */
function wa_normalize(?string $phone): string
{
    $digits = preg_replace('/\D+/', '', (string) $phone);

    if ($digits === '') {
        return '';
    }
    if (str_starts_with($digits, '62')) {
        return $digits;
    }
    if (str_starts_with($digits, '0')) {
        return '62' . substr($digits, 1);
    }
    if (str_starts_with($digits, '8')) {
        return '62' . $digits;
    }
    return $digits;
}

/**
 * Kirim pesan WhatsApp melalui Fonnte.
 * Mengembalikan array [ok, message].
 */
function wa_send(string $target, string $message): array
{
    $token = (string) setting('fonnte_token', '');

    if ($token === '') {
        return [false, 'Token Fonnte belum diatur.'];
    }

    $target = wa_normalize($target);
    if ($target === '') {
        return [false, 'Nomor tujuan tidak valid.'];
    }

    $payload = http_build_query([
        'target'      => $target,
        'message'     => $message,
        'countryCode' => '62',
    ]);

    $ch = curl_init('https://api.fonnte.com/send');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Authorization: ' . $token],
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response = curl_exec($ch);
    $errno    = curl_errno($ch);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($errno) {
        return [false, 'Koneksi gagal: ' . $error];
    }

    $json = json_decode((string) $response, true);

    if (!is_array($json)) {
        return [false, 'Respons tidak dikenali: ' . substr((string) $response, 0, 120)];
    }

    if (!empty($json['status'])) {
        return [true, 'Terkirim.'];
    }

    $reason = $json['reason'] ?? ($json['detail'] ?? 'Gagal mengirim');
    return [false, (string) $reason];
}

/**
 * Template pesan untuk berbagai kejadian.
 */
function wa_message(string $event, array $data = []): string
{
    $site = setting('site_name', 'Lapas Kelas IIA Subang');

    return match ($event) {
        'complaint_received' => "Halo {$data['nama']},\n\n"
            . "Laporan Anda telah kami terima di {$site}.\n\n"
            . "Kode Laporan: *{$data['kode']}*\n"
            . "Jenis: {$data['tipe']}\n"
            . "Judul: {$data['judul']}\n\n"
            . "Pantau status laporan melalui tautan berikut:\n"
            . "{$data['url']}\n\n"
            . "Simpan kode ini. Jangan bagikan kepada orang lain.\n"
            . "Layanan ini gratis dan bebas pungli.",

        'complaint_updated' => "Halo {$data['nama']},\n\n"
            . "Status laporan *{$data['kode']}* telah diperbarui.\n\n"
            . "Status: *{$data['status']}*\n"
            . ($data['tanggapan'] ? "Tanggapan: {$data['tanggapan']}\n\n" : "\n")
            . "Lihat detail: {$data['url']}",

        default => $data['message'] ?? '',
    };
}

/**
 * Kirim notifikasi WA untuk pengaduan, lalu catat hasilnya.
 */
function wa_notify_complaint(array $complaint, string $event = 'complaint_received'): void
{
    if (!wa_enabled() || empty($complaint['no_hp'])) {
        return;
    }

    $url = base_url('lacak-pengaduan.php?token=' . urlencode((string) $complaint['token']));

    $message = wa_message($event, [
        'nama'      => $complaint['is_rahasia'] ? 'Pelapor' : $complaint['nama'],
        'kode'      => $complaint['kode_laporan'],
        'tipe'      => strtoupper((string) $complaint['tipe']),
        'judul'     => $complaint['judul'],
        'status'    => badge_status_complaint($complaint['status'])['label'],
        'tanggapan' => $complaint['tanggapan'] ?? '',
        'url'       => $url,
    ]);

    [$ok, $info] = wa_send($complaint['no_hp'], $message);

    try {
        db_update('complaints', [
            'wa_sent_at' => $ok ? date('Y-m-d H:i:s') : null,
            'wa_error'   => $ok ? null : $info,
        ], 'id = :wid', ['wid' => $complaint['id']]);
    } catch (Throwable $e) {
        // abaikan kegagalan pencatatan
    }
}
