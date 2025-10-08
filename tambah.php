<?php
require 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $spesialis = $_POST['spesialis'];
    $hari = $_POST['hari'];
    $mulai = $_POST['mulai'];
    $selesai = $_POST['selesai'];

    $stmt = $pdo->prepare("INSERT INTO dokter (nama_dokter, spesialis, hari_praktek, jam_mulai, jam_selesai) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nama, $spesialis, $hari, $mulai, $selesai]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Jadwal Dokter</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #eef2f3;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

form {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    width: 400px;
}

h2 {
    text-align: center;
    color: #2c3e50;
}

input, button {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

button {
    background: #27ae60;
    color: white;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background: #1e8449;
}
</style>
</head>
<body>

<form method="POST">
  <h2>Tambah Jadwal Dokter</h2>
  <input type="text" name="nama" placeholder="Nama Dokter" required>
  <input type="text" name="spesialis" placeholder="Spesialis" required>
  <input type="text" name="hari" placeholder="Hari Praktek" required>
  <input type="time" name="mulai" required>
  <input type="time" name="selesai" required>
  <button type="submit">Simpan</button>
</form>

</body>
</html>
