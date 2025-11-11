<?php
// koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "app");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// tambah data
if (isset($_POST['tambah'])) {
    $id_kegiatan = $_POST['id_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $deskripsi = $_POST['deskripsi'];

    // upload file
    $file_name = $_FILES['file']['name'];
    $tmp_name = $_FILES['file']['tmp_name'];
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);
    move_uploaded_file($tmp_name, $target_dir . $file_name);

    mysqli_query($koneksi, "INSERT INTO galeri (id_kegiatan, tanggal, deskripsi, file) 
                            VALUES ('$id_kegiatan','$tanggal','$deskripsi','$file_name')");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $q = mysqli_query($koneksi, "SELECT file FROM galeri WHERE id_dokumentasi='$id'");
    $r = mysqli_fetch_assoc($q);
    if ($r && file_exists("uploads/" . $r['file'])) {
        unlink("uploads/" . $r['file']);
    }

    mysqli_query($koneksi, "DELETE FROM galeri WHERE id_dokumentasi='$id'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ambil data untuk edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM galeri WHERE id_dokumentasi='$id'");
    $edit = mysqli_fetch_assoc($result);
}

// update data
if (isset($_POST['update'])) {
    $id_dokumentasi = $_POST['id_dokumentasi'];
    $id_kegiatan = $_POST['id_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $deskripsi = $_POST['deskripsi'];

    if (!empty($_FILES['file']['name'])) {
        $file_name = $_FILES['file']['name'];
        $tmp_name = $_FILES['file']['tmp_name'];
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        move_uploaded_file($tmp_name, $target_dir . $file_name);

        $q = mysqli_query($koneksi, "SELECT file FROM galeri WHERE id_dokumentasi='$id_dokumentasi'");
        $r = mysqli_fetch_assoc($q);
        if ($r && file_exists("uploads/" . $r['file'])) {
            unlink("uploads/" . $r['file']);
        }

        mysqli_query($koneksi, "UPDATE galeri SET 
            id_kegiatan='$id_kegiatan',
            tanggal='$tanggal',
            deskripsi='$deskripsi',
            file='$file_name'
            WHERE id_dokumentasi='$id_dokumentasi'");
    } else {
        mysqli_query($koneksi, "UPDATE galeri SET 
            id_kegiatan='$id_kegiatan',
            tanggal='$tanggal',
            deskripsi='$deskripsi'
            WHERE id_dokumentasi='$id_dokumentasi'");
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Galeri Kegiatan</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4eee3;
    margin: 40px;
    color: #4e342e;
}
h2 {
    text-align: center;
    color: #3e2723;
    background: #d7ccc8;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
table {
    border-collapse: collapse;
    width: 100%;
    background: #fff8f0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    border-radius: 6px;
    overflow: hidden;
}
th, td {
    padding: 10px;
    border: 1px solid #d7ccc8;
    text-align: center;
}
th {
    background: #795548;
    color: #fff;
}
form {
    background: #fff8f0;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
input, textarea {
    padding: 8px;
    width: 100%;
    margin-bottom: 10px;
    border: 1px solid #a1887f;
    border-radius: 4px;
    background: #fdfaf6;
}
input:focus, textarea:focus {
    border-color: #795548;
    outline: none;
}
button {
    padding: 8px 15px;
    background: #6d4c41;
    color: #fff;
    border: none;
    cursor: pointer;
    border-radius: 4px;
}
button:hover {
    background: #5d4037;
}
a {
    color: #6d4c41;
    text-decoration: none;
    font-weight: bold;
}
a:hover {
    text-decoration: underline;
}
img {
    width: 100px;
    border-radius: 4px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.2);
}
</style>
</head>
<body>

<h2>Data Galeri Kegiatan</h2>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="id_dokumentasi" value="<?= $edit['id_dokumentasi'] ?? '' ?>">
    <label>ID Kegiatan:</label>
    <input type="text" name="id_kegiatan" required value="<?= $edit['id_kegiatan'] ?? '' ?>">
    <label>Tanggal:</label>
    <input type="date" name="tanggal" required value="<?= $edit['tanggal'] ?? '' ?>">
    <label>Deskripsi:</label>
    <textarea name="deskripsi" required><?= $edit['deskripsi'] ?? '' ?></textarea>
    <label>File:</label>
    <input type="file" name="file" <?= $edit ? '' : 'required' ?>>
    <?php if ($edit && $edit['file']): ?>
        <p>File saat ini: <a href="uploads/<?= $edit['file'] ?>" target="_blank"><?= $edit['file'] ?></a></p>
    <?php endif; ?>
    <?php if ($edit): ?>
        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="<?= $_SERVER['PHP_SELF'] ?>">Batal</a>
    <?php else: ?>
        <button type="submit" name="tambah">Tambah</button>
    <?php endif; ?>
</form>

<table>
    <tr>
        <th>No</th>
        <th>ID Dokumentasi</th>
        <th>ID Kegiatan</th>
        <th>Tanggal</th>
        <th>Deskripsi</th>
        <th>File</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    $data = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY tanggal DESC");
    while ($d = mysqli_fetch_array($data)) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $d['id_dokumentasi']; ?></td>
        <td><?= $d['id_kegiatan']; ?></td>
        <td><?= $d['tanggal']; ?></td>
        <td><?= $d['deskripsi']; ?></td>
        <td>
            <?php if (!empty($d['file'])): ?>
                <img src="uploads/<?= $d['file']; ?>" alt="gambar">
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
        <td>
            <a href="?edit=<?= $d['id_dokumentasi']; ?>">Edit</a> |
            <a href="?hapus=<?= $d['id_dokumentasi']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
