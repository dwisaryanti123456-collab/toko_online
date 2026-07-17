<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi.php sudah benar dan terhubung ke database

// Pastikan hanya user yang login yang bisa mengakses keranjang
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>alert('Anda harus login untuk mengakses keranjang belanja.');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Cek apakah keranjang kosong
if(empty($_SESSION['keranjang']) OR !isset($_SESSION["keranjang"])) {
    echo "<script>alert('Keranjang kosong, silakan belanja dulu.');</script>";
    echo "<script>location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Belanja - Toko Dwi</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS Tema Grey (Konsisten dengan tema Toko dwi) */
        :root {
            --primary-grey: #6c757d; /* Warna abu-abu utama */
            --dark-grey: #343a40; /* Abu-abu tua untuk kontras */
            --light-grey: #e9ecef; /* Abu-abu muda untuk aksen */
            --text-dark: #212529; /* Teks sangat gelap */
            --text-light: #f8f9fa; /* Teks terang */
            --bg-light: #f8f9fa; /* Latar belakang sangat terang */
            --border-light: #ced4da; /* Garis tepi yang lembut */
            --card-bg: #FFFFFF; /* Latar belakang kartu/elemen putih */
            --button-hover-dark: #495057; /* Hover untuk tombol utama */
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background-color: var(--dark-grey); /* Menggunakan dark grey */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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
            color: var(--light-grey) !important; /* Menggunakan light grey */
            background-color: rgba(255, 255, 255, 0.15);
        }

        /* Section & Heading */
        .section-heading {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 2.5rem;
            position: relative;
            color: var(--dark-grey); /* Menggunakan dark grey */
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
        }
        .section-heading::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: -10px;
            width: 90px;
            height: 4px;
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            border-radius: 3px;
        }

        /* Content Wrapper for spacing */
        .py-5 {
            padding-top: 3rem !important;
            padding-bottom: 3rem !important;
            flex-grow: 1; /* Make content push footer down */
        }

        /* Table Styling */
        .table {
            color: var(--text-dark);
            border-color: var(--border-light);
            background-color: var(--card-bg);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08); /* Lebih jelas */
            border-radius: 12px; /* Lebih rounded */
            overflow: hidden; /* Penting agar border-radius diterapkan pada konten */
        }
        .table thead th {
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--text-light);
            border-color: var(--dark-grey); /* Menggunakan dark grey */
            font-weight: 600;
            padding: 1rem;
        }
        .table tbody td {
            vertical-align: middle;
            border-color: var(--border-light);
            padding: 1rem;
        }
        .table-hover tbody tr:hover {
            background-color: #f5f5f5; /* Hover background lebih lembut */
        }
        /* Subtotal color */
        .table .text-secondary-emphasis { /* Menggunakan kelas khusus untuk subtotal */
            color: var(--primary-grey) !important; /* Subtotal jadi primary grey */
            font-weight: 700; /* Lebih tebal agar menonjol */
        }

        /* Button Styling */
        .btn {
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        .btn-outline-secondary { /* Tombol "Lanjutkan Belanja" */
            border-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--primary-grey); /* Menggunakan primary grey */
            background-color: transparent;
        }
        .btn-outline-secondary:hover {
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--text-light);
            border-color: var(--primary-grey); /* Menggunakan primary grey */
        }
        .btn-primary { /* Tombol "Checkout" */
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            border-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--text-light);
            padding: 0.6rem 1.5rem; /* Lebih besar */
        }
        .btn-primary:hover {
            background-color: var(--dark-grey); /* Menggunakan dark grey */
            border-color: var(--dark-grey); /* Menggunakan dark grey */
        }
        .btn-danger { /* Tombol "Hapus" */
            background-color: #dc3545; /* Tetap merah standar untuk hapus */
            border-color: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        /* Footer */
        footer {
            background-color: var(--dark-grey); /* Menggunakan dark grey */
            color: var(--text-light);
            padding: 2rem 0;
            border-top: 1px solid var(--primary-grey); /* Menggunakan primary grey */
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
            margin-top: auto; /* Push footer to the bottom */
        }
        footer h6 {
            color: var(--text-light);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        footer hr {
            background-color: var(--light-grey); /* Menggunakan light grey */
            height: 2px;
            border: none;
            opacity: 0.9;
            margin: 1rem auto 1.5rem auto;
        }
        footer a {
            color: var(--light-grey); /* Menggunakan light grey */
            text-decoration: none;
            font-size: 1rem;
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: var(--text-light);
        }
        footer .text-center.p-3 {
            background-color: rgba(0, 0, 0, 0.2);
            color: var(--light-grey);
            font-size: 0.9rem;
            padding: 1.25rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .section-heading { font-size: 2rem; margin-bottom: 2rem; }
            .section-heading::after { bottom: -8px; width: 70px; height: 3px; }
            .table th, .table td { font-size: 0.85rem; padding: 0.8rem; }
            .btn { padding: 0.4rem 0.8rem; font-size: 0.9rem; }
            .d-flex.justify-content-between.mt-4 {
                flex-direction: column; /* Stack buttons vertically */
                align-items: stretch; /* Stretch to full width */
            }
            .d-flex.justify-content-between.mt-4 a {
                margin-bottom: 0.5rem; /* Add space between stacked buttons */
                text-align: center;
            }
        }
        @media (max-width: 576px) {
            .section-heading { font-size: 1.8rem; margin-bottom: 1.5rem; }
            .section-heading::after { bottom: -6px; width: 50px; height: 2px; }
            .table th, .table td { font-size: 0.75rem; padding: 0.6rem; }
            .btn { padding: 0.3rem 0.6rem; font-size: 0.8rem; }
            .d-flex.justify-content-between.mt-4 a {
                margin-bottom: 0.4rem;
            }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; // Pastikan file menu.php ada dan berisi navigasi ?>

<section class="py-5">
    <div class="container">
        <h2 class="mb-5 text-center section-heading">🛒 Keranjang Belanja Anda</h2>
        
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = 1; ?>
                    <?php foreach ($_SESSION['keranjang'] as $id_produk => $jumlah): ?>
                        <?php
                        // Gunakan prepared statement untuk keamanan
                        $stmt_produk = $koneksi->prepare("SELECT * FROM produk WHERE id_produk=?");
                        $stmt_produk->bind_param("i", $id_produk);
                        $stmt_produk->execute();
                        $result_produk = $stmt_produk->get_result();
                        $pecah = $result_produk->fetch_assoc();
                        $stmt_produk->close();

                        $subharga = $pecah["harga_produk"] * $jumlah;
                        ?>
                        <tr>
                            <td><?php echo $nomor++; ?></td>
                            <td class="text-start"><?php echo htmlspecialchars($pecah['nama_produk']); ?></td>
                            <td>Rp. <?php echo number_format($pecah["harga_produk"], 0, ',', '.'); ?></td>
                            <td><?php echo $jumlah; ?></td>
                            <td class="text-secondary-emphasis">Rp. <?php echo number_format($subharga, 0, ',', '.'); ?></td>
                            <td>
                                <a href="hapuskeranjang.php?id=<?php echo htmlspecialchars($id_produk); ?>" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-4 flex-column flex-md-row gap-2">
            <a href="index.php" class="btn btn-outline-secondary">← Lanjutkan Belanja</a>
            <a href="checkout.php" class="btn btn-primary">Checkout →</a>
        </div>
    </div>
</section>

<footer class="py-4 mt-auto">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-6 mb-3">
                <h6 class="text-uppercase fw-bold">Toko dwi</h6>
                <hr class="mb-3 mt-0 d-inline-block mx-auto" style="width: 70px;"/>
                <p style="font-size: 0.9rem;">Menyediakan koleksi baju premium.</p>
                <p style="font-size: 0.9rem;"><a href="https://www.instagram.com/dwi_baju?igsh=..." target="_blank" class="text-decoration-none"><i class="fab fa-instagram me-2"></i> @dwi_baju</a></p>
            </div>
        </div>
    </div>
    <div class="text-center p-3" style="font-size: 0.85rem;">
        © <?php echo date('Y'); ?> Toko dwi. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>