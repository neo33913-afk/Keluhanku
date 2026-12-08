<?php
// Penutup halaman. Pasangan dari header.php
$layout = $layout ?? 'app';
?>
<?php if ($layout === 'app'): ?>
        </main>
        <footer class="app-footer">&copy; <?= date('Y') ?> KELUHANKU &middot; <?= e(NAMA_SEKOLAH) ?></footer>
    </div><!-- .app-main -->
</div><!-- .app-shell -->

<!-- Modal konfirmasi umum: dipakai form yang punya atribut data-confirm="pesan" -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="modalKonfirmasiJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4">
                <div class="modal-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <h2 class="fs-5 mb-2" id="modalKonfirmasiJudul">Konfirmasi tindakan</h2>
                <p class="mb-0 text-muted" id="modalKonfirmasiPesan">Apakah Anda yakin?</p>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-forest" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="modalKonfirmasiYa">Ya, lanjutkan</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>