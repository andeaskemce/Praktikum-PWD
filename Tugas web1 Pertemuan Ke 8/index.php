<?php
session_start();

if (!isset($_SESSION['koleksi_buku'])) {$_SESSION['koleksi_buku'] = [
        ['id' => 1, 'judul' => 'Pemrograman Web Dasar', 'edisi' => 'Edisi 1', 'stok' => 10],
        ['id' => 2, 'judul' => 'Basis Data', 'edisi' => 'Edisi 2', 'stok' => 6],
        ['id' => 3, 'judul' => 'Struktur Data', 'edisi' => 'Edisi 1', 'stok' => 8],
    ];
}

if (isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $edisi = trim($_POST['edisi']);
    $stok = (int)$_POST['stok'];

    if ($judul != '' && $edisi != '') {$id_baru = empty($_SESSION['koleksi_buku']) ? 1 : max(array_column($_SESSION['koleksi_buku'], 'id')) + 1;
        $_SESSION['koleksi_buku'][] = [
            'id' => $id_baru,
            'judul' => $judul,
            'edisi' => $edisi,
            'stok' => $stok < 0 ? 0 :$stok
        ];
    }
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan_edit'])) {
    $id = (int)$_POST['id'];
    $edisi = trim($_POST['edisi']);
    $stok = (int)$_POST['stok'];

    foreach ($_SESSION['koleksi_buku'] as &$item) {
        if ($item['id'] ==$id) {
            $item['edisi'] =$edisi;
            $item['stok'] = $stok < 0 ? 0 :$stok;
            break;
        }
    }
    unset($item);
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $_SESSION['koleksi_buku'] = array_values(array_filter($_SESSION['koleksi_buku'], function($item) use ($id) {
        return $item['id'] !=$id;
    }));
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="halaman">
    <h1>Daftar Buku</h1>

    <div class="aksi-atas">
        <button type="button" id="tombol-form-tambah" class="link-aksi">+ Tambah Buku</button>
        <input type="text" id="filter-buku" placeholder="Cari judul...">
    </div>

    <form method="POST" action="" id="form-tambah-buku" class="form-polos tutup">
        <input type="text" name="judul" placeholder="Judul buku" required>
        <input type="text" name="edisi" placeholder="Edisi" required>
        <input type="number" name="stok" placeholder="Stok" min="0" value="1" required>
        <button type="submit" name="tambah" class="btn-simpan">Simpan</button>
    </form>

    <table class="tabel-buku">
        <thead>
            <tr>
                <th>No.</th>
                <th>Judul</th>
                <th>Edisi</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="data-buku">
            <?php if (empty($_SESSION['koleksi_buku'])): ?>
                <tr>
                    <td colspan="5" class="kosong">Belum ada buku.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($_SESSION['koleksi_buku'] as$b): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($b['judul']); ?></td>
                        <td><?= htmlspecialchars($b['edisi']); ?></td>
                        <td><?= $b['stok']; ?></td>
                        <td>
                            <button type="button" class="btn-ubah"
                                data-id="<?= $b['id']; ?>"
                                data-judul="<?= htmlspecialchars($b['judul']); ?>"
                                data-edisi="<?= htmlspecialchars($b['edisi']); ?>"
                                data-stok="<?= $b['stok']; ?>">Edit</button>
                            <a href="?hapus=<?= $b['id']; ?>" class="btn-buang"
                               onclick="return confirm('Hapus buku ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="popup-edit" class="popup-bg tutup">
    <div class="popup-box">
        <h3>Edit Buku</h3>
        <form method="POST" action="">
            <input type="hidden" name="id" id="field-id">
            <label>Judul</label>
            <input type="text" id="field-judul" disabled>

            <label>Edisi</label>
            <input type="text" name="edisi" id="field-edisi" required>

            <label>Stok</label>
            <input type="number" name="stok" id="field-stok" min="0" required>

            <div class="popup-tombol">
                <button type="button" id="tutup-popup" class="btn-batal">Batal</button>
                <button type="submit" name="simpan_edit" class="btn-simpan">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>