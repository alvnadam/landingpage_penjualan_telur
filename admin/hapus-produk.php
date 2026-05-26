<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if ($data['gambar'] != "" && file_exists("../uploads/produk/" . $data['gambar'])) {
  unlink("../uploads/produk/" . $data['gambar']);
}

mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");

header("Location: dashboard.php");
exit;
?>