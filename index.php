<?php
session_start();

$src = $_GET['src'] ?? 'session';
if (!in_array($src, ['session', 'cookies', 'mysql'], true)) {
    $src = 'session';
}

$d = [
    'nama'  => '',
    'no_kp' => '',
    'emel'  => '',
    'masa'  => '',
    'sebab' => '',
];

$err = [];

if (!empty($_SESSION['form_err'])) {
    $err = $_SESSION['form_err'];
    unset($_SESSION['form_err']);
}

if (!empty($_SESSION['form_data'])) {
    $d = array_merge($d, $_SESSION['form_data']);
    unset($_SESSION['form_data']);
} elseif ($src === 'session' && !empty($_SESSION['permohonan'])) {
    $d = array_merge($d, $_SESSION['permohonan']);
} elseif ($src === 'cookies' && !empty($_COOKIE['permohonan'])) {
    $decoded = json_decode($_COOKIE['permohonan'], true);
    if (is_array($decoded)) {
        $d = array_merge($d, $decoded);
    }
} elseif ($src === 'mysql') {
    // Sambung & ambil rekod terkini dari MySQL jika perlu
}

require 'borang.view.php';