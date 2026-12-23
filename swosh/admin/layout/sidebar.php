<?php
$halaman = basename($_SERVER['PHP_SELF']);
$uid_sidebar = $_SESSION['id_user'];
$q_side_user = mysqli_query($conn, "SELECT nama_lengkap, foto_profil FROM users WHERE id_user = '$uid_sidebar'");
$d_side_user = mysqli_fetch_assoc($q_side_user);
$nama_side   = $d_side_user['nama_lengkap'] ?? $_SESSION['nama_lengkap'];
$foto_side   = $d_side_user['foto_profil'] ?? '';
$inisial     = strtoupper(substr($nama_side, 0, 1));
?>
<aside class="w-full md:w-64 bg-white border-b md:border-b-0 md:border-r border-purple-100 flex flex-col justify-between shrink-0">
    <div>
        <div class="p-6 border-b border-purple-50 flex items-center justify-between">
            <a href="dashboard.php" class="text-2xl font-extrabold text-purple-600 tracking-tight">
                SWOSH<span class="text-purple-400">.</span>
                <span class="block text-[11px] font-semibold text-gray-400 tracking-normal">Panel Penjual</span>
            </a>
        </div>

        <nav class="p-4 space-y-1.5">
            <a href="dashboard.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition <?= $halaman === 'dashboard.php' ? 'bg-purple-600 text-white shadow-md shadow-purple-200' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' ?>">
                Dashboard
            </a>
            <a href="produk.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition <?= $halaman === 'produk.php' ? 'bg-purple-600 text-white shadow-md shadow-purple-200' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' ?>">
                Katalog Outfit & Stok
            </a>
            <a href="pesanan.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition <?= $halaman === 'pesanan.php' ? 'bg-purple-600 text-white shadow-md shadow-purple-200' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' ?>">
                Pesanan Masuk
            </a>
            <a href="profil.php" 
               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition <?= $halaman === 'profil.php' ? 'bg-purple-600 text-white shadow-md shadow-purple-200' : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' ?>">
                Profil Penjual
            </a>
            <a href="../index.php" target="_blank"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-purple-600 hover:bg-purple-50 transition">
                Lihat Toko Depan ↗
            </a>
        </nav>
    </div>

    <!-- Bagian Bawah Kiri: Foto Profil + Nama Penjual -->
    <div class="p-4 border-t border-purple-50">
        <a href="profil.php" class="flex items-center gap-3 px-2 py-2 mb-3 rounded-2xl hover:bg-purple-50 transition group">
            <?php if (!empty($foto_side) && file_exists("../uploads/profil/" . $foto_side)): ?>
                <img src="../uploads/profil/<?= htmlspecialchars($foto_side) ?>" 
                     alt="Foto Profil" 
                     class="w-11 h-11 rounded-full object-cover border-2 border-purple-300 shrink-0">
            <?php else: ?>
                <div class="w-11 h-11 rounded-full bg-purple-100 text-purple-700 font-extrabold text-base flex items-center justify-center border-2 border-purple-200 shrink-0">
                    <?= $inisial ?>
                </div>
            <?php endif; ?>
            <div class="min-w-0">
                <p class="text-[11px] text-gray-400">Penjual</p>
                <p class="text-sm font-bold text-gray-800 truncate group-hover:text-purple-700"><?= htmlspecialchars($nama_side) ?></p>
            </div>
        </a>

        <a href="../logout.php" class="block w-full text-center py-2.5 text-sm font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition">
            Keluar
        </a>
    </div>
</aside>

<div class="flex-1 flex flex-col min-w-0">
    <main class="p-6 md:p-8 flex-1">