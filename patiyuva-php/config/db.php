<?php
$host = "sql213.infinityfree.com";
$db   = "if0_40769972_patiyuvaphp";
$user = "if0_40769972";
$pass = "eFk4pMBeJBZBmp"; // buraya kendi şifreni yaz

try {
  $pdo = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8mb4",
    $user,
    $pass,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
  );
} catch (PDOException $e) {
  die("Veritabanı bağlantı hatası");
}
