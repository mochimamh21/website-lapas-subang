    </main>

    <footer class="w-full bg-primary-container pt-space-xl pb-space-lg text-surface no-print">
        <div class="container-site">
            <div class="grid grid-cols-1 gap-space-lg pb-space-xl md:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col gap-space-md">
                    <div class="flex items-center gap-space-sm">
                        <img src="<?= e($logo_url) ?>" alt="Logo <?= e($site_name) ?>" class="h-10 w-auto object-contain">
                        <span class="text-title-md font-title-md font-bold uppercase tracking-tight text-surface"><?= e($site_name) ?></span>
                    </div>
                    <p class="text-body-md text-surface-variant"><?= e(setting('footer_about', 'Satuan Kerja Pemasyarakatan berpredikat Wilayah Bebas dari Korupsi (WBK). Memberikan pelayanan pembinaan pemasyarakatan yang transparan, akuntabel, dan humanis.')) ?></p>
                    <span class="flex items-center gap-space-xs text-label-md font-label-md text-secondary-container">
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                        <span><?= e(setting('footer_badge', 'Standar Pelayanan Publik SPBE & ISO 9001:2015')) ?></span>
                    </span>
                </div>

                <div class="flex flex-col gap-space-sm">
                    <span class="text-title-md font-title-md uppercase tracking-wide text-secondary-container">
                        <?= e(setting('footer_title_kontak', 'Alamat & Kontak')) ?>
                    </span>
                    <p class="flex items-start gap-space-xs text-body-md text-surface-variant">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[18px] text-secondary-container">location_on</span>
                        <span><?= e(setting('contact_address', 'Jl. Veteran No. 1, Pasirkareumbi, Kec. Subang, Kabupaten Subang, Jawa Barat 41211')) ?></span>
                    </p>
                    <p class="flex items-center gap-space-xs text-body-md text-surface-variant">
                        <span class="material-symbols-outlined shrink-0 text-[18px] text-secondary-container">call</span>
                        <span><?= e(setting('contact_phone', '(0260) 411033 / 411034')) ?></span>
                    </p>
                    <p class="flex items-center gap-space-xs text-body-md text-surface-variant">
                        <span class="material-symbols-outlined shrink-0 text-[18px] text-secondary-container">mail</span>
                        <span><?= e(setting('contact_email', 'lapas.subang@kemenimipas.go.id')) ?></span>
                    </p>
                </div>

                <div class="flex flex-col gap-space-sm">
                    <span class="text-title-md font-title-md uppercase tracking-wide text-secondary-container">
                        <?= e(setting('footer_title_layanan', 'Layanan Prioritas')) ?>
                    </span>
                    <div class="flex flex-col gap-space-xs text-body-md">
                        <?php foreach (get_footer_links('layanan') as $link): ?>
                            <a href="<?= e(footer_link_url($link['url'])) ?>"
                               <?= $link['is_external'] ? 'target="_blank" rel="noopener"' : '' ?>
                               class="inline-flex items-center gap-1 text-surface-variant transition-colors hover:text-surface">
                                <?= e($link['label']) ?>
                                <?php if ($link['is_external']): ?>
                                    <span class="material-symbols-outlined text-[13px] opacity-70">open_in_new</span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                        <a href="<?= e(base_url('lacak-pengaduan.php')) ?>"
                           class="text-surface-variant transition-colors hover:text-surface">
                            Lacak Pengaduan
                        </a>
                    </div>
                </div>

                <div class="flex flex-col gap-space-sm">
                    <span class="text-title-md font-title-md uppercase tracking-wide text-secondary-container">
                        <?= e(setting('footer_title_tautan', 'Tautan Resmi')) ?>
                    </span>
                    <div class="flex flex-col gap-space-xs text-body-md">
                        <?php foreach (get_footer_links('tautan') as $link): ?>
                            <a href="<?= e(footer_link_url($link['url'])) ?>"
                               <?= $link['is_external'] ? 'target="_blank" rel="noopener"' : '' ?>
                               class="text-surface-variant transition-colors hover:text-surface">
                                <?= e($link['label']) ?>
                            </a>
                        <?php endforeach; ?>
                        <?php if (setting('instagram_url')): ?>
                            <a href="<?= e(setting('instagram_url')) ?>" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1 text-surface-variant transition-colors hover:text-surface">
                                Instagram <?= e(setting('instagram_handle', '')) ?>
                                <span class="material-symbols-outlined text-[13px] opacity-70">open_in_new</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center justify-between gap-space-md border-t border-white/10 pt-space-lg text-label-md font-label-md text-surface-variant md:flex-row">
                <p>&copy; <?= date('Y') ?> <?= e(setting('site_name', 'Lembaga Pemasyarakatan Kelas IIA Subang')) ?> — <?= e($site_org) ?>. <?= e(setting('footer_copyright', 'Hak Cipta Dilindungi.')) ?></p>
                <div class="flex items-center gap-space-md">
                    <span><?= e(setting('footer_note', 'Keamanan Informasi SPBE')) ?></span>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?= e(asset('js/app.js')) ?>"></script>
</body>

</html>
