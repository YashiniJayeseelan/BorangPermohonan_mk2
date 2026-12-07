<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "permohonan_db"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
