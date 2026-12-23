<?php
require_once '../config/koneksi.php';
require_once 'layout/header.php';
require_once 'layout/sidebar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$q_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id'");
$p = mysqli_fetch_assoc($q_produk);

if (!$p) {
    echo "<script>window.location='produk.php';</script>";
    exit;
}

$q_var = mysqli_query($conn, "SELECT * FROM produk_varian WHERE id_produk = '$id' ORDER BY id_varian ASC");
$daftar_kategori = ['Headwear', 'Tops', 'Outerwear', 'Bottoms', 'Footwear', 'Accessories'];
?>

<div class="max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Edit Produk Outfit</h1>
            <p class="text-sm text-gray-500">Perbarui informasi produk, ganti foto, atau ubah stok varian.</p>
        </div>
        <a href="produk.php" class="px-4 py-2 text-xs font-bold text-purple-700 bg-purple-100 hover:bg-purple-200 rounded-full transition">
            ← Kembali
        </a>
    </div>

    <div class="bg-white p-6 md:p-8 rounded-3xl border border-purple-100 shadow-sm">
        <form action="../proses/proses_produk.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="aksi" value="edit_produk">
            <input type="hidden" name="id_produk" value="<?= $p['id_produk'] ?>">

            <div class="flex items-center gap-4 pb-4 border-b border-purple-50">
                <img src="../uploads/produk/<?= htmlspecialchars($p['foto']) ?>" class="w-20 h-24 object-cover rounded-2xl bg-purple-50 border border-purple-100">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Ganti Foto Produk (Opsional, Maks. 40 MB)</label>
                    <input type="file" name="foto" accept="image/*"
                           class="text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Nama Produk</label>
                <input type="text" name="nama_produk" required value="<?= htmlspecialchars($p['nama_produk']) ?>"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Kategori</label>
                    <select name="kategori" required class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 bg-white focus:outline-none focus:border-purple-600">
                        <?php foreach ($daftar_kategori as $kat): ?>
                            <option value="<?= $kat ?>" <?= $p['kategori'] === $kat ? 'selected' : '' ?>><?= $kat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" required min="1000" value="<?= $p['harga'] ?>"
                           class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Deskripsi Bahan & Fit</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600"><?= htmlspecialchars($p['deskripsi']) ?></textarea>
            </div>

            <!-- Edit Stok & Ukuran Varian yang Sudah Ada -->
            <div class="pt-4 border-t border-purple-50">
                <label class="block text-xs font-bold text-purple-700 mb-2">Edit Ukuran, Warna & Stok Varian</label>
                <div class="space-y-2">
                    <?php while ($v = mysqli_fetch_assoc($q_var)): ?>
                        <div class="grid grid-cols-3 gap-2">
                            <input type="hidden" name="id_varian[]" value="<?= $v['id_varian'] ?>">
                            <input type="text" name="ukuran_varian[]" required value="<?= htmlspecialchars($v['ukuran']) ?>" placeholder="Ukuran"
                                   class="px-3 py-2 text-xs rounded-xl border border-purple-200">
                            <input type="text" name="warna_varian[]" required value="<?= htmlspecialchars($v['warna']) ?>" placeholder="Warna"
                                   class="px-3 py-2 text-xs rounded-xl border border-purple-200">
                            <input type="number" name="stok_varian[]" required min="0" value="<?= $v['stok'] ?>" placeholder="Stok"
                                   class="px-3 py-2 text-xs rounded-xl border border-purple-200">
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="pt-3">
                <button type="submit" class="px-8 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-full shadow-md shadow-purple-200 transition">
                    Simpan Perubahan Produk
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>