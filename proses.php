<?php
session_start();

include("db.php");

// Get form data
$nama = trim($_POST['nama']);

// Validation
if (empty($nama)) {
    $_SESSION['error'] = "Sila isi nama anda!";
    header("Location: index.php");
    exit();
}

// 1. SESSION
$_SESSION['nama'] = $nama;

// 2. COOKIES (7 days)
setcookie("nama", $nama, time() + (86400 * 7), "/");

// 3. MYSQL
$sql = "INSERT INTO permohonan (nama) VALUES (?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $nama);

if (mysqli_stmt_execute($stmt)) {

    echo "<h2>Permohonan Berjaya!</h2>";
    echo "Nama: " . htmlspecialchars($nama);

} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
<br>
<a href="index.php">Kembali</a>
