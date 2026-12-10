<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?><?= isset($post) ? 'Edit Post' : 'Buat Post' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <h1>Tambah Kategori</h1>
    <form action="<?= base_url('admin/categories/store') ?>" method="post">
        <?= csrf_field() ?>
        <p><label>Nama Kategori</label><br><input type="text" name="name" required></p>
        <button type="submit">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>