@extends('layouts.app')

@section('content')
{{-- ========================= HERO SECTION ========================= --}}
<section class="hero-perspective-wrapper">
    <div class="perspective-grid-layer" aria-hidden="true">
        <div class="perspective-grid-mesh"></div>
    </div>

    <div class="hero-content">
        <div class="hero-copy">
            <div class="hero-badge-pill">
                <span class="{{ $isConfigured ? 'status-dot-emerald' : 'status-dot-amber' }}"></span>
                <span>{{ $isConfigured ? 'Asisten belajar aktif' : 'Mode dasar aktif' }}</span>
            </div>

            <p class="hero-kicker">Ruang belajar akademik</p>
            <h1 class="hero-headline">
                Materi rumit, <mark>lebih mudah dicerna.</mark>
            </h1>

            <p class="hero-subtitle">
                Baca PDF, susun rangkuman, latih ingatan, dan simpan sitasi dalam satu alur kerja yang tetap teratur.
            </p>

            <div class="hero-cta-group">
                <a href="#text-tools" class="btn-parlo-white text-decoration-none">
                    Mulai dari PDF
                </a>
                <button type="button" class="btn-parlo-dark" data-open-chat>
                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i>
                    Tanya Tutor AI
                </button>
            </div>
        </div>

        <aside class="hero-workspace-map" aria-label="Contoh hasil StudiiAI">
            <div class="hero-workspace-head">
                <span>Contoh hasil</span>
                <strong>Dari PDF ke siap ujian</strong>
            </div>

            <div class="hero-source">
                <i class="bi bi-file-earmark-pdf-fill" aria-hidden="true"></i>
                <span><strong>Struktur_Data_Bab4.pdf</strong><small>38 halaman materi</small></span>
            </div>

            <div class="hero-example-card hero-example-summary">
                <span class="hero-example-label">Rangkuman otomatis</span>
                <strong>Stack &amp; Queue</strong>
                <ul class="hero-points">
                    <li>Stack bekerja LIFO: data terakhir yang masuk keluar paling dulu.</li>
                    <li>Queue bekerja FIFO: antrean, yang pertama masuk keluar lebih dulu.</li>
                    <li>Push, pop, enqueue, dan dequeue berjalan dalam O(1).</li>
                </ul>
            </div>

            <div class="hero-example-card hero-example-flashcard">
                <span class="hero-example-label">Flashcard dari materi yang sama</span>
                <strong>Apa beda stack dan queue?</strong>
                <p>Stack mengambil data terbaru lebih dulu, queue mengambil data terlama lebih dulu.</p>
            </div>

            <div class="hero-plan">
                <i class="bi bi-calendar2-check-fill" aria-hidden="true"></i>
                <span><strong>UAS Struktur Data, 22 Nov</strong><small>Jadwal belajar 5 hari, 2 jam per hari</small></span>
            </div>

            <div class="hero-tool-chips" aria-label="Alat yang tersedia">
                <span>Rangkuman PDF</span>
                <span>Flashcard &amp; kuis</span>
                <span>Sitasi</span>
                <span>Study planner</span>
                <span>Tutor AI</span>
            </div>

            <a href="#text-tools" class="btn-parlo-white hero-map-cta">Coba dengan PDF-mu</a>
        </aside>
    </div>
</section>

{{-- ========================= WORKSPACE TOOLKITS ========================= --}}
<div class="workspace-shell">

    {{-- TAB ALAT: hanya satu alat tampil sekaligus, link tetap memakai #hash yang sama --}}
    <nav class="tool-tabs" aria-label="Pilih alat belajar">
        <a class="tool-tab" href="#text-tools"><i class="bi bi-file-earmark-text" aria-hidden="true"></i>Rangkuman PDF</a>
        <a class="tool-tab" href="#flashcards"><i class="bi bi-stack" aria-hidden="true"></i>Flashcards &amp; Kuis</a>
        <a class="tool-tab" href="#citation"><i class="bi bi-journal-text" aria-hidden="true"></i>Sitasi</a>
        <a class="tool-tab" href="#planner"><i class="bi bi-calendar2-week" aria-hidden="true"></i>Study Planner</a>
        <a class="tool-tab" href="#history"><i class="bi bi-clock-history" aria-hidden="true"></i>Riwayat</a>
    </nav>


    {{-- SECTION 1: PDF RANGKUMAN --}}
    <section id="text-tools" class="mb-5">
        <div class="section-headline-group">
            <span class="section-tag">01 / Text Extraction &amp; Summary</span>
            <h2 class="section-title">Pembuat rangkuman PDF</h2>
            <p class="section-desc">Unggah file PDF materi kuliah, lalu sistem akan mengekstrak teks dan membuat rangkuman detail otomatis.</p>
        </div>

        <div class="parlo-card">
            <div class="row g-4">
                <div class="col-12 col-xl-5">
                    <form class="tool-form" data-ai-form="text-tools" data-render-target="#text-tools-output" action="{{ route('ai.text-tools') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label" for="pdf_file">File PDF materi kuliah</label>
                            <input class="form-control clean-input" id="pdf_file" name="pdf_file" type="file" accept="application/pdf,.pdf" aria-describedby="pdf_file_help" required>
                            <div id="pdf_file_help" class="form-hint mt-2">Pilih dokumen PDF langsung. Sistem akan membaca materi dan menyaring struktur bab secara cerdas.</div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn-primary-soft" data-submit-label="Buat Rangkuman">
                                <span class="btn-label">Buat Rangkuman</span>
                                <span class="btn-spinner spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="form-hint mt-3">
                            <i class="bi bi-clock-history me-1"></i>Hasil akan otomatis tercatat di riwayat browser.
                        </div>
                    </form>
                </div>

                <div class="col-12 col-xl-7">
                    <div id="text-tools-output" class="result-panel empty-state">
                        <div class="empty-state-inner">
                            <i class="bi bi-layout-text-window-reverse"></i>
                            <h3>Hasil rangkuman</h3>
                            <p>Pilih file PDF di sebelah kiri dan klik tombol untuk menghasilkan intisari materi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 2: FLASHCARDS & KUIS --}}
    <section id="flashcards" class="mb-5">
        <div class="section-headline-group">
            <span class="section-tag">02 / Active Recall Set</span>
            <h2 class="section-title">Pembuat flashcards &amp; kuis otomatis</h2>
            <p class="section-desc">Ubah topik kuliah menjadi kartu belajar interaktif atau kuis pilihan ganda dengan cek jawaban otomatis.</p>
        </div>

        <div class="parlo-card">
            <div class="row g-4">
                <div class="col-12 col-xl-5">
                    <form class="tool-form" data-ai-form="flashcards" data-render-target="#flashcards-output" action="{{ route('ai.flashcards') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="topic">Topik atau materi kuliah</label>
                            <textarea class="form-control clean-input" id="topic" name="topic" rows="7" placeholder="Contoh: Algoritma Sorting, Normalisasi Basis Data, Sistem Saraf Tepi..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="flashcard_mode">Format pembelajaran</label>
                            <select class="form-select" id="flashcard_mode" name="mode">
                                <option value="flashcards" selected>Kartu Belajar (Flashcards Interaktif)</option>
                                <option value="quiz">Kuis Pilihan Ganda (Interactive Quiz)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-primary-soft" data-submit-label="Generate Learning Set">
                            <span class="btn-label">Generate Learning Set</span>
                            <span class="btn-spinner spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                        </button>
                    </form>
                </div>

                <div class="col-12 col-xl-7">
                    <div id="flashcards-output" class="result-panel empty-state">
                        <div class="empty-state-inner">
                            <i class="bi bi-postcard-heart"></i>
                            <h3>Interactive Learning Set</h3>
                            <p>Klik kartu flashcard untuk membalik jawaban, atau selesaikan kuis untuk uji pemahaman.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: GENERATOR SITASI --}}
    <section id="citation" class="mb-5">
        <div class="section-headline-group">
            <span class="section-tag">03 / Academic Reference</span>
            <h2 class="section-title">Generator sitasi &amp; referensi</h2>
            <p class="section-desc">Masukkan informasi buku, abstrak jurnal, atau teks sumber, lalu pilih standar sitasi yang dibutuhkan.</p>
        </div>

        <div class="parlo-card">
            <div class="row g-4">
                <div class="col-12 col-xl-5">
                    <form class="tool-form" data-ai-form="citation" data-render-target="#citation-output" action="{{ route('ai.citation') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="source_text">Informasi atau kutipan sumber</label>
                            <textarea class="form-control clean-input" id="source_text" name="source_text" rows="7" placeholder="Tempel judul buku, penulis, tahun, atau abstrak jurnal di sini..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="citation_format">Standar sitasi</label>
                            <select class="form-select" id="citation_format" name="format">
                                <option value="APA 7th" selected>APA 7th Edition</option>
                                <option value="MLA 9">MLA 9th Edition</option>
                                <option value="IEEE">IEEE Reference</option>
                                <option value="Harvard">Harvard Referencing</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-primary-soft" data-submit-label="Buat Sitasi">
                            <span class="btn-label">Buat Sitasi</span>
                            <span class="btn-spinner spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                        </button>
                    </form>
                </div>

                <div class="col-12 col-xl-7">
                    <div id="citation-output" class="result-panel empty-state">
                        <div class="empty-state-inner">
                            <i class="bi bi-journal-check"></i>
                            <h3>Sitasi siap salin</h3>
                            <p>Format sitasi yang rapi dan terstandar akan langsung muncul di panel ini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 4: STUDY PLANNER --}}
    <section id="planner" class="mb-5">
        <div class="section-headline-group">
            <span class="section-tag">04 / Autonomous Planning</span>
            <h2 class="section-title">Perencana jadwal belajar</h2>
            <p class="section-desc">Masukkan daftar tugas atau ujian, tingkat kesulitan, dan estimasi jam belajar harian yang diinginkan.</p>
        </div>

        <div class="parlo-card">
            <div class="row g-4">
                <div class="col-12 col-xl-5">
                    <form class="tool-form" data-ai-form="study-plan" data-render-target="#study-plan-output" action="{{ route('ai.study-plan') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="items_text">Daftar tugas / ujian</label>
                            <textarea class="form-control clean-input" id="items_text" name="items_text" rows="6" placeholder="Contoh:&#10;- UAS Struktur Data, 22 Nov&#10;- Makalah Jaringan Komputer, 25 Nov&#10;- Presentasi Kecerdasan Buatan, 28 Nov" required></textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label class="form-label" for="difficulty">Tingkat kesulitan</label>
                                <select class="form-select" id="difficulty" name="difficulty">
                                    <option value="Ringan">Ringan</option>
                                    <option value="Sedang" selected>Sedang</option>
                                    <option value="Berat">Berat</option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="daily_hours">Waktu per hari (jam)</label>
                                <input type="number" class="form-control" id="daily_hours" name="daily_hours" min="1" max="12" value="3">
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-soft" data-submit-label="Buat Jadwal">
                            <span class="btn-label">Buat Jadwal</span>
                            <span class="btn-spinner spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                        </button>
                    </form>
                </div>

                <div class="col-12 col-xl-7">
                    <div id="study-plan-output" class="result-panel empty-state">
                        <div class="empty-state-inner">
                            <i class="bi bi-calendar2-week"></i>
                            <h3>Rencana belajar harian</h3>
                            <p>AI akan membagi alur belajar secara bertahap dan terukur berdasarkan tenggat waktu.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 5: RIWAYAT HASIL --}}
    <section id="history" class="mb-4">
        <div class="section-headline-group d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <span class="section-tag">05 / Local Storage History</span>
                <h2 class="section-title">Riwayat hasil</h2>
                <p class="section-desc">Buka ulang output terakhir tanpa menjalankan ulang proses dari awal.</p>
            </div>
            <button type="button" class="btn-outline-secondary" data-history-clear>
                <i class="bi bi-trash3 me-1"></i>Hapus riwayat
            </button>
        </div>

        <div class="parlo-card">
            <div id="history-output" class="history-panel" data-history-list></div>
        </div>
    </section>

</div>

<script>
(function () {
    var shell = document.querySelector('.workspace-shell');
    if (!shell) return;
    var ids = ['text-tools', 'flashcards', 'citation', 'planner', 'history'];
    var tabs = [].slice.call(shell.querySelectorAll('.tool-tab'));

    function show(id) {
        shell.classList.add('is-tabbed');
        ids.forEach(function (i) {
            var sec = document.getElementById(i);
            if (sec) sec.classList.toggle('is-active', i === id);
        });
        tabs.forEach(function (t) {
            var on = t.getAttribute('href') === '#' + id;
            t.classList.toggle('active', on);
            if (on) t.setAttribute('aria-current', 'page'); else t.removeAttribute('aria-current');
        });
    }

    var first = location.hash.slice(1);
    show(ids.indexOf(first) > -1 ? first : ids[0]);

    // Hash lain (mis. #ai-chat-drawer) diabaikan agar tab tidak ter-reset
    window.addEventListener('hashchange', function () {
        var h = location.hash.slice(1);
        if (ids.indexOf(h) > -1) show(h);
    });

    [].forEach.call(shell.querySelectorAll('.result-panel'), function (panel) {
        // Bar kecil di atas panel hasil: tombol layar penuh untuk hasil yang panjang
        var bar = document.createElement('div');
        bar.className = 'result-bar';
        bar.innerHTML = '<span>Hasil</span><button type="button" class="result-fs"><i class="bi bi-arrows-fullscreen" aria-hidden="true"></i> Layar penuh</button>';
        panel.parentNode.insertBefore(bar, panel);
        bar.querySelector('button').addEventListener('click', function () {
            var p = bar.nextElementSibling;
            if (p && p.requestFullscreen) p.requestFullscreen();
        });

        // Jika hasil muncul saat tab lain aktif, pindah ke tab tersebut
        new MutationObserver(function () {
            var sec = panel.closest('section');
            if (sec && !sec.classList.contains('is-active')) location.hash = '#' + sec.id;
        }).observe(panel, { childList: true });
    });
})();
</script>

<script>
// Efek miring 3D pada kartu hero mengikuti kursor (dimatikan di layar sentuh / reduced motion)
(function () {
    var card = document.querySelector('.hero-workspace-map');
    var hero = document.querySelector('.hero-perspective-wrapper');
    if (!card || !hero) return;
    if (matchMedia('(prefers-reduced-motion: reduce)').matches || !matchMedia('(hover: hover)').matches) return;

    var frame = 0, ev = null;
    function clamp(v) { return Math.max(-1, Math.min(1, v)); }

    function apply() {
        frame = 0;
        var h = hero.getBoundingClientRect(), c = card.getBoundingClientRect();
        var nx = clamp((ev.clientX - (c.left + c.width / 2)) / (h.width / 2));
        var ny = clamp((ev.clientY - (c.top + c.height / 2)) / (h.height / 2));
        card.style.setProperty('--ry', (nx * 9).toFixed(2) + 'deg');
        card.style.setProperty('--rx', (-ny * 7).toFixed(2) + 'deg');
        card.style.setProperty('--sx', (-nx * 14).toFixed(1));
        card.style.setProperty('--sy', (-ny * 10).toFixed(1));
        card.style.setProperty('--mx', ((ev.clientX - c.left) / c.width * 100).toFixed(1) + '%');
        card.style.setProperty('--my', ((ev.clientY - c.top) / c.height * 100).toFixed(1) + '%');
    }

    hero.addEventListener('pointermove', function (e) {
        ev = e;
        card.classList.remove('is-leaving');
        if (!frame) frame = requestAnimationFrame(apply);
    });

    hero.addEventListener('pointerleave', function () {
        card.classList.add('is-leaving');
        ['--rx', '--ry', '--sx', '--sy', '--mx', '--my'].forEach(function (p) { card.style.removeProperty(p); });
    });
})();
</script>
@endsection