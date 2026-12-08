<?php
ini_set('session.cookie_lifetime', 0);
session_start();

// Semak sumber data apabila salah satu daripada 3 butang diklik (lalai: kosong)
$sumber = $_GET['sumber'] ?? '';

$nama       = '';
$no_kp      = '';
$no_telefon = '';
$emel       = '';
$jawatan    = '';
$kelulusan  = '';
$alamat     = '';

if ($sumber === 'session') {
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