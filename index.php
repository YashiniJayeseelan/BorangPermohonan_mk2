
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

require 'borang_view.php';

?>
