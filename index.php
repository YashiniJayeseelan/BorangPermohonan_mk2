
<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "borangpermohonan");

// Semak sambungan database
if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

// Tentukan sumber data
$sumber = $_GET['sumber'] ?? 'session';
$status = $_GET['status'] ?? '';

// Data asal borang
$data = [
    'nama'      => '',
    'no_matrik' => '',
    'no_ic'     => '',
    'no_tel'    => '',
    'jantina'   => '',
    'semester'  => '',
    'alamat'    => ''
];

// Error asal
$errors = [
    'nama'      => '',
    'no_matrik' => '',
    'no_ic'     => '',
    'no_tel'    => '',
    'jantina'   => '',
    'semester'  => '',
    'alamat'    => ''
];

// Ambil data dan error jika terdapat ralat
if ($sumber == 'ralat') {

    if (isset($_SESSION['form_errors'])) {
        $errors = array_merge($errors, $_SESSION['form_errors']);
    }

    if (isset($_SESSION['form_old'])) {
        $data = array_merge($data, $_SESSION['form_old']);
    }

    unset($_SESSION['form_errors'], $_SESSION['form_old']);

// Ambil data daripada Session
} elseif ($sumber == 'session' && isset($_SESSION['asrama'])) {

    $data = array_merge($data, $_SESSION['asrama']);

// Ambil data daripada Cookies
} elseif ($sumber == 'cookies' && isset($_COOKIE['asrama'])) {

    $cookieData = json_decode($_COOKIE['asrama'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }

// Ambil data daripada MySQL
} elseif ($sumber == 'mysql') {

    $res = $conn->query(
        "SELECT * FROM permohonan ORDER BY id ASC LIMIT 1"
    );

    if ($res && ($row = $res->fetch_assoc())) {
        $data = array_merge($data, $row);
    }
}

// Tutup database
$conn->close();

// Paparkan borang
require 'borang.view.php';
?>
