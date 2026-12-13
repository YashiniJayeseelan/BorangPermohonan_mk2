<?php
session_start();
$conn = new mysqli("localhost", "root", "", "borangpermohonan");

$sumber = $_GET['sumber'] ?? 'session';
$status = $_GET['status'] ?? '';

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);


$data = [
    'nama'      => '',
    'no_matrik' => '',
    'no_ic'     => '',
    'no_tel'    => '',
    'jantina'   => '',
    'semester'  => '',
    'alamat'    => ''
];

// Ambil data mengikut sumber
if ($sumber == 'session' && isset($_SESSION['asrama'])) {
    $data = $_SESSION['asrama'];

} elseif ($sumber == 'cookies' && isset($_COOKIE['asrama'])) {
    $data = json_decode($_COOKIE['asrama'], true) ?? $data;

} elseif ($sumber == 'mysql') {
    $res = $conn->query("SELECT * FROM permohonan ORDER BY id DESC LIMIT 1");

    if ($row = $res->fetch_assoc()) {
        $data = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan JPKK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">

<div class="container" style="max-width: 650px;">

    <!-- Badge -->
    <div class="d-flex justify-content-between align-items-center mb-2">

        <small class="text-muted">
            Paparan semasa:
            <strong><?= strtoupper(htmlspecialchars($sumber)) ?></strong>
        </small>

        <div>
            <a href="index.php?sumber=session" class="badge bg-primary text-decoration-none">Session</a>

            <a href="index.php?sumber=cookies" class="badge bg-warning text-dark text-decoration-none">Cookies</a>

            <a href="index.php?sumber=mysql" class="badge bg-success text-decoration-none">MySQL</a>
        </div>

    </div>

    <div class="card p-4 shadow-sm">

        <h3 class="mb-3">Borang Permohonan JPKK</h3>

        <!-- Status Berjaya -->
        <?php if ($status != ''): ?>
            <div class="alert alert-success py-2">
                <?= htmlspecialchars($status) ?>
            </div>
        <?php endif; ?>

        <form action="proses.php" method="POST">

            <!-- Nama Penuh -->
            <div class="mb-3">

                <label class="form-label">
                    Nama Penuh <span class="text-danger">*</span>
                </label>

                <input type="text" name="nama" class="form-control"
                    value="<?= htmlspecialchars($data['nama']) ?>">

                <?php if (isset($errors['nama'])): ?>
                    <small class="text-danger"><?= $errors['nama'] ?></small>
                <?php endif; ?>

            </div>

            <!-- No. Matrik & No. IC -->
            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        No. Matrik <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="no_matrik" class="form-control"
                        value="<?= htmlspecialchars($data['no_matrik']) ?>">

                    <?php if (isset($errors['no_matrik'])): ?>
                        <small class="text-danger"><?= $errors['no_matrik'] ?></small>
                    <?php endif; ?>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        No. Kad Pengenalan <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="no_ic" class="form-control"
                        value="<?= htmlspecialchars($data['no_ic']) ?>">

                    <?php if (isset($errors['no_ic'])): ?>
                        <small class="text-danger"><?= $errors['no_ic'] ?></small>
                    <?php endif; ?>

                </div>

            </div>

            <!-- No. Telefon & Semester -->
            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        No. Telefon <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="no_tel" class="form-control"
                        value="<?= htmlspecialchars($data['no_tel']) ?>">

                    <?php if (isset($errors['no_tel'])): ?>
                        <small class="text-danger"><?= $errors['no_tel'] ?></small>
                    <?php endif; ?>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Semester <span class="text-danger">*</span>
                    </label>

                    <select name="semester" class="form-select">

                        <option value="">-- Pilih Semester --</option>

                        <?php for ($i = 1; $i <= 6; $i++): ?>

                            <option value="Semester <?= $i ?>"
                                <?= ($data['semester'] == "Semester $i") ? 'selected' : '' ?>>
                                Semester <?= $i ?>
                            </option>

                        <?php endfor; ?>

                    </select>

                    <?php if (isset($errors['semester'])): ?>
                        <small class="text-danger"><?= $errors['semester'] ?></small>
                    <?php endif; ?>

                </div>

            </div>

            <!-- Jantina -->
            <div class="mb-3">

                <label class="form-label d-block">
                    Jantina <span class="text-danger">*</span>
                </label>

                <div class="form-check form-check-inline">

                    <input class="form-check-input" type="radio"
                        name="jantina" id="lelaki" value="Lelaki"
                        <?= ($data['jantina'] == 'Lelaki') ? 'checked' : '' ?>>

                    <label class="form-check-label" for="lelaki">
                        Lelaki
                    </label>

                </div>

                <div class="form-check form-check-inline">

                    <input class="form-check-input" type="radio"
                        name="jantina" id="perempuan" value="Perempuan"
                        <?= ($data['jantina'] == 'Perempuan') ? 'checked' : '' ?>>

                    <label class="form-check-label" for="perempuan">
                        Perempuan
                    </label>

                </div>

                <?php if (isset($errors['jantina'])): ?>
                    <br>
                    <small class="text-danger"><?= $errors['jantina'] ?></small>
                <?php endif; ?>

            </div>

            <!-- Alamat Rumah -->
            <div class="mb-3">

                <label class="form-label">
                    Alamat Rumah <span class="text-danger">*</span>
                </label>

                <textarea name="alamat" class="form-control"
                    rows="2"><?= htmlspecialchars($data['alamat']) ?></textarea>

                <?php if (isset($errors['alamat'])): ?>
                    <small class="text-danger"><?= $errors['alamat'] ?></small>
                <?php endif; ?>

            </div>

            <!-- Button -->
            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Hantar
                </button>

                <a href="index.php?sumber=kosong"
                    class="btn btn-outline-secondary">
                    Kosongkan Borang
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
