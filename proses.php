
<?php
session_start();

// Ambil data daripada borang
$nama      = trim($_POST['nama'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_ic     = trim($_POST['no_ic'] ?? '');
$no_tel    = trim($_POST['no_tel'] ?? '');
$jantina   = trim($_POST['jantina'] ?? '');
$semester  = trim($_POST['semester'] ?? '');
$alamat    = trim($_POST['alamat'] ?? '');

// Semak input kosong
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

// Jika terdapat error
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    // Simpan input lama
    $_SESSION['old'] = [
        'nama'      => $nama,
        'no_matrik' => $no_matrik,
        'no_ic'     => $no_ic,
        'no_tel'    => $no_tel,
        'jantina'   => $jantina,
        'semester'  => $semester,
        'alamat'    => $alamat
    ];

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

// 1. Simpan ke Session
$_SESSION['asrama'] = $rekod;

// 2. Simpan ke Cookies selama 300 saat
setcookie("asrama", json_encode($rekod), time() + 300, "/");

// 3. Simpan rekod baharu ke MySQL
$conn = new mysqli("localhost", "root", "", "borangpermohonan");

if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO permohonan
(nama, no_matrik, no_ic, no_tel, jantina, semester, alamat)
VALUES (?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Query gagal: " . $conn->error);
}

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

if ($stmt->execute()) {

    $stmt->close();
    $conn->close();

    header("Location: index.php?sumber=session&status=Permohonan berjaya disimpan ke Session, Cookies dan MySQL!");
    exit;

} else {
    die("Rekod gagal disimpan: " . $stmt->error);
}

?>
