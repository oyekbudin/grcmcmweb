<?= $this->extend('layout/editor') ?>
<?= $this->section('content') ?>

<h2>Edit Konten Homepage</h2>

<?php if (session()->getFlashdata('success')): ?>
<p><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>

<form action="<?= base_url('admin/settings/update') ?>" method="post">
<?= csrf_field() ?>

<h3>Hero</h3>
<p>Isi JSON, 1 baris 1 field.</p>
<textarea name="hero" rows="8" cols="80"><?= esc($data['hero'] ?? '') ?></textarea>
<br><br>

<h3>Jumlah Proyek</h3>
<input type="number" name="projectCount" value="<?= esc($data['projectCount'] ?? '') ?>">
<br><br>

<h3>Nav</h3>
<textarea name="nav" rows="12" cols="80"><?= esc($data['nav'] ?? '') ?></textarea>
<br><br>

<h3>Kantor</h3>
<textarea name="kantor" rows="6" cols="80"><?= esc($data['kantor'] ?? '') ?></textarea>
<br><br>

<button type="submit">Simpan</button>
<a href="<?= base_url('admin/homepage') ?>">Batal</a>

</form>

<?= $this->endSection() ?>