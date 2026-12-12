<!DOCTYPE html>
<html lang="id">

<?= $this->include('layout/head') ?>

<body>

    <!-- HEADER dipisah -->
    <?= $this->include('layout/header') ?>

    <!-- ISI HALAMAN -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER dipisah -->
    <?= $this->include('layout/footer') ?>

    <!-- Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="[STRIPPED 71 bytes]" crossorigin="anonymous"></script>

    <!-- Script Global -->
    <script>
        // Tanggal - hanya jalan kalau ada #tanggal
        const tanggalEl = document.getElementById('tanggal');
        if (tanggalEl) {
            tanggalEl.textContent = new Date().toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        // Tombol WA sembunyi pas mentok bawah
        const floatBtn = document.getElementById('floatBtn');
        if (floatBtn) {
            window.addEventListener('scroll', function () {
                const sudahMentok = window.innerHeight + window.scrollY >= document.body.scrollHeight - 100;
                if (sudahMentok) {
                    floatBtn.style.opacity = '0';
                    floatBtn.style.transform = 'translateY(20px)';
                    floatBtn.style.pointerEvents = 'none';
                } else {
                    floatBtn.style.opacity = '1';
                    floatBtn.style.transform = 'translateY(0)';
                    floatBtn.style.pointerEvents = 'auto';
                }
            });
        }

        // Efek ketik - hanya jalan kalau ada #typingText
        // Tanggal - untuk semua elemen .tanggal (hero + counter)
        document.querySelectorAll('.tanggal').forEach(function (el) {
            el.textContent = new Date().toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        });

        // Efek ketik kedua - untuk CTA
        const el2 = document.getElementById('typingText2');
        if (el2) {
            const teksAsli2 = el2.innerHTML.replaceAll('<br>', '\n');
            el2.innerHTML = '';
            let j = 0;
            function ketik2() {
                if (j < teksAsli2.length) {
                    let huruf = teksAsli2[j];
                    if (huruf === '\n') {
                        el2.innerHTML += '<br>';
                    } else {
                        el2.innerHTML += huruf;
                    }
                    j++;
                    setTimeout(ketik2, 40);
                }
            }
            ketik2();
        }
    </script>
    <script>
        document.querySelectorAll('.content img').forEach(function (img) {
            if (!img.parentElement || img.parentElement.tagName !== 'A') {
                var link = document.createElement('a');
                link.href = img.src;
                link.target = '_blank';
                img.parentNode.insertBefore(link, img);
                link.appendChild(img);
            }
        });
    </script>


    <!-- JS per halaman -->
    <?= $this->renderSection('js') ?>
</body>

</html>