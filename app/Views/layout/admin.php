<!DOCTYPE html>
<html lang="id">
    
<?= $this->include('layout/head') ?>

<body>
    <div class="pembagi">
        <nav class="bagnav">
            <?php
            $seg2 = service('request')->getUri()->getSegment(2) ?? '';
            $isHome = ($seg2 === '' || $seg2 === null);
            $isPosts = ($seg2 === 'posts');
            $isHomepage = ($seg2 === 'homepage');
            $isKategori = ($seg2 === 'categories');
            ?>

            <div class="sidemenu">
                <div class="menugrup">
                    <ul>
                        <li><a href="<?= base_url('admin') ?>"><i class="bi bi-layout-sidebar"></i></a></li>
                    </ul>
                </div>
                <div class="menugrup">
                    <ul>
                        <li class="mainbutton"><a href="<?= base_url('admin/posts/create') ?>"><i
                                    class="bi bi-plus-circle-fill"></i>Buat</a></li>
                    </ul>
                </div>
                <div class="menugrup">
                    <ul>
                        <li class="<?= $isHome ? 'active' : '' ?>">
                            <a href="<?= base_url('admin') ?>">
                                <i class="bi <?= $isHome ? 'bi-house-fill' : 'bi-house' ?>"></i>Home
                            </a>
                        </li>
                        <li class="<?= $isPosts ? 'active' : '' ?>">
                            <a href="<?= base_url('admin/posts') ?>">
                                <i class="bi <?= $isPosts ? 'bi-folder-fill' : 'bi-folder' ?>"></i>Posts
                            </a>
                        </li>
                        <li class="<?= $isHomepage ? 'active' : '' ?>">
                            <a href="<?= base_url('admin/homepage') ?>">
                                <i
                                    class="bi <?= $isHomepage ? 'bi-window-fullscreen' : 'bi-window-stack' ?>"></i>Homepage
                            </a>
                        </li>
                        <li class="<?= $isKategori ? 'active' : '' ?>">
                            <a href="<?= base_url('admin/categories') ?>">
                                <i class="bi <?= $isKategori ? 'bi-grid-1x2-fill' : 'bi-windows' ?>"></i>Kategori
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('/') ?>" target="_blank"><i class="bi bi-code-slash"></i>Lihat Web</a>
                        </li>
                        <li>
                            <a href="<?= base_url('logout') ?>"><i class="bi bi-three-dots"></i>Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="navuser">
                <div class="menugrup">
                    <ul>
                        <li><a href="#"><i class="bi bi-bell"></i></a></li>
                        <li><a href="<?= base_url('admin') ?>"><i class="bi bi-person-circle"></i></a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="bagscreen" id="bagscreen">
            <div class="screenarea">
                <div class="screencontent" id="screencontent">
                    <!-- ISI HALAMAN ADMIN - DI SINI -->
                    <?= $this->renderSection('content') ?>
                </div>
            </div>
            <div class="bagscreen-spacer"></div>
        </div>

        <script>
            const bagscreen = document.getElementById('bagscreen');
            const screencontent = document.getElementById('screencontent');
            bagscreen.addEventListener('scroll', () => {
                screencontent.scrollTop = bagscreen.scrollTop;
            });
            screencontent.addEventListener('wheel', (e) => {
                e.preventDefault();
                bagscreen.scrollTop += e.deltaY;
            }, { passive: false });
        </script>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('js') ?>
</body>

</html>