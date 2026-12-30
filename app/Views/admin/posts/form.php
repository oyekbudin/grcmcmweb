<?= $this->extend('layout/editor') ?>
<?= $this->section('title') ?><?= !empty($post['id']) ? 'Edit Post' : 'Buat Post' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container py-2">
    <div class="">

        <div class="">
            <form
                action="<?= !empty($post['id']) ? base_url('admin/posts/update/' . $post['id']) : base_url('admin/posts/store') ?>"
                method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <input type="text" name="title" value="<?= esc($post['title'] ?? '') ?>" required
                        class="form-control form-control-lg fs-3 fw-bold form-control-plaintext input-polos"
                        placeholder="Post Baru">
                </div>

                <div class="mb-3">
                    <textarea id="summernote" name="content"
                        style="height: calc(100vh - 200px);"><?= $post['content'] ?? '' ?></textarea>
                </div>
                <!-- portofolio -->
                <?php if ($post['post_type'] === 'portfolio'): ?>
                    <div class="card mt-3">
                        <div class="card-header d-flex justify-content-between">
                            <span>Gambar Portofolio</span>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="btnTambahGambar">+ Tambah
                                Gambar</button>
                        </div>
                        <div class="card-body" id="listGambar">

                            <?php foreach ($images ?? [] as $img): ?>
                                <div class="row g-2 mb-2 align-items-center">
                                    <div class="col-md-4">
                                        <img src="<?= base_url($img['image']) ?>" alt="<?= esc($img['alt'] ?? '') ?>"
                                            class="img-fluid rounded" style="height:90px;width:100%;object-fit:cover">
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" name="delete_images[]"
                                                value="<?= $img['id'] ?>" id="del<?= $img['id'] ?>">
                                            <label class="form-check-label text-danger" for="del<?= $img['id'] ?>">
                                                Hapus gambar ini
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="existing_alt[<?= $img['id'] ?>]"
                                            value="<?= esc($img['alt'] ?? '') ?>" class="form-control"
                                            placeholder="Alt - buat SEO, tidak kelihatan">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="existing_caption[<?= $img['id'] ?>]"
                                            value="<?= esc($img['caption'] ?? '') ?>" class="form-control"
                                            placeholder="Caption - teks yang muncul di bawah gambar">
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <div class="row g-2 mb-2 gambar-item">
                                <div class="col-md-4">
                                    <input type="file" name="images[]" class="form-control gambar-file" accept="image/*">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="alt[]" class="form-control gambar-alt"
                                        placeholder="Alt - buat SEO, tidak kelihatan">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="caption[]" class="form-control gambar-caption"
                                        placeholder="Caption - teks yang muncul di bawah gambar">
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">- Pilih -</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= ($post['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                                <?= esc($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Excerpt (ringkasan)</label>
                    <textarea name="excerpt" rows="3" class="form-control"><?= esc($post['excerpt'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Cover</label>
                    <?php if (!empty($post['cover'])): ?>
                        <div class="mb-2">
                            <img src="<?= base_url('uploads/' . $post['cover']) ?>" width="200" class="rounded">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="cover" accept="image/*" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Title (SEO)</label>
                    <input type="text" name="meta_title" value="<?= esc($post['meta_title'] ?? '') ?>"
                        placeholder="Kosongkan = pakai judul" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Description (SEO, maks 160 karakter)</label>
                    <textarea name="meta_description" rows="2"
                        class="form-control"><?= esc($post['meta_description'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" <?= ($post['status'] ?? '') == 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= ($post['status'] ?? '') == 'published' ? 'selected' : '' ?>>Published
                        </option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Postingan</label>
                    <!-- KUNCI post_type-nya, jangan pakai select lagi -->
                    <input type="hidden" name="post_type" value="<?= esc($post['post_type']) ?>">

                    <div class="alert alert-info py-2">
                        <b><?= esc($post['post_type']) ?></b>
                    </div>
                    <div class="form-text">Landing = pakai template homepage. Article = pakai template blog biasa.</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url('admin/posts') ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
        <div class=" text-muted small">
            Post terakhir diubah: <?= esc($post['updated_at'] ?? 'Baru') ?>
        </div>
    </div>
</div>

<!-- Popup insert gambar Summernote: upload + alt + caption -->
<div class="modal fade" id="modalGambar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Insert Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Upload gambar</label>
                    <input type="file" id="gambarFile" class="form-control" accept="image/*">
                </div>
                <div class="mb-3">
                    <label class="form-label">atau URL gambar</label>
                    <input type="text" id="gambarUrl" class="form-control" placeholder="https://...">
                </div>
                <img id="gambarPreview" class="img-fluid rounded d-none mb-3" alt="">
                <div class="mb-3">
                    <label class="form-label">Alt <small class="text-muted">(SEO, tidak kelihatan)</small></label>
                    <input type="text" id="gambarAlt" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Caption <small class="text-muted">(teks di bawah gambar)</small></label>
                    <input type="text" id="gambarCaption" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnInsertGambar">Insert</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
<script>
    $(document).ready(function () {

        // rumah-klasik_2-lantai.jpg -> Rumah Klasik 2 Lantai
        function namaJadiJudul(nama) {
            return (nama || 'gambar')
                .replace(/\.[^/.]+$/, '')
                .replace(/[-_]+/g, ' ')
                .trim()
                .toLowerCase()
                .replace(/\b\w/g, function (huruf) { return huruf.toUpperCase(); });
        }

        var H2Button = function (context) {
            var ui = $.summernote.ui;
            var button = ui.button({
                contents: '<b>H2</b>',
                tooltip: 'Heading 2',
                click: function () {
                    context.invoke('editor.formatBlock', 'h2');
                }
            });
            return button.render();
        };

        var YoutubeButton = function (context) {
            var ui = $.summernote.ui;
            var button = ui.button({
                contents: '<i class="note-icon-video"></i> YouTube',
                tooltip: 'Embed YouTube',
                click: function () {
                    var url = prompt('Paste link YouTube:');
                    if (!url) return;

                    var match = url.match(
                        /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/
                    );

                    if (!match) {
                        alert('Link YouTube tidak valid');
                        return;
                    }

                    var videoId = match[1];

                    var html =
                        '<div class="ratio ratio-16x9 my-3 rounded overflow-hidden shadow-sm">' +
                        '<iframe src="https://www.youtube-nocookie.com/embed/' + videoId + '?rel=0" ' +
                        'title="YouTube video player" ' +
                        'allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" ' +
                        'allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>' +
                        '</div><p><br></p>';

                    context.invoke('editor.pasteHTML', html);
                }
            });
            return button.render();
        };

        // Tombol gambar custom, popup-nya modal sendiri biar ada alt + caption
        var PictureButton = function (context) {
            var ui = $.summernote.ui;
            var button = ui.button({
                contents: '<i class="note-icon-picture"></i>',
                tooltip: 'Insert Gambar',
                click: function () {
                    context.invoke('editor.saveRange');
                    $('#gambarFile').val('');
                    $('#gambarUrl').val('');
                    $('#gambarAlt').val('');
                    $('#gambarCaption').val('');
                    $('#gambarPreview').addClass('d-none').attr('src', '');
                    new bootstrap.Modal(document.getElementById('modalGambar')).show();
                }
            });
            return button.render();
        };

        $('#summernote').summernote({
            placeholder: 'Tulis artikel kamu di sini...',
            tabsize: 2,
            height: window.innerHeight - 200,
            toolbar: [
                ['style', ['style']],
                ['heading', ['h2']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'customPicture', 'youtube']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            buttons: {
                h2: H2Button,
                youtube: YoutubeButton,
                customPicture: PictureButton
            },
            callbacks: {
                // Drag & drop / paste gambar: tetap upload ke server, bukan base64
                onImageUpload: function (files) {
                    for (var i = 0; i < files.length; i++) {
                        var judul = namaJadiJudul(files[i].name);
                        uploadImage(files[i], judul, judul);
                    }
                }
            }
        });

        // Pilih file di popup: alt + caption otomatis dari nama file
        $('#gambarFile').on('change', function () {
            var file = this.files[0];
            if (!file) return;
            var judul = namaJadiJudul(file.name);
            $('#gambarAlt').val(judul);
            $('#gambarCaption').val(judul);
            $('#gambarUrl').val('');
            $('#gambarPreview').attr('src', URL.createObjectURL(file)).removeClass('d-none');
        });

        // Paste URL di popup: alt + caption otomatis dari nama file di URL
        $('#gambarUrl').on('input', function () {
            var url = $(this).val().trim();
            if (!url) return;
            var judul = namaJadiJudul(url.split('/').pop().split('?')[0]);
            $('#gambarAlt').val(judul);
            $('#gambarCaption').val(judul);
            $('#gambarPreview').attr('src', url).removeClass('d-none');
        });

        $('#btnInsertGambar').on('click', function () {
            var file = $('#gambarFile')[0].files[0];
            var url = $('#gambarUrl').val().trim();
            var alt = $('#gambarAlt').val().trim();
            var caption = $('#gambarCaption').val().trim();

            if (!file && !url) {
                alert('Pilih file atau isi URL dulu');
                return;
            }

            if (file) {
                uploadImage(file, alt, caption, true);
            } else {
                insertGambar(url, alt, caption, true);
            }
        });

        // Upload ke server, yang di-insert link file-nya, bukan base64
        function uploadImage(file, alt, caption, dariPopup) {
            var formData = new FormData();
            formData.append('file', file);

            $.ajax({
                url: '<?= base_url('admin/upload-image') ?>',
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (res) {
                    if (res.url) {
                        insertGambar(res.url, alt, caption, dariPopup);
                    } else {
                        alert(res.error || 'Gagal upload gambar');
                    }
                },
                error: function () {
                    alert('Gagal upload gambar ke server');
                }
            });
        }

        function insertGambar(url, alt, caption, dariPopup) {
            var html =
                '<figure class="text-center my-3">' +
                    '<a href="' + url + '" target="_blank">' +
                        '<img src="' + url + '" class="img-fluid d-block mx-auto rounded" alt="' + alt.replace(/"/g, '&quot;') + '">' +
                    '</a>' +
                    (caption ? '<figcaption class="text-muted small mt-2">' + caption + '</figcaption>' : '') +
                '</figure><p><br></p>';

            if (dariPopup) {
                $('#summernote').summernote('restoreRange');
                bootstrap.Modal.getInstance(document.getElementById('modalGambar')).hide();
            }
            $('#summernote').summernote('pasteHTML', html);
        }

        // Gambar portofolio baru: alt + caption otomatis juga
        $(document).on('change', '.gambar-file', function () {
            var file = this.files[0];
            if (!file) return;
            var judul = namaJadiJudul(file.name);
            var row = $(this).closest('.gambar-item');
            if (!row.find('.gambar-alt').val()) row.find('.gambar-alt').val(judul);
            if (!row.find('.gambar-caption').val()) row.find('.gambar-caption').val(judul);
        });
    });
</script>
<script>
    var btnTambah = document.getElementById('btnTambahGambar');
    if (btnTambah) {
        btnTambah.addEventListener('click', function () {
            var list = document.getElementById('listGambar');
            var item = list.querySelector('.gambar-item').cloneNode(true);
            item.querySelectorAll('input').forEach(function (input) { input.value = ''; });
            list.appendChild(item);
        });
    }
</script>
<?= $this->endSection() ?>