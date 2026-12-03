<?php
function validasi_kategori($pdo, $nama, $id = 0)
{
    $errors = [];
    $nama = trim($nama);

    if ($nama === '') {
        $errors['nama_kategori'] = "Nama kategori wajib diisi.";
    }
    if (strlen($nama) > 100) {
        $errors['nama_kategori'] = "Nama kategori maksimal 100 karakter.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori WHERE nama_kategori = ? AND id <> ?");
        $stmt->execute([$nama, $id]);
        if ($stmt->fetchColumn() > 0) {
            $errors['nama_kategori'] = "Nama kategori sudah ada.";
        }
    }
    return $errors;
}
