<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi.php ada dan benar
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Dwi</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Grey Theme Variables */
        :root {
            --primary-grey: #6c757d; /* Warna abu-abu utama */
            --dark-grey: #343a40; /* Abu-abu tua untuk kontras */
            --light-grey: #e9ecef; /* Abu-abu muda untuk aksen */
            --text-dark: #212529; /* Teks sangat gelap */
            --text-light: #f8f9fa; /* Teks terang */
            --bg-light: #f8f9fa; /* Latar belakang sangat terang */
            --border-light: #ced4da; /* Garis tepi yang lembut */
            --button-hover-dark: #495057; /* Warna hover untuk tombol */
            --card-bg: #ffffff; /* Latar belakang card */
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            overflow-x: hidden; /* Mencegah scroll horizontal */
        }

        /* Navigasi */
        .navbar {
            background-color: var(--dark-grey); /* Navbar pakai dark grey */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); /* Shadow lebih menonjol */
            padding: 0.8rem 1rem;
        }
        .navbar-brand {
            color: var(--text-light) !important;
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
        }
        .navbar-nav .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: color 0.3s ease, background-color 0.3s ease;
            border-radius: 4px;
        }
        .navbar-nav .nav-link:hover {
            color: var(--light-grey) !important; /* Saat hover jadi abu-abu lembut */
            background-color: rgba(255, 255, 255, 0.15); /* Efek latar belakang transparan saat hover */
        }

        /* Banner */
        .simple-banner {
            background: linear-gradient(135deg, var(--primary-grey) 0%, var(--dark-grey) 100%); /* Gradient abu-abu */
            color: white;
            padding: 60px 0;
            text-align: center;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .simple-banner h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        .simple-banner p.lead {
            font-size: 1.25rem;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.95;
        }

        /* Section Heading */
        .section-heading {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
            position: relative;
            color: var(--dark-grey);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .section-heading::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: -10px;
            width: 90px;
            height: 4px;
            background-color: var(--primary-grey);
            border-radius: 3px;
        }

        /* Card Produk */
        .card {
            background-color: var(--card-bg);
            border: none; /* Tanpa border default */
            border-radius: 10px; /* Lebih membulat */
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1); /* Shadow lebih dalam */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .card:hover {
            transform: translateY(-8px); /* Naik lebih tinggi */
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15); /* Shadow lebih intens */
        }
        .card-img-top {
            width: 100%;
            height: 200px; /* Ukuran gambar sedikit lebih besar */
            object-fit: cover;
            filter: brightness(0.95); /* Sedikit gelap agar teks lebih kontras jika ada */
            transition: filter 0.3s ease;
        }
        .card:hover .card-img-top {
            filter: brightness(1); /* Kembali normal saat hover */
        }
        .card-body {
            padding: 1.25rem; /* Padding lebih besar */
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card-title {
            font-size: 1.15rem;
            margin-bottom: 0.75rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: var(--text-dark);
            font-weight: 700;
        }
        .card-text {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--primary-grey); /* Harga warna primary grey */
            margin-bottom: 0.75rem;
        }
        .price-old {
            text-decoration: line-through;
            color: #8D8D8D; /* Abu-abu netral */
            font-size: 0.9em;
            font-weight: 500;
            display: block;
        }
        .badge-status {
            position: absolute;
            top: 12px;
            left: 12px;
            background-color: var(--dark-grey); /* Badge warna dark grey */
            color: var(--text-light);
            padding: 6px 12px;
            font-size: 0.8em;
            font-weight: bold;
            border-radius: 5px;
            z-index: 10;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        /* Tombol */
        .btn-outline-primary-custom {
            border-color: var(--primary-grey);
            color: var(--primary-grey);
            background-color: transparent;
            font-weight: 600;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            padding: 8px 16px;
            font-size: 1rem;
            border-radius: 5px;
        }
        .btn-outline-primary-custom:hover {
            background-color: var(--primary-grey);
            color: white;
            border-color: var(--primary-grey);
        }
        .btn-primary-custom {
            background-color: var(--dark-grey);
            border-color: var(--dark-grey);
            color: white;
            font-weight: 700;
            padding: 8px 16px;
            font-size: 1rem;
            border-radius: 5px;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn-primary-custom:hover {
            background-color: var(--button-hover-dark);
            border-color: var(--button-hover-dark);
        }

        /* Footer */
        footer {
            background-color: var(--dark-grey);
            color: var(--text-light);
            padding: 2rem 0;
            border-top: 1px solid var(--primary-grey);
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
        }
        footer h6 {
            color: var(--text-light);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        footer hr {
            background-color: var(--light-grey);
            height: 2px;
            border: none;
            opacity: 0.9;
            margin: 1rem auto 1.5rem auto;
        }
        footer a {
            color: var(--light-grey);
            text-decoration: none;
            font-size: 1rem;
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: var(--text-light);
        }
        footer .text-center.p-3 {
            background-color: rgba(0, 0, 0, 0.2); /* Sedikit lebih gelap */
            color: var(--light-grey);
            font-size: 0.9rem;
            padding: 1.25rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .simple-banner h1 { font-size: 2.5rem; }
            .simple-banner p.lead { font-size: 1.1rem; }
            .section-heading { font-size: 2rem; margin-bottom: 2.5rem; }
            .section-heading::after { bottom: -8px; width: 70px; height: 3px; }
            .card-img-top { height: 180px; }
            .card-body { padding: 1rem; }
            .card-title { font-size: 1.05rem; }
            .card-text { font-size: 1.05rem; }
            .btn-primary-custom, .btn-outline-primary-custom { padding: 7px 14px; font-size: 0.95rem; }
        }
        @media (max-width: 576px) {
            .simple-banner { padding: 50px 0; }
            .simple-banner h1 { font-size: 2rem; }
            .simple-banner p.lead { font-size: 1rem; }
            .section-heading { font-size: 1.8rem; margin-bottom: 2rem; }
            .section-heading::after { bottom: -6px; width: 50px; height: 2px; }
            .card-img-top { height: 150px; }
            .card-title { font-size: 0.95rem; }
            .card-text { font-size: 0.95rem; }
            .btn-primary-custom, .btn-outline-primary-custom { padding: 6px 12px; font-size: 0.9rem; }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; // Pastikan file menu.php juga disesuaikan dengan nama toko Tiara ?>

<section class="simple-banner">
    <div class="container">
        <h1>Selamat Datang di Toko Dwi</h1>
        <p class="lead">Temukan koleksi baju.</p>
    </div>
</section>

<section class="py-5" id="produk-terbaru">
    <div class="container">
        <div class="text-center">
            <h2 class="section-heading">Produk Dwi Pilihan</h2>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            <?php
            // Catatan: Anda perlu mengubah `id_kategori` di database Anda
            // agar sesuai dengan kategori "aksesoris jam, gelang, dll".
            // Dari tokotiara.sql, id_kategori untuk 'aksesoris' adalah 5.
            $ambil = $koneksi->query("SELECT * FROM produk WHERE id_kategori = 5 ORDER BY id_produk DESC LIMIT 30"); // **PERBAIKAN DI SINI: Mengubah id_kategori menjadi 5**

            // Periksa apakah ada produk
            if ($ambil->num_rows > 0) {
                while ($perproduk = $ambil->fetch_assoc()):
                    $harga = $perproduk['harga_produk'];
                    $diskon = isset($perproduk['diskon_produk']) && is_numeric($perproduk['diskon_produk']) ? $perproduk['diskon_produk'] : 0;
                    $harga_diskon = $harga - ($harga * $diskon / 100);

            ?>
            <div class="col">
                <div class="card h-100">
                    <?php
                    // Pastikan stok_produk ada dan tidak null sebelum membandingkan
                    if (isset($perproduk['stok_produk']) && $perproduk['stok_produk'] !== null):
                        if ($perproduk['stok_produk'] < 10 && $perproduk['stok_produk'] > 0): ?>
                            <div class="badge-status bg-warning"><i class="fas fa-exclamation-triangle me-1"></i> Stok Terbatas!</div>
                        <?php elseif ($perproduk['stok_produk'] == 0): ?>
                            <div class="badge-status bg-danger"><i class="fas fa-times-circle me-1"></i> Habis</div>
                        <?php endif;
                    endif;
                    ?>
                    <img src="foto_produk/<?php echo htmlspecialchars($perproduk['foto_produk']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($perproduk['nama_produk']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($perproduk['nama_produk']); ?></h5>
                        <?php if($diskon > 0): ?>
                            <p class="card-text mb-2">
                                Rp. <?php echo number_format($harga_diskon,0,',','.'); ?><br>
                                <span class="price-old">Rp. <?php echo number_format($harga,0,',','.'); ?></span>
                            </p>
                        <?php else: ?>
                            <p class="card-text mb-2">Rp. <?php echo number_format($harga,0,',','.'); ?></p>
                        <?php endif; ?>
                        <div class="mt-auto d-flex justify-content-center pt-3">
                            <a href="detail.php?id=<?php echo $perproduk['id_produk']; ?>" class="btn btn-outline-primary-custom me-2">Detail</a>
                            <?php if (isset($perproduk['stok_produk']) && $perproduk['stok_produk'] > 0): ?>
                                <a href="beli.php?id=<?php echo $perproduk['id_produk']; ?>" class="btn btn-primary-custom">Beli</a>
                            <?php else: ?>
                                <button class="btn btn-primary-custom" disabled>Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile;
            } else {
                echo "<div class='col-12'><p class='text-center text-muted'>Belum ada produk aksesoris yang tersedia.</p></div>";
            }
            ?>
        </div>
    </div>
</section>

<footer class="py-4 mt-5">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-6 mb-3">
                <h6 class="text-uppercase fw-bold">Toko Dwi</h6>
                <hr class="mb-3 mt-0 d-inline-block mx-auto" style="width: 70px;"/>
                <p style="font-size: 0.9rem;">Menyediakan koleksi baju premium.</p>
                <p style="font-size: 0.9rem;"><a href="https://www.instagram.com/dwii?igsh=MWFvdHBuY2oyamtpZg%3D%3D&utm_source=qr" target="_blank" class="text-decoration-none"><i class="fab fa-instagram me-2"></i> @ddwi</a></p>
            </div>
        </div>
    </div>
    <div class="text-center p-3" style="font-size: 0.85rem;">
        © 2026 Toko dwi. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>