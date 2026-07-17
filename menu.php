<?php
// Tidak perlu session_start() di sini jika sudah ada di index.php
// Pastikan file koneksi.php ada dan benar di root directory atau sesuaikan path-nya
// include 'koneksi.php'; // Umumnya koneksi sudah di-include di index.php
?>

<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background-color: var(--dark-grey);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Toko Dwi</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="keranjang.php">Keranjang</a>
                </li>

                <?php if (isset($_SESSION['pelanggan'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="riwayat.php">Riwayat Belanja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="daftar.php">Daftar</a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="checkout.php">Checkout</a>
                </li>
            </ul>

            <form class="d-flex" action="pencarian.php" method="get">
                <input class="form-control me-2" type="search" name="keyword" placeholder="Cari produk..." aria-label="Search" required style="background-color: rgba(255, 255, 255, 0.2); border-color: rgba(255, 255, 255, 0.4); color: white;">
                <button class="btn" type="submit" style="background-color: var(--primary-grey); color: white; border-color: var(--primary-grey);">Cari</button>
            </form>
        </div>
    </div>
</nav>