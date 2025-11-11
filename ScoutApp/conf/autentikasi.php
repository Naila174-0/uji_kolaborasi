<?php
session_start();
include('config.php');

// pastikan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// ambil input dan trim
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// cek input kosong
if ($username === '' || $password === '') {
    header('Location: ../index.php?error=2'); // form kosong
    exit;
}

// hash md5 sesuai permintaan
$hashed = md5($password);

// prepared statement untuk mencegah SQL injection
$sql = "SELECT id, username FROM users WHERE username = ? AND password = ? LIMIT 1";
if ($stmt = mysqli_prepare($koneksi, $sql)) {
    mysqli_stmt_bind_param($stmt, "ss", $username, $hashed);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) === 1) {
        mysqli_stmt_bind_result($stmt, $id, $user_db);
        mysqli_stmt_fetch($stmt);

        // sukses login
        session_regenerate_id(true);
        $_SESSION['id'] = $id;
        $_SESSION['username'] = $user_db;
        $_SESSION['login'] = true;

        mysqli_stmt_close($stmt);
        header('Location: ../app/index.php');
        exit;
    } else {
        // username/password salah
        mysqli_stmt_close($stmt);
        header('Location: ../index.php?error=1');
        exit;
    }
} else {
    // query gagal
    error_log("mysqli_prepare failed: " . mysqli_error($koneksi));
    header('Location: ../index.php?error=3'); // error server
    exit;
}
?>
