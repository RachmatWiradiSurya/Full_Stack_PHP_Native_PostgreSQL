<?php

require 'includes/auth.php';
wajibLogin();

require 'config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$jenis = $_GET['jenis'] ?? '';

if (
    !$id || $id < 1 ||
    !in_array($jenis, ['gambar', 'berkas'], true)
) {
    http_response_code(400);
    exit("Permintaan tidak valid.");
}

$kolom = $jenis === 'gambar' ? 'gambar' : 'berkas';

$sql = $pdo->prepare(
    "SELECT $kolom AS nama
     FROM dokumen
     WHERE id = ? AND user_id = ?"
);

$sql->execute([
    $id,
    $_SESSION['user_id']
]);

$data = $sql->fetch();

if (!$data || !$data['nama']) {
    http_response_code(404);
    exit("File tidak ditemukan.");
}

$nama = basename($data['nama']);

$folder = $jenis === 'gambar' ? 'images' : 'files';

$path = __DIR__ . '/uploads/' . $folder . '/' . $nama;

if (!is_file($path)) {
    http_response_code(404);
    exit("File tidak tersedia.");
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($path);

$namaDownload = $nama;

header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header(
    'Content-Disposition: ' .
    ($jenis === 'gambar' ? 'inline' : 'attachment') .
    '; filename="' . $namaDownload . '"'
);

readfile($path);
exit;