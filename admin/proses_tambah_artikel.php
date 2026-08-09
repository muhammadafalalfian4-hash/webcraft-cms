<?php
session_start();

require_once "../config/koneksi.php";

$judul = $_POST['judul'];
$isi    = $_POST['isi'];

$sql = "INSERT INTO artikel (judul, isi) VALUES (?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ss", $judul, $isi);

mysqli_stmt_execute($stmt);

header("Location: artikel.php");
exit;