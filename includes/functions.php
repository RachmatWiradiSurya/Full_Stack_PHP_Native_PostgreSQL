<?php

function uploadFile($file, $jenis)
{
    $aturan = [
        'gambar' => [
            'folder' => 'images',
            'max' => 2 * 1024 * 1024,
            'mime' => [
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png',
                'gif'  => 'image/gif',
                'webp' => 'image/webp'
            ]
        ],

        'berkas' => [
            'folder' => 'files',
            'max' => 10 * 1024 * 1024,
            'mime' => [
                'pdf'  => 'application/pdf',
                'doc'  => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xls'  => 'application/vnd.ms-excel',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'ppt'  => 'application/vnd.ms-powerpoint',
                'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'txt'  => 'text/plain',
                'csv'  => 'text/csv',
                'zip'  => 'application/zip'
            ]
        ]
    ];

    if (!isset($aturan[$jenis])) {
        throw new Exception("Jenis file tidak valid.");
    }

    if (
        !isset($file['error']) ||
        $file['error'] !== UPLOAD_ERR_OK
    ) {
        throw new Exception("Upload file gagal.");
    }

    if ($file['size'] > $aturan[$jenis]['max']) {
        throw new Exception("Ukuran file terlalu besar.");
    }

    $ext = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if (!isset($aturan[$jenis]['mime'][$ext])) {
        throw new Exception("Ekstensi file tidak diizinkan.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if ($mime !== $aturan[$jenis]['mime'][$ext]) {
        throw new Exception("Tipe file tidak sesuai.");
    }

    if ($jenis === 'gambar') {
        if (@getimagesize($file['tmp_name']) === false) {
            throw new Exception("File bukan gambar valid.");
        }
    }

    $folder = dirname(__DIR__) .
        '/uploads/' . $aturan[$jenis]['folder'];

    if (!is_dir($folder)) {
        mkdir($folder, 0750, true);
    }

    $namaFile = bin2hex(random_bytes(20)) . '.' . $ext;

    $tujuan = $folder . '/' . $namaFile;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        throw new Exception("Gagal menyimpan file.");
    }

    return $namaFile;
}

function hapusFile($nama, $jenis)
{
    $folder = [
        'gambar' => 'images',
        'berkas' => 'files'
    ];

    if (!isset($folder[$jenis]) || !$nama) {
        return;
    }

    $path = dirname(__DIR__) .
        '/uploads/' . $folder[$jenis] .
        '/' . basename($nama);

    if (is_file($path)) {
        unlink($path);
    }
}