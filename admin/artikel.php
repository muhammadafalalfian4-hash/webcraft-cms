<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM artikel ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Artikel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Data Artikel</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Dashboard
</a>

<a href="tambah_artikel.php" class="btn btn-success mb-3">
Tambah Artikel
</a>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Judul</th>
<th>Tanggal</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['judul']; ?></td>

<td><?= $row['created_at']; ?></td>

<td>

<a href="edit_artikel.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_artikel.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus artikel?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</body>
</html>