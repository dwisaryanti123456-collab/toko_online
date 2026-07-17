<?php
session_start();
include 'koneksi.php'; // Pastikan koneksi.php sudah benar

// Aktifkan error reporting untuk debugging (NONAKTIFKAN DI PRODUKSI SAAT SUDAH BENAR)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Memastikan pelanggan sudah login
if (!isset($_SESSION["pelanggan"]) || empty($_SESSION["pelanggan"])) {
    echo "<script>alert('Anda harus login untuk melakukan konfirmasi pembayaran.');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// 2. Amankan id_pembelian dari URL
$id_pembelian_aman = isset($_GET['id']) ? $koneksi->real_escape_string($_GET['id']) : null;

// 3. Validasi dasar id_pembelian
if (empty($id_pembelian_aman)) {
    echo "<script>alert('ID Pembelian tidak ditemukan. Silakan kembali ke riwayat belanja Anda.');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}

// 4. Ambil detail pembelian MENGGUNAKAN PREPARED STATEMENT
$stmt_pembelian = $koneksi->prepare("SELECT * FROM pembelian WHERE id_pembelian = ?");
$stmt_pembelian->bind_param("i", $id_pembelian_aman);
$stmt_pembelian->execute();
$result_pembelian = $stmt_pembelian->get_result();
$detpem = $result_pembelian->fetch_assoc();
$stmt_pembelian->close();


// 5. Validasi apakah data pembelian ditemukan
if (empty($detpem)) {
    echo "<script>alert('Data pembelian tidak ditemukan atau ID tidak valid.');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}

// 6. VALIDASI PENTING: Pastikan ID Pelanggan yang login sesuai dengan ID Pembelian
$id_pelanggan_beli = $detpem["id_pelanggan"];
$id_pelanggan_login = $_SESSION["pelanggan"]["id_pelanggan"];

if ($id_pelanggan_login !== $id_pelanggan_beli) {
    echo "<script>alert('Anda tidak berhak mengakses pembayaran untuk pesanan ini.');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}

// 7. Cek status pembelian: jika sudah lunas atau sudah ada pembayaran, arahkan ke nota atau riwayat
if ($detpem['status_pembelian'] !== 'pending' && $detpem['status_pembelian'] !== 'Sudah Kirim Pembayaran') {
    echo "<script>alert('Pesanan ini sudah selesai atau sudah dalam proses konfirmasi oleh admin. Anda tidak dapat mengirim bukti lagi.');</script>";
    echo "<script>location='nota.php?id=$id_pembelian_aman';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran - TokoDwi</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Grey Theme Variables (Updated to match index.php) */
        :root {
            --primary-grey: #6c757d; /* Warna abu-abu utama */
            --dark-grey: #343a40; /* Abu-abu tua untuk kontras */
            --light-grey: #e9ecef; /* Abu-abu muda untuk aksen */
            --text-dark: #212529; /* Teks sangat gelap */
            --text-light: #f8f9fa; /* Teks terang */
            --bg-light: #f8f9fa; /* Latar belakang sangat terang */
            --border-light: #ced4da; /* Garis tepi yang lembut */
            --button-hover-dark: #495057; /* Warna hover untuk tombol */
            --card-bg: #ffffff; /* Latar belakang card - ditambahkan untuk konsistensi */
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background-color: var(--dark-grey); /* Menggunakan dark-grey */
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
            color: var(--light-grey) !important; /* Menggunakan light-grey */
            background-color: rgba(255, 255, 255, 0.15);
        }

        /* Section & Heading */
        .section-heading {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 2.5rem;
            position: relative;
            color: var(--dark-grey); /* Menggunakan dark-grey */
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
            background-color: var(--primary-grey); /* Menggunakan primary-grey */
            border-radius: 3px;
        }

        /* Custom Form Container */
        .form-container-custom {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff; /* Sesuai index.php (card-bg) */
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-light);
        }

        /* Alert Info */
        .alert-info {
            background-color: var(--light-grey); /* Disesuaikan dengan light-grey */
            border-color: var(--border-light); /* Disesuaikan dengan border-light */
            color: var(--dark-grey); /* Disesuaikan dengan dark-grey */
            font-weight: 600;
            text-align: center;
            padding: 1.25rem;
            border-radius: 0.75rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        .alert-info strong {
            color: var(--dark-grey); /* Menggunakan dark-grey */
        }

        /* Form Controls */
        .form-label {
            font-weight: 600;
            color: var(--dark-grey); /* Menggunakan dark-grey */
        }
        .form-control {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-light);
        }
        .form-control:focus {
            border-color: var(--primary-grey); /* Menggunakan primary-grey */
            box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.25); /* primary-grey with opacity */
        }
        .form-text.text-danger {
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }
        .form-text.text-muted {
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--dark-grey); /* Menggunakan dark-grey */
            border-color: var(--dark-grey); /* Menggunakan dark-grey */
            color: var(--text-light);
            font-weight: 700;
            padding: 12px 25px;
            font-size: 1.1rem;
            border-radius: 8px;
            transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: var(--button-hover-dark);
            border-color: var(--button-hover-dark);
            transform: translateY(-2px);
        }
        .btn-primary:active {
            transform: translateY(0);
        }

        /* Footer */
        footer {
            background-color: var(--dark-grey); /* Menggunakan dark-grey */
            color: var(--text-light);
            padding: 2rem 0;
            border-top: 1px solid var(--primary-grey); /* Menggunakan primary-grey */
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
        }
        footer h6 {
            color: var(--text-light);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        footer hr {
            background-color: var(--light-grey); /* Menggunakan light-grey */
            height: 2px;
            border: none;
            opacity: 0.9;
            margin: 1rem auto 1.5rem auto;
        }
        footer a {
            color: var(--light-grey); /* Menggunakan light-grey */
            text-decoration: none;
            font-size: 1rem;
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: var(--text-light);
        }
        footer .text-center.p-3 {
            background-color: rgba(0, 0, 0, 0.2);
            color: var(--light-grey); /* Menggunakan light-grey */
            font-size: 0.9rem;
            padding: 1.25rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .section-heading { font-size: 2rem; margin-bottom: 2rem; }
            .section-heading::after { bottom: -8px; width: 70px; height: 3px; }
            .form-container-custom { padding: 1.5rem; }
            .alert-info { font-size: 1rem; padding: 1rem; }
            .btn-primary { padding: 10px 20px; font-size: 1rem; }
        }
        @media (max-width: 576px) {
            .section-heading { font-size: 1.8rem; margin-bottom: 1.5rem; }
            .section-heading::after { bottom: -6px; width: 50px; height: 2px; }
            .form-container-custom { padding: 1rem; }
            .alert-info { font-size: 0.9rem; padding: 0.75rem; }
            .btn-primary { padding: 8px 16px; font-size: 0.9rem; }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center section-heading">Konfirmasi Pembayaran</h2>
    <p class="text-center text-muted mb-4">Mohon lengkapi formulir di bawah untuk mengirim bukti pembayaran Anda.</p>

    <div class="form-container-custom">
        <div class="alert alert-info mb-4" role="alert">
            Total tagihan Anda adalah <strong>Rp. <?php echo number_format($detpem["total_pembelian"], 0, ',', '.') ?></strong>
        </div>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Penyetor</label>
                <input type="text" class="form-control" name="nama" id="nama" required>
            </div>
            <div class="mb-3">
                <label for="bank" class="form-label">Nama Bank Pengirim</label>
                <input type="text" class="form-control" name="bank" id="bank" required
                        placeholder="Contoh: BCA, Mandiri, BNI, dll.">
            </div>
            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah Pembayaran</label>
                <input type="number" class="form-control" name="jumlah" id="jumlah"
                        value="<?php echo htmlspecialchars($detpem["total_pembelian"]); ?>" readonly required>
                <div class="form-text text-muted">Jumlah pembayaran otomatis terisi sesuai total tagihan Anda.</div>
            </div>
            <div class="mb-4">
                <label for="bukti" class="form-label">Foto Bukti Pembayaran</label>
                <input type="file" class="form-control" name="bukti" id="bukti" accept=".jpg,.jpeg,.png,.gif" required>
                <div class="form-text text-danger">Format file: JPG, JPEG, PNG, atau GIF. Ukuran maksimal: 2MB.</div>
            </div>
            <button class="btn btn-primary w-100" name="kirim" type="submit">Kirim Bukti Pembayaran</button>
        </form>

        <?php
        if (isset($_POST["kirim"])) {
            $nama = htmlspecialchars($_POST["nama"]);
            // Corrected line: Removed the extra '$'
            $bank = htmlspecialchars($_POST["bank"]); 
            $jumlah = (int)$_POST["jumlah"];

            $tanggal = date("Y-m-d");

            $namabukti = $_FILES["bukti"]["name"];
            $lokasibukti = $_FILES["bukti"]["tmp_name"];
            $ukuranbukti = $_FILES["bukti"]["size"];
            $errorbukti = $_FILES["bukti"]["error"];
            $tipebukti = pathinfo($namabukti, PATHINFO_EXTENSION);

            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');

            $errors = [];

            // Validasi input form
            if (empty($nama)) {
                $errors[] = "Nama penyetor tidak boleh kosong.";
            }
            if (empty($bank)) {
                $errors[] = "Nama bank pengirim tidak boleh kosong.";
            }
            if ($jumlah != $detpem["total_pembelian"]) {
                $errors[] = "Jumlah pembayaran harus sama dengan total tagihan Anda (Rp. " . number_format($detpem["total_pembelian"], 0, ',', '.') . ").";
            }

            // Validasi upload file
            if ($errorbukti === UPLOAD_ERR_NO_FILE) {
                $errors[] = "Anda belum memilih file bukti pembayaran.";
            } elseif ($errorbukti !== UPLOAD_ERR_OK) {
                $errors[] = "Terjadi kesalahan saat mengunggah file. Kode error: " . $errorbukti . ".";
            } else {
                if (!in_array(strtolower($tipebukti), $allowed_extensions)) {
                    $errors[] = "Format file tidak didukung. Hanya JPG, JPEG, PNG, dan GIF yang diizinkan.";
                }
                if ($ukuranbukti > 2 * 1024 * 1024) { // 2MB
                    $errors[] = "Ukuran file terlalu besar. Maksimal 2MB.";
                }
            }

            // Tampilkan semua error jika ada
            if (!empty($errors)) {
                echo "<script>alert('" . implode("\\n", $errors) . "');</script>";
            } else {
                $namafiks = date("YmdHis") . "_" . uniqid() . "." . $tipebukti;

                if (move_uploaded_file($lokasibukti, "bukti_pembayaran/$namafiks")) {
                    // Menggunakan Prepared Statement untuk INSERT (lebih aman)
                    $stmt_pembayaran = $koneksi->prepare("INSERT INTO pembayaran (id_pembelian, nama, bank, jumlah, tanggal, bukti) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt_pembayaran->bind_param("ississ", $id_pembelian_aman, $nama, $bank, $jumlah, $tanggal, $namafiks);

                    if ($stmt_pembayaran->execute()) {
                        $stmt_pembayaran->close();

                        // Menggunakan Prepared Statement untuk UPDATE (lebih aman)
                        $stmt_update_status = $koneksi->prepare("UPDATE pembelian SET status_pembelian='Sudah Kirim Pembayaran' WHERE id_pembelian=?");
                        $stmt_update_status->bind_param("i", $id_pembelian_aman);
                        $stmt_update_status->execute();
                        $stmt_update_status->close();

                        echo "<script>alert('Terima kasih. Bukti pembayaran Anda berhasil terkirim. Mohon menunggu konfirmasi dari admin.');</script>";
                        echo "<script>location='riwayat.php';</script>";
                        exit();
                    } else {
                        echo "<script>alert('Gagal menyimpan data pembayaran: " . $stmt_pembayaran->error . "');</script>";
                        // Hapus file yang sudah diupload jika gagal insert ke DB
                        unlink("bukti_pembayaran/$namafiks");
                    }
                } else {
                    echo "<script>alert('Gagal mengunggah file. Pastikan folder `bukti_pembayaran` ada dan memiliki izin tulis (chmod 755/777).');</script>";
                }
            }
        }
        ?>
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
        © 2026 Toko Dwi. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>