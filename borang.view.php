
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan JPKK</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-12 col-md-8 col-lg-7">

            <div class="card shadow-sm">

                <!-- Tajuk dan butang di bahagian atas -->
                <div class="card-header bg-primary text-white">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h4 class="mb-0">Borang Permohonan JPKK</h4>

                        <div class="d-flex gap-2">

                            <a href="index.php?sumber=session"
                               class="btn btn-light btn-sm">
                                Session
                            </a>

                            <a href="index.php?sumber=cookies"
                               class="btn btn-success btn-sm">
                                Cookies
                            </a>

                            <a href="index.php?sumber=mysql"
                               class="btn btn-dark btn-sm">
                                MySQL
                            </a>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <!-- Mesej berjaya -->
                    <?php if ($status != ''): ?>

                        <div class="alert alert-success">
                            <?= htmlspecialchars($status) ?>
                        </div>

                    <?php endif; ?>

                    <!-- Borang Permohonan -->
                    <form action="proses.php" method="POST">

                        <!-- Nama Penuh -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nama Penuh <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="<?= htmlspecialchars($data['nama']) ?>">

                            <?php if ($errors['nama'] != ''): ?>
                                <small class="text-danger">
                                    <?= htmlspecialchars($errors['nama']) ?>
                                </small>
                            <?php endif; ?>

                        </div>

                        <!-- No Matrik -->
                        <div class="mb-3">

                            <label class="form-label">
                                No. Matrik <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="no_matrik"
                                   class="form-control"
                                   value="<?= htmlspecialchars($data['no_matrik']) ?>">

                            <?php if ($errors['no_matrik'] != ''): ?>
                                <small class="text-danger">
                                    <?= htmlspecialchars($errors['no_matrik']) ?>
                                </small>
                            <?php endif; ?>

                        </div>

                        <!-- No Kad Pengenalan -->
                        <div class="mb-3">

                            <label class="form-label">
                                No. Kad Pengenalan <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="no_ic"
                                   class="form-control"
                                   value="<?= htmlspecialchars($data['no_ic']) ?>">

                            <?php if ($errors['no_ic'] != ''): ?>
                                <small class="text-danger">
                                    <?= htmlspecialchars($errors['no_ic']) ?>
                                </small>
                            <?php endif; ?>

                        </div>

                        <!-- No Telefon -->
                        <div class="mb-3">

                            <label class="form-label">
                                No. Telefon <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="no_tel"
                                   class="form-control"
                                   value="<?= htmlspecialchars($data['no_tel']) ?>">

                            <?php if ($errors['no_tel'] != ''): ?>
                                <small class="text-danger">
                                    <?= htmlspecialchars($errors['no_tel']) ?>
                                </small>
                            <?php endif; ?>

                        </div>

                        <!-- Jantina -->
                        <div class="mb-3">

                            <label class="form-label">
                                Jantina <span class="text-danger">*</span>
                            </label>

                            <select name="jantina" class="form-select">

                                <option value="">-- Pilih Jantina --</option>

                                <option value="Lelaki"
                                    <?= $data['jantina'] == 'Lelaki' ? 'selected' : '' ?>>
                                    Lelaki
                                </option>

                                <option value="Perempuan"
                                    <?= $data['jantina'] == 'Perempuan' ? 'selected' : '' ?>>
                                    Perempuan
                                </option>

                            </select>

                            <?php if ($errors['jantina'] != ''): ?>
                                <small class="text-danger">
                                    <?= htmlspecialchars($errors['jantina']) ?>
                                </small>
                            <?php endif; ?>

                        </div>

                        <!-- Semester -->
                        <div class="mb-3">

                            <label class="form-label">
                                Semester <span class="text-danger">*</span>
                            </label>

                            <select name="semester" class="form-select">

                                <option value="">-- Pilih Semester --</option>

                                <?php for ($i = 1; $i <= 6; $i++): ?>

                                    <option value="<?= $i ?>"
                                        <?= $data['semester'] == $i ? 'selected' : '' ?>>
                                        Semester <?= $i ?>
                                    </option>

                                <?php endfor; ?>

                            </select>

                            <?php if ($errors['semester'] != ''): ?>
                                <small class="text-danger">
                                    <?= htmlspecialchars($errors['semester']) ?>
                                </small>
                            <?php endif; ?>

                        </div>

                        <!-- Alamat Rumah -->
                        <div class="mb-3">

                            <label class="form-label">
                                Alamat Rumah <span class="text-danger">*</span>
                            </label>

                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"><?= htmlspecialchars($data['alamat']) ?></textarea>

                            <?php if ($errors['alamat'] != ''): ?>
                                <small class="text-danger">
                                    <?= htmlspecialchars($errors['alamat']) ?>
                                </small>
                            <?php endif; ?>

                        </div>

                        <!-- Butang Hantar -->
                        <div class="d-grid">

                            <button type="submit" class="btn btn-primary">
                                Hantar Permohonan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
