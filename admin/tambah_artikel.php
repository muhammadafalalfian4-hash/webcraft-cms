<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Artikel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Tambah Artikel</h2>

<form action="proses_tambah_artikel.php" method="POST">

    <div class="mb-3">
        <label>Judul Artikel</label>
        <input
            type="text"
            name="judul"
            class="form-control"
            required>
    </div>

    <div class="mb-3">
        <label>Isi Artikel</label>

        <textarea
            name="isi"
            rows="8"
            class="form-control"
            required></textarea>

    </div>

    <button
        type="submit"
        class="btn btn-success">

        Simpan Artikel

    </button>

    <a href="artikel.php" class="btn btn-secondary">
        Kembali
    </a>

</form>

</body>
</html>