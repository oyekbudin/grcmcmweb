<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>
<?= $this->section('meta_description') ?><?= esc($meta_description) ?><?= $this->endSection() ?>

<?= $this->section('head_extra') ?>
    <meta property="og:type" content="article">
    <meta property="og:title" content="<?= esc($title) ?>">
    <meta property="og:description" content="<?= esc($meta_description) ?>">
    <script type="application/ld+json">
    {"@context":"https://schema.org","@type":"BlogPosting","headline":"<?= esc($post['title'],'js') ?>"}
    </script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container" style="padding:40px 20px">
    <a href="<?= base_url('/') ?>">← Kembali</a>
    <h1 style="margin:16px 0"><?= esc($post['title']) ?></h1>
    <p style="color:#64748b"><?= $post['published_at'] ?> • <?= $post['views'] ?>x dibaca</p>
    <?php if($post['cover']): ?>
        <img src="<?= base_url('uploads/'.$post['cover']) ?>" style="width:100%;border-radius:12px;margin:20px 0">
    <?php endif; ?>
    <article style="line-height:1.8"><?= $post['content'] ?></article>
</div>
<?= $this->endSection() ?>