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

if (isset($_POST['update'])) {
  $nama_produk = $_POST['nama_produk'];
  $harga = $_POST['harga'];
  $deskripsi = $_POST['deskripsi'];

  $gambar_lama = $data['gambar'];
  $gambar_baru = $gambar_lama;

  if ($_FILES['gambar']['name'] != "") {
    $nama_file = $_FILES['gambar']['name'];
    $tmp_file = $_FILES['gambar']['tmp_name'];

    $gambar_baru = time() . "_" . $nama_file;

    move_uploaded_file($tmp_file, "../uploads/produk/" . $gambar_baru);

    if ($gambar_lama != "" && file_exists("../uploads/produk/" . $gambar_lama)) {
      unlink("../uploads/produk/" . $gambar_lama);
    }
  }

  mysqli_query($conn, "UPDATE produk SET 
    nama_produk='$nama_produk',
    harga='$harga',
    deskripsi='$deskripsi',
    gambar='$gambar_baru'
    WHERE id='$id'
  ");

  header("Location: dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Produk - FreshEgg</title>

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
        <h2>Edit Produk</h2>
        <p>Ubah data produk telur</p>
      </div>

      <a href="dashboard.php" class="btn btn-primary">Kembali</a>
    </div>

    <form method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="<?php echo $data['nama_produk']; ?>" required>
      </div>

      <div class="form-group">
        <label>Harga</label>
        <input type="text" name="harga" value="<?php echo $data['harga']; ?>" required>
      </div>

      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="5" required><?php echo $data['deskripsi']; ?></textarea>
      </div>

      <div class="form-group">
        <label>Gambar Lama</label><br>

        <?php if($data['gambar']) : ?>
          <img src="../uploads/produk/<?php echo $data['gambar']; ?>" width="150" style="border-radius:10px;">
        <?php else : ?>
          <p>Belum ada gambar</p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label>Ganti Gambar</label>
        <input type="file" name="gambar" accept="image/*">
      </div>

      <button type="submit" name="update" class="btn btn-primary">
        Update Produk
      </button>

    </form>
  </div>

</body>
</html>