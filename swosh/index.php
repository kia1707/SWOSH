<?php
session_start();
require_once 'config/koneksi.php';

// Filter kategori & pencarian
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';
$cari     = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

$where = "WHERE 1=1";
if ($kategori != '') {
    $where .= " AND p.kategori = '$kategori'";
}
if ($cari != '') {
    $where .= " AND p.nama_produk LIKE '%$cari%'";
}

$query = "SELECT p.*, COALESCE(SUM(v.stok), 0) AS total_stok 
          FROM produk p 
          LEFT JOIN produk_varian v ON p.id_produk = v.id_produk 
          $where 
          GROUP BY p.id_produk 
          ORDER BY p.id_produk DESC";
$result = mysqli_query($conn, $query);

// Hitung jumlah item keranjang jika pembeli sudah login
$jml_keranjang = 0;
if (isset($_SESSION['id_user']) && $_SESSION['role'] === 'pembeli') {
    $uid = $_SESSION['id_user'];
    $q_cart = mysqli_query($conn, "SELECT SUM(qty) AS total FROM keranjang WHERE id_user = '$uid'");
    $d_cart = mysqli_fetch_assoc($q_cart);
    $jml_keranjang = $d_cart['total'] ?? 0;
}

$daftar_kategori = [
    ''            => 'Semua Outfit',
    'Headwear'    => 'Topi & Beanie',
    'Tops'        => 'Kaos & Kemeja',
    'Outerwear'   => 'Hoodie & Jaket',
    'Bottoms'     => 'Celana',
    'Footwear'    => 'Sepatu',
    'Accessories' => 'Aksesoris'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SWOSH — Head-to-Toe Streetwear & Outfit Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF8FF; color: #1E1B4B; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-purple-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="index.php" class="text-2xl font-extrabold tracking-tight text-purple-600">
                SWOSH<span class="text-purple-400">.</span>
            </a>

            <!-- Search Bar -->
            <form action="index.php" method="GET" class="hidden md:flex flex-1 max-w-md">
                <?php if ($kategori): ?>
                    <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori) ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?= htmlspecialchars($cari) ?>" 
                       placeholder="Cari hoodie, cargo, sneakers, topi..." 
                       class="w-full px-4 py-2 text-sm rounded-l-full bg-purple-50/70 border border-purple-200 focus:outline-none focus:border-purple-500">
                <button type="submit" class="px-5 py-2 bg-purple-600 text-white text-sm font-semibold rounded-r-full hover:bg-purple-700 transition">
                    Cari
                </button>
            </form>

            <!-- Menu Dinamis Berdasarkan Status Login -->
            <div class="flex items-center gap-3">
                <?php if (!isset($_SESSION['id_user'])): ?>
                    <a href="login.php" class="px-4 py-2 text-sm font-semibold text-purple-700 hover:bg-purple-50 rounded-full transition">
                        Masuk
                    </a>
                    <a href="register.php" class="px-5 py-2 text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 rounded-full shadow-sm shadow-purple-200 transition">
                        Daftar
                    </a>

                <?php elseif ($_SESSION['role'] === 'pembeli'): ?>
                    <a href="pelanggan/keranjang.php" class="relative px-4 py-2 text-sm font-semibold text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-full transition">
                        Keranjang
                        <?php if ($jml_keranjang > 0): ?>
                            <span class="ml-1 px-2 py-0.5 text-xs bg-purple-600 text-white rounded-full"><?= $jml_keranjang ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="pelanggan/profil.php" class="px-3 py-2 text-sm font-semibold text-gray-700 hover:text-purple-600">
                        Profil
                    </a>
                    <a href="pelanggan/pesanan_saya.php" class="hidden sm:inline-block px-4 py-2 text-sm font-semibold text-gray-700 hover:text-purple-600">
                        Pesanan
                    </a>
                    <a href="logout.php" class="px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 rounded-full transition">
                        Keluar
                    </a>

                <?php elseif ($_SESSION['role'] === 'penjual'): ?>
                    <a href="admin/dashboard.php" class="px-5 py-2 text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 rounded-full transition">
                        Dashboard Penjual
                    </a>
                    <a href="logout.php" class="px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 rounded-full transition">
                        Keluar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Banner Lilac -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <div class="rounded-3xl bg-gradient-to-r from-purple-600 via-purple-500 to-fuchsia-500 p-8 md:p-12 text-white shadow-lg shadow-purple-200/60 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="max-w-xl">
                <span class="inline-block px-3 py-1 text-xs font-bold uppercase tracking-wider bg-white/20 backdrop-blur-sm rounded-full mb-3">
                    New Season Drop 2026
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-3">
                    Lengkapi Outfitmu Dari Kepala Sampai Kaki.
                </h1>
                <p class="text-purple-100 text-sm md:text-base mb-6">
                    Koleksi streetwear pilihan mulai dari headwear, boxy tee, hoodie, cargo pants, hingga sneakers harian.
                </p>
                <a href="#katalog" class="inline-block px-6 py-3 bg-white text-purple-700 font-bold text-sm rounded-full hover:bg-purple-50 transition shadow">
                    Eksplor Katalog Sekarang
                </a>
            </div>
            <div class="hidden md:grid grid-cols-2 gap-3 text-center">
                <div class="bg-white/15 backdrop-blur-md p-4 rounded-2xl border border-white/20">
                    <p class="text-2xl font-extrabold">100%</p>
                    <p class="text-xs text-purple-100">Curated Fit</p>
                </div>
                <div class="bg-white/15 backdrop-blur-md p-4 rounded-2xl border border-white/20">
                    <p class="text-2xl font-extrabold">Head-Toe</p>
                    <p class="text-xs text-purple-100">Lengkap 6 Kategori</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Kategori Pills -->
    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <div class="flex items-center gap-2 overflow-x-auto pb-2">
            <?php foreach ($daftar_kategori as $key => $label): 
                $aktif = ($kategori === $key);
            ?>
                <a href="index.php<?= $key ? '?kategori=' . urlencode($key) : '' ?>" 
                   class="whitespace-nowrap px-5 py-2.5 rounded-full text-sm font-semibold transition <?= $aktif ? 'bg-purple-600 text-white shadow-sm shadow-purple-200' : 'bg-white text-gray-700 border border-purple-100 hover:border-purple-300 hover:text-purple-700' ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Grid Katalog Produk -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <a href="detail_produk.php?id=<?= $row['id_produk'] ?>" 
                       class="group bg-white rounded-2xl border border-purple-100 overflow-hidden hover:shadow-xl hover:shadow-purple-100/70 hover:-translate-y-1 transition duration-200 flex flex-col">
                        
                        <div class="relative aspect-[4/5] bg-purple-50 overflow-hidden">
                            <img src="uploads/produk/<?= htmlspecialchars($row['foto']) ?>" 
                                 alt="<?= htmlspecialchars($row['nama_produk']) ?>"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <span class="absolute top-3 left-3 px-3 py-1 text-[11px] font-bold bg-white/90 text-purple-700 rounded-full shadow-sm">
                                <?= htmlspecialchars($row['kategori']) ?>
                            </span>
                            <?php if ($row['total_stok'] <= 0): ?>
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                    <span class="px-3 py-1 bg-rose-600 text-white text-xs font-bold rounded-full">Stok Habis</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm md:text-base line-clamp-2 group-hover:text-purple-600 transition">
                                    <?= htmlspecialchars($row['nama_produk']) ?>
                                </h3>
                            </div>
                            <div class="mt-3 pt-3 border-t border-purple-50 flex items-center justify-between">
                                <p class="font-extrabold text-purple-700 text-sm md:text-base">
                                    Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                                </p>
                                <span class="text-xs text-gray-400">Stok: <?= $row['total_stok'] ?></span>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-16 bg-white rounded-3xl border border-purple-100">
                <p class="text-lg font-bold text-gray-800">Belum ada produk di kategori ini</p>
                <p class="text-sm text-gray-500 mt-1">Silakan login sebagai Penjual untuk menambahkan katalog outfit.</p>
            </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-purple-100 py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-gray-500">
            &copy; <?= date('Y') ?> <span class="font-bold text-purple-600">SWOSH</span>. Complete Head-to-Toe Fashion Catalog.
        </div>
    </footer>

</body>
</html>