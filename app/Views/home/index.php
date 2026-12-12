<?= $this->extend('layout/main') ?>
<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>
<?= $this->section('meta_description') ?><?= esc($meta_description) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- HERO - PAKAI $datablogpost, SAMA DENGAN POST BAWAH -->
<?php
$heroPost = $datablogpost ?? [];
$rawImage = $heroPost['featured_image'] ?? $heroPost['cover'] ?? $heroPost['image'] ?? '';

// Kalau kosong -> pakai dummy
// Kalau sudah URL lengkap (http...) -> pakai apa adanya
// Kalau cuma nama file -> tambah base_url('uploads/...')
if (empty($rawImage)) {
    $heroImage = 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1920&q=80';
} elseif (str_starts_with($rawImage, 'http')) {
    $heroImage = $rawImage;
} elseif (str_starts_with($rawImage, 'uploads/') || str_starts_with($rawImage, 'assets/')) {
    $heroImage = base_url($rawImage);
} else {
    $heroImage = base_url('uploads/' . $rawImage);
}

$heroTitle = $heroPost['title'] ?? 'Membangun Impian, Dengan Presisi & Hati';
$heroSubtitle = $heroPost['excerpt'] ?? $heroPost['meta_description'] ?? 'CV Mentari Cahaya Mandiri';
$heroAlt = $heroPost['featured_image_alt'] ?? $heroPost['cover_alt'] ?? $heroTitle;
?>
<section class="container-fluid vh-100 position-relative d-flex align-items-center text-white overflow-hidden p-0">
    <img src="<?= esc($heroImage) ?>" alt="<?= esc($heroAlt) ?>"
        class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" fetchpriority="high">
    <!--div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div-->
    <div class="container position-relative" style="z-index: 2;">
        <h1 class="banner-judul text-center" id="typingText"><?= esc($heroTitle) ?></h1>
        <p class="banner-anak text-center"><?= esc($heroSubtitle) ?></p>

    </div>
</section>


<!-- COUNTER -->
<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3 bg-dark">
    <div class="counter card shadow-lg position-relative">
        <div class="card-body">

            <?/*php if ($counter): */?>
                <!--h5 class="fw-bold counter-num card-title text-uppercase text-center display-4">
                    <?/*= $counter['value']; */?>
                </h5>
                <p class="card-text text-center counter-sub"><?/*= esc($counter['key1']); */?> <span class="tanggal"></span></p-->
            <?/*php endif; */?>

            <div class="cta d-flex flex-column gap-3">
                <a href="#" class="btn tbl-secondary text-light btn-lg fs-5"><i class="bi bi-house"></i> DESAIN
                    TERBAIK</a>
                <a href="https://wa.me/6281214442692" class="wa-hero-btn btn tbl-primary text-light btn-lg fs-5" onclick="gtag('event', 'wa_hero_click')"><i class="bi bi-whatsapp"></i> KONTAK
                    KAMI</a>
            </div>
        </div>
    </div>
</section>


<!-- SERVICE CATEGORY -->
<section class="container-fluid bg-grad-dark">
    <div class="service-cat row g-3 py-4">
        <?php foreach ($categories as $cat): ?>
            <div class="col-md-4 d-flex justify-content-center">
                <a href="<?= esc($cat['key2'] ?? '#') ?>" class="btn tbl-secondary text-light btn-lg fs-5 w-100">
                    <i class="<?= esc($cat['key3'] ?? '') ?>"></i>
                    <?= esc($cat['key1'] ?? '') ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- AREA 1: FEATURED -->
<?php foreach ($featured as $sec): ?>
    <?= view('home/_section_loop', ['sec' => $sec]) ?>
<?php endforeach; ?>

<!-- APA YANG ANDA DAPATKAN - ANTARA SECTION 1 DAN 2 -->
<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3">
    <div class="card shadow-lg w-100">
        <div class="card-body">
            <h4 class="text-center">APA YANG ANDA DAPATKAN?</h4>
            <div class="row g-1 dataservice">
                <?php foreach ($services as $item): ?>
                    <div class="col-lg-2 col-4">
                        <div class="rounded-4 overflow-hidden">
                            <div
                                class="w-100 h-100 d-flex flex-column justify-content-between align-items-center text-center">
                                <div class="icon-container d-flex align-items-center">
                                    <img src="<?= base_url('assets/icon/' . $item['key2']) ?>"
                                        alt="<?= esc($item['key1']) ?>" class="icon-service" loading="lazy" decoding="async">
                                </div>
                                <span class="text-uppercase small">
                                    <?= esc($item['key1']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<!-- END APA YANG ANDA DAPATKAN -->

<!-- AREA 2: CONTENT -->
<?php foreach ($content as $sec): ?>
    <?= view('home/_section_loop', ['sec' => $sec]) ?>
<?php endforeach; ?>

<!-- KERUGIAN TANPA KONTRAKTOR - ANTARA SECTION 2 DAN 3 -->
<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3 bg-dark">
    <div class="card shadow-lg bg-grad-dark">
        <div class="card-body">
            <h4 class="text-center text-light">APA KERUGIAN TANPA JASA KONTRAKTOR?</h4>
            <div class="row g-1 my-4">
                <?php foreach ($kerugian as $item): ?>
                    <div class="col-lg-6 col-12">
                        <div class="rounded-4 overflow-hidden">
                            <div class="w-100 h-100 d-flex flex-column justify-content-start align-items-start">
                                <span class="small text-light">❌
                                    <?= esc($item['key1']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- MENGAPA CV MENTARI -->

<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3 bg-dark">
    <div class="card shadow-lg w-100 bg-grad-dark">
        <div class="card-body">
            <h4 class="text-center text-light">MENGAPA CV MENTARI CAHAYA MANDIRI?</h4>
            <div class="row g-1 my-4">
                <?php foreach ($keuntungan as $item): ?>
                    <div class="col-lg-6 col-12">
                        <div class="rounded-4 overflow-hidden">
                            <div class="w-100 h-100 d-flex flex-column justify-content-start align-items-start">
                                <span class="small text-light">✅
                                    <?= esc($item['key1']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="cta d-flex flex-column gap-3">
                <a href="#" class="btn tbl-primary text-light btn-lg fs-5">SELENGKAPNYA</a>
            </div>
        </div>
    </div>
</section>

<!-- KLIEN -->
<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3">
    <div class="card shadow-lg w-100">
        <div class="card-body">
            <h4 class="text-center">KLIEN CV MENTARI CAHAYA MANDIRI</h4>
            <div class="row g-1 my-4 justify-content-center">
                <?php foreach ($klien as $item): ?>
                    <div class="col-lg-2 col-4">
                        <div class="ratio ratio-16x9 rounded-4 overflow-hidden position-relative glow-wrap">
                            <div class="position-absolute top-0 start-0 w-100 h-100">
                                <img src="<?= base_url('assets/logo/' . $item['key2']) ?>"
                                    class="object-fit-cover w-100 h-100" alt="<?= esc($item['key1']) ?>" loading="lazy" decoding="async">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<!-- END 3 SECTION -->

<!-- AREA 3: PORTOFOLIO -->
<?php foreach ($portfolio as $sec): ?>
    <?= view('home/_section_loop', ['sec' => $sec]) ?>
<?php endforeach; ?>

<!-- POST - POST YANG SAMA DENGAN HERO -->
<?php if (!empty($datablogpost)): ?>
    <section class="container-fluid my-4">
        <div class="rounded-4 overflow-hidden border shadow-sm">
            <div class="bg-dark text-white fw-bold text-uppercase p-2 text-center">
                <h2>
                    <?= esc($datablogpost['title']) ?>
                </h2>
            </div>
            <div class="p-4">
                <small>
                    <i class="bi bi-person"></i>
                    <?= esc($datablogpost['author'] ?? 'Admin') ?> •
                    <i class="bi bi-clock"></i>
                    <?= esc($datablogpost['reading_time'] ?? '5') ?> menit baca •
                    <i class="bi bi-tag"></i>
                    <?= esc($datablogpost['category'] ?? '-') ?>
                </small>
                <div class="mt-3">
                    <?= $datablogpost['content'] ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- PROSES KERJA KAMI - DI BAWAH POST -->
<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3 bg-dark">
    <div class="card shadow-lg w-100 bg-grad-dark">
        <div class="card-body">
            <h4 class="text-center text-light">PROSES KERJA KAMI</h4>
            <div class="row g-4">
                <?php foreach ($proses as $item): ?>
                    <div class="col-lg-3 col-12">
                        <div class="rounded-4 overflow-hidden border p-4 h-100 proses-card">
                            <div class="w-100 h-100 d-flex flex-column justify-content-start align-items-center">
                                <div class="btn tbl-primary text-light"><i class="<?= $item['key3']; ?>"></i></div>
                                <h5 class="small text-light fs-5 text-center">
                                    <?= esc($item['key1']) ?>
                                </h5>
                                <p class="small text-light text-center">
                                    <?= esc($item['key2']) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- MENGAPA ANDA MEMILIH - LIST ATAS (CUMA HEADING) -->

<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3 d-none">
    <div class="card shadow-lg bg-grad-dark w-100">
        <div class="card-body">
            <h4 class="text-center text-light">MENGAPA ANDA MEMILIH JASA KONTRAKTOR CV MENTARI CAHAYA MANDIRI?</h4>
            <div class="row g-1 my-4">
                <?php foreach ($alasan as $item): ?>
                    <div class="col-lg-6 col-12">
                        <div class="rounded-4 overflow-hidden">
                            <div class="w-100 h-100 d-flex flex-column justify-content-start align-items-start">
                                <span class="small text-light">✅ <?= esc($item['key1']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- MENGAPA ANDA MEMILIH - FULL BAWAH (IMAGE + HEADING + PARAGRAF) -->
<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3 d-none">
    <?php foreach ($alasan as $index => $item): ?>
        <div class="card shadow-lg border w-100 rounded-5 my-2">
            <div class="card-body">
                <div class="clearfix">
                    <?php if ($index % 2 == 0): ?>
                        <!-- GENAP: Gambar Kiri -->
                        <div class="rounded-4 overflow-hidden float-none float-lg-start w-lg-50 me-lg-4 mb-3 float-img">
                            <img src="<?= $item['key3'] ?>" class="object-fit-cover w-100" alt="<?= esc($item['key1']) ?>">
                        </div>
                        <h4 class="text-start"><?= esc($item['key1']) ?></h4>
                        <div class="text-start"><?= esc($item['key2']) ?></div>
                    <?php else: ?>
                        <!-- GANJIL: Gambar Kanan -->
                        <div class="rounded-4 overflow-hidden float-none float-lg-end w-lg-50 ms-lg-4 mb-3 float-img">
                            <img src="<?= $item['key3'] ?>" class="object-fit-cover w-100" alt="<?= esc($item['key1']) ?>">
                        </div>
                        <h4 class="text-lg-end"><?= esc($item['key1']) ?></h4>
                        <div class="text-lg-end"><?= $item['key2'] ?></div>
                    <?php endif; ?>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<!-- KEUNTUNGAN LAIN -->
<?php if ($alasan_post): ?>
    <section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3 d-none">
        <div class="card shadow-lg border w-100">
            <div class="card-body">
                <h4 class="text-center">
                    KEUNTUNGAN LAIN MENGGUNAKAN JASA KONTRAKTOR CV MENTARI CAHAYA MANDIRI
                </h4>
                <div class="rounded-4 overflow-hidden h-100 mb-3">
                    <img src="<?= $alasan_post['key2'] ?? '' ?>" class="object-fit-cover w-100" alt="CV Mentari Cahaya Mandiri">
                </div>
                <p class="text-start">
                    <?= esc($alasan_post['key1']) ?? '' ?>
                </p>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- FAQ -->
<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3">
    <div class="card shadow-lg border w-100">
        <div class="card-body">
            <h4 class="text-center">F.A.Q. (Frequently Asked Questions) JASA KONTRAKTOR</h4>
            <div class="accordion" id="faqAccordion">
                <?php foreach ($faq as $index => $item): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $index != 0 ? 'collapsed' : ''; ?>" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq<?= $index; ?>">
                                <?= esc($item['key1']) ?>
                            </button>
                        </h2>
                        <div id="faq<?= $index; ?>" class="accordion-collapse collapse <?= $index == 0 ? 'show' : ''; ?>"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <?= $item['key2'] ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- KANTOR -->
<?php $kantor = $kantor ?? config('Site')->kantor ?? []; ?>
<?php if (!empty($kantor)): ?>
    <section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3">
        <div class="card shadow-lg border w-100">
            <div class="card-body">
                <h4 class="text-center">KANTOR CV MENTARI CAHAYA MANDIRI</h4>
                <div class="row g-1">
                    <a class="col-lg-6 col-12" href="<?= esc($kantor['link'] ?? '#') ?>">
                        <div class="ratio-responsive rounded-4 overflow-hidden position-relative">
                            <div class="position-absolute top-0 start-0 w-100 h-100">
                                <!-- STREET VIEW -->
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!4v1796436851796!6m8!1m7!1s6sn8Sg1-g2829itJEbEOCQ!2m2!1d-6.9753703986172!2d107.8391391589766!3f60.01448298975307!4f12.340211733810492!5f0.7820865974627469"
                                    class="w-100 h-100" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                                <!-- LABEL -->
                                <div class="position-absolute <?= esc($kantor['display'] ?? '') ?> bg-dark text-white text-decoration-none fw-bold text-uppercase px-4 py-2 label-showcase"
                                    style="top: 0; left: 0;">
                                    <span>
                                        <?= esc($kantor['name'] ?? '') ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>

                    <div class="col-lg-6 col-12">
                        <div class="ratio-responsive rounded-4 border overflow-hidden position-relative">
                            <!-- MAPS -->
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.2885307310416!2d107.83674157506762!3d-6.975245093025551!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c55fb050cbe3%3A0x4643cbf5e8159811!2sKANTOR.GRC.MCM.GRUOP%20BANDUNG.!5e0!3m2!1sid!2sid!4v1796436631098!5m2!1sid!2sid"
                                class="position-absolute top-0 start-0 w-100 h-100" style="border:0;" allowfullscreen=""
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                            <!-- TEKS -->
                            <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-grad-dark">
                                <p class="text-light mb-1 fw-bold">
                                    <?= esc($kantor['name'] ?? '') ?>
                                </p>
                                <p class="text-light mb-0 small">
                                    <?= esc($kantor['address'] ?? '') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- BLOGARTICLE - HANYA ARTICLE, BUKAN LANDING -->
<?php $blogarticle = $blogarticle ?? []; ?>
<?php if (!empty($blogarticle)): ?>
    <section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3">
        <div class="card shadow-lg border w-100">
            <div class="card-body">
                <h4 class="text-center mb-3">ARTIKEL TERBARU</h4>
                <ul class="row g-1 p-0">
                    <?php foreach ($blogarticle as $item): ?>
                        <li class="col-lg-6 col-12 p-3 list-unstyled m-0">
                            <a href="<?= esc($item['canonical_url']) ?>" class="blog-article text-decoration-none text-dark">
                                <div class="rounded-2 overflow-hidden float-end ms-3"
                                    style="max-width: 110px; max-height: 110px;">
                                    <img src="<?= esc($item['featured_image']) ?>" class="object-fit-cover w-100 h-100"
                                        alt="<?= esc($item['title']) ?>">
                                </div>
                                <small class="text-start text-danger text-uppercase">
                                    <?= esc($item['category']) ?>
                                </small>
                                <p class="text-start fw-bold mb-1">
                                    <?= esc($item['title']) ?>
                                </p>
                                <small class="text-start">
                                    <span class="fw-bold">
                                        <?php foreach ($item['tags'] as $tag): ?>
                                            <span>
                                                <?= esc(trim($tag)) ?> |
                                            </span>
                                        <?php endforeach; ?>
                                        <i class="bi bi-clock"></i>
                                    </span>
                                    <?= esc($item['published_at']) ?>
                                </small>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>
<?php endif; ?>


<?= $this->endSection() ?>