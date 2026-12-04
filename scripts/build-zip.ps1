# =====================================================================
# Membuat ZIP siap upload ke Hostinger.
# Pemakaian: powershell -ExecutionPolicy Bypass -File scripts\build-zip.ps1
# Hasil: lapas-subang.zip di root project
# =====================================================================

$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $PSScriptRoot
$tmp  = Join-Path $env:TEMP 'lapas-deploy'
$zip  = Join-Path $root 'lapas-subang.zip'

Write-Host '== Menyiapkan ZIP deploy ==' -ForegroundColor Cyan

# --- periksa config ---
$cfgPath = Join-Path $root 'config\config.php'
$cfg = Get-Content $cfgPath -Raw
$issues = @()

if ($cfg -notmatch "define\('DB_DRIVER',\s*'mysql'\)") {
    $driverNow = '?'
    if ($cfg -match "define\('DB_DRIVER',\s*'([^']*)'\)") { $driverNow = $matches[1] }
    $issues += "DB_DRIVER masih '" + $driverNow + "', ubah ke mysql"
}
if ($cfg -match "define\('DB_PASS',\s*'ISI_PASSWORD") {
    $issues += 'DB_PASS masih placeholder, isi password database dari hPanel'
}
if ($cfg -notmatch "define\('BASE_URL',\s*'https://lpsubang\.com'\)") {
    $issues += 'BASE_URL belum https://lpsubang.com'
}
if ($cfg -match "define\('APP_DEBUG',\s*true\s*\)") {
    $issues += 'APP_DEBUG masih true, sebaiknya false di produksi'
}

if ($issues.Count -gt 0) {
    Write-Host ''
    Write-Host 'PERINGATAN - config belum siap produksi:' -ForegroundColor Red
    foreach ($i in $issues) { Write-Host ('  - ' + $i) -ForegroundColor Yellow }
    Write-Host ''
    Write-Host 'Edit config/config.php lalu jalankan skrip ini lagi.' -ForegroundColor Yellow
    Write-Host '(ZIP tetap dibuat, tapi website akan error setelah di-upload)' -ForegroundColor DarkGray
    Write-Host ''
} else {
    Write-Host 'Config: siap produksi (mysql, lpsubang.com, debug off)' -ForegroundColor Green
}

# --- siapkan folder sementara ---
if (Test-Path $tmp) { Remove-Item $tmp -Recurse -Force }
New-Item $tmp -ItemType Directory | Out-Null

# --- folder yang dilewati ---
$excludeDirs = @('node_modules', 'scripts', 'src', '.git', '.vscode', '_scratch')

# --- file yang dilewati ---
$excludeFiles = @(
    'lapas.sqlite', 'schema.sqlite.sql', 'seed-sqlite.php',
    'package.json', 'package-lock.json', 'tailwind.config.js',
    'lapas-subang.zip', 'config.production.php.bak',
    '_header_ref.html', '_footer_ref.html'
)

# --- salin file ---
# Semua *.zip di root dilewati (bukan cuma nama output) agar ZIP versi
# sebelumnya yang masih ada di folder tidak ikut terbungkus di dalamnya.
Get-ChildItem $root -Force | ForEach-Object {
    if ($_.PSIsContainer) {
        if ($excludeDirs -notcontains $_.Name) {
            Copy-Item $_.FullName $tmp -Recurse -Force
        }
    } else {
        if ($excludeFiles -notcontains $_.Name -and $_.Extension -ne '.zip') {
            Copy-Item $_.FullName $tmp -Force
        }
    }
}

# --- bersihkan artefak uji di uploads ---
foreach ($sub in @('ktp', 'qr', 'media', 'lampiran', 'surat', 'branding')) {
    $path = Join-Path $tmp ('uploads\' + $sub)
    if (Test-Path $path) {
        Get-ChildItem $path -File -ErrorAction SilentlyContinue |
            Remove-Item -Force -ErrorAction SilentlyContinue
    }
}

# --- hapus cache library QR ---
$qrCache = Join-Path $tmp 'includes\vendor\phpqrcode\cache'
if (Test-Path $qrCache) {
    Remove-Item $qrCache -Recurse -Force
    New-Item $qrCache -ItemType Directory -Force | Out-Null
}
$qrTemp = Join-Path $tmp 'includes\vendor\phpqrcode\temp'
if (Test-Path $qrTemp) {
    Get-ChildItem $qrTemp -File -ErrorAction SilentlyContinue |
        Remove-Item -Force -ErrorAction SilentlyContinue
}

# --- hapus sisa file development ---
foreach ($f in @(
    'database\lapas.sqlite',
    'database\schema.sqlite.sql',
    'database\seed-sqlite.php',
    'config\config.production.php.bak'
)) {
    $p = Join-Path $tmp $f
    if (Test-Path $p) { Remove-Item $p -Force }
}

# --- paksa config DI SALINAN ke mode produksi ---
$tmpCfg = Join-Path $tmp 'config\config.php'
if (Test-Path $tmpCfg) {
    $c = Get-Content $tmpCfg -Raw
    $c = $c -replace "define\('DB_DRIVER',\s*'[^']*'\);", "define('DB_DRIVER', 'mysql');"
    $c = $c -replace "define\('BASE_URL',\s*'[^']*'\);", "define('BASE_URL', 'https://lpsubang.com');"
    $c = $c -replace "define\('APP_DEBUG',\s*(true|false)\s*\);", "define('APP_DEBUG', false);"
    [System.IO.File]::WriteAllText($tmpCfg, $c, (New-Object System.Text.UTF8Encoding $false))
    Write-Host 'Config di ZIP: DB_DRIVER=mysql, BASE_URL=https://lpsubang.com' -ForegroundColor Green
}

# --- buat ZIP manual (separator selalu /) ---
if (Test-Path $zip) { Remove-Item $zip -Force }

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$zipStream = [System.IO.File]::Open($zip, [System.IO.FileMode]::Create)
$archive = New-Object System.IO.Compression.ZipArchive($zipStream, [System.IO.Compression.ZipArchiveMode]::Create)

$baseLen = $tmp.Length + 1
$entries = 0

Get-ChildItem $tmp -Recurse -File | ForEach-Object {
    $relative = $_.FullName.Substring($baseLen).Replace('\', '/')
    $entry = $archive.CreateEntry($relative, [System.IO.Compression.CompressionLevel]::Optimal)
    $entryStream = $entry.Open()
    $fileStream = [System.IO.File]::OpenRead($_.FullName)
    $fileStream.CopyTo($entryStream)
    $fileStream.Close()
    $entryStream.Close()
    $entries++
}

$archive.Dispose()
$zipStream.Close()

# --- verifikasi separator ---
$check = [System.IO.Compression.ZipFile]::OpenRead($zip)
$badSeparator = ($check.Entries | Where-Object { $_.FullName -match '\\' }).Count
$check.Dispose()

if ($badSeparator -gt 0) {
    Write-Host ('PERINGATAN: ' + $badSeparator + ' entri memakai backslash!') -ForegroundColor Red
} else {
    Write-Host 'Separator path: OK (semua memakai /)' -ForegroundColor Green
}

# --- ringkasan ---
$size = [math]::Round((Get-Item $zip).Length / 1MB, 2)

Write-Host ''
Write-Host ('Selesai: ' + $zip) -ForegroundColor Green
Write-Host ('  File  : ' + $entries)
Write-Host ('  Ukuran: ' + $size + ' MB')
Write-Host ''
Write-Host 'Langkah selanjutnya:' -ForegroundColor Yellow
Write-Host '  1. Upload lapas-subang.zip ke public_html via File Manager'
Write-Host '  2. Extract di dalam public_html'
Write-Host '  3. Import database/schema.sql lalu database/seed.sql'
Write-Host '  4. Set permission uploads/ ke 755'
Write-Host '  5. Baca HOSTING.md untuk detail lengkap'
Write-Host ''

Remove-Item $tmp -Recurse -Force -ErrorAction SilentlyContinue
