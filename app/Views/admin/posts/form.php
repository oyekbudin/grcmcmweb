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
                                    <input type="file" name="images[]" class="form-control" accept="image/*">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="alt[]" class="form-control"
                                        placeholder="Alt - buat SEO, tidak kelihatan">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" name="caption[]" class="form-control"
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
                </div> <!-- INI TADI YANG SALAH, SUDAH DIPERBAIKI JADI </div> -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url('admin/posts') ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
        <div class=" text-muted small">
            <!-- Hapus "hai" kalau tidak dipakai, atau isi dengan info -->
            Post terakhir diubah: <?= esc($post['updated_at'] ?? 'Baru') ?>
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

                    // Ambil ID dari semua format link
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
                ['insert', ['link', 'picture', 'youtube']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            buttons: {
                h2: H2Button,
                youtube: YoutubeButton
            },
            callbacks: {
                // UPLOAD KE SERVER, BUKAN BASE64
                onImageUpload: function (files) {
                    for (var i = 0; i < files.length; i++) {
                        uploadImage(files[i]);
                    }
                },
                onImageLinkInsert: function (url) {
                    insertImageWithLink(url);
                }
            }
        });

        // Fungsi upload ke server
        function uploadImage(file) {
            var fileName = file.name || 'gambar';
            var alt = fileName.replace(/\.[^/.]+$/, '').replace(/[-_]+/g, ' ').trim();
            alt = alt.charAt(0).toUpperCase() + alt.slice(1);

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
                        insertImageWithLink(res.url, alt);
                    } else {
                        alert(res.error || 'Gagal upload gambar');
                    }
                },
                error: function () {
                    alert('Gagal upload gambar ke server');
                }
            });
        }

        // Fungsi insert gambar + link + class + alt
        function insertImageWithLink(url, altText) {
            if (!altText) {
                var fileName = url.split('/').pop().split('?')[0] || 'gambar';
                altText = fileName.replace(/\.[^/.]+$/, '').replace(/[-_]+/g, ' ').trim();
                altText = altText.charAt(0).toUpperCase() + altText.slice(1);
            }

            var img = document.createElement('img');
            img.src = url;
            img.className = 'img-fluid d-block mx-auto rounded';
            img.alt = altText;

            var link = document.createElement('a');
            link.href = url;
            link.target = '_blank';
            link.appendChild(img);

            $('#summernote').summernote('insertNode', link);
        }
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