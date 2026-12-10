<?php
session_start();
include 'service/database.php';

// KODE PENDAFTARAN ADMIN: isi dengan kode rahasia pilihanmu, lalu simpan file ini.
// Selama kosong, pendaftaran sebagai ADMIN dikunci (pendaftaran pengunjung tetap terbuka).
$kode_pendaftaran = "*2026";

$pesan  = '';
$sukses = false;
$jenis  = 'pengunjung';

if (isset($_POST['register'])) {
    $jenis    = (($_POST['jenis'] ?? '') === 'admin') ? 'admin' : 'pengunjung';
    $kode     = $_POST['kode'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $ulang    = $_POST['ulangi_password'] ?? '';

    if ($jenis === 'admin' && $kode_pendaftaran === '') {
        $pesan = "Pendaftaran admin belum dibuka. Kode pendaftaran belum diatur.";
    } elseif ($jenis === 'admin' && !hash_equals($kode_pendaftaran, $kode)) {
        $pesan = "Kode pendaftaran admin salah.";
    } elseif (!preg_match('/^[A-Za-z0-9_.]{4,30}$/', $username)) {
        $pesan = "Username 4-30 karakter: huruf, angka, titik, atau garis bawah.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $ulang) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $jenis);
        try {
            mysqli_stmt_execute($stmt);
            $sukses = true;
            $pesan  = "Pendaftaran akun " . $jenis . " berhasil!";
        } catch (mysqli_sql_exception $e) {
            $pesan = ($e->getCode() == 1062) ? "Username sudah terdaftar." : "Pendaftaran gagal. Coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - Museum Mpu Purwa</title>
    <style>
        body { background-color: #121414; color: #f2ebdd; font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background-color: #1f3339; padding: 30px; border-radius: 8px; border: 1px solid #c5a24a; width: 320px; }
        h2 { color: #c5a24a; margin-bottom: 20px; text-align: center; font-family: Georgia, serif; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border-radius: 4px; border: 1px solid #ccc; box-sizing: border-box; }
        label { font-size: 13px; color: #c5beb0; }
        button { width: 100%; padding: 10px; background-color: #c5a24a; border: none; font-weight: bold; cursor: pointer; border-radius: 4px; margin-top: 10px; }
        button:hover { background-color: #e2be62; }
        .error { color: #ff6b6b; font-size: 13px; text-align: center; margin-bottom: 10px; }
        .ok { color: #2ecc71; font-size: 13px; text-align: center; margin-bottom: 10px; }
        .link-reg { text-align: center; margin-top: 15px; font-size: 13px; }
        .link-reg a { color: #c5a24a; text-decoration: none; }
        .catatan { font-size: 12px; color: #c5beb0; margin: 0 0 4px; }

        /* kolom + keterangan di bawahnya */
        .field { position: relative; margin-top: 14px; }
        .field input { margin: 0; display: block; }
        .field.pw input { padding-right: 44px; }
        .ket { display: block; font-size: 12px; color: #c5beb0; margin: 4px 0 0; }
        /* tombol ikon mata */
        .mata { position: absolute; right: 6px; top: 2px; width: 34px; height: 34px; margin: 0; padding: 0; background: transparent; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .mata:hover { background: rgba(0, 0, 0, 0.08); }
        button[type="submit"] { margin-top: 18px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Daftar Akun</h2>
    <?php if ($pesan !== ''): ?>
        <p class="<?= $sukses ? 'ok' : 'error'; ?>"><?= htmlspecialchars($pesan); ?></p>
    <?php endif; ?>
    <?php if ($sukses): ?>
        <div class="link-reg"><a href="login.php">Klik di sini untuk Login</a></div>
    <?php else: ?>
    <form method="POST" autocomplete="off">
        <label for="jenis">Daftar sebagai</label>
        <select id="jenis" name="jenis">
            <option value="pengunjung" <?= $jenis === 'pengunjung' ? 'selected' : ''; ?>>Pengunjung</option>
            <option value="admin" <?= $jenis === 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>

        <div class="field">
            <input type="text" id="username" name="username" placeholder="Username (4-30 karakter)" autocomplete="off" required>
            <label class="ket" for="username">Username</label>
        </div>
        <div class="field pw">
            <input type="password" id="password" name="password" placeholder="Password (minimal 8 karakter)" autocomplete="new-password" required>
            <button type="button" class="mata" data-target="password" aria-label="Tampilkan password"></button>
            <label class="ket" for="password">Password</label>
        </div>
        <div class="field pw">
            <input type="password" id="ulangi_password" name="ulangi_password" placeholder="Ulangi password" autocomplete="new-password" required>
            <button type="button" class="mata" data-target="ulangi_password" aria-label="Tampilkan password"></button>
            <label class="ket" for="ulangi_password">Ulangi password</label>
        </div>

        <p class="catatan" style="margin-top: 16px;">Khusus pendaftar admin: isi kode di bawah. Pengunjung boleh mengosongkannya.</p>
        <div class="field pw" style="margin-top: 6px;">
            <input type="password" id="kode" name="kode" placeholder="Kode pendaftaran admin" autocomplete="new-password">
            <button type="button" class="mata" data-target="kode" aria-label="Tampilkan kode"></button>
            <label class="ket" for="kode">Kode pendaftaran admin (khusus admin)</label>
        </div>
        <button type="submit" name="register">Daftar</button>
    </form>
    <div class="link-reg">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
    <?php endif; ?>
</div>

<script>
    // Ikon mata: klik untuk menampilkan / menyembunyikan isi kolom password.
    var IKON_BUKA = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#555" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    var IKON_TUTUP = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#555" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    document.querySelectorAll('.mata').forEach(function (tombol) {
        tombol.innerHTML = IKON_BUKA;
        tombol.addEventListener('click', function () {
            var kolom = document.getElementById(tombol.getAttribute('data-target'));
            var tampil = kolom.type === 'password';
            kolom.type = tampil ? 'text' : 'password';
            tombol.innerHTML = tampil ? IKON_TUTUP : IKON_BUKA;
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan' : 'Tampilkan');
        });
    });
</script>
</body>
</html>
