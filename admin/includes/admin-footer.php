            </main>

            <footer class="border-t border-slate-200 bg-white px-4 py-3 text-body-sm text-slate-500 md:px-6">
                <div class="flex flex-col items-center justify-between gap-1 sm:flex-row">
                    <p>&copy; <?= date('Y') ?> Lapas Kelas IIA Subang — CMS v1.0</p>
                    <p>Aktivitas login terakhir: <?= e(waktu_id($user['last_login_at'] ?? null)) ?></p>
                </div>
            </footer>
        </div>
    </div>

    <script src="<?= e(asset('js/app.js')) ?>"></script>
    <script src="<?= e(asset('js/admin.js')) ?>"></script>
</body>

</html>
