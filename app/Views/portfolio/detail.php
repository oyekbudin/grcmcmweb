<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4/dist/css/splide.min.css">

<div class="portfolio-wrap">

    <!-- CAROUSEL UTAMA -->
    <section id="main-carousel" class="splide" aria-label="Gambar Portofolio">
        <div class="splide__track">
            <ul class="splide__list">
                <?php foreach ($images as $img): ?>
                    <li class="splide__slide">
                        <img src="<?= base_url($img['image']) ?>" alt="<?= esc($img['alt'] ?? '') ?>" class="main-img">
                        <?php if (!empty($img['caption'])): ?>
                            <p class="main-caption"><?= esc($img['caption']) ?></p>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- THUMBNAIL - OVERLAY DI ATAS GAMBAR -->
    <section id="thumbnail-carousel" class="splide portfolio-thumbs" aria-label="Thumbnail Portofolio">
        <div class="splide__track">
            <ul class="splide__list">
                <?php foreach ($images as $img): ?>
                    <li class="splide__slide">
                        <img src="<?= base_url($img['image']) ?>" alt="<?= esc($img['alt'] ?? '') ?>" class="thumb-img">
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

</div>

<!-- KONTEN DI BAWAH CAROUSEL -->
<div class="container py-5">
    <h1><?= esc($post['title']) ?></h1>
    <div><?= $post['content'] ?></div>
</div>

<style>
    .portfolio-wrap {
        position: relative;
        width: 100%;
        height: calc(100vh - 57.6px);
        overflow: hidden;
        background: #000;
    }



    /* UTAMA - 100vh */
    #main-carousel,
    #main-carousel .splide__track,
    #main-carousel .splide__list {
        height: 100%;
    }

    #main-carousel .splide__slide {
        height: calc(100vh - 57.6px);
        background: #000;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .main-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        flex: 1;
        min-height: 0;
    }

    .main-caption {
        padding: 10px 16px;
        font-size: 14px;
        color: #fff;
        background: rgba(0, 0, 0, 0.6);
        text-align: center;
        width: 100%;
        margin: 0;
    }

    /* PANAH - DI TENGAH, BUKAN DI BAWAH */
    #main-carousel .splide__arrows {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        pointer-events: none;
        z-index: 2;
    }

    #main-carousel .splide__arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: auto;
        background: rgba(255, 255, 255, 0.8);
    }

    #main-carousel .splide__arrow--prev {
        left: 16px;
    }

    #main-carousel .splide__arrow--next {
        right: 16px;
    }

    /* THUMBS - OVERLAY DI BAWAH GAMBAR, DI DALAM 100vh */
    .portfolio-thumbs {
        position: absolute;
        bottom: 16px;
        left: 0;
        right: 0;
        z-index: 3;
        pointer-events: auto;
    }

    #thumbnail-carousel .splide__slide {
        opacity: 0.6;
    }

    #thumbnail-carousel .splide__slide.is-active {
        opacity: 1;
    }

    .thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* THUMBS SELALU 1:1, DI SEMUA LAYAR */
    #thumbnail-carousel .splide__slide {
        aspect-ratio: 1 / 1;
    }

    /* HP - min-width 0 sampai 600px, tetap 1:1 */
    @media (max-width: 600px) {
        #thumbnail-carousel .splide__slide {
            width: 60px;
            height: 60px;
            aspect-ratio: 1 / 1;
        }
    }

    /* DESKTOP - min-width 601px ke atas, tetap 1:1 */
    @media (min-width: 601px) {
        #thumbnail-carousel .splide__slide {
            width: 100px;
            height: 100px;
            aspect-ratio: 1 / 1;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4/dist/js/splide.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var main = new Splide('#main-carousel', {
            type: 'fade',
            rewind: true,
            pagination: false,
            arrows: true, // <-- nyalakan lagi, biar panahnya muncul di tengah
            speed: 800, // <-- durasi fade, 800ms = 0.8 detik, makin besar makin pelan
            easing: 'ease',
        });

        var thumbnails = new Splide('#thumbnail-carousel', {
            fixedWidth: 100,
            fixedHeight: 100,
            gap: 10,
            rewind: true,
            pagination: false,
            arrows: false, // <-- thumbs tidak perlu panah sendiri
            isNavigation: true,
            focus: 'center',
            breakpoints: {
                600: {
                    fixedWidth: 60,
                    fixedHeight: 44,
                },
            },
        });

        main.sync(thumbnails);
        main.mount();
        thumbnails.mount();
    });
</script>

<?= $this->endSection() ?>