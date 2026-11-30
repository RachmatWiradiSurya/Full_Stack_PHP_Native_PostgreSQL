<?php

require 'includes/auth.php';
wajibLogin();

require 'includes/csrf.php';
require 'includes/functions.php';
require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method tidak diizinkan.");
}

cekCSRF();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("ID tidak valid.");
}

$sql = $pdo->prepare(
    "SELECT gambar, berkas FROM dokumen
     WHERE id = ? AND user_id = ?"
);

$sql->execute([$id, $_SESSION['user_id']]);

$data = $sql->fetch();

if (!$data) {
    http_response_code(404);
    exit("Data tidak ditemukan.");
}

try {
    $pdo->beginTransaction();

    $hapus = $pdo->prepare(
        "DELETE FROM dokumen
         WHERE id = ? AND user_id = ?"
    );

    $hapus->execute([
        $id,
        $_SESSION['user_id']
    ]);

    $pdo->commit();

    hapusFile($data['gambar'], 'gambar');
    hapusFile($data['berkas'], 'berkas');

    header("Location: index.php");
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    exit("Gagal menghapus data.");
}