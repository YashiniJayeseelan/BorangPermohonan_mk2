<?php
session_start();


$nama      = trim($_POST['nama'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_ic     = trim($_POST['no_ic'] ?? '');
$no_tel    = trim($_POST['no_tel'] ?? '');
$jantina   = trim($_POST['jantina'] ?? '');
$semester  = trim($_POST['semester'] ?? '');
$alamat    = trim($_POST['alamat'] ?? '');

// Simpan mesej error

$errors = [];

if ($nama == '') {
    $errors['nama'] = "Sila isi Nama Penuh.";
}

if ($no_matrik == '') {
    $errors['no_matrik'] = "Sila isi No. Matrik.";
}

if ($no_ic == '') {
    $errors['no_ic'] = "Sila isi No. Kad Pengenalan.";
}

if ($no_tel == '') {
    $errors['no_tel'] = "Sila isi No. Telefon.";
}

if ($semester == '') {
    $errors['semester'] = "Sila pilih Semester.";
}

if ($jantina == '') {
    $errors['jantina'] = "Sila pilih Jantina.";
}

if ($alamat == '') {
    $errors['alamat'] = "Sila isi Alamat Rumah.";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;

    header("Location: index.php?sumber=kosong");
    exit;
}

// Simpan rekod
$rekod = [
    'nama'      => $nama,
    'no_matrik' => $no_matrik,
    'no_ic'     => $no_ic,
    'no_tel'    => $no_tel,
    'jantina'   => $jantina,
    'semester'  => $semester,
    'alamat'    => $alamat
];

// 1. Session
$_SESSION['asrama'] = $rekod;

// 2. Cookies (300 saat)
setcookie("asrama", json_encode($rekod), time() + 300, "/");

// 3. MySQL
$conn = new mysqli("localhost", "root", "", "borangpermohonan");

$stmt = $conn->prepare("INSERT INTO permohonan 
(nama, no_matrik, no_ic, no_tel, jantina, semester, alamat) 
VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "sssssss",
    $nama,
    $no_matrik,
    $no_ic,
    $no_tel,
    $jantina,
    $semester,
    $alamat
);

$stmt->execute();

$stmt->close();
$conn->close();

header("Location: index.php?sumber=session&status=Permohonan berjaya disimpan ke Session, Cookies dan MySQL!");

exit;
?>
