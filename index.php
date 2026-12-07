<?php
session_start();

// Get saved name
$nama = $_SESSION['nama'] ?? $_COOKIE['nama'] ?? "";

// Get error message
$error = $_SESSION['error'] ?? "";
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borang Permohonan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">Borang Permohonan</h2>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Pemohon *</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="<?php echo htmlspecialchars($nama); ?>"
                   required>

            <small class="text-danger">
                <?php echo htmlspecialchars($error); ?>
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            Hantar
        </button>

    </form>

</div>

</body>
</html>
