<?php
session_start();

require_once "../config/koneksi.php";

$id = $_POST['id'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];

$sql = "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ssi", $judul, $isi, $id);

mysqli_stmt_execute($stmt);

header("Location: artikel.php");
exit;