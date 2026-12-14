
<?php
session_start();

// Paparan sumber data
$sumber = $_GET['sumber'] ?? 'session';
$status = $_GET['status'] ?? '';

// Ambil error
$errors = $_SESSION['errors'] ?? [];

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

// Ambil data daripada Session
if ($sumber == 'session' && isset($_SESSION['asrama'])) {

    $data = array_merge($data, $_SESSION['asrama']);

}

// Ambil data daripada Cookies
elseif ($sumber == 'cookies' && isset($_COOKIE['asrama'])) {

    $cookieData = json_decode($_COOKIE['asrama'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }

}

// Ambil data daripada MySQL
elseif ($sumber == 'mysql') {

    $conn = new mysqli("localhost", "root", "", "borangpermohonan");

    if (!$conn->connect_error) {

        $res = $conn->query("SELECT * FROM permohonan ORDER BY id DESC LIMIT 1");

        if ($res && $row = $res->fetch_assoc()) {
            $data = array_merge($data, $row);
        }

        $conn->close();
    }

}

// Kekalkan data lama jika validation gagal
if (isset($_SESSION['old'])) {
    $data = array_merge($data, $_SESSION['old']);
}

// Padam data sementara selepas digunakan
unset($_SESSION['errors']);
unset($_SESSION['old']);

// Paparkan interface
require 'borang.view.php';
