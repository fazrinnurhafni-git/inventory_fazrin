<?php
// kategori/edit.php — form ubah kategori
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/_fungsi.php';

$pageTitle  = 'Ubah Kategori';
$activeMenu = 'kategori';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, nama_kategori FROM kategori WHERE id = ?');
$stmt->execute([$id]);
$kategori = $stmt->fetch();

if (!$kategori) {
    flash('danger', 'Data kategori tidak ditemukan.');
    redirect('/kategori/index.php');
}

$data = $kategori;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $data = ['nama_kategori' => $_POST['nama_kategori'] ?? ''];
    $errors = validasi_kategori($pdo, $data['nama_kategori'], $id);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('UPDATE kategori SET nama_kategori = :nama WHERE id = :id');
            $stmt->execute(['nama' => trim($data['nama_kategori']), 'id' => $id]);

            if ($stmt->rowCount() === 0) {
                flash('info', 'Tidak ada data yang diubah pada kategori ' . $data['nama_kategori'] . '.');
            } else {
                flash('success', 'Kategori ' . $data['nama_kategori'] . ' berhasil diperbarui.');
            }
            redirect('/kategori/index.php');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            $errors['nama_kategori'] = 'Nama kategori sudah ada.';
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <div class="card-header">
        <h2>Form Ubah Kategori — <?= e($kategori['nama_kategori']) ?></h2>
        <a href="<?= BASE_URL ?>/kategori/index.php" class="btn btn-light btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <?php if ($errors): ?>
            <div class="alert alert-danger">Perubahan belum tersimpan. Perbaiki isian yang bertanda merah.</div>
        <?php endif; ?>
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>