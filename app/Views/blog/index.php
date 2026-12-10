<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>
<?= $this->section('meta_description') ?><?= esc($meta_description) ?><?= $this->endSection() ?>

<?= $this->section('css') ?>
    .hero{background:#0f172a;color:#fff;padding:60px 0;text-align:center}
    .hero h1{font-size:42px;line-height:1.2}
    .hero h1 span{color:#60a5fa}
    .featured{margin:40px 0;background:#fff;border-radius:16px;overflow:hidden;display:flex}
    .featured img{width:50%;object-fit:cover;min-height:280px}
    .featured-content{padding:32px;flex:1}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
    .card{background:#fff;border-radius:12px;overflow:hidden}
    .card img{width:100%;height:180px;object-fit:cover}
    .card-body{padding:18px}
    .main{display:flex;gap:30px;margin-bottom:40px}
    .content{flex:1}
    .sidebar{width:280px}
    .widget{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
    @media(max-width:768px){.featured{flex-direction:column}.featured img{width:100%}.main{flex-direction:column}.sidebar{width:100%}.grid{grid-template-columns:1fr}}
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="hero">
    <div class="container">
        <h1>Belajar Bikin Web<br><span>Dari Nol Sampai Online.</span></h1>
        <p style="color:#cbd5e1;margin:12px auto 24px;max-width:600px">Tutorial CodeIgniter 4, SEO, dan Web Development.</p>
        <a href="#artikel" style="background:#2563eb;color:#fff;padding:12px 24px;border-radius:999px;font-weight:600">Baca Artikel Terbaru ↓</a>
    </div>
</header>

<div class="container">
    <?php if(isset($featured) && $featured): ?>
    <a href="<?= base_url('blog/'.$featured['slug']) ?>" class="featured">
        <img src="<?= $featured['cover'] ? base_url('uploads/'.$featured['cover']) : 'https://picsum.photos/600/400?random=1' ?>" alt="">
        <div class="featured-content">
            <h2><?= esc($featured['title']) ?></h2>
            <p><?= esc($featured['excerpt']) ?></p>
        </div>
    </a>
    <?php endif; ?>

    <div class="main" id="artikel">
        <div class="content">
            <h2>Artikel Terbaru</h2><br>
            <div class="grid">
                <?php foreach($posts as $p): ?>
                <a href="<?= base_url('blog/'.$p['slug']) ?>" class="card">
                    <img src="<?= $p['cover'] ? base_url('uploads/'.$p['cover']) : 'https://picsum.photos/600/400?random='.$p['id'] ?>" alt="">
                    <div class="card-body">
                        <h3><?= esc($p['title']) ?></h3>
                        <p><?= esc($p['excerpt']) ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php if(isset($pager)): ?><div style="margin-top:20px"><?= $pager->links() ?></div><?php endif; ?>
        </div>
        <aside class="sidebar">
            <div class="widget">
                <h3>Kategori</h3>
                <ul style="list-style:none">
                    <?php foreach($categories as $c): ?>
                    <li style="padding:8px 0"><a href="<?= base_url('kategori/'.$c['slug']) ?>"><?= esc($c['name']) ?> →</a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>