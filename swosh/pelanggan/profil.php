<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pembeli') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — SWOSH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF8FF; color: #1E1B4B; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-white border-b border-purple-100 sticky top-0 z-40">
        <div class="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="../index.php" class="text-2xl font-extrabold text-purple-600">SWOSH<span class="text-purple-400">.</span></a>
            <div class="flex items-center gap-4">
                <a href="../index.php" class="text-sm font-semibold text-gray-600 hover:text-purple-600">Katalog</a>
                <a href="keranjang.php" class="text-sm font-semibold text-gray-600 hover:text-purple-600">Keranjang</a>
                <a href="pesanan_saya.php" class="text-sm font-semibold text-gray-600 hover:text-purple-600">Pesanan</a>
            </div>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-4 py-8 flex-1 w-full">
        <div class="bg-white p-6 md:p-8 rounded-3xl border border-purple-100 shadow-sm">
            <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Pengaturan Profil</h1>
            <p class="text-xs text-gray-500 mb-6">Perbarui foto profil, data diri, nomor WhatsApp, alamat pengiriman, atau password akunmu.</p>

            <?php if (isset($_GET['sukses'])): ?>
                <div class="mb-4 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                    <?= htmlspecialchars($_GET['sukses']) ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <form action="../proses/proses_profil.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                
                <!-- Preview & Upload Foto Profil -->
                <div class="flex items-center gap-4 pb-4 border-b border-purple-50">
                    <?php if (!empty($user['foto_profil'])): ?>
                        <img src="../uploads/profil/<?= htmlspecialchars($user['foto_profil']) ?>" class="w-16 h-16 rounded-full object-cover border-2 border-purple-300">
                    <?php else: ?>
                        <div class="w-16 h-16 rounded-full bg-purple-100 text-purple-700 font-extrabold text-xl flex items-center justify-center">
                            <?= strtoupper(substr($user['nama_lengkap'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Foto Profil (Maks. 40 MB)</label>
                        <input type="file" name="foto_profil" accept="image/*"
                               class="text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required value="<?= htmlspecialchars($user['nama_lengkap']) ?>"
                           class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Email</label>
                        <input type="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>"
                               class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Nomor WhatsApp</label>
                        <input type="tel" name="no_hp" required value="<?= htmlspecialchars($user['no_hp']) ?>"
                               class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Alamat Lengkap Pengiriman</label>
                    <textarea name="alamat" rows="3" placeholder="Alamat lengkap untuk mempermudah checkout..."
                              class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
                </div>

                <div class="pt-4 border-t border-purple-50">
                    <p class="text-xs font-bold text-purple-700 mb-3">Ubah Password (Kosongkan jika tidak ingin mengganti)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Password Baru</label>
                            <input type="password" name="password_baru" placeholder="Minimal 6 karakter"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Ulangi Password Baru</label>
                            <input type="password" name="konfirmasi_password" placeholder="Ketik ulang password baru"
                                   class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between gap-3">
                    <a href="../logout.php" class="px-5 py-3 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-full transition">
                        Keluar Akun
                    </a>
                    <button type="submit" class="px-8 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-full shadow-md shadow-purple-200 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>