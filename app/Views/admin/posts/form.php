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
                    <div id="editor" style="height: calc(100vh - 200px); background: #fff;" class="rounded-2">
                        <?= $post['content'] ?? '' ?>
                    </div>
                    <input type="hidden" name="content" id="quill-content" value="<?= esc($post['content'] ?? '') ?>">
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
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    var quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Tulis artikel kamu di sini...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image', 'video'],
                ['blockquote', 'code-block'],
                ['clean']
            ]
        }
    });
    var form = document.querySelector('form');
    form.onsubmit = function () {
        var html = quill.root.innerHTML;
        document.getElementById('quill-content').value = html;
    };
</script>
<script>
    document.getElementById('btnTambahGambar').addEventListener('click', function () {
        var list = document.getElementById('listGambar');
        var item = list.querySelector('.gambar-item').cloneNode(true);
        item.querySelectorAll('input').forEach(function (input) { input.value = ''; });
        list.appendChild(item);
    });
</script>
<?= $this->endSection() ?>