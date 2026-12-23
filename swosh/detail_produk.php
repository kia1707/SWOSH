<?php
session_start();
require_once 'config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$q_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id'");
$produk = mysqli_fetch_assoc($q_produk);

if (!$produk) {
    header("Location: index.php");
    exit;
}

$q_varian = mysqli_query($conn, "SELECT * FROM produk_varian WHERE id_produk = '$id' ORDER BY id_varian ASC");
$varians = [];
while ($v = mysqli_fetch_assoc($q_varian)) {
    $varians[] = $v;
}

$is_logged_in = isset($_SESSION['id_user']);
$is_pembeli   = ($is_logged_in && $_SESSION['role'] === 'pembeli');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk['nama_produk']) ?> — SWOSH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF8FF; color: #1E1B4B; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-white border-b border-purple-100 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="index.php" class="text-2xl font-extrabold text-purple-600">SWOSH<span class="text-purple-400">.</span></a>
            <div class="flex items-center gap-3">
                <a href="index.php" class="text-sm font-semibold text-gray-600 hover:text-purple-600">← Kembali ke Katalog</a>
                <?php if (!$is_logged_in): ?>
                    <a href="login.php?redirect=detail_produk.php?id=<?= $id ?>" class="px-4 py-2 text-sm font-semibold bg-purple-600 text-white rounded-full hover:bg-purple-700">
                        Masuk / Daftar
                    </a>
                <?php elseif ($is_pembeli): ?>
                    <a href="pelanggan/keranjang.php" class="px-4 py-2 text-sm font-semibold bg-purple-50 text-purple-700 rounded-full hover:bg-purple-100">
                        Keranjang
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8 flex-1">
        <div class="bg-white rounded-3xl border border-purple-100 p-6 md:p-10 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-purple-50 border border-purple-100">
                <img src="uploads/produk/<?= htmlspecialchars($produk['foto']) ?>" 
                     alt="<?= htmlspecialchars($produk['nama_produk']) ?>" 
                     class="w-full h-full object-cover">
            </div>

            <div class="flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 text-xs font-bold bg-purple-100 text-purple-700 rounded-full mb-3">
                        <?= htmlspecialchars($produk['kategori']) ?>
                    </span>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                        <?= htmlspecialchars($produk['nama_produk']) ?>
                    </h1>
                    <p class="text-2xl font-extrabold text-purple-600 mt-2">
                        Rp <?= number_format($produk['harga'], 0, ',', '.') ?>
                    </p>

                    <div class="mt-5 pt-5 border-t border-purple-50">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Deskripsi Outfit</h3>
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                            <?= htmlspecialchars($produk['deskripsi'] ?: 'Bahan premium nyaman dipakai harian.') ?>
                        </p>
                    </div>

                    <form action="proses/proses_keranjang.php" method="POST" class="mt-6">
                        <input type="hidden" name="id_produk" value="<?= $id ?>">

                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Pilih Ukuran & Warna
                        </label>

                        <?php if (count($varians) > 0): ?>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 mb-5">
                                <?php foreach ($varians as $v): 
                                    $habis = ($v['stok'] <= 0);
                                ?>
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="id_varian" value="<?= $v['id_varian'] ?>" 
                                               class="peer sr-only" <?= $habis ? 'disabled' : 'required' ?>>
                                        <div class="p-3 rounded-xl border text-center transition
                                                    <?= $habis 
                                                        ? 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed line-through' 
                                                        : 'bg-white border-purple-200 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-600 hover:border-purple-400' ?>">
                                            <p class="font-bold text-sm"><?= htmlspecialchars($v['ukuran']) ?> — <?= htmlspecialchars($v['warna']) ?></p>
                                            <p class="text-[11px] opacity-80 mt-0.5">Stok: <?= $v['stok'] ?></p>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                            <div class="mb-6">
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Jumlah</label>
                                <input type="number" name="qty" value="1" min="1" max="20" 
                                       class="w-28 px-4 py-2 rounded-xl border border-purple-200 font-bold text-center focus:outline-none focus:border-purple-500">
                            </div>

                            <?php if (!$is_logged_in): ?>
                                <div class="p-4 rounded-2xl bg-purple-50 border border-purple-200 mb-3">
                                    <p class="text-xs text-purple-800 font-medium">
                                        Kamu sedang dalam mode <strong>Lihat-Lihat</strong>. Silakan masuk atau daftar akun dulu untuk memesan outfit ini.
                                    </p>
                                </div>
                                <a href="login.php?redirect=detail_produk.php?id=<?= $id ?>" 
                                   class="block w-full py-3.5 text-center bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-full shadow-md shadow-purple-200 transition">
                                    Masuk / Daftar untuk Membeli
                                </a>

                            <?php elseif ($is_pembeli): ?>
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <button type="submit" name="aksi" value="keranjang"
                                            class="flex-1 py-3.5 bg-purple-100 hover:bg-purple-200 text-purple-800 font-bold rounded-full transition">
                                        + Keranjang
                                    </button>
                                    <button type="submit" name="aksi" value="beli_langsung"
                                            class="flex-1 py-3.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-full shadow-md shadow-purple-200 transition">
                                        Beli Sekarang
                                    </button>
                                </div>

                            <?php else: ?>
                                <div class="p-3 rounded-xl bg-amber-50 text-amber-800 text-xs font-semibold text-center">
                                    Kamu login sebagai Penjual (tidak bisa melakukan pembelian).
                                </div>
                            <?php endif; ?>

                        <?php else: ?>
                            <p class="text-sm text-rose-500 font-semibold">Varian ukuran belum tersedia untuk produk ini.</p>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </main>

</body>
</html>