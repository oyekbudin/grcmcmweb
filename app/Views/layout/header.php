<header class="sticky-top bg-dark shadow-sm">
    <div class="container d-flex justify-content-between align-items-center py-2">
        <a href="<?= base_url('/') ?>" class="fs-4 fw-bold text-light text-decoration-none">
            <img src="<?= base_url('assets/logo/grcmcm.webp'); ?>" alt="GRC MCM" style="height:41.6px; width: auto;">
        </a>

        <!-- NAV DESKTOP -->
        <nav class="navmenu d-none d-md-flex gap-1">
            <?php foreach ($navitems as $item): ?>
                <a href="<?= esc($item['key2']) ?>" class="text-light text-decoration-none btn"><?= $item['key1'] ?></a>
            <?php endforeach; ?>
        </nav>

        <!-- TOMBOL TITIK TIGA - HP -->
        <div class="dropdown d-md-none">
            <button class="btn btn-dark" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-three-dots-vertical fs-4"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <?php foreach ($navitems as $item): ?>
                    <li><a class="dropdown-item" href="<?= esc($item['key2']) ?>"><?= $item['key1'] ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</header>