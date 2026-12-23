<?php
require_once '../config/koneksi.php';
require_once 'layout/header.php';
require_once 'layout/sidebar.php';

$id_user = $_SESSION['id_user'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'"));
?>

<div class="max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Profil Penjual & Akun</h1>
        <p class="text-sm text-gray-500">Ubah foto profil, nama penjual, email, nomor WhatsApp, atau password.</p>
    </div>

    <?php if (isset($_GET['sukses'])): ?>
        <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
            <?= htmlspecialchars($_GET['sukses']) ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white p-6 md:p-8 rounded-3xl border border-purple-100 shadow-sm">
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
                    <label class="block text-xs font-bold text-gray-700 mb-1">Foto Profil (Maks. 100 MB)</label>
                    <input type="file" name="foto_profil" accept="image/*"
                           class="text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Nama Penjual / Toko</label>
                <input type="text" name="nama_lengkap" required value="<?= htmlspecialchars($user['nama_lengkap']) ?>"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Email Login</label>
                    <input type="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>"
                           class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Nomor WhatsApp Toko</label>
                    <input type="tel" name="no_hp" required value="<?= htmlspecialchars($user['no_hp']) ?>"
                           class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
                </div>
            </div>

            <div class="pt-4 border-t border-purple-50">
                <p class="text-xs font-bold text-purple-700 mb-3">Ubah Password (Kosongkan jika tidak diganti)</p>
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

            <button type="submit" class="px-8 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-full shadow-md shadow-purple-200 transition">
                Simpan Profil Penjual
            </button>
        </form>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>