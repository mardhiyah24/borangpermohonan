<?php
ini_set('session.cookie_lifetime', 0);
session_start();

// Biarkan kosong sebagai lalai apabila baru buka browser (hanya isi bila button diklik)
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
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Kerja</title>
    <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <!-- 3 Button di Kanan Atas -->
                    <div class="d-flex justify-content-end gap-2 mb-3">
                        <a href="index.php?sumber=session" class="btn btn-sm <?= ($sumber === 'session') ? 'btn-primary' : 'btn-outline-primary' ?>">Session</a>
                        <a href="index.php?sumber=cookies" class="btn btn-sm <?= ($sumber === 'cookies') ? 'btn-primary' : 'btn-outline-primary' ?>">Cookies</a>
                        <a href="index.php?sumber=mysql" class="btn btn-sm <?= ($sumber === 'mysql') ? 'btn-primary' : 'btn-outline-primary' ?>">MySQL</a>
                    </div>

                    <!-- Tajuk Borang -->
                    <h3 class="text-center mb-4">Borang Permohonan Kerja</h3>

                    <!-- Borang Permohonan -->
                    <form action="proses.php" method="POST">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Penuh</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="no_kp" class="form-label">No. Kad Pengenalan</label>
                            <input type="text" class="form-control" id="no_kp" name="no_kp" placeholder="Contoh: 990101-09-5123" value="<?= htmlspecialchars($no_kp) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="no_telefon" class="form-label">No. Telefon</label>
                            <input type="text" class="form-control" id="no_telefon" name="no_telefon" placeholder="Contoh: 012-3456789" value="<?= htmlspecialchars($no_telefon) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="emel" class="form-label">Alamat E-mel</label>
                            <input type="email" class="form-control" id="emel" name="emel" value="<?= htmlspecialchars($emel) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="jawatan" class="form-label">Jawatan Dipohon</label>
                            <select class="form-select" id="jawatan" name="jawatan" required>
                                <option value="">-- Sila Pilih Jawatan --</option>
                                <option value="Pembangun Web (Web Developer)" <?= ($jawatan === 'Pembangun Web (Web Developer)') ? 'selected' : '' ?>>Pembangun Web (Web Developer)</option>
                                <option value="Pegawai Teknologi Maklumat (IT)" <?= ($jawatan === 'Pegawai Teknologi Maklumat (IT)') ? 'selected' : '' ?>>Pegawai Teknologi Maklumat (IT)</option>
                                <option value="Pereka Grafik" <?= ($jawatan === 'Pereka Grafik') ? 'selected' : '' ?>>Pereka Grafik</option>
                                <option value="Kerani Pentadbiran" <?= ($jawatan === 'Kerani Pentadbiran') ? 'selected' : '' ?>>Kerani Pentadbiran</option>
                                <option value="Eksekutif Pemasaran" <?= ($jawatan === 'Eksekutif Pemasaran') ? 'selected' : '' ?>>Eksekutif Pemasaran</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Kelulusan Akademik Tertinggi</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kelulusan" id="spm" value="SPM" <?= ($kelulusan === 'SPM') ? 'checked' : '' ?> required>
                                <label class="form-check-label" for="spm">SPM</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kelulusan" id="diploma" value="Diploma" <?= ($kelulusan === 'Diploma') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="diploma">Diploma</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kelulusan" id="ijazah" value="Ijazah Sarjana Muda" <?= ($kelulusan === 'Ijazah Sarjana Muda') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="ijazah">Ijazah Sarjana Muda</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Surat-Menyurat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($alamat) ?></textarea>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>