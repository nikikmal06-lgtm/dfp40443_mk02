<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$d = [
    'nama'  => trim($_POST['nama'] ?? ''),
    'no_kp' => trim($_POST['no_kp'] ?? ''),
    'emel'  => trim($_POST['emel'] ?? ''),
    'masa'  => trim($_POST['masa'] ?? ''),
    'sebab' => trim($_POST['sebab'] ?? '')
];

$err = [];
if ($d['nama'] === '') {
    $err['nama'] = "Sila isi nama penuh.";
}

if ($d['no_kp'] === '') {
    $err['no_kp'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($d['no_kp'])) {
    $err['no_kp'] = "Nombor kad pengenalan mestikah angka semata-mata.";
} elseif (strlen($d['no_kp']) !== 12) {
    $err['no_kp'] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($d['emel'] === '') {
    $err['emel'] = "Sila isi e-mel.";
} elseif (!filter_var($d['emel'], FILTER_VALIDATE_EMAIL)) {
    $err['emel'] = "E-mel anda tidak lengkap.";
}

if ($d['masa'] === '') {
    $err['masa'] = "Sila pilih sasaran masa bangun.";
}

if ($d['sebab'] === '') {
    $err['sebab'] = "Sila isi sebab permohonan.";
}

if (!empty($err)) {
    $_SESSION['err'] = $err;
    $_SESSION['old'] = $d;
    header("Location: index.php");
    exit;
}

// 1. Simpan dalam Session
$_SESSION['d'] = $d;

// 2. Simpan dalam Cookies (120 saat = 2 minit)
setcookie('d', json_encode($d), time() + 120, "/");

// 3. Simpan dalam MySQL (1 rekod sahaja: id = 1)
$n  = mysqli_real_escape_string($conn, $d['nama']);
$kp = mysqli_real_escape_string($conn, $d['no_kp']);
$em = mysqli_real_escape_string($conn, $d['emel']);
$ms = mysqli_real_escape_string($conn, $d['masa']);
$sb = mysqli_real_escape_string($conn, $d['sebab']);

$cek = mysqli_query($conn, "SELECT id FROM permohonan WHERE id = 1");
if ($cek && mysqli_num_rows($cek) > 0) {
    $sql = "UPDATE permohonan SET
            nama = '$n',
            no_kp = '$kp',
            emel = '$em',
            masa_bangun = '$ms',
            sebab = '$sb'
            WHERE id = 1";
} else {
    $sql = "INSERT INTO permohonan (id, nama, no_kp, emel, masa_bangun, sebab)
            VALUES (1, '$n', '$kp', '$em', '$ms', '$sb')";
}
mysqli_query($conn, $sql);

header("Location: index.php?src=session");
exit;