<?php
session_start(); // PASTIKAN INI ADA DI BARIS PALING ATAS, SEBELUM KARAKTER APAPUN
include 'koneksi.php';

// Set timezone untuk PHP agar waktu sesuai
date_default_timezone_set('Asia/Jakarta');

// mendapatkan id_produk dari url
$id_produk = isset($_GET['id']) ? $koneksi->real_escape_string($_GET['id']) : null;

// query ambil data menggunakan prepared statement untuk keamanan
if ($id_produk) {
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id_produk);
    $stmt->execute();
    $result = $stmt->get_result();
    $detail = $result->fetch_assoc();
    $stmt->close();

    // Jika produk tidak ditemukan
    if (empty($detail)) {
        echo "<script>alert('Produk tidak ditemukan.');</script>";
        echo "<script>location='index.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID Produk tidak valid.');</script>";
    echo "<script>location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Produk - <?= htmlspecialchars($detail['nama_produk']) ?> - Toko Dwi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* Grey Theme Variables (Consistent with index.php & daftar.php) */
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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden; /* Mencegah scroll horizontal */
        }

        /* Navigasi (menu.php) */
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

        /* Section Heading for Detail Page */
        .section-heading {
            font-size: 2.2rem; /* Slightly smaller for detail title */
            font-weight: 700;
            margin-bottom: 2.5rem;
            position: relative;
            color: var(--dark-grey);
            text-transform: uppercase;
            text-align: left; /* Aligned left for detail page */
            letter-spacing: 0.5px;
        }
        .section-heading::after {
            content: '';
            position: absolute;
            left: 0; /* Aligned left for detail page */
            transform: translateX(0);
            bottom: -8px;
            width: 70px;
            height: 3px;
            background-color: var(--primary-grey);
            border-radius: 2px;
        }

        section.konten {
            padding: 40px 0;
            flex-grow: 1; /* Agar konten mengisi ruang yang tersedia */
        }
        .produk-img {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1); /* Shadow lebih dalam */
            border: 1px solid var(--border-light); /* Tambahkan border */
        }
        .harga {
            font-size: 1.8rem;
            color: var(--primary-grey); /* Warna abu-abu utama */
            font-weight: 700;
            margin-bottom: 15px;
        }
        .stok {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: var(--text-dark); /* Warna teks gelap */
        }
        .deskripsi {
            margin-top: 30px;
            line-height: 1.8; /* Line height lebih nyaman dibaca */
            color: var(--text-dark);
        }

        /* Button Styling */
        .btn-primary {
            background-color: var(--dark-grey); /* Mengikuti tombol index.php */
            border-color: var(--dark-grey);
            color: white;
            font-weight: 700;
            transition: background-color 0.3s ease, border-color 0.3s ease;
            padding: 8px 16px;
            font-size: 1rem;
            border-radius: 5px;
        }
        .btn-primary:hover {
            background-color: var(--button-hover-dark);
            border-color: var(--button-hover-dark);
        }

        /* Footer (Consistent with index.php & daftar.php) */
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
            .section-heading { font-size: 1.8rem; margin-bottom: 2rem; }
            .section-heading::after { bottom: -6px; width: 50px; height: 2px; }
            section.konten { padding: 30px 0; }
            .produk-img { margin-bottom: 1.5rem; }
            .harga { font-size: 1.5rem; }
            .stok { font-size: 1rem; }
            .btn-primary { padding: 7px 14px; font-size: 0.95rem; }
        }
        @media (max-width: 576px) {
            .section-heading { font-size: 1.5rem; margin-bottom: 1.5rem; }
            .section-heading::after { bottom: -5px; width: 40px; height: 1px; }
            section.konten { padding: 20px 0; }
            .harga { font-size: 1.3rem; }
            .stok { font-size: 0.9rem; }
            .btn-primary { padding: 6px 12px; font-size: 0.9rem; }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<section class="konten">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <img src="foto_produk/<?= htmlspecialchars($detail['foto_produk']) ?>" alt="<?= htmlspecialchars($detail['nama_produk']) ?>" class="produk-img img-fluid" />
            </div>
            <div class="col-md-6">
                <h2 class="section-heading"><?= htmlspecialchars($detail['nama_produk']) ?></h2>
                <div class="harga">Rp <?= number_format($detail['harga_produk'], 0, ',', '.') ?></div>
                <div class="stok">Stok: <?= (int)$detail['stok_produk'] ?></div>

                <form method="post" class="mb-4" style="max-width: 180px;">
                    <div class="input-group">
                        <input type="number" name="jumlah" class="form-control" min="1" max="<?= (int)$detail['stok_produk'] ?>" required />
                        <button type="submit" name="beli" class="btn btn-primary">Beli</button>
                    </div>
                </form>

                <?php
                if (isset($_POST['beli'])) {
                    $jumlah = (int)$_POST['jumlah'];
                    if ($jumlah > 0 && $jumlah <= (int)$detail['stok_produk']) {
                        $_SESSION['keranjang'][$id_produk] = $jumlah;
                        echo "<script>alert('Produk telah masuk ke keranjang belanja');</script>";
                        echo "<script>location='keranjang.php';</script>";
                    } else {
                        echo "<script>alert('Jumlah tidak valid atau melebihi stok yang tersedia.');</script>";
                    }
                }
                ?>

                <p class="deskripsi"><?= nl2br(htmlspecialchars($detail['deskripsi_produk'])) ?></p>
            </div>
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
                <p style="font-size: 0.9rem;"><a href="https://www.instagram.com/dwi_baju" target="_blank" class="text-decoration-none"><i class="fab fa-instagram me-2"></i> dwi_baju</a></p>
            </div>
        </div>
    </div>
    <div class="text-center p-3" style="font-size: 0.85rem;">
        © <?= date('Y'); ?> Toko dwi. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>