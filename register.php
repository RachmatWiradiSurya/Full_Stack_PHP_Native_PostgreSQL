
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

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCSRF();

    $nama = trim($_POST['nama'] ?? '');

    $email = filter_var(
        $_POST['email'] ?? '',
        FILTER_VALIDATE_EMAIL
    );

    $password = $_POST['password'] ?? '';

    // Validasi data registrasi
    if (
        !$nama ||
        strlen($nama) > 100 ||
        !$email ||
        !is_string($password) ||
        strlen($password) < 8 ||
        strlen($password) > 72
    ) {
        $pesan = 'Data tidak valid. Password minimal 8 karakter.';
    } else {
        // Periksa apakah email sudah terdaftar
        $cek = $pdo->prepare(
            'SELECT id FROM users WHERE email = ?'
        );

        $cek->execute([$email]);

        if ($cek->fetch()) {
            $pesan = 'Email sudah terdaftar.';
        } else {
            // Enkripsi password
            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Simpan data pengguna ke database
            $sql = $pdo->prepare(
                'INSERT INTO users (nama, email, password)
                 VALUES (?, ?, ?)'
            );

            $sql->execute([
                $nama,
                $email,
                $hash
            ]);

            // Redirect ke halaman login
            header('Location: login.php');
            exit;
        }
    }
}

// Tampilkan header autentikasi
authHeader(
    'Create your account',
    'Mulai rapikan pekerjaanmu dengan workspace pribadi.'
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

    <!-- Input nama lengkap -->
    <div class="mb-3">
        <label class="form-label" for="nama">
            Nama lengkap
        </label>

        <input
            class="form-control"
            type="text"
            id="nama"
            name="nama"
            placeholder="Nama kamu"
            maxlength="100"
            value="<?= e($_POST['nama'] ?? '') ?>"
            autocomplete="name"
            required
        >
    </div>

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
            placeholder="Minimal 8 karakter"
            minlength="8"
            maxlength="72"
            autocomplete="new-password"
            required
        >

        <div class="form-text">
            Gunakan minimal 8 karakter.
        </div>
    </div>

    <!-- Tombol registrasi -->
    <button
        class="btn btn-primary auth-submit"
        type="submit"
    >
        Buat akun
        <i class="bi bi-arrow-right ms-2"></i>
    </button>
</form>

<!-- Link login -->
<div class="auth-switch">
    Sudah punya akun?
    <a href="login.php">Masuk di sini</a>
</div>

<?php authFooter(); ?>
