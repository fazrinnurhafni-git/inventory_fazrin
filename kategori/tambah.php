<?php
// =====================================================
// kategori/tambah.php — form tambah kategori + proses simpan (INSERT)
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/_fungsi.php';

$pageTitle  = 'Tambah Kategori';
$activeMenu = 'kategori';

// Nilai awal form saat halaman pertama kali dibuka (GET)
$data = [
    'nama_kategori' => '',
];
$errors = [];

// Bagian ini HANYA berjalan ketika tombol Simpan ditekan (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();                               // 1. tolak request palsu

    $data   = ['nama_kategori' => $_POST['nama_kategori'] ?? '']; // 2. ambil input
    $errors = validasi_kategori($pdo, $data['nama_kategori']); // 3. validasi format + cek database

    if (!$errors) {                              // 4. simpan jika tidak ada error
        try {
            $sql = 'INSERT INTO kategori (nama_kategori) VALUES (:nama)';

            $stmt = $pdo->prepare($sql);         // template dikirim ke MySQL
            $stmt->execute([                     // nilai dikirim terpisah
                'nama' => trim($data['nama_kategori']),
            ]);

            // 5. pesan sukses + redirect (pola Post/Redirect/Get)
            flash('success', 'Kategori ' . $data['nama_kategori'] . ' berhasil ditambahkan.');
            redirect('/kategori/index.php');
        } catch (PDOException $e) {
            // 23000 = data bentrok dengan aturan tabel (UNIQUE / FOREIGN KEY)
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['nama_kategori'] = 'Nama kategori sudah ada.';
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div class="card-header">
        <h2>Form Tambah Kategori</h2>
        <a href="<?= BASE_URL ?>/kategori/index.php" class="btn btn-light btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                Data belum tersimpan. Perbaiki isian yang bertanda merah, lalu klik Simpan lagi.
            </div>
        <?php endif; ?>

        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>