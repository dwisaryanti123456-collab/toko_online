<?php
session_start();
//koneksi ke database
// Pastikan nama database 'tokotiara' sudah benar
$koneksi = new mysqli("localhost","root","","toko_dwi"); // SUDAH DIUBAH KE 'tokotiara'

// Periksa koneksi
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pelanggan - Toko Dwi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* CSS Tema Grey Konsisten Toko Dwi */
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
        }

        /* Navigasi (menu.php) - disesuaikan dengan tema utama Toko Tiara */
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
            color: var(--text-light) !important; /* Teks link navbar terang */
            font-weight: 500; 
            padding: 0.5rem 1rem;
            transition: color 0.3s ease, background-color 0.3s ease;
            border-radius: 4px;
        }
        .navbar-nav .nav-link:hover { 
            color: var(--light-grey) !important; /* Saat hover jadi abu-abu lembut */
            background-color: rgba(255, 255, 255, 0.15); /* Efek latar belakang transparan saat hover */
        }
        /* Keranjang jika ada di menu.php */
        .btn-keranjang {
            background-color: var(--primary-grey); /* Tombol keranjang pakai primary grey */
            color: white; border-radius: 5px; padding: 8px 15px;
            transition: background-color 0.3s ease;
        }
        .btn-keranjang:hover { background-color: var(--dark-grey); }


        /* Login Card Specific Styling */
        .content-wrap {
            flex-grow: 1;
            display: flex;
            align-items: center; /* Center the card vertically */
            justify-content: center; /* Center the card horizontally */
            padding: 3rem 0; /* Add some padding top/bottom */
        }
        .card {
            border: none;
            border-radius: 0.75rem; /* Sudut lebih membulat */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); /* Shadow lebih menonjol */
            overflow: hidden; /* Pastikan konten tidak keluar dari radius */
        }
        .card-header {
            background-color: var(--dark-grey) !important; /* Warna header kartu pakai dark grey */
            color: var(--text-light) !important; /* Teks terang */
            padding: 1.5rem 1rem;
            border-bottom: none;
            font-size: 1.5rem; /* Ukuran font judul header */
            font-weight: 600;
        }
        .card-body {
            padding: 2rem;
        }
        .form-label {
            font-weight: 500;
            color: var(--text-dark);
        }
        .form-control:focus {
            border-color: var(--primary-grey); /* Border saat fokus primary grey */
            box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.25); /* Shadow primary grey */
        }
        .btn-primary {
            background-color: var(--primary-grey); /* Tombol primary pakai primary grey */
            border-color: var(--primary-grey);
            font-weight: 600;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: var(--button-hover-dark); /* Warna hover tombol */
            border-color: var(--button-hover-dark);
        }
        .card-footer {
            background-color: var(--bg-light); /* Footer kartu lebih terang */
            border-top: 1px solid var(--border-light);
            padding: 1rem;
            color: var(--text-dark); /* Teks gelap */
        }
        .card-footer a {
            color: var(--primary-grey); /* Link di footer primary grey */
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .card-footer a:hover {
            color: var(--dark-grey); /* Hover link di footer dark grey */
            text-decoration: underline;
        }

        /* Footer Global */
        footer {
            background-color: var(--dark-grey); /* Latar belakang footer gelap */
            color: var(--text-light); /* Warna teks terang */
            padding: 2rem 0;
            border-top: 1px solid var(--primary-grey);
        }
        footer h6 { color: var(--text-light); font-weight: 700; }
        footer hr { background-color: var(--light-grey); height: 2px; border: none; opacity: 1; }
        footer a { color: var(--light-grey); text-decoration: none; transition: color 0.3s ease; }
        footer a:hover { color: var(--text-light); }
        footer .text-center.p-3 {
            background-color: rgba(0, 0, 0, 0.2); /* Sedikit lebih gelap */
            color: var(--light-grey);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            .card-header {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="content-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Login Pelanggan Toko Dwi</h4>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" id="password" required>
                            </div>
                            <div class="d-grid">
                                <button class="btn btn-primary" name="Login">Login</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        Belum punya akun? <a href="daftar.php">Daftar di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST["Login"])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Gunakan prepared statement untuk keamanan
    $stmt = $koneksi->prepare("SELECT * FROM pelanggan WHERE email_pelanggan=? AND password_pelanggan=?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $akunyangcocok = $result->num_rows;

    if ($akunyangcocok == 1) {
        $_SESSION['pelanggan'] = $result->fetch_assoc();
        echo "<script>alert('Anda berhasil login!');</script>";
        
        // Cek apakah ada keranjang sebelum login
        if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
            echo "<script>location='checkout.php';</script>";
        } else {
            echo "<script>location='riwayat.php';</script>"; // Arahkan ke riwayat jika keranjang kosong
        }
    } else {
        echo "<script>alert('Login gagal. Email atau password salah.');</script>";
        echo "<script>location='login.php';</script>";
    }
    $stmt->close();
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<footer>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4 text-center">
                <h6 class="text-uppercase fw-bold">Toko Dwi</h6> <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;"/>
                <p>Menyediakan koleksi baju premium.</p>
                <p style="font-size: 0.9rem;"><a href="https://www.instagram.com/tiara_aksesoris?igsh=..." target="_blank" class="text-decoration-none"><i class="fab fa-instagram me-2"></i> @dwii</a></p>
            </div>

            <div class="col-md-4 mb-4 text-center">
                <h6 class="text-uppercase fw-bold">Link Berguna</h6>
                <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;"/>
                <p><a href="index.php">Beranda</a></p>
                <p><a href="produk.php">Produk</a></p>
                <p><a href="kontak.php">Kontak</a></p>
                <p><a href="https://www.instagram.com/tiara_aksesoris?igsh=..." target="_blank">Tentang Kami (Instagram)</a></p> 
            </div>

            <div class="col-md-4 mb-4 text-center">
                <h6 class="text-uppercase fw-bold">Kontak</h6>
                <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;"/>
                <p><i class="fas fa-home me-2"></i> Palembang, Sumatera Selatan</p>
                <p><i class="fas fa-envelope me-2"></i> info@tokodwi.com</p>
                <p><i class="fas fa-phone me-2"></i> +62 822 7906 6047</p>
            </div>
        </div>
    </div>
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);"> © <?php echo date('Y'); ?> Toko Dwi. All rights reserved. </div>
</footer>

</body>
</html>