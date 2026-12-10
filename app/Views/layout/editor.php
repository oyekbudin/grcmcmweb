<!DOCTYPE html>
<html lang="id">

<?= $this->include('layout/head') ?>

<body>
    <!-- navbar -->
    <header class="sticky-top bg-grad-blue">
        <div class="container d-flex justify-content-between align-items-center py-2">
            <nav class="navmenu naveditor d-none d-md-flex gap-1">
                <a href="<?= base_url('admin/posts') ?>" class="text-light text-decoration-none btn">
                    <i class="bi bi-house"></i>
                </a>
                <a href="#" class="text-light text-decoration-none btn">
                    <?= $pagetitle; ?>
                </a>
            </nav>
            <nav class="navmenu naveditor d-none d-md-flex gap-1">
                <a href="#" class="text-light text-decoration-none btn">
                    <?= esc($post['title'] ?? '') ?>
                </a>
            </nav>
        </div>
    </header>
    <div class="pembagi">
        <!-- menu -->
        <nav class="bagnav editor">
            <div class="sidemenu">
                <div class="menugrup">
                    <ul>
                        <li><a href="#"><i class="bi bi-layout-sidebar"></i></a></li>
                    </ul>
                </div>
                <div class="menugrup">
                    <ul>
                        <li class="mainbutton"><a href="#"><i class="bi bi-plus-circle-fill"></i>Buat</a></li>
                    </ul>
                </div>
                <div class="menugrup">
                    <ul>
                        <li><a href="#"><i class="bi bi-house"></i>Home</a></li>
                        <li><a href="#"><i class="bi bi-folder"></i>Projects</a></li>
                        <li><a href="#"><i class="bi bi-window-stack"></i>Templates</a></li>
                        <li><a href="#"><i class="bi bi-windows"></i>Brand</a></li>
                        <li><a href="#"><i class="bi bi-code-slash"></i>Canva AI</a></li>
                        <li><a href="#"><i class="bi bi-three-dots"></i>More</a></li>
                    </ul>
                </div>
            </div>
            <div class="navuser">
                <div class="menugrup">
                    <ul>
                        <li><a href="#"><i class="bi bi-bell"></i></a></li>
                        <li><a href="#"><i class="bi bi-person-circle"></i></a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- editor -->
        <div class="editorscreen">
            <div class="editorarea">
                <div class="editorcontent">
                    <!-- ISI HALAMAN ADMIN - DI SINI -->
                    <?= $this->renderSection('content') ?>
                </div>
            </div>

        </div>


    </div>





    <!-- script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="[STRIPPED 71 bytes]" crossorigin="anonymous"></script>
    <?= $this->renderSection('js') ?>

</body>



</html>