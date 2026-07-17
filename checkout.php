<?php
session_start();

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

if (!isset($_SESSION['pelanggan']) || empty($_SESSION['pelanggan'])) {
    echo "<script>alert('Anda harus login untuk melakukan checkout.');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

if (empty($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang belanja kosong. Silakan belanja terlebih dahulu.');</script>";
    echo "<script>location='index.php';</script>";
    exit();
}

$totalbelanja_produk_saja = 0;
foreach ($_SESSION["keranjang"] as $id_produk_keranjang => $jumlah_keranjang) {
    $stmt_display_produk = $koneksi->prepare("SELECT harga_produk FROM produk WHERE id_produk = ?");
    $stmt_display_produk->bind_param("i", $id_produk_keranjang);
    $stmt_display_produk->execute();
    $result_display_produk = $stmt_display_produk->get_result();
    $data_produk_display = $result_display_produk->fetch_assoc();
    $stmt_display_produk->close();

    if ($data_produk_display) {
        $totalbelanja_produk_saja += $data_produk_display['harga_produk'] * $jumlah_keranjang;
    } else {
        unset($_SESSION["keranjang"][$id_produk_keranjang]);
        echo "<script>alert('Beberapa produk di keranjang Anda tidak lagi tersedia dan telah dihapus.');</script>";
        echo "<script>location='keranjang.php';</script>";
        exit();
    }
}

$total_pembelian_final_display = $totalbelanja_produk_saja;

if (isset($_POST["checkout"])) {
    $id_pelanggan = $_SESSION['pelanggan']["id_pelanggan"];
    $id_ongkir = $_POST["id_ongkir"];
    $tanggal_pembelian = date("Y-m-d");

    // BARIS INI YANG DIUBAH: Mengambil alamat langsung dari SESSION
    $alamat_pengiriman = $_SESSION['pelanggan']['alamat_pelanggan'];

    $stmt_ongkir = $koneksi->prepare("SELECT nama_kota, tarif FROM ongkir WHERE id_ongkir = ?");
    $stmt_ongkir->bind_param("i", $id_ongkir);
    $stmt_ongkir->execute();
    $result_ongkir = $stmt_ongkir->get_result();
    $arrayongkir = $result_ongkir->fetch_assoc();
    $stmt_ongkir->close();

    if (!$arrayongkir) {
        echo "<script>alert('Pilihan ongkos kirim tidak valid.');</script>";
        echo "<script>location='checkout.php';</script>";
        exit();
    }

    $nama_kota_ongkir = $arrayongkir['nama_kota'];
    $tarif_ongkir = $arrayongkir['tarif'];
    $total_pembelian = $totalbelanja_produk_saja + $tarif_ongkir;
    $status_pembelian_default = 'pending';

    $query_pembelian = "INSERT INTO pembelian (id_pelanggan, id_ongkir, tanggal_pembelian, total_pembelian, nama_kota, tarif, alamat_pengiriman, status_pembelian) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_pembelian = $koneksi->prepare($query_pembelian);
    // Bind parameter sudah benar "iisissis" sesuai tipe data Anda
    $stmt_pembelian->bind_param("iisissis", $id_pelanggan, $id_ongkir, $tanggal_pembelian, $total_pembelian, $nama_kota_ongkir, $tarif_ongkir, $alamat_pengiriman, $status_pembelian_default);

    if ($stmt_pembelian->execute()) {
        $id_pembelian_barusan = $koneksi->insert_id;
        $stmt_pembelian->close();

        foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
            $stmt_produk = $koneksi->prepare("SELECT nama_produk, harga_produk, berat_produk, stok_produk FROM produk WHERE id_produk = ?");
            $stmt_produk->bind_param("i", $id_produk);
            $stmt_produk->execute();
            $result_produk = $stmt_produk->get_result();
            $perproduk = $result_produk->fetch_assoc();
            $stmt_produk->close();

            if (!$perproduk || $perproduk['stok_produk'] < $jumlah) {
                // Hapus data pembelian yang sudah dibuat karena ada masalah stok/produk
                $koneksi->query("DELETE FROM pembelian WHERE id_pembelian='$id_pembelian_barusan'");
                $koneksi->query("DELETE FROM pembelian_produk WHERE id_pembelian='$id_pembelian_barusan'"); // Pastikan juga menghapus pembelian_produk jika sudah ada yang masuk

                $alert_message = (!$perproduk) ? "Produk dengan ID " . htmlspecialchars($id_produk) . " tidak ditemukan." : "Stok produk " . htmlspecialchars($perproduk['nama_produk']) . " tidak mencukupi.";
                echo "<script>alert('$alert_message Pembelian dibatalkan.');</script>";
                echo "<script>location='keranjang.php';</script>";
                exit();
            }

            $nama_produk_db = $perproduk['nama_produk'];
            $harga_produk_db = $perproduk['harga_produk'];
            $berat_produk_db = $perproduk['berat_produk'];
            $subberat = $berat_produk_db * $jumlah;
            $subharga = $harga_produk_db * $jumlah;

            $stmt_pembelian_produk = $koneksi->prepare("INSERT INTO pembelian_produk (id_pembelian, id_produk, nama, harga, berat, subberat, subharga, jumlah) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt_pembelian_produk->bind_param("iisiddii", $id_pembelian_barusan, $id_produk, $nama_produk_db, $harga_produk_db, $berat_produk_db, $subberat, $subharga, $jumlah);
            $stmt_pembelian_produk->execute();
            $stmt_pembelian_produk->close();

            // Kurangi stok produk
            $stmt_update_stok = $koneksi->prepare("UPDATE produk SET stok_produk = stok_produk - ? WHERE id_produk = ?");
            $stmt_update_stok->bind_param("ii", $jumlah, $id_produk);
            $stmt_update_stok->execute();
            $stmt_update_stok->close();
        }

        unset($_SESSION['keranjang']); // Kosongkan keranjang setelah checkout berhasil
        echo "<script>alert('Pembelian sukses! Mohon segera lakukan pembayaran.');</script>";
        echo "<script>location='nota.php?id=$id_pembelian_barusan';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal membuat pembelian: " . $stmt_pembelian->error . "');</script>";
        echo "<script>location='keranjang.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Toko dwi</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-grey: #6c757d; /* Warna abu-abu utama */
            --dark-grey: #343a40; /* Abu-abu tua untuk kontras */
            --light-grey: #e9ecef; /* Abu-abu muda untuk aksen */
            --text-dark: #212529; /* Teks sangat gelap */
            --text-light: #f8f9fa; /* Teks terang */
            --bg-light: #f8f9fa; /* Latar belakang sangat terang */
            --border-light: #ced4da; /* Garis tepi yang lembut */
            --button-hover-dark: #495057; /* Hover untuk tombol utama */
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            display: flex; /* Tambahkan untuk push footer ke bawah */
            flex-direction: column; /* Tambahkan untuk push footer ke bawah */
            min-height: 100vh; /* Tambahkan untuk push footer ke bawah */
        }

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
        .btn-keranjang {
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--text-light); border-radius: 5px; padding: 8px 15px;
            transition: background-color 0.3s ease;
        }
        .btn-keranjang:hover { background-color: var(--dark-grey); } /* Menggunakan dark grey */

        .section-heading {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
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
        
        .card {
            background-color: #ffffff;
            border: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        .card-header {
            background-color: var(--dark-grey) !important; /* Menggunakan dark grey */
            color: var(--text-light) !important;
            font-weight: 700;
            font-size: 1.25rem;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.25rem;
        }

        .table {
            color: var(--text-dark);
        }
        .table thead th {
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--text-light);
            border-color: var(--dark-grey); /* Menggunakan dark grey */
            font-weight: 600;
        }
        .table tbody tr, .table tbody td {
            border-color: var(--border-light);
        }

        .total-info {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-grey); /* Menggunakan dark grey */
            background-color: var(--light-grey); /* Menggunakan light grey */
            border: 1px solid var(--primary-grey); /* Menggunakan primary grey */
            padding: 1rem;
            border-radius: 5px;
        }

        .btn-success {
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            border-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--text-light);
            font-weight: 700;
            padding: 12px 25px;
            font-size: 1.2rem;
            border-radius: 8px;
            transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.2s ease;
        }
        .btn-success:hover {
            background-color: var(--button-hover-dark); /* Menggunakan button hover dark (dark grey) */
            border-color: var(--button-hover-dark); /* Menggunakan button hover dark (dark grey) */
            transform: translateY(-2px);
        }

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

        @media (max-width: 768px) {
            .section-heading { font-size: 2rem; margin-bottom: 2.5rem; }
            .section-heading::after { bottom: -8px; width: 70px; height: 3px; }
            .table th, .table td { font-size: 0.95rem; } 
            .total-info { font-size: 1.2rem; }
            .btn-success { padding: 10px 20px; font-size: 1.1rem; }
        }
        @media (max-width: 576px) {
            .section-heading { font-size: 1.8rem; margin-bottom: 2rem; }
            .section-heading::after { bottom: -6px; width: 50px; height: 2px; }
            .table th, .table td { font-size: 0.85rem; } 
            .total-info { font-size: 1.1rem; }
            .btn-success { padding: 8px 16px; font-size: 1rem; }
            .card-header { font-size: 1.1rem; padding: 0.8rem 1rem; }
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<section class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center section-heading">Detail Checkout</h2>
        
        <div class="card mb-4">
            <div class="card-body">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomor = 1;
                        foreach ($_SESSION["keranjang"] as $id_produk => $jumlah) {
                            $stmt_produk_display = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
                            $stmt_produk_display->bind_param("i", $id_produk);
                            $stmt_produk_display->execute();
                            $result_produk_display = $stmt_produk_display->get_result();
                            $pecah = $result_produk_display->fetch_assoc();
                            $stmt_produk_display->close();

                            if ($pecah) {
                                $subharga = $pecah["harga_produk"] * $jumlah;
                        ?>
                        <tr>
                            <td><?= $nomor++; ?></td>
                            <td><?= htmlspecialchars($pecah['nama_produk']); ?></td>
                            <td>Rp <?= number_format($pecah["harga_produk"], 0, ',', '.'); ?></td>
                            <td><?= $jumlah; ?></td>
                            <td>Rp <?= number_format($subharga, 0, ',', '.'); ?></td>
                        </tr>
                        <?php } 
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4">Total Produk</th>
                            <th>Rp <?= number_format($totalbelanja_produk_saja, 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <form method="post">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Pengiriman</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nama_pelanggan" class="form-label">Nama Lengkap</label>
                            <input type="text" readonly value="<?= htmlspecialchars($_SESSION['pelanggan']['nama_pelanggan']); ?>" class="form-control" id="nama_pelanggan">
                        </div>
                        <div class="col-md-6">
                            <label for="telepon_pelanggan" class="form-label">No. Telepon</label>
                            <input type="text" readonly value="<?= htmlspecialchars($_SESSION['pelanggan']['telepon_pelanggan']); ?>" class="form-control" id="telepon_pelanggan">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="id_ongkir" class="form-label">Pilih Ongkos Kirim</label>
                        <select class="form-select" name="id_ongkir" id="id_ongkir" required>
                            <option value="">-- Pilih Ongkos Kirim --</option>
                            <?php
                            $ambil_ongkir_db = $koneksi->query("SELECT * FROM ongkir");
                            while ($perongkir_db = $ambil_ongkir_db->fetch_assoc()) {
                            ?>
                            <option value="<?= $perongkir_db["id_ongkir"]; ?>" data-tarif="<?= $perongkir_db['tarif']; ?>">
                                <?= htmlspecialchars($perongkir_db['nama_kota']); ?> - Rp <?= number_format($perongkir_db['tarif'], 0, ',', '.'); ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="alamat_pengiriman" class="form-label">Alamat Lengkap Pengiriman</label>
                        <textarea class="form-control" name="alamat_pengiriman" id="alamat_pengiriman" rows="3" placeholder="Masukkan alamat lengkap pengiriman (termasuk kode pos)" required><?= htmlspecialchars($_SESSION['pelanggan']['alamat_pelanggan']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="total_belanja_final_display" class="form-label">Total Pembelian Final</label>
                        <input type="text" class="form-control form-control-lg text-end total-info" id="total_belanja_final_display" value="Rp. <?= number_format($totalbelanja_produk_saja, 0, ',', '.'); ?>" readonly>
                        <input type="hidden" id="total_produk_hidden" value="<?= $totalbelanja_produk_saja; ?>">
                    </div>
                </div>
            </div>

            <div class="d-grid mt-4">
                <button class="btn btn-success btn-lg" name="checkout">Checkout Sekarang</button>
            </div>
        </form>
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectOngkir = document.getElementById('id_ongkir');
        const totalBelanjaFinalDisplay = document.getElementById('total_belanja_final_display');
        const totalProdukHidden = document.getElementById('total_produk_hidden');

        function updateTotal() {
            const totalProduk = parseFloat(totalProdukHidden.value);
            const selectedOption = selectOngkir.options[selectOngkir.selectedIndex];
            let tarifOngkir = 0;

            if (selectedOption && selectedOption.dataset.tarif) {
                tarifOngkir = parseFloat(selectedOption.dataset.tarif);
            }

            const totalAkhir = totalProduk + tarifOngkir;
            // Format angka ke format Rupiah Indonesia
            totalBelanjaFinalDisplay.value = 'Rp. ' + totalAkhir.toLocaleString('id-ID');
        }

        updateTotal(); // Panggil saat halaman dimuat untuk inisialisasi
        selectOngkir.addEventListener('change', updateTotal); // Panggil setiap kali pilihan ongkir berubah
    });
</script>
</body>
</html>