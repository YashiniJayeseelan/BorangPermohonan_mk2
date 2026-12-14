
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

if ($jantina == '') {
    $errors['jantina'] = "Sila pilih Jantina.";
}

if ($semester == '') {
    $errors['semester'] = "Sila pilih Semester.";
}

if ($alamat == '') {
    $errors['alamat'] = "Sila isi Alamat Rumah.";
}

// Simpan data borang
$rekod = [
    'nama'      => $nama,
    'no_matrik' => $no_matrik,
    'no_ic'     => $no_ic,
    'no_tel'    => $no_tel,
    'jantina'   => $jantina,
    'semester'  => $semester,
    'alamat'    => $alamat
];

// Jika terdapat error
if (!empty($errors)) {

    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = $rekod;

    header("Location: index.php?sumber=ralat");
    exit;
}

// 1. Simpan data ke Session
$_SESSION['asrama'] = $rekod;

// 2. Simpan data ke Cookies selama 300 saat
setcookie("asrama", json_encode($rekod), time() + 300, "/");

// 3. Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "borangpermohonan");

// Semak sambungan database
if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

// Semak rekod sedia ada
$cek = $conn->query(
    "SELECT id FROM permohonan ORDER BY id ASC LIMIT 1"
);

// Jika rekod sudah ada, UPDATE
if ($cek && ($row = $cek->fetch_assoc())) {

    $idRekod = (int)$row['id'];

    $stmt = $conn->prepare("UPDATE permohonan SET
        nama = ?,
        no_matrik = ?,
        no_ic = ?,
        no_tel = ?,
        jantina = ?,
        semester = ?,
        alamat = ?
        WHERE id = ?");

    $stmt->bind_param(
        "sssssssi",
        $nama,
        $no_matrik,
        $no_ic,
        $no_tel,
        $jantina,
        $semester,
        $alamat,
        $idRekod
    );

    if ($stmt->execute()) {
        $mesej = "Rekod berjaya dikemas kini (UPDATE)!";
    } else {
        die("Rekod gagal dikemas kini: " . $stmt->error);
    }

// Jika rekod belum ada, INSERT
} else {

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

    if ($stmt->execute()) {
        $mesej = "Rekod berjaya disimpan (INSERT)!";
    } else {
        die("Rekod gagal disimpan: " . $stmt->error);
    }
}

// Tutup statement dan database
$stmt->close();
$conn->close();

// Kembali ke halaman utama
header("Location: index.php?sumber=session&status=" . urlencode($mesej));
exit;
?>
