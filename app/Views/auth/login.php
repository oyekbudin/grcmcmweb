<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?>Login Admin - CV Mentari Cahaya Mandiri<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="container-fluid vh-100 position-relative d-flex align-items-center text-white overflow-hidden p-0"
    style="background: url('<?= esc($loginBg ?? 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1920&q=80') ?>') center/cover no-repeat fixed;">

    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div>

    <div class="container position-relative d-flex justify-content-center" style="z-index: 2;">
        <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 420px;">
            <div class="card-body p-4 text-dark">
                <h4 class="fw-bold text-uppercase">Selamat Datang!</h4>
                <p class="text-muted small">Silakan login untuk ke Admin Panel</p>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" name="email" id="email" class="form-control" required autofocus>
                    </div>
                    <div class="mb-2">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>