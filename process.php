<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_kp = trim($_POST['no_kp'] ?? '');
    $emel = trim($_POST['emel'] ?? '');
    $masa_bangun = trim($_POST['masa_bangun'] ?? '');
    $sebab = trim($_POST['sebab'] ?? '');

    $errors = [];

    if ($nama === '') {
        $errors['nama'] = "Sila isi nama penuh.";
    }

    if ($no_kp === '') {
        $errors['no_kp'] = "Sila isi nombor kad pengenalan.";
    } elseif (!ctype_digit($no_kp)) {
        $errors['no_kp'] = "Nombor kad pengenalan mestilah angka semata-mata.";
    } elseif (strlen($no_kp) !== 12) {
        $errors['no_kp'] = "Nombor kad pengenalan mestilah 12 digit.";
    }

    if ($emel === '') {
        $errors['emel'] = "Sila isi alamat e-mel.";
    } elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
        $errors['emel'] = "E-mel anda tidak lengkap.";
    }

    if ($masa_bangun === '') {
        $errors['masa_bangun'] = "Sila pilih sasaran masa bangun.";
    }

    if ($sebab === '') {
        $errors['sebab'] = "Sila nyatakan sebab permohonan.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = [
            'nama' => $nama,
            'no_kp' => $no_kp,
            'emel' => $emel,
            'masa_bangun' => $masa_bangun,
            'sebab' => $sebab
        ];
        header("Location: index.php");
        exit;
    }

    $data_permohonan = [
        'nama' => $nama,
        'no_kp' => $no_kp,
        'emel' => $emel,
        'masa_bangun' => $masa_bangun,
        'sebab' => $sebab
    ];

    $_SESSION['data_permohonan'] = $data_permohonan;

    setcookie('data_permohonan', json_encode($data_permohonan), time() + 120, "/");

    $nama_db = mysqli_real_escape_string($conn, $nama);
    $no_kp_db = mysqli_real_escape_string($conn, $no_kp);
    $emel_db = mysqli_real_escape_string($conn, $emel);
    $masa_db = mysqli_real_escape_string($conn, $masa_bangun);
    $sebab_db = mysqli_real_escape_string($conn, $sebab);

    $semak = mysqli_query($conn, "SELECT id FROM permohonan WHERE id = 1");
    if (mysqli_num_rows($semak) > 0) {
        $sql = "UPDATE permohonan SET 
                nama = '$nama_db', 
                no_kp = '$no_kp_db', 
                emel = '$emel_db', 
                masa_bangun = '$masa_db', 
                sebab = '$sebab_db' 
                WHERE id = 1";
    } else {
        $sql = "INSERT INTO permohonan (id, nama, no_kp, emel, masa_bangun, sebab) 
                VALUES (1, '$nama_db', '$no_kp_db', '$emel_db', '$masa_db', '$sebab_db')";
    }
    mysqli_query($conn, $sql);

    header("Location: index.php?sumber=session");
    exit;
}

header("Location: index.php");
exit;
?>