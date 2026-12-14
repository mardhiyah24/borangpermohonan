<?php
ini_set('session.cookie_lifetime', 0);
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = $_POST['nama']       ?? '';
    $no_kp      = $_POST['no_kp']      ?? '';
    $no_telefon = $_POST['no_telefon'] ?? '';
    $emel       = $_POST['emel']       ?? '';
    $jawatan    = $_POST['jawatan']    ?? '';
    $kelulusan  = $_POST['kelulusan']  ?? '';
    $alamat     = $_POST['alamat']     ?? '';

    // 1. Simpan dalam SESSION
    $_SESSION['nama']       = $nama;
    $_SESSION['no_kp']      = $no_kp;
    $_SESSION['no_telefon'] = $no_telefon;
    $_SESSION['emel']       = $emel;
    $_SESSION['jawatan']    = $jawatan;
    $_SESSION['kelulusan']  = $kelulusan;
    $_SESSION['alamat']     = $alamat;

    // 2. Simpan dalam COOKIES (Dipendekkan kepada 1 minit = 60 saat)
    $masa_tamat = time() + 60;
    setcookie('nama',       $nama,       $masa_tamat, "/");
    setcookie('no_kp',      $no_kp,      $masa_tamat, "/");
    setcookie('no_telefon', $no_telefon, $masa_tamat, "/");
    setcookie('emel',       $emel,       $masa_tamat, "/");
    setcookie('jawatan',    $jawatan,    $masa_tamat, "/");
    setcookie('kelulusan',  $kelulusan,  $masa_tamat, "/");
    setcookie('alamat',     $alamat,     $masa_tamat, "/");

    // 3. Simpan dalam MYSQL (1 rekod: INSERT kali pertama, UPDATE apabila diedit)
    $conn = new mysqli("localhost", "root", "", "permohonan_kerja_db");

    if (!$conn->connect_error) {
        $semak = $conn->query("SELECT id FROM permohonan_kerja WHERE id = 1");

        if ($semak && $semak->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE permohonan_kerja SET nama = ?, no_kp = ?, no_telefon = ?, emel = ?, jawatan = ?, kelulusan = ?, alamat = ? WHERE id = 1");
            $stmt->bind_param("sssssss", $nama, $no_kp, $no_telefon, $emel, $jawatan, $kelulusan, $alamat);
        } else {
            $stmt = $conn->prepare("INSERT INTO permohonan_kerja (id, nama, no_kp, no_telefon, emel, jawatan, kelulusan, alamat) VALUES (1, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $nama, $no_kp, $no_telefon, $emel, $jawatan, $kelulusan, $alamat);
        }

        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
}

header("Location: index.php?sumber=session");
exit();