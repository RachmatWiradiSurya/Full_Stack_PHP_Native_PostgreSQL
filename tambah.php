
<?php

require 'includes/auth.php';
require 'includes/csrf.php';
require 'includes/functions.php';
require 'config/database.php';
require 'includes/layout.php';

wajibLogin();

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCSRF();

    $gambar = null;
    $berkas = null;

    try {
        // Ambil dan bersihkan input
        $judul = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        // Validasi input
        if ($judul === '' || strlen($judul) > 200) {
            throw new Exception(
                'Judul wajib diisi, maksimal 200 karakter.'
            );
        }

        if (strlen($deskripsi) > 10000) {
            throw new Exception('Deskripsi terlalu panjang.');
        }

        // Upload gambar
        if (!empty($_FILES['gambar']['name'])) {
            $gambar = uploadFile($_FILES['gambar'], 'gambar');
        }

        // Upload berkas
        if (!empty($_FILES['berkas']['name'])) {
            $berkas = uploadFile($_FILES['berkas'], 'berkas');
        }

        // Simpan data ke database
        $sql = $pdo->prepare(
            'INSERT INTO dokumen
            (user_id, judul, deskripsi, gambar, berkas)
            VALUES (?, ?, ?, ?, ?)'
        );

        $sql->execute([
            $_SESSION['user_id'],
            $judul,
            $deskripsi,
            $gambar,
            $berkas
        ]);

        // Redirect setelah berhasil
        header('Location: index.php');
        exit;

    } catch (Throwable $e) {

        // Hapus file jika proses penyimpanan gagal
        hapusFile($gambar, 'gambar');
        hapusFile($berkas, 'berkas');

        $pesan = $e instanceof PDOException
            ? 'Gagal menyimpan data.'
            : $e->getMessage();
    }
}

pageHeader('Tambah dokumen', 'add');

?>

<div class="page-heading">
    <div>
        <h1>Tambah dokumen</h1>
        <p>Buat catatan baru dan lampirkan file yang kamu perlukan.</p>
    </div>

    <a href="index.php" class="btn btn-light">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali
    </a>
</div>

<div class="panel-card form-card">

    <!-- Header Form -->
    <div class="mb-4">
        <h3 class="h6 fw-bold mb-1">Informasi dokumen</h3>
        <p class="text-secondary small mb-0">
            Lengkapi detail dokumen di bawah ini.
        </p>
    </div>

    <!-- Pesan Error -->
    <?php if ($pesan): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- Form Tambah Dokumen -->
    <form method="POST" enctype="multipart/form-data">

        <?= csrfField() ?>

        <!-- Judul Dokumen -->
        <div class="mb-3">
            <label class="form-label" for="judul">
                Judul dokumen
                <span class="text-danger">*</span>
            </label>

            <input
                class="form-control"
                type="text"
                id="judul"
                name="judul"
                maxlength="200"
                required
                value="<?= e($_POST['judul'] ?? '') ?>"
                placeholder="Contoh: Proposal proyek website"
            >

            <div class="form-text">
                Gunakan judul yang mudah dikenali.
            </div>
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <label class="form-label" for="deskripsi">
                Deskripsi
            </label>

            <textarea
                class="form-control"
                id="deskripsi"
                name="deskripsi"
                rows="4"
                placeholder="Tambahkan keterangan singkat tentang dokumen ini..."
            ><?= e($_POST['deskripsi'] ?? '') ?></textarea>
        </div>

        <!-- Upload File -->
        <div class="row g-3 mb-4">

            <!-- Upload Gambar -->
            <div class="col-md-6">
                <label class="form-label">
                    Upload gambar
                </label>

                <div class="upload-box">
                    <input
                        class="form-control"
                        type="file"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.gif,.webp"
                    >

                    <div class="form-text mt-2">
                        <i class="bi bi-image me-1"></i>
                        JPG, PNG, GIF, WEBP · Maks. 2 MB
                    </div>
                </div>
            </div>

            <!-- Upload Berkas -->
            <div class="col-md-6">
                <label class="form-label">
                    Upload berkas
                </label>

                <div class="upload-box">
                    <input
                        class="form-control"
                        type="file"
                        name="berkas"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip"
                    >

                    <div class="form-text mt-2">
                        <i class="bi bi-paperclip me-1"></i>
                        PDF, Office, TXT, CSV, ZIP · Maks. 10 MB
                    </div>
                </div>
            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3">

            <a href="index.php" class="btn btn-light">
                Batal
            </a>

            <button class="btn btn-primary" type="submit">
                <i class="bi bi-check2 me-2"></i>
                Simpan dokumen
            </button>

        </div>

    </form>
</div>

<?php pageFooter(); ?>
