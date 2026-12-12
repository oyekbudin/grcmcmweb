
<!-- CTA -->
<section class="container-fluid d-flex flex-column align-items-center justify-content-center py-3 bg-grad-dark">
    <div class="card shadow-lg bg-grad-dark w-100">
        <div class="card-body d-flex flex-column align-items-center gap-4">
            <!-- Pakai id typingText2, biar tidak dobel dengan Hero -->
            <h4 id="typingText2" class="text-center text-light" style="min-height: 120px;">Kini Giliran Anda untuk
                Membahagiakan Keluarga <br>dengan merencanakan <br> Pembangunan Rumah yang Sehat, Aman, Indah dan Nyaman
            </h4>

            <h5 class="text-center text-light">HUBUNGI KAMI</h5>

            <a href="https://wa.me/6281214442692"
                class="wa-footer-btn btn btn-success rounded-5 d-flex align-items-center justify-content-center shadow-lg m-4 border border-white border-5 px-4 glow-strobo" onclick="gtag('event', 'wa_footer_click')">
                <i class="bi bi-whatsapp fs-3"> 081214442692</i>
            </a>
        </div>
    </div>
</section>

<footer class="bg-dark text-light py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <p class="mb-0 text-center">
            &copy; <?= date('Y'); ?> CV MENTARI CAHAYA MANDIRI. All Rights Reserved.
        </p>
        <p class="mb-0 small text-secondary">
            Made with <i class="bi bi-heart-fill text-danger"></i> in Bandung
        </p>
    </div>
</footer>

<!-- Tombol WA -->
<a href="https://wa.me/6281214442692"
    class="wa-float-btn btn btn-success rounded-5 d-flex align-items-center justify-content-center shadow-lg position-fixed bottom-0 end-0 m-4 shadow-sm border border-white border-5 px-4"
    style="z-index: 1050;" id="floatBtn" onclick="gtag('event', 'wa_float_click')">
    <i class="bi bi-whatsapp fs-3"> 081214442692</i>
</a>