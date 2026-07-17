<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi.php sudah benar dan terhubung ke database

// Memastikan pelanggan sudah login
if (!isset($_SESSION["pelanggan"]) OR empty($_SESSION["pelanggan"]))
{
    echo "<script>alert('Anda harus login untuk melihat riwayat belanja Anda.');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

$id_pelanggan_login = $_SESSION['pelanggan']['id_pelanggan']; // Dapatkan ID pelanggan yang sedang login
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Belanja - Toko Dwi</title>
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

        .content-wrap {
            flex-grow: 1;
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        /* Table Styling */
        .table {
            color: var(--text-dark);
            border-color: var(--border-light);
            background-color: var(--card-bg);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            overflow: hidden;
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
            background-color: #f5f5f5;
        }

        /* Badge Colors - Menggunakan warna Bootstrap standar */
        .badge {
            font-size: 0.8em;
            font-weight: 600;
            padding: 0.4em 0.7em;
            border-radius: 0.3rem;
            text-transform: capitalize;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .badge.text-bg-warning { background-color: #ffc107 !important; color: var(--text-dark) !important; }
        .badge.text-bg-info { background-color: #0dcaf0 !important; color: var(--text-dark) !important; }
        .badge.text-bg-success { background-color: #198754 !important; color: var(--text-light) !important; }
        .badge.text-bg-primary { background-color: #0d6efd !important; color: var(--text-light) !important; }
        .badge.text-bg-danger { background-color: #dc3545 !important; color: var(--text-light) !important; }
        .badge.text-bg-secondary { background-color: #6c757d !important; color: var(--text-light) !important; }


        /* Button Styling */
        .btn {
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        .btn-info { /* Nota */
            background-color: var(--light-grey); /* Menggunakan light grey */
            border-color: var(--light-grey);
            color: var(--dark-grey); /* Menggunakan dark grey */
        }
        .btn-info:hover {
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            border-color: var(--primary-grey);
            color: var(--text-light);
        }
        .btn-success { /* Input Pembayaran */
            background-color: #28a745; /* Green */
            border-color: #28a745;
            color: white;
        }
        .btn-success:hover {
            background-color: #218838;
            border-color: #218838;
        }
        .btn-warning { /* Lihat Pembayaran */
            background-color: #ffc107; /* Yellow */
            border-color: #ffc107;
            color: var(--text-dark);
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
        }

        /* Footer */
        footer {
            background-color: var(--dark-grey); /* Menggunakan dark grey */
            color: var(--text-light);
            padding: 2rem 0;
            border-top: 1px solid var(--primary-grey); /* Menggunakan primary grey */
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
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
            .table tbody td a {
                display: block;
                width: 100%;
                margin-bottom: 5px;
            }
        }
        @media (max-width: 576px) {
            .section-heading { font-size: 1.8rem; margin-bottom: 1.5rem; }
            .section-heading::after { bottom: -6px; width: 50px; height: 2px; }
            .table th, .table td { font-size: 0.75rem; padding: 0.6rem; }
            .btn { padding: 0.3rem 0.6rem; font-size: 0.8rem; }
            .table tbody td a {
                margin-bottom: 3px;
            }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; // Pastikan file menu.php ada dan berisi navigasi ?>

<div class="content-wrap">
    <div class="container">
        <h3 class="mb-5 section-heading">Riwayat Belanja <?php echo htmlspecialchars($_SESSION['pelanggan']['nama_pelanggan']); ?></h3>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nomor = 1;
                    $id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];

                    // Mengambil data pembelian berdasarkan id_pelanggan yang sedang login
                    // PENTING: Gunakan prepared statement untuk query ini juga demi keamanan
                    $stmt_riwayat = $koneksi->prepare("SELECT * FROM pembelian WHERE id_pelanggan=? ORDER BY tanggal_pembelian DESC");
                    $stmt_riwayat->bind_param("i", $id_pelanggan);
                    $stmt_riwayat->execute();
                    $ambil = $stmt_riwayat->get_result();

                    // Memeriksa apakah ada data pembelian
                    if ($ambil->num_rows == 0) {
                        echo '<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat belanja. Mari mulai berbelanja sekarang!</td></tr>';
                    } else {
                        while($pecah = $ambil->fetch_assoc()):
                            $status = strtolower($pecah["status_pembelian"]);
                            $badge_class = '';
                            
                            // Menentukan kelas badge berdasarkan status pembelian
                            switch ($status) {
                                case 'pending':
                                    $badge_class = 'text-bg-warning';
                                    break;
                                case 'sudah kirim pembayaran': // Status baru setelah pembayaran diinput
                                    $badge_class = 'text-bg-info';
                                    break;
                                case 'lunas':
                                    $badge_class = 'text-bg-success';
                                    break;
                                case 'dikirim':
                                    $badge_class = 'text-bg-primary';
                                    break;
                                case 'batal':
                                    $badge_class = 'text-bg-danger';
                                    break;
                                default:
                                    $badge_class = 'text-bg-secondary'; // Status lainnya
                                    break;
                            }
                        ?>
                        <tr>
                            <td><?php echo $nomor; ?></td>
                            <td><?php echo date("d F Y, H:i", strtotime($pecah["tanggal_pembelian"])); ?></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo htmlspecialchars(ucwords($pecah["status_pembelian"])); ?>
                                </span>
                                <?php if (!empty($pecah['resi_pengiriman'])): ?>
                                    <br>
                                    <small class="text-muted d-block mt-1">Resi: <?php echo htmlspecialchars($pecah['resi_pengiriman']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>Rp. <?php echo number_format($pecah["total_pembelian"], 0, ',', '.'); ?></td>
                            <td>
                                <a href="nota.php?id=<?php echo htmlspecialchars($pecah['id_pembelian']); ?>" class="btn btn-info btn-sm mb-1">Nota</a>

                                <?php 
                                // Logika untuk menampilkan tombol "Input Pembayaran" atau "Lihat Pembayaran"
                                // Hanya bisa input pembayaran jika statusnya 'pending'
                                if ($status == "pending"): 
                                ?>
                                    <a href="pembayaran.php?id=<?php echo htmlspecialchars($pecah["id_pembelian"]); ?>" class="btn btn-success btn-sm mb-1">Input Pembayaran</a>
                                <?php 
                                // Jika sudah ada pembayaran atau sudah diproses
                                elseif ($status == "sudah kirim pembayaran" || $status == "lunas" || $status == "dikirim"): 
                                ?>
                                    <a href="lihat_pembayaran.php?id=<?php echo htmlspecialchars($pecah["id_pembelian"]); ?>" class="btn btn-warning btn-sm mb-1">Lihat Pembayaran</a>
                                <?php 
                                // Untuk status lain seperti 'batal', mungkin tidak perlu tombol pembayaran
                                endif; 
                                ?>
                            </td>
                        </tr>
                        <?php
                        $nomor++;
                        endwhile;
                    }
                    $stmt_riwayat->close();
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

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