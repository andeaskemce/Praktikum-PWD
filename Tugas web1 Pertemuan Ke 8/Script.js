const tombolFormTambah = document.getElementById('tombol-form-tambah');
const formTambahBuku = document.getElementById('form-tambah-buku');
const popupEdit = document.getElementById('popup-edit');
const tutupPopup = document.getElementById('tutup-popup');
const filterBuku = document.getElementById('filter-buku');

tombolFormTambah.onclick = function () {
    formTambahBuku.classList.toggle('tutup');
};

document.querySelectorAll('.btn-ubah').forEach(function (btn) {
    btn.onclick = function () {
        document.getElementById('field-id').value = this.getAttribute('data-id');
        document.getElementById('field-judul').value = this.getAttribute('data-judul');
        document.getElementById('field-edisi').value = this.getAttribute('data-edisi');
        document.getElementById('field-stok').value = this.getAttribute('data-stok');
        popupEdit.classList.add('buka');
    };
});

tutupPopup.onclick = function () {
    popupEdit.classList.remove('buka');
};

popupEdit.onclick = function (event) {
    if (event.target === popupEdit) {
        popupEdit.classList.remove('buka');
    }
};

filterBuku.onkeyup = function () {
    let cari = this.value.toLowerCase();
    let rows = document.querySelectorAll('#data-buku tr');

    rows.forEach(function (tr) {
        if (tr.querySelector('.kosong')) return;
        let isi = tr.innerText.toLowerCase();
        tr.style.display = isi.indexOf(cari) > -1 ? '' : 'none';
    });
};