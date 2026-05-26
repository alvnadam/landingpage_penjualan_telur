<?php
include 'config/database.php';

$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
$nomor_wa = "6281395719843";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>FreshEgg Farm - Telur Ayam Fresh Berkualitas</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
  >

  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
  />

  <link rel="stylesheet" href="style.css">
</head>

<body>

  <header>
    <div class="container">
      <nav>
        <div class="logo">FreshEgg</div>

        <div class="nav-links">
          <a href="#">Home</a>
          <a href="#keunggulan">Keunggulan</a>
          <a href="#produk">Produk</a>
          <a href="#kontak">Kontak</a>
          <a href="admin/login.php">Admin</a>
        </div>
      </nav>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <h1>
          Telur Ayam Fresh Berkualitas Langsung dari Peternakan
        </h1>

        <p>
          Menyediakan telur ayam segar harian dengan kualitas terbaik,
          higienis, dan harga bersahabat untuk rumah tangga,
          warung, UMKM, hingga reseller.
        </p>

        <div class="hero-buttons">
          <a href="https://wa.me/<?php echo $nomor_wa; ?>" class="btn btn-primary">
            <i class="fa-brands fa-whatsapp"></i>
            Pesan Sekarang
          </a>

          <a href="#produk" class="btn btn-secondary">
            Lihat Produk
          </a>
        </div>
      </div>
    </div>
  </section>

  <section id="keunggulan">
    <div class="container">

      <div class="section-title">
        <h2>Kenapa Memilih Kami?</h2>
        <p>Kualitas terbaik dengan pelayanan terpercaya</p>
      </div>

      <div class="features">

        <div class="feature-card">
          <i class="fa-solid fa-egg"></i>
          <h3>Fresh Setiap Hari</h3>
          <p>
            Telur diambil langsung dari peternakan setiap hari
            untuk menjaga kualitas dan kesegaran.
          </p>
        </div>

        <div class="feature-card">
          <i class="fa-solid fa-truck-fast"></i>
          <h3>Pengiriman Cepat</h3>
          <p>
            Siap kirim ke rumah, toko, atau usaha Anda
            dengan packing aman dan rapi.
          </p>
        </div>

        <div class="feature-card">
          <i class="fa-solid fa-tags"></i>
          <h3>Harga Kompetitif</h3>
          <p>
            Harga lebih hemat untuk pembelian grosir
            maupun eceran.
          </p>
        </div>

        <div class="feature-card">
          <i class="fa-solid fa-shield-heart"></i>
          <h3>Higienis & Berkualitas</h3>
          <p>
            Proses penyortiran dan penyimpanan dilakukan
            secara bersih dan aman.
          </p>
        </div>

      </div>
    </div>
  </section>

  <section class="products" id="produk">

    <div class="container">

      <div class="section-title">
        <h2>Produk Kami</h2>
        <p>Pilih telur sesuai kebutuhan Anda</p>
      </div>

      <div class="product-grid">

        <?php while($row = mysqli_fetch_assoc($produk)) : ?>

          <?php
            $gambar = $row['gambar'];

            if ($gambar == NULL || $gambar == "") {
              $gambar_produk = "https://images.unsplash.com/photo-1587486913049-53fc88980cfc?q=80&w=1200&auto=format&fit=crop";
            } else {
              $gambar_produk = "uploads/produk/" . $gambar;
            }

            $pesan = "Halo, saya mau pesan " . $row['nama_produk'] . " " . $row['harga'];
          ?>

          <div class="product-card">
            <img
              src="<?php echo $gambar_produk; ?>"
              alt="<?php echo $row['nama_produk']; ?>"
            >

            <div class="product-content">
              <h3><?php echo $row['nama_produk']; ?></h3>
              <div class="price"><?php echo $row['harga']; ?></div>

              <p>
                <?php echo $row['deskripsi']; ?>
              </p>

              <a
                href="https://wa.me/<?php echo $nomor_wa; ?>?text=<?php echo urlencode($pesan); ?>"
                class="btn btn-primary"
              >
                Beli Sekarang
              </a>
            </div>
          </div>

        <?php endwhile; ?>

      </div>

    </div>
  </section>

  <section>
    <div class="container">

      <div class="cta">
        <h2>
          Siap Memesan Telur Fresh Hari Ini?
        </h2>

        <p>
          Hubungi kami sekarang dan pilih telur ukuran kecil atau ukuran besar
          sesuai kebutuhan Anda.
        </p>

        <a href="https://wa.me/<?php echo $nomor_wa; ?>" class="btn">
          <i class="fa-brands fa-whatsapp"></i>
          Chat WhatsApp
        </a>
      </div>

    </div>
  </section>

  <footer id="kontak">

    <div class="container">

      <div class="footer-grid">

        <div class="footer-col">
          <h3>FreshEgg</h3>

          <p>
            Supplier telur ayam segar berkualitas
            untuk rumah tangga, UMKM, dan reseller.
          </p>

          <div class="socials">
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#"><i class="fa-brands fa-tiktok"></i></a>
          </div>
        </div>

        <div class="footer-col">
          <h3>Menu</h3>

          <p><a href="#">Home</a></p>
          <p><a href="#keunggulan">Keunggulan</a></p>
          <p><a href="#produk">Produk</a></p>
          <p><a href="#kontak">Kontak</a></p>
        </div>

        <div class="footer-col">
          <h3>Kontak</h3>

          <p><i class="fa-solid fa-phone"></i> +62 813-9571-9843</p>
          <p><i class="fa-brands fa-whatsapp"></i> Pesan langsung lewat WhatsApp</p>
          <p><i class="fa-solid fa-location-dot"></i> Jawa Barat, Indonesia</p>
        </div>

      </div>

      <div class="copyright">
        © 2026 FreshEgg Farm. All Rights Reserved.
      </div>

    </div>

  </footer>

</body>
</html>