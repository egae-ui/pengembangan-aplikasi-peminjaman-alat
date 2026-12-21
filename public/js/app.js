(function () {
    var sidebar  = document.getElementById('sidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    var btn      = document.getElementById('menuBtn');
    if (!sidebar || !backdrop || !btn) return;

    function setOpen(open) {
        sidebar.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-open', open);
        document.body.classList.toggle('menu-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    }

    btn.addEventListener('click', function () {
        setOpen(!sidebar.classList.contains('is-open'));
    });

    backdrop.addEventListener('click', function () { setOpen(false); });

    // Menutup menu setelah salah satu tautan dipilih
    sidebar.addEventListener('click', function (e) {
        if (e.target.closest('a')) setOpen(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
    });

    // Kembali ke layar lebar: pastikan menu tidak tertinggal terbuka
    var lebar = window.matchMedia('(min-width: 901px)');
    var tutupSaatLebar = function (e) { if (e.matches) setOpen(false); };
    if (lebar.addEventListener) { lebar.addEventListener('change', tutupSaatLebar); }
    else if (lebar.addListener) { lebar.addListener(tutupSaatLebar); }
})();
