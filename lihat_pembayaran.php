<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi.php sudah benar dan terhubung ke database

// Pastikan pelanggan sudah login
if (!isset($_SESSION["pelanggan"]) OR empty($_SESSION["pelanggan"]))
{
    echo "<script>alert('Anda harus login untuk melihat riwayat pembayaran.');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// 1. Ambil id_pembelian dari URL dan lakukan validasi dasar
$id_pembelian = isset($_GET['id']) ? $koneksi->real_escape_string($_GET['id']) : null; // Tambahkan real_escape_string untuk keamanan

if (empty($id_pembelian)) {
    echo "<script>alert('ID Pembelian tidak ditemukan.');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}

// 2. Ambil data pembayaran dan pembelian dengan JOIN
// Pastikan hanya pembayaran milik pelanggan yang login yang bisa dilihat
$id_pelanggan_login = $_SESSION["pelanggan"]['id_pelanggan'];

// Menggunakan Prepared Statement untuk keamanan lebih
$stmt = $koneksi->prepare("SELECT pembayaran.*, pembelian.id_pelanggan, pembelian.total_pembelian 
                           FROM pembayaran 
                           JOIN pembelian ON pembayaran.id_pembelian = pembelian.id_pembelian 
                           WHERE pembelian.id_pembelian=? AND pembelian.id_pelanggan=?");
$stmt->bind_param("ii", $id_pembelian, $id_pelanggan_login);
$stmt->execute();
$result = $stmt->get_result();
$detbay = $result->fetch_assoc();
$stmt->close();

// 3. Validasi apakah data pembayaran ditemukan untuk pembelian tersebut
if (empty($detbay))
{
    echo "<script>alert('Data pembayaran untuk pesanan ini belum tersedia atau Anda tidak memiliki akses.');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lihat Pembayaran - TokoDwi</title>     
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Grey Theme Variables (Sama dengan index.php Toko Tiara) */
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

        /* Navbar */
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

        /* Section & Heading */
        .section-heading {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 2.5rem;
            position: relative;
            color: var(--dark-grey); /* Warna dark grey */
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
            background-color: var(--primary-grey); /* Warna primary grey */
            border-radius: 3px;
        }

        /* Container & Card */
        .container {
            margin-top: 3rem;
            margin-bottom: 3rem;
            flex-grow: 1; /* Make content push footer down */
        }
        .card {
            border: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1); /* Shadow lebih dalam */
            border-radius: 10px; /* Lebih membulat */
            background-color: var(--card-bg);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px); /* Naik sedikit saat hover */
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.15); /* Shadow lebih intens */
        }
        .card-header {
            background-color: var(--primary-grey); /* Menggunakan primary-grey */
            color: var(--text-light);
            border-radius: 10px 10px 0 0 !important; /* Sesuaikan dengan card border-radius */
            padding: 1.25rem 1.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
        }
        .card-body {
            padding: 2rem !important;
        }

        /* Table */
        .table {
            color: var(--text-dark);
            border-color: var(--border-light);
        }
        .table th, .table td {
            vertical-align: middle;
            padding: 1rem;
            border-color: var(--border-light);
        }
        .table td:first-child {
            font-weight: 600;
        }
        /* Make Total Tagihan stand out */
        .table td strong:contains("Total Tagihan") + td {
            color: var(--dark-grey); /* Warna dark grey */
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* Image */
        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px; /* Lebih bulat */
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: block; /* Agar margin auto bekerja */
            margin: 0 auto; /* Tengah gambar */
        }

        /* Footer */
        footer {
            background-color: var(--dark-grey); /* Warna dark grey */
            color: var(--text-light);
            padding: 2rem 0;
            border-top: 1px solid var(--primary-grey); /* Warna primary grey */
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
            background-color: var(--light-grey); /* Warna light grey */
            height: 2px;
            border: none;
            opacity: 0.9;
            margin: 1rem auto 1.5rem auto;
        }
        footer a {
            color: var(--light-grey); /* Warna light grey */
            text-decoration: none;
            font-size: 1rem;
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: var(--text-light);
        }
        footer .text-center.p-3 {
            background-color: rgba(0, 0, 0, 0.2);
            color: var(--light-grey); /* Warna light grey */
            font-size: 0.9rem;
            padding: 1.25rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-header { font-size: 1.3rem; padding: 1rem 1.25rem; }
            .card-body { padding: 1.5rem !important; }
            .table th, .table td { font-size: 0.9rem; padding: 0.8rem; }
            .img-fluid { margin-top: 1.5rem; } /* Add space above image on smaller screens */
        }
        @media (max-width: 576px) {
            .section-heading { font-size: 1.8rem; margin-bottom: 2rem; }
            .card-header { font-size: 1.2rem; }
            .card-body { padding: 1rem !important; }
            .table th, .table td { font-size: 0.8rem; padding: 0.6rem; }
            .table td strong:contains("Total Tagihan") + td {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

    <?php include 'menu.php'; // Pastikan file menu.php juga disesuaikan dengan tema grey Toko Tiara ?>

    <div class="container">
        <div class="card">
            <div class="card-header">
                Detail Pembayaran Anda
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td><strong>Nama Penyetor</strong></td>
                                    <td><?php echo htmlspecialchars($detbay["nama"]); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Bank Pengirim</strong></td> <td><?php echo htmlspecialchars($detbay["bank"]); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Pembayaran</strong></td>
                                    <td><?php echo date("d F Y", strtotime($detbay["tanggal"])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Dibayar</strong></td>
                                    <td>Rp. <?php echo number_format($detbay["jumlah"], 0, ',', '.'); ?></td>
                                </tr>    
                                <tr>
                                    <td><strong>Total Tagihan</strong></td>
                                    <td>Rp. <?php echo number_format($detbay["total_pembelian"], 0, ',', '.'); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <p class="text-center fw-bold mb-3">Bukti Pembayaran</p>
                        <img src="bukti_pembayaran/<?php echo htmlspecialchars($detbay["bukti"]); ?>" alt="Bukti Pembayaran" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 mt-auto">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-md-6 mb-3">
                    <h6 class="text-uppercase fw-bold">TokoDwi</h6>
                    <hr class="mb-3 mt-0 d-inline-block mx-auto" style="width: 70px;"/>
                    <p style="font-size: 0.9rem;">Menyediakan koleksi baju premium.</p>
                    <p style="font-size: 0.9rem;"><a href="https://www.instagram.com/mrtartla21?igsh=NHVyYXhrZjBvNTM5" target="_blank" class="text-decoration-none"><i class="fab fa-instagram me-2"></i> @dwii</a></p>
                </div>
            </div>
        </div>
        <div class="text-center p-3" style="font-size: 0.85rem;">
            © 2026 Tokodwi. All rights reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>