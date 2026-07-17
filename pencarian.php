<?php include "koneksi.php"; ?>
<?php 
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : ''; // Pastikan keyword ada

$semuadata = array();

// Menggunakan prepared statement untuk keamanan
$stmt = $koneksi->prepare("SELECT * FROM produk WHERE nama_produk LIKE ? OR deskripsi_produk LIKE ?");
$param_keyword = "%" . $keyword . "%"; // Tambahkan wildcard untuk LIKE
$stmt->bind_param("ss", $param_keyword, $param_keyword);
$stmt->execute();
$result = $stmt->get_result();

while ($pecah = $result->fetch_assoc()) {
    $semuadata[] = $pecah;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pencarian Produk - Toko Dwi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS Tema Grey (Konsisten dengan tema Toko Tiara) */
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

        /* Main Content Padding */
        .container.py-5 {
            padding-top: 3rem !important;
            padding-bottom: 3rem !important;
            flex-grow: 1;
        }

        /* Alert Message */
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            font-weight: 500;
        }
        .alert-danger strong {
            color: #721c24; /* Ensure strong text is visible */
        }
        /* Mengganti warna span keyword */
        .section-heading .text-secondary-emphasis { /* Menggunakan kelas khusus atau langsung warna */
            color: var(--primary-grey) !important; /* Menggunakan primary grey untuk keyword */
        }

        /* Card Product */
        .card {
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border-radius: 12px;
            background-color: var(--card-bg);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .card-body {
            padding: 1.25rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-grey); /* Menggunakan dark grey */
            margin-bottom: 0.5rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .card-text {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary-grey); /* Menggunakan primary grey */
            margin-bottom: 1rem;
        }
        .card-body .mt-auto {
            margin-top: auto !important;
        }

        /* Buttons within Card */
        .btn-outline-secondary {
            border-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--primary-grey); /* Menggunakan primary grey */
            background-color: transparent;
            font-weight: 500;
            padding: 0.4rem 0.8rem;
            border-radius: 0.4rem;
            transition: all 0.3s ease;
        }
        .btn-outline-secondary:hover {
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--text-light);
            border-color: var(--primary-grey); /* Menggunakan primary grey */
        }
        .btn-primary {
            background-color: var(--primary-grey); /* Menggunakan primary grey */
            border-color: var(--primary-grey); /* Menggunakan primary grey */
            color: var(--text-light);
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            border-radius: 0.4rem;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: var(--dark-grey); /* Menggunakan dark grey */
            border-color: var(--dark-grey); /* Menggunakan dark grey */
        }

        /* Footer */
        footer {
            background-color: var(--dark-grey); /* Menggunakan dark grey */
            color: var(--text-light);
            padding: 2rem 0;
            border-top: 1px solid var(--primary-grey); /* Menggunakan primary grey */
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
            margin-top: auto;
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
            .card-img-top { height: 180px; }
            .card-title { font-size: 1.1rem; }
            .card-text { font-size: 1rem; }
            .btn { padding: 0.35rem 0.7rem; font-size: 0.85rem; }
        }
        @media (max-width: 576px) {
            .section-heading { font-size: 1.8rem; margin-bottom: 1.5rem; }
            .section-heading::after { bottom: -6px; width: 50px; height: 2px; }
            .card-img-top { height: 160px; }
            .card-title { font-size: 1rem; }
            .card-text { font-size: 0.95rem; }
            .btn { padding: 0.3rem 0.6rem; font-size: 0.8rem; }
        }
    </style>
</head>
<body>

<?php include "menu.php"; // Pastikan file menu.php ada dan berisi navigasi ?>

<div class="container py-5">
    <h2 class="mb-5 section-heading">Hasil Pencarian: <span class="text-secondary-emphasis">"<?php echo htmlspecialchars($keyword); ?>"</span></h2>

    <?php if(empty($semuadata)): ?>
        <div class="alert alert-danger text-center shadow">Produk dengan kata "<strong><?php echo htmlspecialchars($keyword); ?></strong>" tidak ditemukan.</div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($semuadata as $value): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100">
                    <img src="foto_produk/<?php echo htmlspecialchars($value["foto_produk"]); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($value["nama_produk"]); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($value["nama_produk"]); ?></h5>
                        <p class="card-text">Rp. <?php echo number_format($value['harga_produk'], 0, ',', '.'); ?></p>
                        <div class="mt-auto">
                            <a href="detail.php?id=<?php echo htmlspecialchars($value["id_produk"]); ?>" class="btn btn-outline-secondary btn-sm me-1">Detail</a>
                            <a href="beli.php?id=<?php echo htmlspecialchars($value['id_produk']); ?>" class="btn btn-primary btn-sm">Beli</a>
                        </div>
                    </div>
                </div>
            </div>    
        <?php endforeach; ?>
    </div>
</div>

<footer class="py-4 mt-auto">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-6 mb-3">
                <h6 class="text-uppercase fw-bold">Toko Dwi</h6>
                <hr class="mb-3 mt-0 d-inline-block mx-auto" style="width: 70px;"/>
                <p style="font-size: 0.9rem;">Menyediakan koleksi baju premium.</p>
                <p style="font-size: 0.9rem;"><a href="https://www.instagram.com/dwi_baju?igsh=..." target="_blank" class="text-decoration-none"><i class="fab fa-instagram me-2"></i>@dwi_baju</a></p>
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