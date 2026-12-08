<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$sumber = $_GET['sumber'] ?? 'session';

$nama = '';
$no_kp = '';
$emel = '';
$masa_bangun = '';
$sebab = '';

if (!empty($errors)) {
    $nama = $old['nama'] ?? '';
    $no_kp = $old['no_kp'] ?? '';
    $emel = $old['emel'] ?? '';
    $masa_bangun = $old['masa_bangun'] ?? '';
    $sebab = $old['sebab'] ?? '';
} else {
    if ($sumber === 'session' && isset($_SESSION['data_permohonan'])) {
        $data = $_SESSION['data_permohonan'];
        $nama = $data['nama'] ?? '';
        $no_kp = $data['no_kp'] ?? '';
        $emel = $data['emel'] ?? '';
        $masa_bangun = $data['masa_bangun'] ?? '';
        $sebab = $data['sebab'] ?? '';
    } elseif ($sumber === 'cookies' && isset($_COOKIE['data_permohonan'])) {
        $data = json_decode($_COOKIE['data_permohonan'], true);
        $nama = $data['nama'] ?? '';
        $no_kp = $data['no_kp'] ?? '';
        $emel = $data['emel'] ?? '';
        $masa_bangun = $data['masa_bangun'] ?? '';
        $sebab = $data['sebab'] ?? '';
    } elseif ($sumber === 'mysql') {
        $sql = "SELECT * FROM permohonan WHERE id = 1";
        $result = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($result)) {
            $nama = $row['nama'];
            $no_kp = $row['no_kp'];
            $emel = $row['emel'];
            $masa_bangun = $row['masa_bangun'];
            $sebab = $row['sebab'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Bangun Awal Di Hari Cuti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        
                        <div class="d-flex justify-content-end gap-2 mb-4">
                            <a href="index.php?sumber=session" class="btn btn-sm <?= $sumber === 'session' ? 'btn-primary' : 'btn-outline-primary' ?>">Session</a>
                            <a href="index.php?sumber=cookies" class="btn btn-sm <?= $sumber === 'cookies' ? 'btn-primary' : 'btn-outline-primary' ?>">Cookies</a>
                            <a href="index.php?sumber=mysql" class="btn btn-sm <?= $sumber === 'mysql' ? 'btn-primary' : 'btn-outline-primary' ?>">MySQL</a>
                        </div>

                        <h3 class="mb-4">Permohonan Bangun Awal Di Hari Cuti</h3>

                        <form action="proses.php" method="POST" novalidate>
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>">
                                <?php if (isset($errors['nama'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['nama'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="no_kp" class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="no_kp" name="no_kp" value="<?= htmlspecialchars($no_kp) ?>">
                                <?php if (isset($errors['no_kp'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['no_kp'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="emel" class="form-label">Alamat E-mel <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="emel" name="emel" value="<?= htmlspecialchars($emel) ?>">
                                <?php if (isset($errors['emel'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['emel'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="masa_bangun" class="form-label">Sasaran Masa Bangun <span class="text-danger">*</span></label>
                                <select class="form-select" id="masa_bangun" name="masa_bangun">
                                    <option value="">-- Sila Pilih Masa --</option>
                                    <option value="5:30 Pagi" <?= $masa_bangun === '5:30 Pagi' ? 'selected' : '' ?>>5:30 Pagi</option>
                                    <option value="6:00 Pagi" <?= $masa_bangun === '6:00 Pagi' ? 'selected' : '' ?>>6:00 Pagi</option>
                                    <option value="6:30 Pagi" <?= $masa_bangun === '6:30 Pagi' ? 'selected' : '' ?>>6:30 Pagi</option>
                                    <option value="7:00 Pagi" <?= $masa_bangun === '7:00 Pagi' ? 'selected' : '' ?>>7:00 Pagi</option>
                                </select>
                                <?php if (isset($errors['masa_bangun'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['masa_bangun'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-4">
                                <label for="sebab" class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="sebab" name="sebab" rows="3"><?= htmlspecialchars($sebab) ?></textarea>
                                <?php if (isset($errors['sebab'])): ?>
                                    <div class="text-danger small mt-1"><?= $errors['sebab'] ?></div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Submit</button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>