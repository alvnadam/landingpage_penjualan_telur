<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - FreshEgg</title>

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
        <h2>Dashboard Admin</h2>
        <p>Kelola produk telur FreshEgg</p>
      </div>

      <div class="action-buttons">
        <a href="../index.php" class="btn btn-primary">Lihat Website</a>
        <a href="tambah-produk.php" class="btn btn-edit">Tambah Produk</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      </div>
    </div>

    <table class="admin-table">
      <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
      </tr>

      <?php
      $no = 1;
      while($row = mysqli_fetch_assoc($produk)) :
      ?>

      <tr>
        <td><?php echo $no++; ?></td>

        <td>
          <?php if($row['gambar']) : ?>
            <img src="../uploads/produk/<?php echo $row['gambar']; ?>" alt="Produk">
          <?php else : ?>
            <span>Tidak ada</span>
          <?php endif; ?>
        </td>

        <td><?php echo $row['nama_produk']; ?></td>
        <td><?php echo $row['harga']; ?></td>
        <td><?php echo $row['deskripsi']; ?></td>

        <td>
          <div class="action-buttons">
            <a href="edit-produk.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">
              Edit
            </a>

            <a
              href="hapus-produk.php?id=<?php echo $row['id']; ?>"
              class="btn btn-danger"
              onclick="return confirm('Yakin ingin menghapus produk ini?')"
            >
              Hapus
            </a>
          </div>
        </td>
      </tr>

      <?php endwhile; ?>

    </table>

  </div>

</body>
</html>