<?php
require_once '../config/koneksi.php';
require_once 'layout/header.php';
require_once 'layout/sidebar.php';

// Proses Update Status Pesanan oleh Penjual
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pesanan'], $_POST['status'])) {
    $id_pesanan = (int)$_POST['id_pesanan'];
    $status     = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE pesanan SET status = '$status' WHERE id_pesanan = '$id_pesanan'");
    echo "<script>window.location='pesanan.php?pesan=Status pesanan diperbarui';</script>";
    exit;
}

$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$where = ($filter_status !== '') ? "WHERE p.status = '$filter_status'" : "";

$q_orders = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, u.no_hp 
                                 FROM pesanan p 
                                 JOIN users u ON p.id_user = u.id_user 
                                 $where
                                 ORDER BY p.id_pesanan DESC");

$daftar_status = ['', 'Menunggu Verifikasi', 'Dikemas', 'Dikirim', 'Selesai', 'Dibatalkan'];
?>

<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-gray-900">Pesanan Masuk</h1>
    <p class="text-sm text-gray-500">Cek bukti transfer, hubungi pembeli via WhatsApp, dan perbarui status pengiriman.</p>
</div>

<?php if (isset($_GET['pesan'])): ?>
    <div class="mb-5 p-4 rounded-2xl bg-purple-100 border border-purple-200 text-purple-800 text-sm font-semibold">
        <?= htmlspecialchars($_GET['pesan']) ?>
    </div>
<?php endif; ?>

<!-- Filter Tab Status -->
<div class="flex items-center gap-2 overflow-x-auto pb-4 mb-4">
    <?php foreach ($daftar_status as $st): 
        $aktif = ($filter_status === $st);
    ?>
        <a href="pesanan.php<?= $st ? '?status=' . urlencode($st) : '' ?>" 
           class="whitespace-nowrap px-4 py-2 rounded-full text-xs font-bold transition <?= $aktif ? 'bg-purple-600 text-white shadow-sm' : 'bg-white text-gray-600 border border-purple-100 hover:border-purple-300' ?>">
            <?= $st === '' ? 'Semua Pesanan' : $st ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="space-y-5">
    <?php if (mysqli_num_rows($q_orders) > 0): ?>
        <?php while ($o = mysqli_fetch_assoc($q_orders)): 
            $ido = $o['id_pesanan'];
            $q_items = mysqli_query($conn, "SELECT d.*, v.ukuran, v.warna, pr.nama_produk 
                                            FROM pesanan_detail d
                                            JOIN produk_varian v ON d.id_varian = v.id_varian
                                            JOIN produk pr ON v.id_produk = pr.id_produk
                                            WHERE d.id_pesanan = '$ido'");

            // Format nomor WA 08xx menjadi 628xx untuk link wa.me
            $wa_clean = preg_replace('/[^0-9]/', '', $o['no_hp']);
            if (substr($wa_clean, 0, 1) === '0') {
                $wa_clean = '62' . substr($wa_clean, 1);
            }
            $teks_wa = urlencode("Halo Kak {$o['nama_lengkap']}, pesananmu di SWOSH ({$o['kode_pesanan']}) statusnya saat ini: *{$o['status']}*. Terima kasih!");
        ?>
            <div class="bg-white p-6 rounded-3xl border border-purple-100 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4 pb-4 border-b border-purple-50">
                    <div>
                        <span class="text-xs font-bold text-purple-600"><?= htmlspecialchars($o['kode_pesanan']) ?></span>
                        <h3 class="font-extrabold text-gray-900 text-base mt-0.5 flex items-center gap-2">
                            <?= htmlspecialchars($o['nama_lengkap']) ?>
                            <a href="https://wa.me/<?= $wa_clean ?>?text=<?= $teks_wa ?>" target="_blank"
                               class="px-2.5 py-0.5 text-[11px] font-bold bg-emerald-100 text-emerald-700 hover:bg-emerald-200 rounded-full transition">
                                Chat WA (<?= htmlspecialchars($o['no_hp']) ?>) ↗
                            </a>
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">Alamat Kirim: <?= htmlspecialchars($o['alamat_kirim']) ?></p>
                    </div>

                    <div class="text-right">
                        <p class="text-xs text-gray-400"><?= date('d M Y, H:i', strtotime($o['tanggal_pesan'])) ?></p>
                        <p class="text-lg font-extrabold text-purple-700 mt-0.5">Rp <?= number_format($o['total_bayar'], 0, ',', '.') ?></p>
                    </div>
                </div>

                <!-- Item yang Dipesan -->
                <div class="py-3 space-y-1.5 text-xs text-gray-700">
                    <?php while ($it = mysqli_fetch_assoc($q_items)): ?>
                        <div class="flex justify-between">
                            <span>&bull; <strong><?= htmlspecialchars($it['nama_produk']) ?></strong> (Size: <?= htmlspecialchars($it['ukuran']) ?> / <?= htmlspecialchars($it['warna']) ?>) x<?= $it['qty'] ?></span>
                            <span class="font-semibold">Rp <?= number_format($it['harga_satuan'] * $it['qty'], 0, ',', '.') ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Bukti Transfer & Form Ubah Status -->
                <div class="pt-4 border-t border-purple-50 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <?php if (!empty($o['bukti_transfer'])): ?>
                            <a href="../uploads/bukti_transfer/<?= htmlspecialchars($o['bukti_transfer']) ?>" target="_blank"
                               class="inline-block px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-700 text-xs font-bold rounded-full transition">
                                Lihat Bukti Transfer ↗
                            </a>
                        <?php else: ?>
                            <span class="text-xs text-gray-400">Tidak ada bukti transfer</span>
                        <?php endif; ?>
                    </div>

                    <form method="POST" class="flex items-center gap-2">
                        <input type="hidden" name="id_pesanan" value="<?= $ido ?>">
                        <select name="status" class="px-3.5 py-2 text-xs font-bold rounded-xl border border-purple-200 bg-white focus:outline-none focus:border-purple-600">
                            <?php 
                            $opsi_status = ['Menunggu Verifikasi', 'Dikemas', 'Dikirim', 'Selesai', 'Dibatalkan'];
                            foreach ($opsi_status as $st): 
                            ?>
                                <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl transition">
                            Simpan Status
                        </button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="bg-white p-12 rounded-3xl border border-purple-100 text-center">
            <p class="font-bold text-gray-800">Belum ada pesanan pada kategori ini</p>
            <p class="text-xs text-gray-500 mt-1">Pesanan dari pembeli akan otomatis masuk ke halaman ini.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'layout/footer.php'; ?>