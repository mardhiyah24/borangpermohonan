<?php
// Paksa session cookie tamat serta-merta apabila pelayar ditutup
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

    // 2. Simpan dalam COOKIES (Set masa tamat = 1 jam / 3600 saat)
    $masa_tamat = time() + 3600;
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
            // Rekod sudah ada -> UPDATE
            $stmt = $conn->prepare("UPDATE permohonan_kerja SET nama = ?, no_kp = ?, no_telefon = ?, emel = ?, jawatan = ?, kelulusan = ?, alamat = ? WHERE id = 1");
            $stmt->bind_param("sssssss", $nama, $no_kp, $no_telefon, $emel, $jawatan, $kelulusan, $alamat);
        } else {
            // Rekod belum ada -> INSERT dengan id = 1
            $stmt = $conn->prepare("INSERT INTO permohonan_kerja (id, nama, no_kp, no_telefon, emel, jawatan, kelulusan, alamat) VALUES (1, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $nama, $no_kp, $no_telefon, $emel, $jawatan, $kelulusan, $alamat);
        }

        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
}

// Terus balik ke index.php dan paparkan data baru
header("Location: index.php?sumber=session");
exit();