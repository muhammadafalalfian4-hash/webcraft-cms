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
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h1>Dashboard Admin</h1>

<hr>

<h3>Selamat Datang,
<?php echo $_SESSION['nama']; ?>
</h3>

<p>Role :
<?php echo $_SESSION['role']; ?>
</p>

<hr>

<a href="artikel.php" class="btn btn-success">
Kelola Artikel
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>
</body>
</html>