<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

$err = $_SESSION['err'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['err'], $_SESSION['old']);

$src = $_GET['src'] ?? 'session';
$d = [
    'nama'  => '',
    'no_kp' => '',
    'emel'  => '',
    'masa'  => '',
    'sebab' => ''
];

if (!empty($err)) {
    $d = $old;
} elseif ($src === 'session' && !empty($_SESSION['d'])) {
    $d = $_SESSION['d'];
} elseif ($src === 'cookies' && !empty($_COOKIE['d'])) {
    $decoded = json_decode($_COOKIE['d'], true);
    if (is_array($decoded)) {
        $d = $decoded;
    }
} elseif ($src === 'mysql') {
    $q = mysqli_query($conn, "SELECT * FROM permohonan WHERE id = 1");
    if ($q && ($r = mysqli_fetch_assoc($q))) {
        $d = [
            'nama'  => $r['nama'],
            'no_kp' => $r['no_kp'],
            'emel'  => $r['emel'],
            'masa'  => $r['masa_bangun'],
            'sebab' => $r['sebab']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Bangun Awal Di Hari Cuti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="card mx-auto" style="max-width: 650px;">
        <div class="card-body p-4">

            <div class="d-flex justify-content-end gap-2 mb-3">
                <a href="index.php?src=session" class="btn btn-sm <?= $src === 'session' ? 'btn-primary' : 'btn-outline-primary' ?>">Session</a>
                <a href="index.php?src=cookies" class="btn btn-sm <?= $src === 'cookies' ? 'btn-primary' : 'btn-outline-primary' ?>">Cookies</a>
                <a href="index.php?src=mysql" class="btn btn-sm <?= $src === 'mysql' ? 'btn-primary' : 'btn-outline-primary' ?>">MySQL</a>
            </div>

            <h4 class="mb-3">Permohonan Bangun Awal Di Hari Cuti</h4>

            <form action="process.php" method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($d['nama']) ?>">
                    <?php if (!empty($err['nama'])): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($err['nama']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                    <input type="text" name="no_kp" class="form-control" value="<?= htmlspecialchars($d['no_kp']) ?>">
                    <?php if (!empty($err['no_kp'])): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($err['no_kp']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">E-mel <span class="text-danger">*</span></label>
                    <input type="text" name="emel" class="form-control" value="<?= htmlspecialchars($d['emel']) ?>">
                    <?php if (!empty($err['emel'])): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($err['emel']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sasaran Masa Bangun <span class="text-danger">*</span></label>
                    <select name="masa" class="form-select">
                        <option value="">-- Pilih Masa --</option>
                        <?php foreach (['5:30 Pagi', '6:00 Pagi', '6:30 Pagi', '7:00 Pagi'] as $m): ?>
                            <option value="<?= $m ?>" <?= $d['masa'] === $m ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($err['masa'])): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($err['masa']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
                    <textarea name="sebab" class="form-control" rows="3"><?= htmlspecialchars($d['sebab']) ?></textarea>
                    <?php if (!empty($err['sebab'])): ?>
                        <div class="text-danger small mt-1"><?= htmlspecialchars($err['sebab']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-success w-100">Submit</button>
            </form>

        </div>
    </div>
</div>
</body>
</html>