<?php
session_start();

$nama      = trim($_POST['nama'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_ic     = trim($_POST['no_ic'] ?? '');
$no_tel    = trim($_POST['no_tel'] ?? '');
$jantina   = trim($_POST['jantina'] ?? '');
$semester  = trim($_POST['semester'] ?? '');
$alamat    = trim($_POST['alamat'] ?? '');

// Semak jika ada ruangan wajib yang kosong
if ($nama == '' || $no_matrik == '' || $no_ic == '' || $no_tel == '' || $jantina == '' || $semester == '' || $alamat == '') {
    header("Location: index.php?sumber=kosong&error=Sila lengkapkan semua ruangan bertanda *.");
    exit;
}

$rekod = [
    'nama'      => $nama,
    'no_matrik' => $no_matrik,
    'no_ic'     => $no_ic,
    'no_tel'    => $no_tel,
    'jantina'   => $jantina,
    'semester'  => $semester,
    'alamat'    => $alamat
];

// 1. Session: data hilang selepas tutup browser
$_SESSION['asrama'] = $rekod;

// 2. Cookies: data hilang selepas tamat tempoh (30 saat)
setcookie("asrama", json_encode($rekod), time() + 300, "/");

// 3. MySQL: data kekal
$conn = new mysqli("localhost", "root", "", "borangpermohonan");
$stmt = $conn->prepare("INSERT INTO permohonan (nama, no_matrik, no_ic, no_tel, jantina, semester, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $nama, $no_matrik, $no_ic, $no_tel, $jantina, $semester, $alamat);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: index.php?sumber=session&status=Permohonan berjaya disimpan ke Session, Cookies dan MySQL!");
exit;