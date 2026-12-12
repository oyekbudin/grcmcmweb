<?php
    $colMap = [
        'single' => 'col-12',
        'grid-2' => 'col-lg-6 col-12',
        'grid-3' => 'col-lg-4 col-12',
        'grid-4' => 'col-lg-3 col-6',
    ];
    $col = $colMap[$sec['layout']] ?? 'col-12';
    $ratio = $sec['ratio'] === '16x9' ? 'ratio-16x9' : ($sec['ratio'] === '4x3' ? 'ratio-4x3' : 'ratio-1x1');
?>
<section class="container-fluid my-1">
    <?php if($sec['title'] && $sec['area'] !== 'portfolio'): ?>
        <h2 class="px-2 mb-2"><?= esc($sec['title']) ?></h2>
    <?php endif; ?>
    <div class="row g-1">
        <?php foreach($sec['items'] as $item): ?>
        <a class="<?= $col ?>" href="<?= $item['link'] ?: '#' ?>">
            <div class="ratio <?= $ratio ?> rounded-4 overflow-hidden position-relative glow-wrap">
                <div class="position-absolute top-0 start-0 w-100 h-100">
                    <img src="<?= esc($item['image']) ?>" class="object-fit-cover w-100 h-100" alt="<?= esc($item['name']) ?>" loading="lazy" decoding="async">
                    <?php if($sec['show_label'] && $item['show_label'] && $item['name']): ?>
                    <div class="position-absolute d-inline-block bg-dark text-white fw-bold text-uppercase px-4 py-2 label-showcase" style="top:0;left:0">
                        <span><?= esc($item['name']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>