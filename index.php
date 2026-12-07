<?php
session_start();
include("config.php");

$message = "";
$message_type = "";

$nama = $_COOKIE['nama'] ?? "";
$email = $_COOKIE['email'] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama']);
    $matrik = trim($_POST['matrik']);
    $email = trim($_POST['email']);
    $telefon = trim($_POST['telefon']);
    $kelas = trim($_POST['kelas']);
    $program = trim($_POST['program']);
    $tarikh = $_POST['tarikh'];
    $tujuan = trim($_POST['tujuan']);

    // Validation
    if (
        empty($nama) || empty($matrik) ||
        empty($email) || empty($telefon) ||
        empty($kelas) || empty($program) ||
        empty($tarikh) || empty($tujuan)
    ) {
        $message = "Please fill in all required fields.";
        $message_type = "danger";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "danger";
    }
    else {

        // MySQL: Save application
        $sql = "INSERT INTO applications
        (nama, no_matrik, email, telefon, kelas,
        jenis_program, tarikh_program, tujuan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssssss",
            $nama, $matrik, $email, $telefon,
            $kelas, $program, $tarikh, $tujuan
        );

        if ($stmt->execute()) {

            // Session: Store applicant name temporarily
            $_SESSION['nama_pemohon'] = $nama;

            // Cookies: Remember name and email for 30 days
            setcookie("nama", $nama, time() + (86400 * 30), "/");
            setcookie("email", $email, time() + (86400 * 30), "/");

            $message = "Your application has been submitted successfully!";
            $message_type = "success";

            // Clear other form fields after successful submission
            $matrik = "";
            $telefon = "";
            $kelas = "";
            $program = "";
            $tarikh = "";
            $tujuan = "";

        } else {
            $message = "Unable to submit application. Please try again.";
            $message_type = "danger";
        }

        $stmt->close();
    }
}

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Borang Permohonan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body {
    background-color: #f1f4f9;
    font-family: Arial, sans-serif;
}

.container {
    max-width: 800px;
}

.form-container {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

h2 {
    color: #0057A8;
    font-weight: bold;
}

.section-title {
    color: #0057A8;
    font-weight: bold;
    border-bottom: 2px solid #e5e5e5;
    padding-bottom: 8px;
    margin-top: 25px;
}

.btn-submit {
    background-color: #0057A8;
    color: white;
}

.btn-submit:hover {
    background-color: #003F7D;
    color: white;
}

</style>

</head>

<body>

<div class="container my-5">

<div class="form-container">

<div class="text-center mb-4">

<h2>BORANG PERMOHONAN</h2>

<p class="text-muted">
Sila lengkapkan maklumat di bawah untuk membuat permohonan.
</p>

</div>

<?php if (!empty($message)) { ?>

<div class="alert alert-<?php echo $message_type; ?>">
    <?php echo clean($message); ?>
</div>

<?php } ?>

<?php if (isset($_SESSION['nama_pemohon'])) { ?>

<p class="text-success">
Welcome back, <?php echo clean($_SESSION['nama_pemohon']); ?>!
</p>

<?php } ?>

<form method="POST" action="">

<h5 class="section-title">A. Maklumat Pemohon</h5>

<div class="mb-3">
<label class="form-label">Nama Penuh *</label>
<input type="text" name="nama" class="form-control"
value="<?php echo clean($nama); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">No. Matrik *</label>
<input type="text" name="matrik" class="form-control"
value="<?php echo clean($matrik ?? ''); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Alamat Email *</label>
<input type="email" name="email" class="form-control"
value="<?php echo clean($email); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">No. Telefon *</label>
<input type="tel" name="telefon" class="form-control"
value="<?php echo clean($telefon ?? ''); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Kelas / Jabatan *</label>
<input type="text" name="kelas" class="form-control"
value="<?php echo clean($kelas ?? ''); ?>" required>
</div>

<h5 class="section-title">B. Maklumat Permohonan</h5>

<div class="mb-3">

<label class="form-label">Jenis Program *</label>

<select name="program" class="form-select" required>

<option value="">-- Select Program --</option>

<option value="Seminar"
<?php if (($program ?? '') == "Seminar") echo "selected"; ?>>
Seminar
</option>

<option value="Workshop"
<?php if (($program ?? '') == "Workshop") echo "selected"; ?>>
Workshop
</option>

<option value="Competition"
<?php if (($program ?? '') == "Competition") echo "selected"; ?>>
Competition
</option>

<option value="Educational Trip"
<?php if (($program ?? '') == "Educational Trip") echo "selected"; ?>>
Educational Trip
</option>

<option value="Other"
<?php if (($program ?? '') == "Other") echo "selected"; ?>>
Other
</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">Tarikh Program *</label>

<input type="date" name="tarikh" class="form-control"
value="<?php echo clean($tarikh ?? ''); ?>" required>

</div>

<div class="mb-3">

<label class="form-label">Tujuan Permohonan *</label>

<textarea name="tujuan" class="form-control"
rows="4" required><?php echo clean($tujuan ?? ''); ?></textarea>

</div>

<h5 class="section-title">C. Pengesahan</h5>

<div class="form-check mb-4">

<input type="checkbox" class="form-check-input"
id="confirm" required>

<label class="form-check-label" for="confirm">
Saya mengesahkan bahawa semua maklumat yang diberikan adalah benar.
</label>

</div>

<div class="d-flex gap-2">

<button type="submit" class="btn btn-submit px-4">
Hantar Permohonan
</button>

<button type="reset" class="btn btn-secondary px-4">
Reset
</button>

</div>

</form>

<hr class="my-4">

<p class="text-muted small mb-1">
<strong>Session:</strong>
<?php
if (isset($_SESSION['nama_pemohon'])) {
    echo "Applicant session is active.";
} else {
    echo "No active applicant session.";
}
?>
</p>

<p class="text-muted small mb-1">
<strong>Cookies:</strong>
<?php
if (isset($_COOKIE['nama'])) {
    echo "Applicant information is remembered.";
} else {
    echo "No saved applicant information.";
}
?>
</p>

<p class="text-muted small mb-0">
<strong>MySQL:</strong> Application records are stored in the database.
</p>

</div>
</div>

</body>
</html>
