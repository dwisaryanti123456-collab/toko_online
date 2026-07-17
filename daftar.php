<?php
session_start(); // Tambahkan session_start() jika belum ada dan diperlukan
include 'koneksi.php'; // Pastikan file koneksi.php ada dan benar
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelanggan - Toko dwi</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Grey Theme Variables (dari index.php Toko dwi) */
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
            overflow-x: hidden;
        }

        .content-wrap {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        /* Card Styling */
        .card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            background-color: var(--dark-grey) !important; /* Gunakan dark grey dari tema */
            color: var(--text-light) !important;
            font-weight: 700;
            font-size: 1.5rem;
            padding: 1.5rem 1rem;
            border-bottom: none;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .card-body {
            padding: 2rem;
        }

        /* Tombol */
        .btn-primary-custom {
            background-color: var(--dark-grey);
            border-color: var(--dark-grey);
            color: white;
            font-weight: 700;
            padding: 10px 20px;
            font-size: 1.1rem;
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
            background-color: rgba(0, 0, 0, 0.2);
            color: var(--light-grey);
            font-size: 0.9rem;
            padding: 1.25rem;
        }

        /* Responsive adjustments for content-wrap */
        @media (max-width: 768px) {
            .content-wrap {
                padding: 20px 0;
            }
        }
        @media (max-width: 576px) {
            .card-header {
                font-size: 1.3rem;
                padding: 1rem;
            }
            .card-body {
                padding: 1.5rem;
            }
            .btn-primary-custom {
                padding: 8px 15px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="content-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header text-white text-center">
                        <h4>Daftar Pelanggan</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="nama" class="form-control" required />
                                <div class="invalid-feedback">Nama wajib diisi.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required />
                                <div class="invalid-feedback">Email wajib diisi dan harus valid.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required />
                                <div class="invalid-feedback">Password wajib diisi.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3" required></textarea>
                                <div class="invalid-feedback">Alamat wajib diisi.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Telp/Hp</label>
                                <input type="text" name="telepon" class="form-control" required />
                                <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
                            </div>
                            <button type="submit" name="daftar" class="btn btn-primary-custom w-100">Daftar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
// Bootstrap form validation
(() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', e => {
            if (!form.checkValidity()) {
                e.preventDefault()
                e.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})();
</script>

<?php
if (isset($_POST["daftar"])) {
    $nama = $koneksi->real_escape_string($_POST['nama']);
    $email = $koneksi->real_escape_string($_POST['email']);
    $password = $koneksi->real_escape_string($_POST['password']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $telepon = $koneksi->real_escape_string($_POST['telepon']);

    $ambil = $koneksi->query("SELECT * FROM pelanggan WHERE email_pelanggan='$email'");
    $yangcocok = $ambil->num_rows;

    if ($yangcocok == 1) {
        echo "<script>alert('Pendaftaran gagal, email sudah digunakan');</script>";
        echo "<script>location='daftar.php';</script>";
    } else {
        $koneksi->query("INSERT INTO pelanggan (email_pelanggan, password_pelanggan, nama_pelanggan, telepon_pelanggan, alamat_pelanggan) VALUES ('$email', '$password', '$nama', '$telepon', '$alamat')");
        echo "<script>alert('Pendaftaran sukses, silakan login');</script>";
        echo "<script>location='login.php';</script>";
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<footer>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4 text-center">
                <h6 class="text-uppercase fw-bold">Toko Dwi</h6>
                <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;"/>
                <p style="font-size: 0.9rem;">Menyediakan koleksi baju premium.</p>
                <p style="font-size: 0.9rem;"><a href="https://www.instagram.com/dwi_baju" target="_blank" class="text-decoration-none"><i class="fab fa-instagram me-2"></i> @dwi_baju</a></p>
            </div>

            <div class="col-md-4 mb-4 text-center">
                <h6 class="text-uppercase fw-bold">Link Berguna</h6>
                <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;"/>
                <p><a href="index.php">Beranda</a></p>
                <p><a href="produk.php">Produk</a></p>
                <p><a href="kontak.php">Kontak</a></p>
                <p><a href="https://www.instagram.com/tiara_aksesoris" target="_blank">Tentang Kami (Instagram)</a></p>
            </div>

            <div class="col-md-4 mb-4 text-center">
                <h6 class="text-uppercase fw-bold">Kontak</h6>
                <hr class="mb-4 mt-0 d-inline-block mx-auto" style="width: 60px;"/>
                <p><i class="fas fa-home me-2"></i> Palembang, Sumatera Selatan</p>
                <p><i class="fas fa-envelope me-2"></i> info@dwi.com</p>
                <p><i class="fas fa-phone me-2"></i> +62 813-XXXX-XXXX</p>
            </div>
        </div>
    </div>
    <div class="text-center p-3">
        © <?php echo date('Y'); ?> Toko Dwi. All rights reserved.
    </div>
</footer>

</body>
</html>