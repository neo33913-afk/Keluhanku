document.addEventListener('DOMContentLoaded', function () {

    // 1. Sidebar di layar kecil: buka lewat tombol menu, tutup lewat latar gelap atau tombol Esc
    var tombolMenu = document.getElementById('btnMenu');
    var latar = document.getElementById('sidebarOverlay');
    function tutupSidebar() { document.body.classList.remove('sidebar-open'); }
    if (tombolMenu) {
        tombolMenu.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-open');
        });
    }
    if (latar) { latar.addEventListener('click', tutupSidebar); }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { tutupSidebar(); }
    });

    // 2. Notifikasi berhasil hilang sendiri (atribut data-auto-dismiss="milidetik")
    document.querySelectorAll('[data-auto-dismiss]').forEach(function (el) {
        var waktu = parseInt(el.getAttribute('data-auto-dismiss'), 10) || 5000;
        setTimeout(function () { bootstrap.Alert.getOrCreateInstance(el).close(); }, waktu);
    });

    // 3. Tombol lihat/sembunyikan password: <button data-toggle-password="#idInput">
    document.querySelectorAll('[data-toggle-password]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var input = document.querySelector(tombol.getAttribute('data-toggle-password'));
            if (!input) { return; }
            var tampil = (input.type === 'password');
            input.type = tampil ? 'text' : 'password';
            tombol.querySelector('i').className = 'bi ' + (tampil ? 'bi-eye-slash' : 'bi-eye');
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // 4. Modal konfirmasi: <form data-confirm="Pesan konfirmasi">
    var modalEl = document.getElementById('modalKonfirmasi');
    if (modalEl) {
        var modal = new bootstrap.Modal(modalEl);
        var formTertunda = null;

document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.hasAttribute || !form.hasAttribute('data-confirm')) { return; }
            if (form.dataset.sudahKonfirmasi) { return; }
            e.preventDefault();
            formTertunda = form;
            document.getElementById('modalKonfirmasiPesan').textContent = form.getAttribute('data-confirm');
            modal.show();
        });

        document.getElementById('modalKonfirmasiYa').addEventListener('click', function () {
            if (formTertunda) {
                formTertunda.dataset.sudahKonfirmasi = '1';
                formTertunda.submit();
            }
        });
    }

    // 5. Cegah form terkirim dua kali: tombol kirim dinonaktifkan setelah form dikirim
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            // Pengecekan dilakukan setelah semua pendengar selesai, supaya form yang
            // sedang menunggu konfirmasi modal tidak ikut dinonaktifkan.
            setTimeout(function () {
                if (e.defaultPrevented) { return; }
                form.querySelectorAll('button[type="submit"]').forEach(function (tombol) { tombol.disabled = true; });
            }, 0);
        });
    });
    // Jika halaman dibuka lewat tombol Back, aktifkan lagi tombolnya
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            document.querySelectorAll('button[type="submit"]').forEach(function (tombol) { tombol.disabled = false; });
        }
    });

    // 6. Pratinjau foto sebelum upload: <input type="file" data-preview="#idKotak">
    //    (pemeriksaan di sini hanya petunjuk; pemeriksaan sebenarnya tetap di server)
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        var kotak = document.querySelector(input.getAttribute('data-preview'));
        if (!kotak) { return; }

        input.addEventListener('change', function () {
            kotak.innerHTML = '';
            var file = input.files[0];
            if (!file) { kotak.classList.add('d-none'); return; }

            var pesan = '';
            if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
                pesan = 'Format harus JPG, PNG, atau WEBP.';
            } else if (file.size > 2 * 1024 * 1024) {
                pesan = 'Ukuran foto melebihi 2 MB.';
            }

            if (pesan) {
                input.value = '';
                kotak.innerHTML = '<div class="text-danger small"><i class="bi bi-exclamation-circle"></i> ' + pesan + '</div>';
                kotak.classList.remove('d-none');
                return;
            }

            var gambar = document.createElement('img');
            gambar.alt = 'Pratinjau foto bukti';
            gambar.src = URL.createObjectURL(file);
            gambar.onload = function () { URL.revokeObjectURL(gambar.src); };
            kotak.appendChild(gambar);

            var info = document.createElement('div');
            info.className = 'small text-muted mt-1';
            info.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
            kotak.appendChild(info);

            kotak.classList.remove('d-none');
        });
    });
});