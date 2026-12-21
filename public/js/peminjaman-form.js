(function () {
    var wadah = document.getElementById('items');
    var tombolTambah = document.getElementById('add-item');
    var templat = document.getElementById('item-template');
    if (!wadah || !tombolTambah || !templat) return;

    var index = wadah.querySelectorAll('.item-row').length;

    tombolTambah.addEventListener('click', function () {
        var html = templat.innerHTML.replace(/__INDEX__/g, String(index++));
        wadah.insertAdjacentHTML('beforeend', html);
    });

    wadah.addEventListener('click', function (e) {
        if (!e.target.matches('[data-remove]')) return;
        var baris = e.target.closest('.item-row');
        if (wadah.querySelectorAll('.item-row').length > 1) {
            baris.remove();
        }
    });
})();
