<?php
$host = "localhost";
$user = "xiirpl3-27"; // ganti sesuai username MySQL kamu
$pass = "0081427913";     // ganti sesuai password MySQL kamu
$db   = "db_xiirpl3-27_2";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

session_start();
?>
