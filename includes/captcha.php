<?php
/**
 * CAPTCHA berbasis sesi (operasi hitung).
 * Tidak memerlukan GD/ekstensi tambahan — cocok untuk shared hosting.
 */

/**
 * Buat soal captcha baru, simpan jawaban di sesi, kembalikan soalnya.
 */
function captcha_generate(): string
{
    session_start_safe();

    $a  = random_int(2, 9);
    $b  = random_int(2, 9);
    $op = random_int(0, 1) === 0 ? '+' : 'x';

    $_SESSION['captcha'] = [
        'answer'  => $op === '+' ? $a + $b : $a * $b,
        'expires' => time() + 600, // 10 menit
    ];

    return $op === '+' ? "{$a} + {$b}" : "{$a} × {$b}";
}

/**
 * Render field captcha siap pakai di dalam form.
 * Setiap pemanggilan membuat soal baru.
 */
function captcha_field(): string
{
    $question = captcha_generate();

    return '<div class="flex flex-col gap-1.5">'
        . '<label for="captcha" class="field-label">Verifikasi <span class="text-danger">*</span></label>'
        . '<div class="flex items-center gap-2">'
        . '<span class="flex h-11 select-none items-center rounded-lg border border-slate-300 bg-surface-container px-4 font-mono text-title-md font-bold tracking-widest text-primary-container">'
        . e($question) . ' = ?'
        . '</span>'
        . '<input type="text" id="captcha" name="captcha" inputmode="numeric" autocomplete="off" required'
        . ' class="field-input max-w-[120px] tabular" placeholder="..." maxlength="4">'
        . '</div>'
        . '<p class="field-hint">Jawab operasi hitung di atas untuk mencegah spam.</p>'
        . '</div>';
}

/**
 * Verifikasi jawaban captcha. Sesi captcha selalu dihapus setelah dicek.
 */
function captcha_verify($input): bool
{
    session_start_safe();

    $c = $_SESSION['captcha'] ?? null;
    unset($_SESSION['captcha']);

    if (!$c || ($c['expires'] ?? 0) < time()) {
        return false;
    }

    return (int) $input === (int) $c['answer'];
}
