
<?php

require 'includes/auth.php';
require 'includes/csrf.php';
require 'includes/functions.php';
require 'config/database.php';
require 'includes/layout.php';

wajibLogin();

// Ambil dan validasi ID dokumen
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID tidak valid.');
}

// Ambil data dokumen berdasarkan ID dan pemilik akun
$sql = $pdo->prepare(
    'SELECT * FROM dokumen WHERE id = ? AND user_id = ?'
);

$sql->execute([
    $id,
    $_SESSION['user_id']
]);

$data = $sql->fetch();

if (!$data) {
    http_response_code(404);
    exit('Data tidak ditemukan.');
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    cekCSRF();

    $gambarBaru = null;
    $berkasBaru = null;

    try {

        // Ambil dan bersihkan input
        $judul = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        // Validasi input
        if ($judul === '' || strlen($judul) > 200) {
            throw new Exception('Judul tidak valid.');
        }

        if (strlen($deskripsi) > 10000) {
            throw new Exception('Deskripsi terlalu panjang.');
        }

        // Upload gambar baru jika tersedia
        if (!empty($_FILES['gambar']['name'])) {
            $gambarBaru = uploadFile($_FILES['gambar'], 'gambar');
        }

        // Upload berkas baru jika tersedia
        if (!empty($_FILES['berkas']['name'])) {
            $berkasBaru = uploadFile($_FILES['berkas'], 'berkas');
        }

        // Gunakan file lama jika tidak ada file baru
        $gambar = $gambarBaru ?? $data['gambar'];
        $berkas = $berkasBaru ?? $data['berkas'];

        // Update data dokumen
        $update = $pdo->prepare(
            'UPDATE dokumen
            SET
                judul = ?,
                deskripsi = ?,
                gambar = ?,
                berkas = ?,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = ? AND user_id = ?'
        );

        $update->execute([
            $judul,
            $deskripsi,
            $gambar,
            $berkas,
            $id,
            $_SESSION['user_id']
        ]);

        // Hapus file lama setelah update berhasil
        if ($gambarBaru) {
            hapusFile($data['gambar'], 'gambar');
        }

        if ($berkasBaru) {
            hapusFile($data['berkas'], 'berkas');
        }

        // Redirect setelah berhasil
        header('Location: index.php');
        exit;

    } catch (Throwable $e) {

        // Hapus file baru jika proses gagal
        hapusFile($gambarBaru, 'gambar');
        hapusFile($berkasBaru, 'berkas');

        $pesan = $e instanceof PDOException
            ? 'Gagal memperbarui data.'
            : $e->getMessage();
    }
}

pageHeader('Edit dokumen', '');

?>

<div class="page-heading">

    <div>
        <h1>Edit dokumen</h1>
        <p>Perbarui informasi atau ganti lampiran dokumen.</p>
    </div>

    <a href="index.php" class="btn btn-light">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali
    </a>

</div>

<div class="panel-card form-card">

    <!-- Header Form -->
    <div class="mb-4">
        <h3 class="h6 fw-bold mb-1">
            Informasi dokumen
        </h3>

        <p class="text-secondary small mb-0">
            Perubahan hanya berlaku untuk dokumen milik akunmu.
        </p>
    </div>

    <!-- Pesan Error -->
    <?php if ($pesan): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- Form Edit Dokumen -->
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
                value="<?= e($_POST['judul'] ?? $data['judul']) ?>"
            >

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
            ><?= e($_POST['deskripsi'] ?? $data['deskripsi']) ?></textarea>

        </div>

        <!-- Upload Lampiran -->
        <div class="row g-3 mb-4">

            <!-- Ganti Gambar -->
            <div class="col-md-6">

                <label class="form-label">
                    Ganti gambar
                </label>

                <div class="upload-box">

                    <input
                        class="form-control"
                        type="file"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.gif,.webp"
                    >

                    <div class="form-text mt-2">
                        File saat ini:
                        <?= $data['gambar']
                            ? e($data['gambar'])
                            : 'Belum ada gambar'
                        ?>
                    </div>

                </div>

            </div>

            <!-- Ganti Berkas -->
            <div class="col-md-6">

                <label class="form-label">
                    Ganti berkas
                </label>

                <div class="upload-box">

                    <input
                        class="form-control"
                        type="file"
                        name="berkas"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip"
                    >

                    <div class="form-text mt-2">
                        File saat ini:
                        <?= $data['berkas']
                            ? e($data['berkas'])
                            : 'Belum ada berkas'
                        ?>
                    </div>

                </div>

            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex flex-wrap gap-2 justify-content-end border-top pt-3">

            <a href="index.php" class="btn btn-light">
                Batal
            </a>

            <button
                class="btn btn-primary"
                type="submit"
            >
                <i class="bi bi-check2 me-2"></i>
                Simpan perubahan
            </button>

        </div>

    </form>

</div>

<?php pageFooter(); ?>
