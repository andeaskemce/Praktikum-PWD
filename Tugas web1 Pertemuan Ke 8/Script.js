let buku = JSON.parse(localStorage.getItem("buku"));

if (buku == null) {
    buku = [
        {
            judul: "Laskar Pelangi",
            penulis: "Andrea Hirata",
            penerbit: "Bentang Pustaka",
            edisi: "Edisi 1",
            stok: 10
        },
        {
            judul: "Bumi",
            penulis: "Tere Liye",
            penerbit: "Gramedia",
            edisi: "Edisi 2",
            stok: 8
        }
    ];
}

let indexEdit = -1;

let form = document.getElementById("formBuku");

function tampilkanBuku() {

    let tabel = document.getElementById("dataBuku");

    tabel.innerHTML = "";

    for (let i = 0; i < buku.length; i++) {

        tabel.innerHTML += `
            <tr>
                <td>${i + 1}</td>
                <td>${buku[i].judul}</td>
                <td>${buku[i].penulis}</td>
                <td>${buku[i].penerbit}</td>
                <td>${buku[i].edisi}</td>
                <td>${buku[i].stok}</td>
                <td>
                    <button class="edit" onclick="editBuku(${i})">
                        Edit
                    </button>

                    <button class="hapus" onclick="hapusBuku(${i})">
                        Hapus
                    </button>
                </td>
            </tr>
        `;
    }

    localStorage.setItem("buku", JSON.stringify(buku));
}

// CREATE DAN UPDATE

form.addEventListener("submit", function(event) {

    event.preventDefault();

    let judul = document.getElementById("judul").value;
    let penulis = document.getElementById("penulis").value;
    let penerbit = document.getElementById("penerbit").value;
    let edisi = document.getElementById("edisi").value;
    let stok = document.getElementById("stok").value;

    let dataBaru = {
        judul: judul,
        penulis: penulis,
        penerbit: penerbit,
        edisi: edisi,
        stok: stok
    };

    if (indexEdit == -1) {

        buku.push(dataBaru);

        alert("Buku berhasil ditambahkan!");

    } else {

        buku[indexEdit] = dataBaru;

        alert("Data buku berhasil diperbarui!");

        indexEdit = -1;

        document.getElementById("tombol").innerHTML = "Tambah Buku";
    }

    form.reset();

    tampilkanBuku();

});

// MENGEDIT BUKU

function editBuku(index) {

    indexEdit = index;

    document.getElementById("judul").value = buku[index].judul;
    document.getElementById("penulis").value = buku[index].penulis;
    document.getElementById("penerbit").value = buku[index].penerbit;
    document.getElementById("edisi").value = buku[index].edisi;
    document.getElementById("stok").value = buku[index].stok;

    document.getElementById("tombol").innerHTML = "Simpan Perubahan";

}

// MENGHAPUS BUKU

function hapusBuku(index) {

    let konfirmasi = confirm("Apakah buku ingin dihapus?");

    if (konfirmasi == true) {

        buku.splice(index, 1);

        tampilkanBuku();

        alert("Buku berhasil dihapus!");

    }

}

// MENAMPILKAN DATA SAAT WEBSITE DIBUKA

tampilkanBuku();