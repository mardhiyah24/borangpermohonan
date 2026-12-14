<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Kerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
                            <label for="nama" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>">
                            <?php if (!empty($errors['nama'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['nama'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="no_kp" class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_kp" name="no_kp" placeholder="Contoh: 990101-09-5123" value="<?= htmlspecialchars($no_kp) ?>">
                            <?php if (!empty($errors['no_kp'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['no_kp'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="no_telefon" class="form-label">No. Telefon <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_telefon" name="no_telefon" placeholder="Contoh: 012-3456789" value="<?= htmlspecialchars($no_telefon) ?>">
                            <?php if (!empty($errors['no_telefon'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['no_telefon'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="emel" class="form-label">Alamat E-mel <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="emel" name="emel" value="<?= htmlspecialchars($emel) ?>">
                            <?php if (!empty($errors['emel'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['emel'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="jawatan" class="form-label">Jawatan Dipohon <span class="text-danger">*</span></label>
                            <select class="form-select" id="jawatan" name="jawatan">
                                <option value="">-- Sila Pilih Jawatan --</option>
                                <option value="Pembangun Web (Web Developer)" <?= ($jawatan === 'Pembangun Web (Web Developer)') ? 'selected' : '' ?>>Pembangun Web (Web Developer)</option>
                                <option value="Pegawai Teknologi Maklumat (IT)" <?= ($jawatan === 'Pegawai Teknologi Maklumat (IT)') ? 'selected' : '' ?>>Pegawai Teknologi Maklumat (IT)</option>
                                <option value="Pereka Grafik" <?= ($jawatan === 'Pereka Grafik') ? 'selected' : '' ?>>Pereka Grafik</option>
                                <option value="Kerani Pentadbiran" <?= ($jawatan === 'Kerani Pentadbiran') ? 'selected' : '' ?>>Kerani Pentadbiran</option>
                                <option value="Eksekutif Pemasaran" <?= ($jawatan === 'Eksekutif Pemasaran') ? 'selected' : '' ?>>Eksekutif Pemasaran</option>
                            </select>
                            <?php if (!empty($errors['jawatan'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['jawatan'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Kelulusan Akademik Tertinggi <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kelulusan" id="spm" value="SPM" <?= ($kelulusan === 'SPM') ? 'checked' : '' ?>>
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
                            <?php if (!empty($errors['kelulusan'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['kelulusan'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Surat-Menyurat <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= htmlspecialchars($alamat) ?></textarea>
                            <?php if (!empty($errors['alamat'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['alamat'] ?></div>
                            <?php endif; ?>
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