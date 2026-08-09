<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

$id = $_GET['id'];

$sql = "SELECT * FROM artikel WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Artikel tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Edit Artikel</h2>

<form action="proses_edit_artikel.php" method="POST">

    <input type="hidden" name="id" value="<?= $data['id']; ?>">

    <div class="mb-3">
        <label class="form-label">Judul Artikel</label>

        <input
            type="text"
            name="judul"
            class="form-control"
            value="<?= htmlspecialchars($data['judul']); ?>"
            required>

    </div>

    <div class="mb-3">

        <label class="form-label">Isi Artikel</label>

        <textarea
            name="isi"
            rows="8"
            class="form-control"
            required><?= htmlspecialchars($data['isi']); ?></textarea>

    </div>

    <button type="submit" class="btn btn-primary">
        Update Artikel
    </button>

    <a href="artikel.php" class="btn btn-secondary">
        Batal
    </a>

</form>

</body>
</html>