<?php
require_once '../config/koneksi.php';
require_once 'layout/header.php';
require_once 'layout/sidebar.php';

$q_produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk DESC");
?>

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900">Katalog Outfit & Stok</h1>
        <p class="text-sm text-gray-500">Kelola produk dari kepala sampai kaki beserta varian ukuran.</p>
    </div>
</div>

<?php if (isset($_GET['pesan'])): ?>
    <div class="mb-5 p-4 rounded-2xl bg-purple-100 border border-purple-200 text-purple-800 text-sm font-semibold">
        <?= htmlspecialchars($_GET['pesan']) ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- FORM TAMBAH PRODUK BARU -->
    <div class="bg-white p-6 rounded-3xl border border-purple-100 h-fit">
        <h2 class="text-lg font-extrabold text-gray-900 mb-4">Tambah Outfit Baru</h2>
        <form action="../proses/proses_produk.php" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            <input type="hidden" name="aksi" value="tambah_produk">

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Nama Produk</label>
                <input type="text" name="nama_produk" required placeholder="Contoh: Boxy Hoodie Lilac Edition"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Kategori (Head-to-Toe)</label>
                <select name="kategori" required class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-purple-200 bg-white focus:outline-none focus:border-purple-600">
                    <option value="Headwear">Headwear (Topi / Beanie)</option>
                    <option value="Tops">Tops (Kaos / Kemeja)</option>
                    <option value="Outerwear">Outerwear (Hoodie / Jaket)</option>
                    <option value="Bottoms">Bottoms (Celana Panjang / Pendek)</option>
                    <option value="Footwear">Footwear (Sepatu / Sandal)</option>
                    <option value="Accessories">Accessories (Tas / Kaos Kaki / Sabuk)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" required min="1000" placeholder="185000"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>

            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1">Ukuran Awal</label>
                    <input type="text" name="ukuran" required placeholder="L / 41"
                           class="w-full px-3 py-2 text-sm rounded-xl border border-purple-200">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1">Warna</label>
                    <input type="text" name="warna" required placeholder="Lilac"
                           class="w-full px-3 py-2 text-sm rounded-xl border border-purple-200">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1">Stok</label>
                    <input type="number" name="stok" required min="1" value="10"
                           class="w-full px-3 py-2 text-sm rounded-xl border border-purple-200">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Deskripsi Bahan & Fit</label>
                <textarea name="deskripsi" rows="3" placeholder="Cotton fleece 330gsm, cutting boxy..."
                          class="w-full px-3.5 py-2 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Foto Produk</label>
                <input type="file" name="foto" accept="image/*" required
                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
            </div>

            <button type="submit" class="w-full py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-full shadow-md shadow-purple-200 transition">
                Simpan Produk
            </button>
        </form>
    </div>

    <!-- DAFTAR PRODUK & TAMBAH VARIAN -->
    <div class="lg:col-span-2 space-y-4">
        <?php if (mysqli_num_rows($q_produk) > 0): ?>
            <?php while ($p = mysqli_fetch_assoc($q_produk)): 
                $idp = $p['id_produk'];
                $q_var = mysqli_query($conn, "SELECT * FROM produk_varian WHERE id_produk = '$idp'");
            ?>
                <div class="bg-white p-5 rounded-3xl border border-purple-100 flex flex-col sm:flex-row gap-5">
                    <img src="../uploads/produk/<?= htmlspecialchars($p['foto']) ?>" 
                         class="w-full sm:w-28 h-32 object-cover rounded-2xl bg-purple-50 shrink-0">

                    <div class="flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="px-2.5 py-0.5 text-[11px] font-bold bg-purple-50 text-purple-700 rounded-full">
                                    <?= htmlspecialchars($p['kategori']) ?>
                                </span>
                                <h3 class="font-extrabold text-gray-900 text-base mt-1"><?= htmlspecialchars($p['nama_produk']) ?></h3>
                                <p class="text-sm font-bold text-purple-600">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                            </div>
                            <a href="edit_produk.php?id=<?= $idp ?>" 
                                class="text-xs font-bold text-purple-600 hover:underline">
                                Ubah
                            </a>
                            <a href="../proses/proses_produk.php?hapus_produk=<?= $idp ?>" 
                               onclick="return confirm('Hapus produk ini beserta semua variannya?')"
                               class="text-xs font-bold text-rose-500 hover:underline">
                                Hapus
                            </a>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <?php while ($v = mysqli_fetch_assoc($q_var)): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                    <?= htmlspecialchars($v['ukuran']) ?> (<?= htmlspecialchars($v['warna']) ?>): <strong><?= $v['stok'] ?></strong>
                                    <a href="../proses/proses_produk.php?hapus_varian=<?= $v['id_varian'] ?>" class="text-rose-500 font-bold ml-1">&times;</a>
                                </span>
                            <?php endwhile; ?>
                        </div>

                        <form action="../proses/proses_produk.php" method="POST" class="mt-3 pt-3 border-t border-purple-50 flex flex-wrap items-center gap-2">
                            <input type="hidden" name="aksi" value="tambah_varian">
                            <input type="hidden" name="id_produk" value="<?= $idp ?>">
                            <input type="text" name="ukuran" required placeholder="Ukuran (XL/42)" class="w-28 px-2.5 py-1.5 text-xs rounded-lg border border-purple-200">
                            <input type="text" name="warna" required placeholder="Warna" class="w-24 px-2.5 py-1.5 text-xs rounded-lg border border-purple-200">
                            <input type="number" name="stok" required min="1" placeholder="Stok" class="w-20 px-2.5 py-1.5 text-xs rounded-lg border border-purple-200">
                            <button type="submit" class="px-3 py-1.5 bg-purple-100 hover:bg-purple-200 text-purple-800 text-xs font-bold rounded-lg transition">
                                + Varian
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="bg-white p-10 rounded-3xl border border-purple-100 text-center">
                <p class="font-bold text-gray-800">Belum ada katalog produk</p>
                <p class="text-xs text-gray-500 mt-1">Gunakan form di samping untuk menambahkan baju, celana, topi, atau sepatu pertama.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>