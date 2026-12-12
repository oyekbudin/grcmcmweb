<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?? 'CV Mentari Cahaya Mandiri' ?></title>
    <meta name="description"
        content="<?= $this->renderSection('meta_description') ?? 'CV Mentari Cahaya Mandiri - Jasa Pembangunan Rumah, Villa, Masjid, Ruko' ?>">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="[STRIPPED 71 bytes]" crossorigin="anonymous">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">

    <!-- Font Karla -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">

    <!-- CSS Custom kamu - 1 file saja -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/embla.css') ?>">

    <?php if (isset($canonical)): ?>
        <link rel="canonical" href="<?= $canonical ?>">
    <?php endif; ?>

    <?= $this->renderSection('css') ?>
    <?= $this->renderSection('head_extra') ?>

    <style>
        body {
            font-family: 'Karla', sans-serif;
        }
    </style>

    <!-- google analytics -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-K34LNMH4"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
    </script>
</head>