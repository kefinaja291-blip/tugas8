<?php
require 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM dokter ORDER BY hari_praktek, jam_mulai");
$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jadwal Dokter Rumah Sakit</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f6f9fc;
    padding: 40px;
}

h2 {
    text-align: center;
    color: #2c3e50;
}

a {
    background: #3498db;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    margin-right: 10px;
}
a:hover {
    background: #2980b9;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}
th {
    background: #3498db;
    color: white;
}
tr:nth-child(even) {
    background: #f9f9f9;
}
.action a {
    padding: 6px 10px;
    border-radius: 6px;
}
.action .edit {
    background: #f39c12;
}
.action .hapus {
    background: #e74c3c;
}
.action a:hover {
    opacity: 0.8;
}
</style>
</head>
<body>

<h2>Jadwal Dokter Rumah Sakit</h2>
<div style="text-align:center; margin-bottom:20px;">
  <a href="tambah.php">Tambah Jadwal Dokter</a>
  <a href="logout.php">Logout</a>
</div>

<table>
  <tr>
    <th>Nama Dokter</th>
    <th>Spesialis</th>
    <th>Hari Praktek</th>
    <th>Jam Mulai</th>
    <th>Jam Selesai</th>
    <th>Aksi</th>
  </tr>
  <?php foreach ($data as $row): ?>
  <tr>
    <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
    <td><?= htmlspecialchars($row['spesialis']) ?></td>
    <td><?= htmlspecialchars($row['hari_praktek']) ?></td>
    <td><?= $row['jam_mulai'] ?></td>
    <td><?= $row['jam_selesai'] ?></td>
    <td class="action">
      <a class="edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
      <a class="hapus" href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>
