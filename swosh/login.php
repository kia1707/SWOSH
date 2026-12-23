<?php
session_start();
if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] === 'penjual') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$tab_aktif = (isset($_GET['mode']) && $_GET['mode'] === 'register') ? 'register' : 'login';
$redirect  = isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk atau Daftar — SWOSH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAF8FF; color: #1E1B4B; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl border border-purple-100 shadow-xl shadow-purple-100/60 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-fuchsia-500 p-6 text-center text-white">
            <a href="index.php" class="text-3xl font-extrabold tracking-tight">SWOSH.</a>
            <p class="text-xs text-purple-100 mt-1">Masuk atau buat akun untuk mulai belanja outfit</p>
        </div>

        <div class="px-6 pt-5">
            <?php if (isset($_GET['error'])): ?>
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold mb-3">
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['sukses'])): ?>
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold mb-3">
                    <?= htmlspecialchars($_GET['sukses']) ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-2 bg-purple-50 p-1 rounded-full">
                <button type="button" onclick="switchTab('login')" id="btn-login"
                        class="py-2 text-sm font-bold rounded-full transition <?= $tab_aktif === 'login' ? 'bg-purple-600 text-white shadow-sm' : 'text-purple-700' ?>">
                    Masuk
                </button>
                <button type="button" onclick="switchTab('register')" id="btn-register"
                        class="py-2 text-sm font-bold rounded-full transition <?= $tab_aktif === 'register' ? 'bg-purple-600 text-white shadow-sm' : 'text-purple-700' ?>">
                    Daftar Baru
                </button>
            </div>
        </div>

        <!-- FORM LOGIN -->
        <form id="form-login" action="proses/auth_login.php" method="POST" 
              class="p-6 space-y-4 <?= $tab_aktif === 'login' ? '' : 'hidden' ?>">
            <input type="hidden" name="redirect" value="<?= $redirect ?>">
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Email</label>
                <input type="email" name="email" required placeholder="contoh@email.com"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Password</label>
                <input type="password" name="password" required placeholder="Masukkan password"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>
            <button type="submit" class="w-full py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-full shadow-md shadow-purple-200 transition">
                Masuk Sekarang
            </button>
        </form>

        <!-- FORM REGISTER -->
        <form id="form-register" action="proses/auth_register.php" method="POST" 
              class="p-6 space-y-3.5 <?= $tab_aktif === 'register' ? '' : 'hidden' ?>">
            <input type="hidden" name="redirect" value="<?= $redirect ?>">
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required placeholder="Masukkan nama lengkap"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Email</label>
                <input type="email" name="email" required placeholder="nama@email.com"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Nomor WhatsApp</label>
                <input type="tel" name="no_hp" required placeholder="0812xxxxxxxx" pattern="[0-9]{10,15}"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Buat Password</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" required minlength="6" placeholder="Ulangi password"
                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-purple-200 focus:outline-none focus:border-purple-600">
            </div>
            <button type="submit" class="w-full py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm rounded-full shadow-md shadow-purple-200 transition">
                Buat Akun Pembeli
            </button>
        </form>

        <div class="px-6 pb-6 text-center">
            <a href="index.php" class="text-xs font-semibold text-gray-400 hover:text-purple-600">
                ← Kembali lihat-lihat katalog tanpa login
            </a>
        </div>
    </div>

    <script>
        function switchTab(mode) {
            const fLogin = document.getElementById('form-login');
            const fReg   = document.getElementById('form-register');
            const bLogin = document.getElementById('btn-login');
            const bReg   = document.getElementById('btn-register');

            if (mode === 'login') {
                fLogin.classList.remove('hidden');
                fReg.classList.add('hidden');
                bLogin.className = 'py-2 text-sm font-bold rounded-full transition bg-purple-600 text-white shadow-sm';
                bReg.className   = 'py-2 text-sm font-bold rounded-full transition text-purple-700';
            } else {
                fReg.classList.remove('hidden');
                fLogin.classList.add('hidden');
                bReg.className   = 'py-2 text-sm font-bold rounded-full transition bg-purple-600 text-white shadow-sm';
                bLogin.className = 'py-2 text-sm font-bold rounded-full transition text-purple-700';
            }
        }
    </script>
</body>
</html>