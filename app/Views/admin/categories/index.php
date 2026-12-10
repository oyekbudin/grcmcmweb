<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?><?= isset($post) ? 'Edit Post' : 'Buat Post' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <h1>Kategori</h1>
    <a href="<?= base_url('admin/categories/create') ?>">+ Tambah Kategori</a> | <a
        href="<?= base_url('admin/posts') ?>">Kembali ke Post</a>
    <?php if (session('success')): ?>
        <p style="color:green"><?= session('success') ?></p><?php endif; ?>
    <ul>
        <?php foreach ($categories as $c): ?>
            <li><?= esc($c['name']) ?> (<?= $c['slug'] ?>) - <a
                    href="<?= base_url('admin/categories/delete/' . $c['id']) ?>"
                    onclick="return confirm('Yakin? Post di kategori ini akan jadi tanpa kategori.')">Hapus</a></li>
        <?php endforeach; ?>
    </ul>
</div>
<?= $this->endSection() ?>