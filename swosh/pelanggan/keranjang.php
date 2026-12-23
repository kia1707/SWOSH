<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pembeli') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$query = "SELECT k.id_keranjang, k.qty, v.id_varian, v.ukuran, v.warna, v.stok,
                 p.nama_produk, p.harga, p.foto, p.kategori
          FROM keranjang k
          JOIN produk_varian v ON k.id_varian = v.id_varian
          JOIN produk p ON v.id_produk = p.id_produk
          WHERE k.id_user = '$id_user'
          ORDER BY k.id_keranjang DESC";
$result = mysqli_query($conn, $query);

$total_belanja = 0;
$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $subtotal = $row['harga'] * $row['qty'];
    $total_belanja += $subtotal;
    $row['subtotal'] = $subtotal;
    $items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja — SWOSH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF8FF; color: #1E1B4B; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-white border-b border-purple-100 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="../index.php" class="text-2xl font-extrabold text-purple-600">SWOSH<span class="text-purple-400">.</span></a>
            <div class="flex items-center gap-4">
                <a href="../index.php" class="text-sm font-semibold text-gray-600 hover:text-purple-600">← Lanjut Belanja</a>
                <a href="pesanan_saya.php" class="text-sm font-semibold text-purple-700 hover:underline">Pesanan Saya</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8 flex-1 w-full">
        <h1 class="text-2xl font-extrabold text-gray-900 mb-6">Keranjang Outfit Kamu</h1>

        <?php if (count($items) > 0): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Daftar Item -->
                <div class="lg:col-span-2 space-y-4">
                    <?php foreach ($items as $item): ?>
                        <div class="bg-white p-4 rounded-3xl border border-purple-100 flex items-center gap-4">
                            <img src="../uploads/produk/<?= htmlspecialchars($item['foto']) ?>" 
                                 class="w-20 h-24 object-cover rounded-2xl bg-purple-50 shrink-0">

                            <div class="flex-1 min-w-0">
                                <span class="text-[11px] font-bold text-purple-600 uppercase"><?= htmlspecialchars($item['kategori']) ?></span>
                                <h3 class="font-bold text-gray-900 text-sm sm:text-base truncate"><?= htmlspecialchars($item['nama_produk']) ?></h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Ukuran: <strong><?= htmlspecialchars($item['ukuran']) ?></strong> | Warna: <strong><?= htmlspecialchars($item['warna']) ?></strong>
                                </p>
                                <p class="text-sm font-extrabold text-purple-700 mt-2">
                                    Rp <?= number_format($item['harga'], 0, ',', '.') ?> <span class="text-xs font-normal text-gray-500">x <?= $item['qty'] ?></span>
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="font-extrabold text-gray-900 text-sm">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></p>
                                <a href="../proses/proses_keranjang.php?hapus=<?= $item['id_keranjang'] ?>" 
                                   onclick="return confirm('Hapus item ini dari keranjang?')"
                                   class="inline-block mt-3 text-xs font-bold text-rose-500 hover:underline">
                                    Hapus
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Ringkasan Checkout -->
                <div class="bg-white p-6 rounded-3xl border border-purple-100 h-fit">
                    <h2 class="font-extrabold text-gray-900 mb-4">Ringkasan Belanja</h2>
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>Total Item</span>
                        <span class="font-bold"><?= count($items) ?> Produk</span>
                    </div>
                    <div class="border-t border-purple-50 my-3 pt-3 flex justify-between items-center">
                        <span class="font-bold text-gray-800">Total Bayar</span>
                        <span class="text-xl font-extrabold text-purple-600">Rp <?= number_format($total_belanja, 0, ',', '.') ?></span>
                    </div>
                    <a href="checkout.php" 
                       class="block w-full mt-5 py-3.5 text-center bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-full shadow-md shadow-purple-200 transition">
                        Lanjut ke Checkout
                    </a>
                </div>

            </div>
        <?php else: ?>
            <div class="bg-white p-12 rounded-3xl border border-purple-100 text-center">
                <p class="text-lg font-bold text-gray-800">Keranjang kamu masih kosong</p>
                <p class="text-sm text-gray-500 mt-1 mb-5">Yuk pilih baju, celana, atau sneakers favoritmu di katalog.</p>
                <a href="../index.php" class="inline-block px-6 py-3 bg-purple-600 text-white text-sm font-bold rounded-full hover:bg-purple-700 transition">
                    Lihat Katalog Outfit
                </a>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>