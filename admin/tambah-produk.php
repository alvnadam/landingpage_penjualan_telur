<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

if (isset($_POST['simpan'])) {
  $nama_produk = $_POST['nama_produk'];
  $harga = $_POST['harga'];
  $deskripsi = $_POST['deskripsi'];

  $gambar = "";

  if ($_FILES['gambar']['name'] != "") {
    $nama_file = $_FILES['gambar']['name'];
    $tmp_file = $_FILES['gambar']['tmp_name'];

    $gambar = time() . "_" . $nama_file;

    move_uploaded_file($tmp_file, "../uploads/produk/" . $gambar);
  }

  mysqli_query($conn, "INSERT INTO produk (nama_produk, harga, deskripsi, gambar) VALUES ('$nama_produk', '$harga', '$deskripsi', '$gambar')");

  header("Location: dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk - FreshEgg</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
  >

  <link rel="stylesheet" href="../style.css">
</head>
<body class="admin-body">

  <div class="admin-box">
    <div class="admin-header">
      <div>
        <h2>Tambah Produk</h2>
        <p>Tambahkan produk telur baru</p>
      </div>

      <a href="dashboard.php" class="btn btn-primary">Kembali</a>
    </div>

    <form method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>
      </div>

      <div class="form-group">
        <label>Harga</label>
        <input type="text" name="harga" placeholder="Contoh: Rp 27.000 / kg" required>
      </div>

      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="5" required></textarea>
      </div>

      <div class="form-group">
        <label>Gambar Produk</label>
        <input type="file" name="gambar" accept="image/*">
      </div>

      <button type="submit" name="simpan" class="btn btn-primary">
        Simpan Produk
      </button>

    </form>
  </div>

</body>
</html>