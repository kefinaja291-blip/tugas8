<?php
require 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM dokter WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Data</title>
<style>
body {
    background: #f4f4f4;
    font-family: 'Poppins', sans-serif;
    text-align: center;
    color: #2c3e50;
    margin-top: 100px;
}
a {
    display: inline-block;
    margin-top: 20px;
    background: #3498db;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}
a:hover {
    background: #2980b9;
}
</style>
</head>
<body>
<h2>Data berhasil dihapus.</h2>
<a href="index.php">Kembali ke Daftar Dokter</a>
</body>
</html>
