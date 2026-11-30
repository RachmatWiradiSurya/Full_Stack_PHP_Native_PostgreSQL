
<?php

require 'includes/csrf.php';
require 'includes/auth.php';

wajibLogin();

require 'config/database.php';
require 'includes/layout.php';

// Ambil seluruh dokumen milik pengguna yang sedang login
$sql = $pdo->prepare(
    'SELECT *
     FROM dokumen
     WHERE user_id = ?
     ORDER BY id DESC'
);

$sql->execute([$_SESSION['user_id']]);

$data = $sql->fetchAll();

// Hitung total gambar dan berkas
$totalGambar = count(
    array_filter(
        $data,
        fn($row) => !empty($row['gambar'])
    )
);

$totalBerkas = count(
    array_filter(
        $data,
        fn($row) => !empty($row['berkas'])
    )
);

// Tampilkan header halaman
pageHeader('Dashboard', 'dashboard');

?>

<!-- Page Heading -->
<div class="page-heading">
    <div>
        <div
            class="eyebrow text-uppercase mb-2"
            style="color: #9a91e8"
        >
            OVERVIEW
        </div>

        <h1>
            Selamat datang, <?= e($_SESSION['nama']) ?>
            <span aria-hidden="true">✦</span>
        </h1>

        <p>
            Berikut ringkasan workspace dan dokumen yang kamu kelola.
        </p>
    </div>

    <a href="tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>
        Tambah dokumen
    </a>
</div>

<!-- Statistik Dashboard -->
<div class="row g-3 mb-4">

    <!-- Total Dokumen -->
    <div class="col-12 col-sm-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">
                    Total dokumen
                </div>

                <div class="stat-value">
                    <?= count($data) ?>
                </div>

                <div class="stat-note">
                    Dokumen tersimpan
                </div>
            </div>

            <div class="stat-icon icon-purple">
                <i class="bi bi-folder2-open"></i>
            </div>
        </div>
    </div>

    <!-- Total Gambar -->
    <div class="col-12 col-sm-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">
                    Gambar
                </div>

                <div class="stat-value">
                    <?= $totalGambar ?>
                </div>

                <div class="stat-note">
                    File gambar terlampir
                </div>
            </div>

            <div class="stat-icon icon-green">
                <i class="bi bi-images"></i>
            </div>
        </div>
    </div>

    <!-- Total Berkas -->
    <div class="col-12 col-sm-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">
                    Berkas
                </div>

                <div class="stat-value">
                    <?= $totalBerkas ?>
                </div>

                <div class="stat-note">
                    File dokumen terlampir
                </div>
            </div>

            <div class="stat-icon icon-orange">
                <i class="bi bi-file-earmark-text"></i>
            </div>
        </div>
    </div>

</div>

<!-- Panel Dokumen -->
<div class="panel-card">

    <!-- Panel Header -->
    <div class="panel-head">
        <div>
            <h3>Dokumen terbaru</h3>

            <p>
                Semua data yang tersimpan di akunmu
            </p>
        </div>

        <span class="badge rounded-pill text-bg-light px-3 py-2">
            <?= count($data) ?> item
        </span>
    </div>

    <?php if ($data): ?>

        <!-- Tabel Dokumen -->
        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th style="width: 55px">#</th>
                        <th>Nama dokumen</th>
                        <th>Gambar</th>
                        <th>Berkas</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($data as $i => $row): ?>

                        <tr>

                            <!-- Nomor -->
                            <td class="text-muted">
                                <?= $i + 1 ?>
                            </td>

                            <!-- Informasi Dokumen -->
                            <td>
                                <div class="doc-title">
                                    <?= e($row['judul']) ?>
                                </div>

                                <div class="doc-desc">
                                    <?= e(
                                        $row['deskripsi']
                                        ?: 'Tidak ada deskripsi'
                                    ) ?>
                                </div>
                            </td>

                            <!-- Gambar -->
                            <td>
                                <?php if ($row['gambar']): ?>

                                    <a
                                        class="file-link"
                                        href="download.php?id=<?= (int) $row['id'] ?>&jenis=gambar"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <i class="bi bi-image me-1"></i>
                                        Lihat gambar
                                    </a>

                                <?php else: ?>

                                    <span class="text-muted">
                                        —
                                    </span>

                                <?php endif; ?>
                            </td>

                            <!-- Berkas -->
                            <td>
                                <?php if ($row['berkas']): ?>

                                    <a
                                        class="file-link"
                                        href="download.php?id=<?= (int) $row['id'] ?>&jenis=berkas"
                                    >
                                        <i class="bi bi-download me-1"></i>
                                        Download
                                    </a>

                                <?php else: ?>

                                    <span class="text-muted">
                                        —
                                    </span>

                                <?php endif; ?>
                            </td>

                            <!-- Aksi Dokumen -->
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">

                                    <!-- Tombol Edit -->
                                    <a
                                        class="action-btn"
                                        href="edit.php?id=<?= (int) $row['id'] ?>"
                                        title="Edit"
                                    >
                                        <i class="bi bi-pencil"></i> Ubah Data
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form
                                        action="hapus.php"
                                        method="POST"
                                        class="m-0"
                                    >
                                        <?= csrfField() ?>

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $row['id'] ?>"
                                        >

                                        <button
                                            class="action-btn danger"
                                            type="submit"
                                            data-confirm="Hapus dokumen ini?"
                                            title="Hapus"
                                        >
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php else: ?>

        <!-- Tampilan Jika Belum Ada Dokumen -->
        <div class="empty-state">

            <div class="empty-icon">
                <i class="bi bi-folder-plus"></i>
            </div>

            <h4>Workspace masih kosong</h4>

            <p>
                Mulai dengan menambahkan dokumen pertamamu.
            </p>

            <a href="tambah.php" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Tambah dokumen
            </a>

        </div>

    <?php endif; ?>

</div>

<?php

// Tampilkan footer halaman
pageFooter();

?>