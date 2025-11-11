<?php
include '../conf/config.php';

// tambah data
if (isset($_POST['tambah'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_kegiatan = $_POST['id_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $materi = $_POST['materi'];
    $pembimbing = $_POST['pembimbing'];

    mysqli_query($koneksi, "INSERT INTO kegiatan_pramuka (id_anggota, id_kegiatan, tanggal, materi, pembimbing)
                            VALUES ('$id_anggota','$id_kegiatan','$tanggal','$materi','$pembimbing')");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kegiatan_pramuka WHERE id_kegiatan='$id'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// update data
if (isset($_POST['update'])) {
    $id_kegiatan = $_POST['id_kegiatan'];
    $id_anggota = $_POST['id_anggota'];
    $tanggal = $_POST['tanggal'];
    $materi = $_POST['materi'];
    $pembimbing = $_POST['pembimbing'];

    mysqli_query($koneksi, "UPDATE kegiatan_pramuka SET 
        id_anggota='$id_anggota',
        tanggal='$tanggal',
        materi='$materi',
        pembimbing='$pembimbing'
        WHERE id_kegiatan='$id_kegiatan'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ambil data edit
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM kegiatan_pramuka WHERE id_kegiatan='$id'");
    $edit = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Kegiatan Pramuka</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(120deg, #f5e6cc, #fffaf0);
    margin: 0;
    padding: 30px;
    color: #4e342e;
}

.container {
    display: flex;
    flex-direction: column;
    align-items: flex-start; /* biar di pinggir kiri */
    width: 90%;
    max-width: 1000px;
}

h2 {
    color: #5d4037;
    background: #d7ccc8;
    padding: 10px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

form {
    background: #fffaf0;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-left: 5px solid #a1887f;
    width: 800px;
}

label {
    font-weight: bold;
    color: #6d4c41;
}
input {
    padding: 8px;
    width: 100%;
    margin-bottom: 10px;
    border: 1px solid #d7ccc8;
    border-radius: 5px;
    background: #fff;
}
button {
    padding: 8px 14px;
    border: none;
    background: #8d6e63;
    color: white;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #6d4c41;
}
a {
    color: #8d6e63;
    text-decoration: none;
    margin-left: 10px;
}
a:hover {
    color: #5d4037;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: #fffaf0;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
th {
    background: #8d6e63;
    color: white;
    padding: 10px;
}
td {
    padding: 8px;
    border-bottom: 1px solid #d7ccc8;
    text-align: center;
}
tr:nth-child(even) {
    background: #f5e6cc;
}
tr:hover {
    background: #e0c9a6;
}
</style>
</head>
<body>
<div class="container">
    <h2>Data Kegiatan Pramuka</h2>

    <form method="post">
        <label>ID Kegiatan</label>
        <input type="text" name="id_kegiatan" required value="<?= $edit['id_kegiatan'] ?? '' ?>" <?= $edit ? 'readonly' : '' ?>>
        <label>ID Anggota</label>
        <input type="text" name="id_anggota" required value="<?= $edit['id_anggota'] ?? '' ?>">
        <label>Tanggal</label>
        <input type="date" name="tanggal" required value="<?= $edit['tanggal'] ?? '' ?>">
        <label>Materi</label>
        <input type="text" name="materi" required value="<?= $edit['materi'] ?? '' ?>">
        <label>Pembimbing</label>
        <input type="text" name="pembimbing" required value="<?= $edit['pembimbing'] ?? '' ?>">

        <?php if ($edit): ?>
            <button type="submit" name="update">💾 Simpan Perubahan</button>
            <a href="<?= $_SERVER['PHP_SELF'] ?>">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah">➕ Tambah</button>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>ID Anggota</th>
            <th>ID Kegiatan</th>
            <th>Tanggal</th>
            <th>Materi</th>
            <th>Pembimbing</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM kegiatan_pramuka ORDER BY tanggal DESC");
        while ($d = mysqli_fetch_array($data)) {
            echo "<tr>
                <td>$no</td>
                <td>{$d['id_anggota']}</td>
                <td>{$d['id_kegiatan']}</td>
                <td>{$d['tanggal']}</td>
                <td>{$d['materi']}</td>
                <td>{$d['pembimbing']}</td>
                <td>
                    <a href='?edit={$d['id_kegiatan']}'>✏ Edit</a> | 
                    <a href='?hapus={$d['id_kegiatan']}' onclick='return confirm(\"Yakin mau hapus data ini?\")'>🗑 Hapus</a>
                </td>
            </tr>";
            $no++;
        }
        ?>
    </table>
</div>
</body>
</html>