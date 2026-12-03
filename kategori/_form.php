<form method="post">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <div class="form-group">
        <label for="nama_kategori">Nama Kategori</label>
        <input type="text"
            id="nama_kategori"
            name="nama_kategori"
            value="<?= e($data['nama_kategori'] ?? '') ?>"
            maxlength="100"
            required
            placeholder="Contoh: Minuman, Makanan, ATK">
        <?php if (!empty($errors['nama_kategori'])): ?>
            <small style="color:red; display:block; margin-top:4px;"><?= e($errors['nama_kategori']) ?></small>
        <?php endif; ?>
    </div>

    <br>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= BASE_URL ?>/kategori/index.php" class="btn btn-light">Batal</a>
</form>