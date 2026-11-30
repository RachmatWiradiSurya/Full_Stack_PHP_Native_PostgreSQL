
<?php

require 'includes/auth.php';
require 'includes/csrf.php';
require 'config/database.php';
require 'includes/layout.php';

// Redirect jika pengguna sudah login
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$pesan = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCSRF();

    $email = filter_var(
        $_POST['email'] ?? '',
        FILTER_VALIDATE_EMAIL
    );

    $password = $_POST['password'] ?? '';

    // Validasi input
    if (!$email || !is_string($password)) {
        $pesan = 'Email atau password salah.';
    } else {
        // Cari pengguna berdasarkan email
        $sql = $pdo->prepare(
            'SELECT * FROM users WHERE email = ?'
        );

        $sql->execute([$email]);
        $user = $sql->fetch();

        // Verifikasi password
        if (
            $user &&
            password_verify($password, $user['password'])
        ) {
            // Perbarui session ID
            session_regenerate_id(true);

            // Simpan data pengguna ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];

            // Buat token CSRF baru
            $_SESSION['csrf_token'] = bin2hex(
                random_bytes(32)
            );

            // Redirect ke halaman utama
            header('Location: index.php');
            exit;
        }

        $pesan = 'Email atau password salah.';
    }
}

// Tampilkan header autentikasi
authHeader(
    'Welcome back',
    'Masuk untuk melanjutkan ke workspace kamu.'
);

?>

<?php if ($pesan): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle me-2"></i>
        <?= e($pesan) ?>
    </div>
<?php endif; ?>

<form method="POST" novalidate>
    <?= csrfField() ?>

    <!-- Input email -->
    <div class="mb-3">
        <label class="form-label" for="email">
            Alamat email
        </label>

        <input
            class="form-control"
            type="email"
            id="email"
            name="email"
            placeholder="nama@email.com"
            value="<?= e($_POST['email'] ?? '') ?>"
            autocomplete="email"
            required
        >
    </div>

    <!-- Input password -->
    <div class="mb-4">
        <label class="form-label" for="password">
            Password
        </label>

        <input
            class="form-control"
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
        >
    </div>

    <!-- Tombol login -->
    <button
        class="btn btn-primary auth-submit"
        type="submit"
    >
        Masuk ke workspace
        <i class="bi bi-arrow-right ms-2"></i>
    </button>
</form>

<!-- Link registrasi -->
<div class="auth-switch">
    Belum punya akun?
    <a href="register.php">Buat akun gratis</a>
</div>

<?php authFooter(); ?>
