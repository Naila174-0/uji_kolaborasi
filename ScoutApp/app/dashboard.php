<?php
// dashboard.php (perbaikan include config yang sering error di baris ke-2)

$try_paths = [
    __DIR__ . '/conf/config.php',
    __DIR__ . '/../conf/config.php',
    __DIR__ . '/../../conf/config.php',
    __DIR__ . '/config.php',
    __DIR__ . '/../config.php',
];

$config_found = false;
foreach ($try_paths as $p) {
    if (file_exists($p)) {
        require_once $p;
        $config_found = true;
        break;
    }
}

if (!$config_found) {
    http_response_code(500);
    echo "<h2>Error: file config.php tidak ditemukan.</h2>";
    echo "<p>Coba letakkan <code>config.php</code> di salah satu lokasi ini (relatif terhadap dashboard.php):</p><ul>";
    foreach ($try_paths as $p) {
        echo "<li><code>$p</code></li>";
    }
    echo "</ul><p>Atau ubah path di dashboard.php agar sesuai struktur projectmu.</p>";
    exit;
}

if (!isset($koneksi) || !$koneksi) {
    http_response_code(500);
    echo "<h2>Error: koneksi database tidak tersedia.</h2>";
    echo "<p>Periksa isi file config.php dan pengaturan koneksi database.</p>";
    exit;
}

if (!isset($_SESSION['login'])) {
    header('Location: ../index.php');
    exit;
}

function fetch_count($koneksi, $sql, $label = 'data') {
    $res = mysqli_query($koneksi, $sql);
    if (!$res) {
        error_log("DB error ({$label}): " . mysqli_error($koneksi));
        return 0;
    }
    $row = mysqli_fetch_array($res);
    return isset($row['total']) ? (int)$row['total'] : 0;
}

$jml_kegiatan = fetch_count($koneksi, "SELECT COUNT(*) AS total FROM kegiatan_pramuka", 'kegiatan_pramuka');
$jml_galeri = fetch_count($koneksi, "SELECT COUNT(*) AS total FROM galeri", 'galeri');
$jml_pembimbing = fetch_count($koneksi, "SELECT COUNT(DISTINCT pembimbing) AS total FROM kegiatan_pramuka", 'pembimbing');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php
  if (file_exists(__DIR__ . '/header.php')) include __DIR__ . '/header.php';
  ?>
  <title>Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #e8f4fc;
      margin: 0;
      padding: 20px;
      color: #003366;
    }
    .row {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }
    .card {
      background: #ffffff;
      padding: 18px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      flex: 1;
      min-width: 200px;
      border-top: 5px solid #4da6ff;
      transition: all 0.3s ease;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.15);
      background: #f0f8ff;
    }
    .card h3 {
      margin: 0 0 8px 0;
      font-size: 30px;
      color: #00509e;
    }
    .card p {
      margin: 0;
      color: #336699;
    }
    .card a {
      text-decoration: none;
      color: #0073e6;
      font-weight: bold;
      font-size: 14px;
      transition: color 0.3s;
    }
    .card a:hover {
      color: #004a99;
    }
    .container {
      max-width: 1100px;
      margin: 0 auto;
    }
    .content {
      background: #ffffff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .content h2 {
      color: #004a99;
      border-bottom: 3px solid #66b3ff;
      display: inline-block;
      padding-bottom: 4px;
    }
    .content h3 {
      margin-top: 25px;
      color: #004a99;
    }

    /* tabel biru lembut */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 12px;
      background: #f0f8ff;
      border-radius: 6px;
      overflow: hidden;
    }
    th, td {
      padding: 10px 12px;
      text-align: left;
      border-bottom: 1px solid #cce6ff;
    }
    th {
      background: #cce6ff;
      color: #003366;
      font-weight: bold;
    }
    tr:hover {
      background: #e0f0ff;
    }

    blockquote {
      background: #e6f5ff;
      border-left: 6px solid #66b3ff !important;
      padding: 12px 15px;
      border-radius: 5px;
      font-style: italic;
      color: #004a80;
    }

    @media (max-width: 768px) {
      .row { flex-direction: column; }
      .card { width: 100%; }
    }
  </style>
</head>
<body>
<div class="container">
  
  <div class="row">
    <div class="card">
      <h3><?= htmlspecialchars($jml_kegiatan); ?></h3>
      <p>Total Kegiatan</p>
      <p><a href="kegiatan_pramuka.php">Lihat detail</a></p>
    </div>

    <div class="card">
      <h3><?= htmlspecialchars($jml_pembimbing); ?></h3>
      <p>Total Pembimbing (unik)</p>
      <p><a href="kegiatan_pramuka.php">Lihat detail</a></p>
    </div>

    <div class="card">
      <h3><?= htmlspecialchars($jml_galeri); ?></h3>
      <p>Total Dokumentasi</p>
      <p><a href="galeri.php">Lihat detail</a></p>
    </div>
  </div>

  <div class="content">
    <h2>Tentang Kegiatan Pramuka</h2>
    <p><strong>Kegiatan Pramuka</strong> adalah rangkaian aktivitas pembinaan karakter, kepemimpinan, dan keterampilan praktis
    bagi generasi muda. Kegiatan dapat berupa latihan rutin, perkemahan, latihan lapangan, lomba, bakti sosial, dan lain-lain.</p>

    <h3>Apa yang dicatat di sistem ini?</h3>
    <table>
      <tr>
        <th>Komponen</th>
        <th>Keterangan</th>
      </tr>
      <tr>
        <td><strong>Kegiatan</strong></td>
        <td>Tanggal, materi, pembimbing, dan daftar anggota (ID anggota)</td>
      </tr>
      <tr>
        <td><strong>Materi</strong></td>
        <td>Topik atau keterampilan yang dilatihkan pada pertemuan</td>
      </tr>
      <tr>
        <td><strong>Pembimbing</strong></td>
        <td>Orang yang memimpin atau mengawasi kegiatan</td>
      </tr>
      <tr>
        <td><strong>Galeri</strong></td>
        <td>Dokumentasi foto/file kegiatan yang terkait dengan ID kegiatan</td>
      </tr>
    </table>

    <h3>Manfaat pencatatan</h3>
    <table>
      <tr>
        <th>No</th>
        <th>Manfaat</th>
      </tr>
      <tr>
        <td>1</td>
        <td>Membantu administrasi dan pelaporan kegiatan</td>
      </tr>
      <tr>
        <td>2</td>
        <td>Memudahkan akses ke dokumentasi kegiatan</td>
      </tr>
      <tr>
        <td>3</td>
        <td>Memantau frekuensi dan keberlangsungan kegiatan</td>
      </tr>
    </table>

    <blockquote>
      Motto Pramuka: <em>"Satyaku Kudarmakan, Darmaku Kubaktikan."</em>
    </blockquote>
  </div>

</div>
</body>
</html>                                                      