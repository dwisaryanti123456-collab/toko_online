<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi.php sudah benar dan terhubung ke database

// Memastikan pelanggan sudah login
if (!isset($_SESSION["pelanggan"]) || empty($_SESSION["pelanggan"])) {
    echo "<script>alert('Anda harus login untuk melihat nota pembelian Anda.');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// --- PENGOLAHAN DATA & VALIDASI PHP ---
// Pastikan id pembelian ada dan tidak kosong
$id_pembelian = isset($_GET['id']) ? $koneksi->real_escape_string($_GET['id']) : null;

if (empty($id_pembelian)) {
    echo "<script>alert('ID Pembelian tidak ditemukan. Silakan kembali ke riwayat belanja Anda.');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}

// Ambil ID pelanggan yang sedang login untuk validasi kepemilikan
$id_pelanggan_login = $_SESSION['pelanggan']['id_pelanggan'];

// Query untuk mengambil detail pembelian beserta data pelanggan DAN data ongkir
// Ditambahkan JOIN ke tabel 'ongkir' untuk mendapatkan nama_kota dan tarif
$stmt = $koneksi->prepare("SELECT pembelian.*, pelanggan.*, ongkir.nama_kota, ongkir.tarif FROM pembelian
                            JOIN pelanggan ON pembelian.id_pelanggan = pelanggan.id_pelanggan
                            JOIN ongkir ON pembelian.id_ongkir = ongkir.id_ongkir
                            WHERE pembelian.id_pembelian=? AND pembelian.id_pelanggan=?");
$stmt->bind_param("ii", $id_pembelian, $id_pelanggan_login);
$stmt->execute();
$result = $stmt->get_result();
$detail = $result->fetch_assoc();
$stmt->close();

// Cek apakah data pembelian ditemukan dan memang milik pelanggan yang login
if (empty($detail)) {
    echo "<script>alert('Nota pembelian tidak ditemukan atau Anda tidak memiliki akses untuk melihat nota ini.');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}

// Ambil status pembelian dari data detail
// Pastikan default 'pending' jika status_pembelian tidak ada (meskipun seharusnya selalu ada)
$status_pembelian = strtolower($detail['status_pembelian'] ?? 'pending');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Nota Pembelian</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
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

        /* Navigasi (tetap seperti di index.php) */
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
        section.konten {
            padding: 50px 0;
        }
        .section-heading {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
            position: relative;
            color: var(--dark-grey); /* Mengikuti tema abu-abu */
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
            background-color: var(--primary-grey); /* Mengikuti tema abu-abu */
            border-radius: 3px;
        }

        /* Card-like Styling for Detail Header */
        .detail-header {
            background-color: #ffffff; /* Latar belakang card */
            border: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .detail-header h3 {
            margin-bottom: 1rem;
            font-weight: 700;
            color: var(--primary-grey); /* Mengikuti tema abu-abu */
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--light-grey); /* Mengikuti tema abu-abu */
            font-size: 1.6rem;
        }
        .detail-header p {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        .detail-header strong {
            color: var(--dark-grey); /* Mengikuti tema abu-abu */
        }

        /* Table Styling */
        .table {
            color: var(--text-dark);
        }
        .table thead th {
            background-color: var(--primary-grey); /* Mengikuti tema abu-abu */
            color: var(--text-light);
            border-color: var(--dark-grey); /* Mengikuti tema abu-abu */
            font-weight: 600;
        }
        .table tbody tr, .table tbody td {
            border-color: var(--border-light);
        }
        .table.shadow-sm {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
            border-radius: 0.5rem;
            overflow: hidden; /* For rounded corners to apply to table */
        }

        /* Alert Info */
        .alert-info {
            background-color: var(--light-grey); /* Mengikuti tema abu-abu */
            border-color: var(--border-light); /* Mengikuti tema abu-abu */
            color: var(--dark-grey); /* Mengikuti tema abu-abu */
            font-weight: 600;
            font-size: 1.1rem;
            padding: 20px;
            border-radius: 0.75rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        .alert-info p {
            margin-bottom: 0.5rem;
        }
        .alert-info p:last-child {
            margin-bottom: 0;
        }

        /* Badge Status (Mempertahankan warna default Bootstrap yang berfungsi sebagai indikator status) */
        .badge {
            font-size: 0.9em;
            font-weight: 700;
            padding: 0.5em 0.8em;
            border-radius: 0.3rem;
            text-transform: capitalize;
        }
        .badge.text-bg-warning { background-color: #ffc107 !important; color: #212529 !important; }
        .badge.text-bg-info { background-color: #0dcaf0 !important; color: #212529 !important; }
        .badge.text-bg-success { background-color: #198754 !important; color: #ffffff !important; }
        .badge.text-bg-primary { background-color: #0d6efd !important; color: #ffffff !important; }
        .badge.text-bg-danger { background-color: #dc3545 !important; color: #ffffff !important; }
        .badge.text-bg-secondary { background-color: #6c757d !important; color: #ffffff !important; }

        /* Buttons */
        .btn-primary {
            background-color: var(--primary-grey); /* Mengikuti tema abu-abu */
            border-color: var(--primary-grey); /* Mengikuti tema abu-abu */
            color: var(--text-light);
            font-weight: 700;
            padding: 12px 25px;
            font-size: 1.1rem;
            border-radius: 8px;
            transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: var(--button-hover-dark); /* Mengikuti tema abu-abu */
            border-color: var(--button-hover-dark); /* Mengikuti tema abu-abu */
            transform: translateY(-2px);
        }
        .btn-warning {
            /* Mempertahankan warna warning default Bootstrap untuk fungsionalitas */
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
            font-weight: 700;
            padding: 12px 25px;
            font-size: 1.1rem;
            border-radius: 8px;
            transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.2s ease;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background-color: var(--dark-grey); /* Mengikuti tema abu-abu */
            color: var(--text-light);
            padding: 2rem 0;
            border-top: 1px solid var(--primary-grey); /* Mengikuti tema abu-abu */
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
        }
        footer h6 {
            color: var(--text-light);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        footer hr {
            background-color: var(--light-grey); /* Mengikuti tema abu-abu */
            height: 2px;
            border: none;
            opacity: 0.9;
            margin: 1rem auto 1.5rem auto;
        }
        footer a {
            color: var(--light-grey); /* Mengikuti tema abu-abu */
            text-decoration: none;
            font-size: 1rem;
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: var(--text-light);
        }
        footer .text-center.p-3 {
            background-color: rgba(0, 0, 0, 0.2);
            color: var(--light-grey); /* Mengikuti tema abu-abu */
            font-size: 0.9rem;
            padding: 1.25rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .section-heading { font-size: 2rem; margin-bottom: 2.5rem; }
            .section-heading::after { bottom: -8px; width: 70px; height: 3px; }
            .detail-header { padding: 1.5rem; }
            .detail-header h3 { font-size: 1.4rem; }
            .table th, .table td { font-size: 0.95rem; }
            .alert-info { font-size: 1rem; padding: 15px; }
            .btn-primary, .btn-warning { padding: 10px 20px; font-size: 1rem; }
        }
        @media (max-width: 576px) {
            .section-heading { font-size: 1.8rem; margin-bottom: 2rem; }
            .section-heading::after { bottom: -6px; width: 50px; height: 2px; }
            .detail-header { padding: 1rem; }
            .detail-header h3 { font-size: 1.2rem; }
            .table th, .table td { font-size: 0.85rem; }
            .alert-info { font-size: 0.9rem; padding: 10px; }
            .btn-primary, .btn-warning { padding: 8px 16px; font-size: 0.9rem; }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<section class="konten">
    <div class="container">
        <h2 class="text-center section-heading">Detail Pembelian</h2>

        <div class="row detail-header mb-4">
            <div class="col-md-4 mb-3">
                <h3>Pembelian</h3>
                <p><strong>No. Pembelian:</strong> <?= htmlspecialchars($detail['id_pembelian']) ?></p>
                <p><strong>Tanggal:</strong> <?= date("d F Y", strtotime(htmlspecialchars($detail['tanggal_pembelian']))) ?></p>
                <p><strong>Status:</strong>
                    <span class="badge <?php
                        switch ($status_pembelian) {
                            case 'pending':
                                echo 'text-bg-warning';
                                break;
                            case 'sudah kirim pembayaran':
                                echo 'text-bg-info';
                                break;
                            case 'lunas':
                                echo 'text-bg-success';
                                break;
                            case 'dikirim':
                                echo 'text-bg-primary';
                                break;
                            case 'batal':
                                echo 'text-bg-danger';
                                break;
                            default:
                                echo 'text-bg-secondary';
                                break;
                        }
                    ?>"><?= htmlspecialchars(ucwords($status_pembelian)) ?></span>
                </p>
                <p><strong>Total:</strong> Rp <?= number_format($detail['total_pembelian'], 0, ',', '.') ?></p>
            </div>
            <div class="col-md-4 mb-3">
                <h3>Pelanggan</h3>
                <p><strong>Nama:</strong> <?= htmlspecialchars($detail['nama_pelanggan']) ?></p>
                <p><strong>Telepon:</strong> <?= htmlspecialchars($detail['telepon_pelanggan']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($detail['email_pelanggan']) ?></p>
            </div>
            <div class="col-md-4 mb-3">
                <h3>Pengiriman</h3>
                <p><strong>Tujuan:</strong> <?= htmlspecialchars($detail['nama_kota']) ?></p>
                <p><strong>Ongkos Kirim:</strong> Rp <?= number_format($detail['tarif'], 0, ',', '.') ?></p>
                <p><strong>Alamat Lengkap:</strong> 
                    <?php 
                    // Jika alamat_pengiriman di tabel pembelian kosong atau '0', gunakan alamat_pelanggan
                    if (empty($detail['alamat_pengiriman']) || $detail['alamat_pengiriman'] === '0') {
                        echo htmlspecialchars($detail['alamat_pelanggan']);
                    } else {
                        echo htmlspecialchars($detail['alamat_pengiriman']);
                    }
                    ?>
                </p>
                <?php if (!empty($detail['resi_pengiriman'])): ?>
                    <p><strong>Resi Pengiriman:</strong> <?= htmlspecialchars($detail['resi_pengiriman']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <h3 class="mt-4 mb-3" style="color: var(--dark-grey); font-weight: 700;">Daftar Produk</h3>
        <table class="table table-bordered shadow-sm">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Berat (gr)</th>
                    <th>Jumlah</th>
                    <th>Subberat (gr)</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $nomor = 1;
                $stmt_produk = $koneksi->prepare("SELECT pp.*, p.nama_produk, p.harga_produk, p.berat_produk FROM pembelian_produk pp
                                                 JOIN produk p ON pp.id_produk = p.id_produk
                                                 WHERE pp.id_pembelian=?");
                $stmt_produk->bind_param("i", $id_pembelian);
                $stmt_produk->execute();
                $ambil_produk = $stmt_produk->get_result();
                
                // Tambahkan penanganan error jika query produk gagal
                if (!$ambil_produk) {
                    echo "<tr><td colspan='7'>Terjadi kesalahan saat mengambil detail produk.</td></tr>";
                } else {
                    while ($pecah_produk = $ambil_produk->fetch_assoc()) {
                        $subberat = $pecah_produk['berat_produk'] * $pecah_produk['jumlah'];
                ?>
                <tr>
                    <td><?= $nomor ?></td>
                    <td><?= htmlspecialchars($pecah_produk['nama_produk']) ?></td>
                    <td>Rp <?= number_format($pecah_produk['harga_produk'], 0, ',', '.') ?></td>
                    <td><?= number_format($pecah_produk['berat_produk'], 0, ',', '.') ?></td>
                    <td><?= $pecah_produk['jumlah'] ?></td>
                    <td><?= number_format($subberat, 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($pecah_produk['subharga'], 0, ',', '.') ?></td>
                </tr>
                <?php $nomor++; }
                }
                $stmt_produk->close();
                ?>
            </tbody>
        </table>

        <div class="row mt-4">
            <div class="col-md-7">
                <div class="alert alert-info">
                    <p class="mb-2">Silakan melakukan pembayaran sebesar **Rp <?= number_format($detail['total_pembelian'], 0, ',', '.') ?>**</p>
                    <p class="mb-0">Ke rekening **BANK BCA 786-001890- AN. DWISARI**</p>
                </div>

                <?php if ($status_pembelian == 'pending'): ?>
                <a href="pembayaran.php?id=<?= htmlspecialchars($detail['id_pembelian']) ?>" class="btn btn-primary btn-lg mt-3">
                    Lakukan Pembayaran Sekarang
                </a>
                <?php elseif ($status_pembelian == 'sudah kirim pembayaran' || $status_pembelian == 'lunas' || $status_pembelian == 'dikirim'): ?>
                <a href="lihat_pembayaran.php?id=<?= htmlspecialchars($detail['id_pembelian']) ?>" class="btn btn-warning btn-lg mt-3">
                    Lihat Bukti Pembayaran
                </a>
                <?php endif; ?>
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
                <p style="font-size: 0.9rem;"><a href="https://www.instagram.com/dwi_baju?igsh=..." target="_blank" class="text-decoration-none"><i class="fab fa-instagram me-2"></i> @dwi_baju</a></p>
            </div>
        </div>
    </div>
    <div class="text-center p-3" style="font-size: 0.85rem;">
        © <?php echo date('Y'); ?> Toko Dwi. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>