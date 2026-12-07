<?php
session_start();
include("config.php");

$message = "";
$message_type = "";

$nama = $_COOKIE['nama'] ?? "";
$email = $_COOKIE['email'] ?? "";

$matrik = "";
$telefon = "";
$kelas = "";
$program = "";
$tarikh = "";
$tujuan = "";

$cookie_saved = isset($_COOKIE['nama']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $nama = trim($_POST['nama']);
    $matrik = trim($_POST['matrik']);
    $email = trim($_POST['email']);
    $telefon = trim($_POST['telefon']);
    $kelas = trim($_POST['kelas']);
    $program = trim($_POST['program']);
    $tarikh = $_POST['tarikh'];
    $tujuan = trim($_POST['tujuan']);

    // Check empty fields
    if (
        empty($nama) || empty($matrik) ||
        empty($email) || empty($telefon) ||
        empty($kelas) || empty($program) ||
        empty($tarikh) || empty($tujuan)
    ) {
        $message = "Please complete all required fields.";
        $message_type = "danger";
    }

    // Check email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "danger";
    }

    // Check confirmation
    elseif (!isset($_POST['confirm'])) {
        $message = "Please confirm your application details.";
        $message_type = "danger";
    }

    else {

        // Insert data into MySQL
        $sql = "INSERT INTO applications
        (nama, no_matrik, email, telefon, kelas,
        jenis_program, tarikh_program, tujuan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssssss",
            $nama,
            $matrik,
            $email,
            $telefon,
            $kelas,
            $program,
            $tarikh,
            $tujuan
        );

        if ($stmt->execute()) {

            // SESSION
            $_SESSION['nama_pemohon'] = $nama;

            // COOKIES - Remember for 30 days
            setcookie("nama", $nama, time() + (86400 * 30), "/");
            setcookie("email", $email, time() + (86400 * 30), "/");

            $cookie_saved = true;

            $message = "Your application has been submitted successfully!";
            $message_type = "success";

            // Clear form after successful submission
            $matrik = "";
            $telefon = "";
            $kelas = "";
            $program = "";
            $tarikh = "";
            $tujuan = "";

        } else {
            $message = "Error submitting application.";
            $message_type = "danger";
        }

        $stmt->close();
    }
}

// Secure output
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

    <!-- Bootstrap CSS -->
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
            background-color: white;
            padding: 35px;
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
            border-bottom: 2px solid #eeeeee;
            padding-bottom: 10px;
            margin-top: 25px;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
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

        <!-- FORM TITLE -->
        <div class="text-center mb-4">

            <h2>BORANG PERMOHONAN</h2>

            <p class="text-muted">
                Sila lengkapkan semua maklumat yang diperlukan.
            </p>

        </div>

        <!-- SUCCESS / ERROR MESSAGE -->
        <?php if (!empty($message)) { ?>

            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo clean($message); ?>
            </div>

        <?php } ?>

        <!-- SESSION MESSAGE -->
        <?php if (isset($_SESSION['nama_pemohon'])) { ?>

            <div class="alert alert-info">
                Welcome, <?php echo clean($_SESSION['nama_pemohon']); ?>!
            </div>

        <?php } ?>

        <form method="POST" action="">

            <!-- SECTION A -->
            <h5 class="section-title">
                A. Maklumat Pemohon
            </h5>

            <div class="mb-3">
                <label class="form-label">Nama Penuh *</label>

                <input type="text" name="nama"
                class="form-control"
                value="<?php echo clean($nama); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Matrik *</label>

                <input type="text" name="matrik"
                class="form-control"
                value="<?php echo clean($matrik); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Emel *</label>

                <input type="email" name="email"
                class="form-control"
                value="<?php echo clean($email); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Telefon *</label>

                <input type="tel" name="telefon"
                class="form-control"
                value="<?php echo clean($telefon); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas *</label>

                <input type="text" name="kelas"
                class="form-control"
                value="<?php echo clean($kelas); ?>" required>
            </div>


            <!-- SECTION B -->
            <h5 class="section-title">
                B. Maklumat Permohonan
            </h5>

            <div class="mb-3">

                <label class="form-label">Jenis Program *</label>

                <select name="program" class="form-select" required>

                    <option value="">-- Pilih Program --</option>

                    <option value="Seminar">Seminar</option>

                    <option value="Workshop">Workshop</option>

                    <option value="Competition">Competition</option>

                    <option value="Educational Trip">Educational Trip</option>

                    <option value="Other">Other</option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Tarikh Program *</label>

                <input type="date" name="tarikh"
                class="form-control"
                value="<?php echo clean($tarikh); ?>" required>

            </div>

            <div class="mb-3">

                <label class="form-label">Tujuan Permohonan *</label>

                <textarea name="tujuan"
                class="form-control" rows="4"
                placeholder="Nyatakan tujuan permohonan anda..."
                required><?php echo clean($tujuan); ?></textarea>

            </div>


            <!-- SECTION C -->
            <h5 class="section-title">
                C. Pengesahan
            </h5>

            <div class="form-check mb-4">

                <input type="checkbox" name="confirm"
                class="form-check-input" id="confirm" required>

                <label class="form-check-label" for="confirm">
                    Saya mengesahkan bahawa semua maklumat yang diberikan adalah benar.
                </label>

            </div>


            <!-- BUTTONS -->
            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-submit px-4">
                    Hantar Permohonan
                </button>

                <button type="reset" class="btn btn-secondary px-4">
                    Reset
                </button>

            </div>

        </form>


        <!-- SYSTEM INFORMATION -->
        <hr class="my-4">

        <h6 class="fw-bold">System Information</h6>

        <p class="small text-muted mb-1">
            <strong>Session:</strong>

            <?php
            if (isset($_SESSION['nama_pemohon'])) {
                echo "Active - Applicant information stored.";
            } else {
                echo "No active applicant session.";
            }
            ?>
        </p>

        <p class="small text-muted mb-1">
            <strong>Cookies:</strong>

            <?php
            if ($cookie_saved) {
                echo "Saved - Applicant details remembered.";
            } else {
                echo "No saved cookie information.";
            }
            ?>
        </p>

        <p class="small text-muted mb-0">
            <strong>MySQL:</strong> Connected - Application records stored in database.
        </p>

    </div>

</div>

</body>
</html>
