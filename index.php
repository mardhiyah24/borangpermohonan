<?php
ini_set('session.cookie_lifetime', 0);
session_start();

$sumber = $_GET['sumber'] ?? '';

$nama       = '';
$no_kp      = '';
$no_telefon = '';
$emel       = '';
$jawatan    = '';
$kelulusan  = '';
$alamat     = '';

// Ambil mesej error & input lama jika validasi PHP gagal
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old']    ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

if (!empty($old)) {
    $nama       = $old['nama']       ?? '';
    $no_kp      = $old['no_kp']      ?? '';
    $no_telefon = $old['no_telefon'] ?? '';
    $emel       = $old['emel']       ?? '';
    $jawatan    = $old['jawatan']    ?? '';
    $kelulusan  = $old['kelulusan']  ?? '';
    $alamat     = $old['alamat']     ?? '';
} elseif ($sumber === 'session') {
    $nama       = $_SESSION['nama']       ?? '';
    $no_kp      = $_SESSION['no_kp']      ?? '';
    $no_telefon = $_SESSION['no_telefon'] ?? '';
    $emel       = $_SESSION['emel']       ?? '';
    $jawatan    = $_SESSION['jawatan']    ?? '';
    $kelulusan  = $_SESSION['kelulusan']  ?? '';
    $alamat     = $_SESSION['alamat']     ?? '';
} elseif ($sumber === 'cookies') {
    $nama       = $_COOKIE['nama']       ?? '';
    $no_kp      = $_COOKIE['no_kp']      ?? '';
    $no_telefon = $_COOKIE['no_telefon'] ?? '';
    $emel       = $_COOKIE['emel']       ?? '';
    $jawatan    = $_COOKIE['jawatan']    ?? '';
    $kelulusan  = $_COOKIE['kelulusan']  ?? '';
    $alamat     = $_COOKIE['alamat']     ?? '';
} elseif ($sumber === 'mysql') {
    $conn = new mysqli("localhost", "root", "", "permohonan_kerja_db");
    if (!$conn->connect_error) {
        $result = $conn->query("SELECT * FROM permohonan_kerja WHERE id = 1");
        if ($result && $row = $result->fetch_assoc()) {
            $nama       = $row['nama'];
            $no_kp      = $row['no_kp'];
            $no_telefon = $row['no_telefon'];
            $emel       = $row['emel'];
            $jawatan    = $row['jawatan'];
            $kelulusan  = $row['kelulusan'];
            $alamat     = $row['alamat'];
        }
        $conn->close();
    }
}

require 'borang.view.php';