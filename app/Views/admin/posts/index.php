<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Daftar Post<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!--div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
        <h2>Daftar Post</h2>
        <a href="<?= base_url('admin/posts/create') ?>"><button>+ Buat Post Baru</button></a>
    </div>

    <?php if (session('success')): ?>
        <p style="color:green;margin-bottom:12px"><?= session('success') ?></p><?php endif; ?>



</div-->
<section class="container-fluid py-3 wrapplace">
    <div class="menuplace">
        <div class="row g-1 dataservice menuflex">
             <a href="<?= base_url('admin/posts/create?type=article') ?>" class="col-lg-1 col-4 mfitem">
                <div class="rounded-4 overflow-hidden">
                    <div class="w-100 h-100 d-flex flex-column justify-content-between align-items-center text-center">
                        <div class="mfiimage icon-container d-flex align-items-center">
                            <img src="<?= base_url('assets/icon/article.webp'); ?>" alt="landing page"
                                class="icon-service">
                        </div>
                        <div class="spacer"></div>
                        <span class="mfiname text-uppercase small">
                            Article
                        </span>
                    </div>
                </div>
            </a>
            <a href="<?= base_url('admin/posts/create?type=portfolio') ?>" class="col-lg-1 col-4 mfitem">
                <div class="rounded-4 overflow-hidden">
                    <div class="w-100 h-100 d-flex flex-column justify-content-between align-items-center text-center">
                        <div class="mfiimage icon-container d-flex align-items-center">
                            <img src="<?= base_url('assets/icon/portfolio.webp'); ?>" alt="landing page"
                                class="icon-service">
                        </div>
                        <div class="spacer"></div>
                        <span class="mfiname text-uppercase small">
                            Portofolio
                        </span>
                    </div>
                </div>
            </a>
            <a href="<?= base_url('admin/posts/create?type=landing') ?>" class="col-lg-1 col-4 mfitem">
                <div class="rounded-4 overflow-hidden">
                    <div class="w-100 h-100 d-flex flex-column justify-content-between align-items-center text-center">
                        <div class="mfiimage icon-container d-flex align-items-center">
                            <img src="<?= base_url('assets/icon/landing-page.webp'); ?>" alt="landing page"
                                class="icon-service">
                        </div>
                        <div class="spacer"></div>
                        <span class="mfiname text-uppercase small">
                            Landing Page
                        </span>
                    </div>
                </div>
            </a>
           

        </div>
    </div>

    <div class="postplace">
        <h4 class="text-dark mb-3">Postingan</h4>

        <?php if (empty($posts)): ?>
            <p class="text-muted">Belum ada post. <a href="<?= base_url('admin/posts/create') ?>">Buat post baru</a></p>
        <?php endif; ?>

        <!-- GRID 6, GAP 24px -->
        <div style="" class="postgrid">



            <?php foreach ($posts as $p): ?>
                <div class="card text-dark position-relative" style="overflow: visible;">
                    <div class="card-body p-2 position-relative">

                        <!-- GAMBAR - overflow hidden tetap di sini, biar gambar tidak keluar rounded -->
                        <div class="postimage bg-dark rounded-2 overflow-hidden position-relative" style="height:120px;">
                            <?php
                            $img = $p['cover'] ?? '';
                            if (!empty($img) && !str_starts_with($img, 'http')) {
                                $img = base_url('uploads/' . $img);
                            }
                            if (empty($img)) {
                                $img = 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=800&q=80';
                            }
                            $publicUrl = base_url('blog/' . $p['slug']);
                            ?>
                            <a href="<?= base_url('admin/posts/edit/' . $p['id']) ?>">
                                <img src="<?= esc($img) ?>" alt="<?= esc($p['title']) ?>" class="w-100 h-100"
                                    style="object-fit: cover;">
                            </a>
                        </div>

                        <!-- TOMBOL TITIK TIGA - PINDAH KE SINI, DI LUAR .postimage, TAPI MASIH DI ATAS GAMBAR -->
                        <div class="dropdown position-absolute" style="top: 16px; right: 16px; z-index: 20;">
                            <button class="btn btn-light btn-sm rounded-circle shadow p-0" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false"
                                style="width:32px; height:32px; line-height:1;">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow" style="z-index: 999;">
                                <li>
                                    <form action="<?= base_url('admin/posts/duplicate/' . $p['id']) ?>" method="post"
                                        class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-copy me-2"></i> Duplicate
                                        </button>
                                    </form>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item"
                                        onclick="copyLink('<?= $publicUrl ?>', this)">
                                        <i class="bi bi-link-45deg me-2"></i> Copy Link
                                    </button>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="<?= base_url('admin/posts/delete/' . $p['id']) ?>" method="post"
                                        class="m-0"
                                        onsubmit="return confirm('Hapus post &quot;<?= esc($p['title'], 'js') ?>&quot;?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash me-2"></i> Delete Post
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>

                        <div style="height:8px;"></div>

                        <div class="postinfo">
                            <a href="<?= base_url('admin/posts/edit/' . $p['id']) ?>" class="text-decoration-none">
                                <div class="posttitle fw-bold small"
                                    style="color:#1e293b; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                    <?= esc($p['title']) ?>
                                </div>
                            </a>
                            <div class="postDetail text-muted" style="font-size: 12px;">
                                <i class="bi bi-eye"></i> <?= esc($p['views'] ?? 0) ?> •
                                <?= date('d-m-Y', strtotime($p['created_at'] ?? 'now')) ?>
                            </div>
                            <span
                                class="badge <?= ($p['post_type'] ?? 'article') == 'landing' ? 'bg-primary' : 'bg-secondary' ?>"
                                style="font-size: 10px;">
                                <?= esc($p['post_type'] ?? 'article') ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>


        </div>
    </div>
</section>
<script>
    function copyLink(url, btn) {
        navigator.clipboard.writeText(url).then(function () {
            const old = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-lg me-2"></i> Tersalin!';
            setTimeout(() => { btn.innerHTML = old; }, 1500);
        }).catch(function () {
            // Fallback kalau clipboard diblokir browser
            prompt('Copy link ini:', url);
        });
    }
</script>
<?= $this->endSection() ?>