<?= $this->extend('layout/editor') ?>
<?= $this->section('title') ?>Edit Homepage<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-4">
            <div class="accordion mb-3" id="papanAccordion">
    <?php foreach ($papan as $index => $p): ?>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button <?= $index != 0 ? 'collapsed' : ''; ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#faq<?= $index; ?>">
                    <?= esc($p['name']); ?>
                </button>
            </h2>
            <div id="faq<?= $index; ?>" class="accordion-collapse collapse <?= $index == 0 ? 'show' : ''; ?>"
                data-bs-parent="#papanAccordion">
                <div class="accordion-body p-0">

<?php if ($p['slug'] === 'nav') : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Nama Tampilan</th><th>Link</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key1]" value="<?= esc($item['key1'] ?? '') ?>"></td>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key2]" value="<?= esc($item['key2'] ?? '') ?>"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="2"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif ($p['slug'] === 'counter') : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key1]" value="<?= esc($item['key1'] ?? '') ?>"></td>
                <td><input type="number" class="form-control" name="items[<?= $item['id'] ?>][value]" value="<?= esc($item['value'] ?? 0) ?>"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="2"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif ($p['slug'] === 'categories') : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Nama Tampilan</th><th>Link</th><th colspan="2">Ikon</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key1]" value="<?= esc($item['key1'] ?? '') ?>"></td>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key2]" value="<?= esc($item['key2'] ?? '') ?>"></td>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key3]" value="<?= esc($item['key3'] ?? '') ?>"></td>
                <td><i class="<?= esc($item['key3'] ?? '') ?>"></i></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="4"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif ($p['slug'] === 'services') : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Nama Tampilan</th><th colspan="2">Ikon</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key1]" value="<?= esc($item['key1'] ?? '') ?>"></td>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key2]" value="<?= esc($item['key2'] ?? '') ?>"></td>
                <td><img src="<?= base_url('assets/icon/' . ($item['key2'] ?? '')) ?>" class="icon-service"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="3"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif (in_array($p['slug'], ['kerugian', 'keuntungan'])) : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Nama Tampilan</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key1]" value="<?= esc($item['key1'] ?? '') ?>"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif ($p['slug'] === 'klien') : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Nama Tampilan</th><th colspan="2">Logo</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key1]" value="<?= esc($item['key1'] ?? '') ?>"></td>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key2]" value="<?= esc($item['key2'] ?? '') ?>"></td>
                <td><img src="<?= base_url('assets/logo/' . ($item['key2'] ?? '')) ?>" class="icon-service"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="3"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif ($p['slug'] === 'proses') : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Judul</th><th>Deskripsi</th><th colspan="2">Ikon</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><textarea name="items[<?= $item['id'] ?>][key1]" rows="5" class="form-control"><?= esc($item['key1'] ?? '') ?></textarea></td>
                <td><textarea name="items[<?= $item['id'] ?>][key2]" rows="5" class="form-control"><?= esc($item['key2'] ?? '') ?></textarea></td>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key3]" value="<?= esc($item['key3'] ?? '') ?>"></td>
                <td><i class="<?= esc($item['key3'] ?? '') ?>"></i></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="4"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif ($p['slug'] === 'alasan') : ?>
    <!-- FORM TAMBAH ITEM BARU - NAV -->
     <div class="mb-3 py-3 px-0 bg-light border">
        <label for="" class="form-label px-3 fw-bold">Tambah Item</label>
       <form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/store" class="d-flex gap-2 p-2 border-top">
    <?= csrf_field() ?>
    <textarea rows="1" name="new[key1]" class="form-control" required></textarea>
    <textarea rows="1" name="new[key2]" class="form-control" required></textarea>
    <input type="text" name="new[key3]" class="form-control" placeholder="Gambar" required>
    <button class="btn btn-success text-nowrap">+ Tambah</button>
</form> 
     </div>

<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Judul</th><th>Uraian</th><th colspan="3">Gambar</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><textarea name="items[<?= $item['id'] ?>][key1]" rows="5" class="form-control"><?= esc($item['key1'] ?? '') ?></textarea></td>
                <td><textarea name="items[<?= $item['id'] ?>][key2]" rows="5" class="form-control"><?= esc($item['key2'] ?? '') ?></textarea></td>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key3]" value="<?= esc($item['key3'] ?? '') ?>"></td>
                <td><img src="<?= esc($item['key3'] ?? '') ?>" class="icon-service"></td>
                <td>
                <form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/delete/<?= $item['id'] ?>" onsubmit="return confirm('Hapus item ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
            </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="5"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif ($p['slug'] === 'alasan-post') : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Uraian</th><th colspan="2">Gambar</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><textarea name="items[<?= $item['id'] ?>][key1]" rows="5" class="form-control"><?= esc($item['key1'] ?? '') ?></textarea></td>
                <td><input type="text" class="form-control" name="items[<?= $item['id'] ?>][key2]" value="<?= esc($item['key2'] ?? '') ?>"></td>
                <td><img src="<?= esc($item['key2'] ?? '') ?>" class="icon-service"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="3"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php elseif ($p['slug'] === 'faq') : ?>
<form method="post" action="/admin/papan/<?= esc($p['slug']) ?>/update">
    <?= csrf_field() ?>
    <table class="table">
        <thead><tr><th>Pertanyaan</th><th>Jawaban</th></tr></thead>
        <tbody>
            <?php foreach ($p['items'] as $item): ?>
            <tr>
                <td><textarea name="items[<?= $item['id'] ?>][key1]" rows="5" class="form-control"><?= esc($item['key1'] ?? '') ?></textarea></td>
                <td><textarea name="items[<?= $item['id'] ?>][key2]" rows="5" class="form-control"><?= esc($item['key2'] ?? '') ?></textarea></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="2"><button class="btn btn-primary w-100">Simpan</button></td></tr></tfoot>
    </table>
</form>

<?php else : ?>
    <h4><?= esc($p['name']) ?></h4>
    <?php foreach ($p['items'] as $item): ?>
        <p><?= esc($item['key1'] ?? '') ?> - <?= esc($item['value'] ?? 0) ?></p>
    <?php endforeach; ?>
<?php endif; ?>

                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
    

<!-- portofolio -->
    <?php
    $areas = [
        'featured' => ['title' => 'AREA 1 - FEATURED', 'list' => $featured],
        'content' => ['title' => 'AREA 2 - SECTION LAIN', 'list' => $content],
        'portfolio' => ['title' => 'AREA 3 - PORTOFOLIO', 'list' => $portfolio],
    ];
    ?>

            <?php foreach ($areas as $areaKey => $area): ?>
                <?php $list = $area['list']; ?>
                <div class='card shadow-sm mb-3 gap-3 pb-3'>
                    <div class='card-header d-flex justify-content-between align-items-center'>
                        <span class='mb-0'><?= $area['title'] ?> (<?= count($list) ?> section)</span>

                        <!-- TOMBOL TAMBAH SECTION PER AREA - INI YANG DIULANG 3x -->
                        <button class='btn btn-primary btn-sm' type='button' data-bs-toggle='collapse'
                            data-bs-target='#addSection_<?= $areaKey ?>' aria-expanded='false'>
                            <i class='bi bi-plus-lg'></i> Tambah Section
                        </button>
                    </div>

                    <!-- FORM ADD SECTION PER AREA - KEBUKA KALAU TOMBOL DI ATAS DIKLIK -->
                    <div class='collapse mx-3 mt-3' id='addSection_<?= $areaKey ?>'>
                        <div class='card card-body bg-white'>
                            <form action='<?= base_url('admin/homepage/section/store') ?>' method='post'>
                                <?= csrf_field() ?>
                                <!-- Area sudah dikunci, tidak perlu pilih lagi -->
                                <input type='hidden' name='area' value='<?= $areaKey ?>'>

                                <div class='row g-3'>
                                    <div class='col-md-6'>
                                        <label class='form-label'>Judul Section</label>
                                        <input type='text' name='title' class='form-control'
                                            placeholder='Judul Section (boleh kosong)'>
                                    </div>
                                    <div class='col-md-2'>
                                        <label class='form-label'>Layout</label>
                                        <select name='layout' class='form-select' required>
                                            <option value='single'>1 Kolom</option>
                                            <option value='grid-2'>2 Kolom</option>
                                            <option value='grid-3' selected>3 Kolom</option>
                                            <option value='grid-4'>4 Kolom</option>
                                        </select>
                                    </div>
                                    <div class='col-md-2'>
                                        <label class='form-label'>Ratio</label>
                                        <select name='ratio' class='form-select' required>
                                            <option value='16x9'>16:9</option>
                                            <option value='1x1' selected>1:1</option>
                                            <option value='4x3'>4:3</option>
                                        </select>
                                    </div>
                                    <div class='col-md-2'>
                                        <label class='form-label'>Max Item</label>
                                        <input type='number' name='max_items' class='form-control' placeholder='0 = semua'>
                                    </div>
                                    <div class='col-12'>
                                        <div class='form-check'>
                                            <input type='checkbox' name='show_label' value='1' class='form-check-input'
                                                id='showLabel_<?= $areaKey ?>' checked>
                                            <label class='form-check-label' for='showLabel_<?= $areaKey ?>'>Tampilkan
                                                Label</label>
                                        </div>
                                    </div>
                                    <div class='col-12 d-flex gap-2'>
                                        <button type='submit' class='btn btn-primary'><i class='bi bi-plus-lg'></i> Add
                                            Section</button>
                                        <button type='button' class='btn btn-outline-secondary' data-bs-toggle='collapse'
                                            data-bs-target='#addSection_<?= $areaKey ?>'>Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php foreach ($list as $index => $sec): ?>
                        <?php
                        $isFirst = ($index === 0);
                        $isLast = ($index === count($list) - 1);
                        $jumlahItem = count($sec['items'] ?? []);
                        $maxItem = (int) ($sec['max_items'] ?? 0);
                        $bolehTambah = ($maxItem == 0 || $jumlahItem < $maxItem);
                        ?>
                        <div class='card-body mx-3 border rounded-4 row gap-2 shadow-sm bg-white'>
                            <!-- FORM EDIT SECTION -->
                            <div class='col-2'>
                                <form action='<?= base_url('admin/homepage/section/update/' . $sec['id']) ?>' method='post'
                                    class='mb-3'>
                                    <?= csrf_field() ?>
                                    <table>
                                        <tr>
                                            <td>Judul</td>
                                            <td><input type='text' name='title' value='<?= esc($sec['title']) ?>'
                                                    placeholder='Masukkan Judul' class='form-control'></td>
                                        </tr>
                                        <tr>
                                            <td>Layout</td>
                                            <td>
                                                <select name='layout' class='form-select'>
                                                    <?php foreach (['single' => '1 Kolom', 'grid-2' => '2 Kolom', 'grid-3' => '3 Kolom', 'grid-4' => '4 Kolom'] as $k => $v): ?>
                                                        <option value='<?= $k ?>' <?= $sec['layout'] == $k ? 'selected' : '' ?>>
                                                            <?= $v ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Rasio</td>
                                            <td>
                                                <select name='ratio' class='form-select'>
                                                    <?php foreach (['16x9' => '16:9', '1x1' => '1:1', '4x3' => '4:3'] as $k => $v): ?>
                                                        <option value='<?= $k ?>' <?= $sec['ratio'] == $k ? 'selected' : '' ?>>
                                                            <?= $v ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Maksimal</td>
                                            <td><input type='number' name='max_items' value='<?= $sec['max_items'] ?>'
                                                    class='form-control' title='Max Item'></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <div class='form-check form-switch'>
                                                    <input type='checkbox' class='form-check-input' role='switch'
                                                        name='show_label' value='1' id='show_label_<?= $sec['id'] ?>'
                                                        <?= $sec['show_label'] ? 'checked' : '' ?>>
                                                    <label class='form-check-label'
                                                        for='show_label_<?= $sec['id'] ?>'>Label</label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan='2'><button type='submit' class='btn btn-primary w-100'>Simpan</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan='2'>
                                                <?php if ($isFirst): ?>
                                                    <span class='btn btn-outline-secondary w-100 disabled' aria-disabled='true'><i
                                                            class='bi bi-arrow-up'></i>Naikkan</span>
                                                <?php else: ?>
                                                    <a href='<?= base_url('admin/homepage/section/up/' . $sec['id']) ?>'
                                                        class='btn btn-outline-success w-100'><i
                                                            class='bi bi-arrow-up'></i>Naikkan</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan='2'>
                                                <?php if ($isLast): ?>
                                                    <span class='btn btn-outline-secondary w-100 disabled' aria-disabled='true'><i
                                                            class='bi bi-arrow-down'></i>Turunkan</span>
                                                <?php else: ?>
                                                    <a href='<?= base_url('admin/homepage/section/down/' . $sec['id']) ?>'
                                                        class='btn btn-outline-success w-100'><i
                                                            class='bi bi-arrow-down'></i>Turunkan</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan='2'><a
                                                    href='<?= base_url('admin/homepage/section/delete/' . $sec['id']) ?>'
                                                    onclick="return confirm('Hapus section ini + semua gambarnya?')"
                                                    class='btn btn-outline-danger w-100'><i class='bi bi-trash'></i>Hapus
                                                    Section</a>
                                            </td>
                                        </tr>
                                    </table>
                                </form>
                            </div>

                            <!-- LIST ITEM + ADD IMAGE -->
                            <div
                                class='col bg-light rounded-3 p-2 border d-flex flex-nowrap overflow-hidden overflow-x-auto mt-0 row gap-2'>
                                <?php foreach ($sec['items'] as $item): ?>
                                    <div class='border bg-white col-2 rounded-2 d-flex justify-content-center'>
                                        <form action='<?= base_url('admin/homepage/item/update/' . $item['id']) ?>'
                                                method='post'>
                                                <?= csrf_field() ?>
                                        <table>
                                            <tr>
                                                <td><img src='<?= esc($item['image']) ?>'
                                                        style='width:100%;height:auto;object-fit:cover'>
                                                </td>
                                            </tr>
                                            
                                                <tr>
                                                    <td><input type='text' name='name' value='<?= esc($item['name']) ?>'
                                                            placeholder='Nama / Label' class='form-control'></td>
                                                </tr>
                                                <tr>
                                                    <td><input type='text' name='image' value='<?= esc($item['image']) ?>'
                                                            placeholder='URL Gambar' class='form-control'></td>
                                                </tr>
                                                <tr>
                                                    <td><input type='text' name='link' value='<?= esc($item['link']) ?>'
                                                            placeholder='Link' class='form-control'></td>
                                                </tr>
                                                <tr>
                                                    <td><button class='btn btn-outline-primary' type='submit'
                                                            style='width:100%'>Simpan</button></td>
                                                </tr>
                                            
                                            <tr>
                                                <td><a href='<?= base_url('admin/homepage/item/delete/' . $item['id']) ?>'
                                                        onclick="return confirm('Hapus gambar ini?')"
                                                        class='btn btn-outline-danger w-100'>Hapus</a></td>
                                            </tr>
                                        </table>
                                        </form>
                                    </div>
                                <?php endforeach; ?>

                                <?php if ($bolehTambah): ?>
                                    <!-- FORM ADD IMAGE -->
                                    <div class='border bg-white col-2 rounded-2 d-flex justify-content-center'>
                                        <table>
                                            <tr>
                                                <td><strong>+ Gambar Baru</strong></td>
                                            </tr>
                                            <form action='<?= base_url('admin/homepage/section/' . $sec['id'] . '/item/store') ?>'
                                                method='post' enctype='multipart/form-data'>
                                                <?= csrf_field() ?>
                                                <tr>
                                                    <td><input type='text' name='name' placeholder='Nama / Label'
                                                            class='form-control'></td>
                                                </tr>
                                                <tr>
                                                    <td><input type='text' name='image_url' placeholder='Atau URL Gambar'
                                                            class='form-control'></td>
                                                </tr>
                                                <tr>
                                                    <td><small>Atau upload:</small><input type='file' name='image_file'
                                                            accept='image/*' class='form-control'></td>
                                                </tr>
                                                <tr>
                                                    <td><input type='text' name='link' placeholder='Link (#)' class='form-control'>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><button type='submit' class='btn btn-primary w-100'>+ Tambah Gambar</button>
                                                    </td>
                                                </tr>
                                            </form>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>


        <?= $this->endSection() ?>