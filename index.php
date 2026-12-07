<?php

session_start();
include("config.php");

// Default messages
$message = "";
$message_type = "";

// Default form values from cookies
$nama = $_COOKIE['nama'] ?? "";
$matrik = "";
$email = $_COOKIE['email'] ?? "";
$telefon = "";
$kelas = "";
$program = "";
$tarikh = "";
$tujuan = "";

// Cookie status
$cookieSaved = isset($_COOKIE['nama']);

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $nama = trim($_POST['nama'] ?? "");
    $matrik = trim($_POST['matrik'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $telefon = trim($_POST['telefon'] ?? "");
    $kelas = trim($_POST['kelas'] ?? "");
    $program = trim($_POST['program'] ?? "");
    $tarikh = $_POST['tarikh'] ?? "";
    $tujuan = trim($_POST['tujuan'] ?? "");

    // Validate empty fields
    if (
        empty($nama) ||
        empty($matrik) ||
        empty($email) ||
        empty($telefon) ||
        empty($kelas) ||
        empty($program) ||
        empty($tarikh) ||
        empty($tujuan)
    ) {

        $message = "Please complete all required fields.";
        $message_type = "danger";

    }

    // Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    }

    // Validate confirmation
    elseif (!isset($_POST['confirm'])) {

        $message = "Please confirm your application.";
        $message_type = "danger";

    }

    else {

        // Insert application into MySQL
        $sql = "INSERT INTO applications
        (nama, no_matrik, email, telefon, kelas,
        jenis_program, tarikh_program, tujuan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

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

                // COOKIES - Save for 30 days
                setcookie(
                    "nama",
                    $nama,
                    time() + (86400 * 30),
                    "/"
                );

                setcookie(
                    "email",
                    $email,
                    time() + (86400 * 30),
                    "/"
                );

                $cookieSaved = true;

                $message = "Your application has been submitted successfully!";
                $message_type = "success";

                // Clear fields after successful submission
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

        } else {

            $message = "Database error: " . $conn->error;
            $message_type = "danger";

        }
    }
}

// Display output safely
function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

// Get total applications from MySQL
$totalResult = $conn->query(
    "SELECT COUNT(*) AS total FROM applications"
);

$totalRow = $totalResult->fetch_assoc();
$totalApplications = $totalRow['total'];

// Get latest applications
$latestApplications = $conn->query(
    "SELECT id, nama, no_matrik, jenis_program, tarikh_hantar
     FROM applications
     ORDER BY id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <!-- Bootstrap CSS -->
    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body {
            background-color: #f1f4f9;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 850px;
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

        .system-buttons .btn {
            min-width: 110px;
        }

        .info-panel {
            display: none;
            margin-bottom: 20px;
        }

        .info-panel.active {
            display: block;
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


    <!-- SESSION, COOKIES AND MYSQL BUTTONS -->
    <div class="system-buttons d-flex justify-content-center
    flex-wrap gap-2 mb-4">

        <button type="button"
        class="btn btn-primary"
        onclick="showPanel('sessionPanel')">
            Session
        </button>

        <button type="button"
        class="btn btn-success"
        onclick="showPanel('cookiePanel')">
            Cookies
        </button>

        <button type="button"
        class="btn btn-secondary"
        onclick="showPanel('mysqlPanel')">
            MySQL
        </button>

    </div>


    <!-- SESSION PANEL -->
    <div id="sessionPanel"
    class="alert alert-primary info-panel">

        <h5>Session Information</h5>

        <?php if (isset($_SESSION['nama_pemohon'])) { ?>

            <p class="mb-1">
                <strong>Status:</strong> Session Active
            </p>

            <p class="mb-0">
                <strong>Applicant Name:</strong>
                <?php echo clean($_SESSION['nama_pemohon']); ?>
            </p>

        <?php } else { ?>

            <p class="mb-0">
                No active applicant session.
                Please submit an application first.
            </p>

        <?php } ?>

    </div>


    <!-- COOKIES PANEL -->
    <div id="cookiePanel"
    class="alert alert-success info-panel">

        <h5>Cookies Information</h5>

        <?php if ($cookieSaved) { ?>

            <p class="mb-1">
                <strong>Status:</strong> Cookies Saved
            </p>

            <p class="mb-1">
                <strong>Name:</strong>
                <?php echo clean(
                    $cookieSaved ? ($nama ?: ($_COOKIE['nama'] ?? '')) : ''
                ); ?>
            </p>

            <p class="mb-0">
                <strong>Email:</strong>
                <?php echo clean(
                    $email ?: ($_COOKIE['email'] ?? '')
                ); ?>
            </p>

            <small>
                Cookies will expire after 30 days.
            </small>

        <?php } else { ?>

            <p class="mb-0">
                No saved cookies.
                Submit an application to save applicant details.
            </p>

        <?php } ?>

    </div>


    <!-- MYSQL PANEL -->
    <div id="mysqlPanel"
    class="alert alert-secondary info-panel">

        <h5>MySQL Information</h5>

        <p class="mb-2">
            <strong>Database:</strong> Connected
        </p>

        <p class="mb-2">
            <strong>Database Name:</strong> borang_permohonan
        </p>

        <p class="mb-3">
            <strong>Total Applications:</strong>
            <?php echo $totalApplications; ?>
        </p>

        <h6>Latest Applications</h6>

        <div class="table-responsive">

            <table class="table table-bordered table-sm">

                <thead class="table-light">

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Matric No.</th>
                        <th>Program</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($latestApplications &&
                    $latestApplications->num_rows > 0) { ?>

                        <?php while ($row = $latestApplications->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?php echo clean($row['id']); ?>
                                </td>

                                <td>
                                    <?php echo clean($row['nama']); ?>
                                </td>

                                <td>
                                    <?php echo clean($row['no_matrik']); ?>
                                </td>

                                <td>
                                    <?php echo clean($row['jenis_program']); ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="4" class="text-center">
                                No applications found.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- SUCCESS / ERROR MESSAGE -->
    <?php if (!empty($message)) { ?>

        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo clean($message); ?>
        </div>

    <?php } ?>


    <!-- APPLICATION FORM -->
    <form method="POST" action="">

        <!-- SECTION A -->
        <h5 class="section-title">
            A. Maklumat Pemohon
        </h5>


        <div class="mb-3">

            <label class="form-label">
                Nama Penuh *
            </label>

            <input type="text"
            name="nama"
            class="form-control"
            placeholder="Masukkan nama penuh"
            value="<?php echo clean($nama); ?>"
            required>

        </div>


        <div class="mb-3">

            <label class="form-label">
                No. Matrik *
            </label>

            <input type="text"
            name="matrik"
            class="form-control"
            placeholder="Masukkan nombor matrik"
            value="<?php echo clean($matrik); ?>"
            required>

        </div>


        <div class="mb-3">

            <label class="form-label">
                Alamat Emel *
            </label>

            <input type="email"
            name="email"
            class="form-control"
            placeholder="example@email.com"
            value="<?php echo clean($email); ?>"
            required>

        </div>


        <div class="mb-3">

            <label class="form-label">
                No. Telefon *
            </label>

            <input type="tel"
            name="telefon"
            class="form-control"
            placeholder="Contoh: 0123456789"
            value="<?php echo clean($telefon); ?>"
            required>

        </div>


        <div class="mb-3">

            <label class="form-label">
                Kelas *
            </label>

            <input type="text"
            name="kelas"
            class="form-control"
            placeholder="Contoh: DIT3A"
            value="<?php echo clean($kelas); ?>"
            required>

        </div>


        <!-- SECTION B -->
        <h5 class="section-title">
            B. Maklumat Permohonan
        </h5>


        <div class="mb-3">

            <label class="form-label">
                Jenis Program *
            </label>

            <select name="program"
            class="form-select" required>

                <option value="">
                    -- Pilih Program --
                </option>

                <option value="Seminar"
                <?php echo $program == "Seminar" ? "selected" : ""; ?>>
                    Seminar
                </option>

                <option value="Workshop"
                <?php echo $program == "Workshop" ? "selected" : ""; ?>>
                    Workshop
                </option>

                <option value="Competition"
                <?php echo $program == "Competition" ? "selected" : ""; ?>>
                    Competition
                </option>

                <option value="Educational Trip"
                <?php echo $program == "Educational Trip" ? "selected" : ""; ?>>
                    Educational Trip
                </option>

                <option value="Other"
                <?php echo $program == "Other" ? "selected" : ""; ?>>
                    Other
                </option>

            </select>

        </div>


        <div class="mb-3">

            <label class="form-label">
                Tarikh Program *
            </label>

            <input type="date"
            name="tarikh"
            class="form-control"
            value="<?php echo clean($tarikh); ?>"
            required>

        </div>


        <div class="mb-3">

            <label class="form-label">
                Tujuan Permohonan *
            </label>

            <textarea name="tujuan"
            class="form-control"
            rows="4"
            placeholder="Nyatakan tujuan permohonan anda..."
            required><?php echo clean($tujuan); ?></textarea>

        </div>


        <!-- SECTION C -->
        <h5 class="section-title">
            C. Pengesahan
        </h5>


        <div class="form-check mb-4">

            <input type="checkbox"
            name="confirm"
            class="form-check-input"
            id="confirm"
            required>

            <label class="form-check-label"
            for="confirm">

                Saya mengesahkan bahawa semua maklumat
                yang diberikan adalah benar.

            </label>

        </div>


        <!-- SUBMIT AND RESET -->
        <div class="d-flex gap-2">

            <button type="submit"
            class="btn btn-submit px-4">

                Hantar Permohonan

            </button>

            <button type="reset"
            class="btn btn-secondary px-4">

                Reset

            </button>

        </div>

    </form>

</div>

</div>


<!-- JAVASCRIPT FOR THREE BUTTONS -->
<script>

function showPanel(panelId) {

    // Hide all information panels
    document.querySelectorAll('.info-panel').forEach(function(panel) {
        panel.classList.remove('active');
    });

    // Display selected panel
    document.getElementById(panelId).classList.add('active');

}

</script>

</body>
</html>