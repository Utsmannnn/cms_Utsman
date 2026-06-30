@extends('layouts.main')

@section('title', 'Pusat Bantuan & Informasi - EventFTI')

@section('custom_css')
<style>
    .faq-layout-container { max-width: 1220px; margin: 0 auto; padding-left: 24px; padding-right: 24px; }
    .faq-hero {
        background: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.95)), url('https://images.unsplash.com/photo-1557200134-90327ee9fafa?q=80&w=1920&auto=format&fit=crop') no-repeat center center/cover;
        border-radius: 32px; padding: 80px 60px; color: white; margin-top: 40px; margin-bottom: 60px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .faq-search-box { position: relative; max-width: 700px; margin-top: 30px; z-index: 20; }
    .faq-search-box .form-control { padding: 20px 24px 20px 54px; font-size: 18px; border-radius: 16px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    .faq-search-box .search-icon { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); font-size: 22px; color: #64748b; z-index: 10; }
    
    /* Dropdown Rekomendasi Pencarian */
    .search-dropdown {
        position: absolute; top: 100%; left: 0; right: 0; background: #ffffff; border-radius: 16px; 
        box-shadow: 0 15px 40px rgba(0,0,0,0.15); margin-top: 10px; max-height: 350px; overflow-y: auto; 
        z-index: 1050; display: none; text-align: left; border: 1px solid #e2e8f0;
    }
    .search-dropdown-item {
        padding: 16px 24px; border-bottom: 1px solid #f8fafc; cursor: pointer; color: #334155; 
        font-weight: 500; display: flex; align-items: center; gap: 14px; transition: all 0.2s;
    }
    .search-dropdown-item:last-child { border-bottom: none; }
    .search-dropdown-item:hover { background-color: #f8fafc; color: #0d6efd; }
    .search-dropdown-item i { color: #94a3b8; font-size: 18px; }
    .search-dropdown-item:hover i { color: #0d6efd; }
    
    /* Tombol WhatsApp di dalam Dropdown */
    .wa-fallback-item { background-color: #f0fdf4 !important; color: #166534 !important; }
    .wa-fallback-item i { color: #16a34a !important; }
    .wa-fallback-item:hover { background-color: #dcfce7 !important; }

    .custom-accordion .accordion-item { border: none; border-bottom: 1px solid #e2e8f0; background: transparent; margin-bottom: 5px; }
    .custom-accordion .accordion-button { font-weight: 600; font-size: 17px; color: #1e293b; background: transparent; padding: 24px 10px; box-shadow: none !important; }
    .custom-accordion .accordion-button:not(.collapsed) { color: #0d6efd; background: transparent; }
    .custom-accordion .accordion-body { padding: 0 10px 30px 10px; color: #475569; font-size: 15px; line-height: 1.8; }
    
    #faqFallback { display: none; background-color: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 24px; padding: 40px; text-align: center; margin-top: 20px; }
</style>
@endsection

@section('content')

@php
    $newsData = [
        1 => [
            'title' => 'Jadwal Pendaftaran dan Pelaksanaan Kompetisi Internal FTI Periode I',
            'date' => '26 Juni 2026',
            'desc' => 'Pendaftaran kompetisi akademik internal mahasiswa lingkungan kampus UMBY telah resmi dibuka.',
            'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=600',
            'content' => 'Pendaftaran kompetisi akademik internal mahasiswa lingkungan kampus UMBY telah resmi dibuka. Mahasiswa diharapkan segera menyiapkan dokumen berupa KTM dan surat pernyataan orisinalitas karya.'
        ],
        2 => [
            'title' => 'Jadwal Ujian Sertifikasi Internasional (Oracle & Cisco) Tahun 2026',
            'date' => '25 Juni 2026',
            'desc' => 'Informasi pelaksanaan sertifikasi profesional tingkat internasional zona Jawa Tengah.',
            'image' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=600',
            'content' => 'Informasi pelaksanaan sertifikasi profesional tingkat internasional zona Jawa Tengah resmi dirilis. Ujian akan dilaksanakan di Lab Jaringan FTI UMBY.'
        ],
        3 => [
            'title' => 'Jadwal Penyesuaian/Susulan Praktikum Tambahan Mahasiswa FTI',
            'date' => '24 Juni 2026',
            'desc' => 'Bagi kelompok kelas yang mengalami kendala teknis pada minggu lalu, jadwal susulan telah diterbitkan.',
            'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=600',
            'content' => 'Bagi kelompok kelas yang mengalami kendala teknis (pemadaman server) pada minggu lalu, jadwal praktikum susulan telah resmi diterbitkan oleh laboratorium.'
        ]
    ];

    $newsId = request('news_id');
@endphp

@if($newsId && isset($newsData[$newsId]))
    <!-- HALAMAN DETAIL BERITA -->
    <div class="container py-5" style="max-width: 900px;">
        <a href="{{ url('/informasi') }}" class="text-decoration-none text-muted mb-4 d-inline-block fw-bold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pusat Informasi
        </a>
        <img src="{{ $newsData[$newsId]['image'] }}" class="img-fluid rounded-4 mb-4 shadow-sm" style="width: 100%; height: 450px; object-fit: cover;">
        <h1 class="fw-bold mb-3" style="font-size: 2.5rem; letter-spacing: -1px;">{{ $newsData[$newsId]['title'] }}</h1>
        <p class="text-primary fw-bold mb-4"><i class="bi bi-calendar-event me-2"></i> {{ $newsData[$newsId]['date'] }}</p>
        <hr class="mb-5 border-light">
        <div class="fs-5 text-dark" style="line-height: 1.9;">
            {{ $newsData[$newsId]['content'] }}
        </div>
    </div>
@else
    <!-- HALAMAN UTAMA INFORMASI & FAQ -->
    <div class="bg-white pb-5">
        <div class="faq-layout-container">
            
            <div class="faq-hero text-center d-flex flex-column align-items-center">
                <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold mb-4 small" style="letter-spacing: 1px;">PUSAT BANTUAN</span>
                <h1 class="fw-bold mb-3" style="font-size: 52px; letter-spacing: -1px;">Bagaimana kami bisa membantu<br>EventFTI?</h1>
                <p class="fs-5 text-white-50">Cari jawaban, panduan, dan regulasi pendaftaran untuk menggunakan portal EventFTI.</p>
                
                <div class="faq-search-box text-start w-100">
                    <i class="bi bi-search search-icon"></i>
                    <!-- Input dengan id khusus -->
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari pertanyaan... (misal: pendaftaran, biaya, absen)" autocomplete="off">
                    
                    <!-- Kotak Dropdown -->
                    <div id="searchDropdown" class="search-dropdown"></div>
                </div>
            </div>

            <!-- FAQ LIST -->
            <div class="row justify-content-center mb-5 pb-4">
                <div class="col-lg-10">
                    <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                        <i class="bi bi-question-circle-fill text-primary me-2"></i> Pertanyaan Sering Diajukan (FAQ)
                    </h5>
                    
                    <div class="accordion custom-accordion" id="faqAccordion">
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Bagaimana langkah-langkah mendaftar kejuaraan?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Pendaftaran dapat dilakukan melalui menu <strong>Kejuaraan</strong>. Pilih kompetisi yang sedang berstatus "Pendaftaran Dibuka", klik <strong>Cek Detail</strong>, lalu tekan tombol <strong>Daftar Sekarang Juga</strong>. Isi form data diri dengan lengkap dan unggah berkas yang diminta.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Berapa biaya pendaftaran untuk mengikuti event ini?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Biaya pendaftaran bervariasi. Untuk kompetisi internal (Grade B/C) biasanya <strong>Gratis</strong> bagi mahasiswa FTI UMBY. Untuk kompetisi Nasional (Grade A), biaya pendaftaran tertera di Dokumen Panduan PDF yang bisa Anda unduh di halaman detail masing-masing event.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Ke mana saya harus melakukan konfirmasi pembayaran?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Setelah mengisi form pendaftaran di website, Anda wajib melakukan konfirmasi dengan mengirimkan bukti transfer ke WhatsApp Admin Resmi di nomor <strong>+6282137739897</strong>.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    Apakah boleh mendaftar lebih dari satu cabang perlombaan?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Ya, satu peserta/tim diperbolehkan mendaftar di cabang perlombaan yang berbeda, selama jadwal *Technical Meeting* (TM) dan pelaksanaan perlombaannya tidak bentrok.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    Apa saja berkas yang wajib diunggah saat pendaftaran?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Berkas wajib yang umumnya diminta adalah scan <strong>Kartu Tanda Mahasiswa (KTM)</strong> atau Surat Keterangan Mahasiswa Aktif. Beberapa lomba khusus mungkin meminta proposal atau portofolio awal.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FALLBACK BAWAH -->
                    <div id="faqFallback">
                        <div class="mb-3"><i class="bi bi-emoji-frown text-muted" style="font-size: 40px;"></i></div>
                        <h4 class="fw-bold text-dark mb-2">Jawaban tidak ditemukan</h4>
                        <p class="text-muted mb-4">Kami tidak dapat menemukan jawaban otomatis terkait "<strong id="typedQuery">...</strong>". Jangan khawatir, Admin kami siap membantu Anda secara langsung!</p>
                        <a href="#" id="waFallbackBtn" target="_blank" class="btn btn-success rounded-pill fw-bold px-4 py-3 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #25D366; border-color: #25D366;">
                            <i class="bi bi-whatsapp fs-5"></i> Tanyakan Langsung via WhatsApp Admin
                        </a>
                    </div>
                </div>
            </div>

            <!-- BERITA LENGKAP -->
            <div class="mt-5 pt-5 border-top">
                <h3 class="fw-bold text-dark mb-4">Berita & Pengumuman Lengkap</h3>
                <div class="row g-4">
                    @foreach($newsData as $id => $item)
                    <div class="col-md-4">
                        <div class="card h-100 border border-light shadow-sm rounded-4 overflow-hidden">
                            <img src="{{ $item['image'] }}" alt="Cover Berita" style="height: 180px; object-fit: cover; width: 100%;">
                            <div class="card-body p-4 d-flex flex-column">
                                <span class="text-primary small fw-bold mb-2"><i class="bi bi-calendar-event me-1"></i> {{ $item['date'] }}</span>
                                <h5 class="fw-bold text-dark mb-3">{{ $item['title'] }}</h5>
                                <p class="text-muted small mb-4" style="line-height: 1.6;">{{ $item['desc'] }}</p>
                                <a href="{{ url('/informasi?news_id='.$id) }}" class="mt-auto fw-bold text-primary text-decoration-none">
                                    Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
@endif

<!-- MODAL POPUP JAWABAN -->
<div class="modal fade" id="answerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold text-primary" id="answerModalTitle">Jawaban</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body fs-6 text-secondary pt-3" id="answerModalBody" style="line-height: 1.8;">
        ...
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- ======================================================== -->
<!-- SCRIPT PENCARIAN (Dipindahkan ke dalam body agar PASTI JALAN) -->
<!-- ======================================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const extendedDatabase = [
        { q: "Bagaimana langkah-langkah mendaftar kejuaraan?", a: "Pendaftaran dapat dilakukan melalui menu Kejuaraan. Pilih event, klik Cek Detail, dan tekan Daftar Sekarang Juga." },
        { q: "Berapa biaya pendaftaran untuk mengikuti event ini?", a: "Biaya bervariasi. Event internal umumnya Gratis, event Nasional berbayar (cek PDF detail lomba)." },
        { q: "Ke mana saya harus melakukan konfirmasi pembayaran?", a: "Konfirmasi dikirim via WhatsApp Admin di +6282137739897." },
        { q: "Apakah boleh mendaftar lebih dari satu cabang perlombaan?", a: "Boleh, selama jadwal Technical Meeting dan pelaksanaan lombanya tidak bentrok." },
        { q: "Apa saja berkas yang wajib diunggah saat pendaftaran?", a: "Scan Kartu Tanda Mahasiswa (KTM) atau surat aktif. Lomba tertentu meminta file presentasi/proposal." },
        { q: "Apakah panitia menyediakan penginapan untuk peserta luar kota?", a: "Saat ini panitia tidak menyediakan fasilitas penginapan. Namun, Admin kami dapat merekomendasikan daftar penginapan terdekat." },
        { q: "Apakah lomba ini ada batasan semesternya?", a: "Secara umum tidak ada batasan semester, asalkan Anda berstatus mahasiswa aktif dan memiliki KTM yang berlaku." },
        { q: "Bagaimana format penamaan file saat unggah karya?", a: "Format penamaan file biasanya NamaTim_KategoriLomba. Namun, pastikan Anda membaca panduan spesifik (Rulebook PDF)." },
        { q: "Apakah boleh menggunakan KTM digital?", a: "Sangat diperbolehkan, selama tangkapan layar jelas terbaca dan menampilkan foto diri Anda." },
        { q: "Kapan E-Sertifikat dibagikan?", a: "E-Sertifikat dibagikan digital maksimal 7 hari kerja setelah penutupan (Closing Ceremony)." }
    ];

    const searchInput = document.getElementById('searchInput');
    const searchDropdown = document.getElementById('searchDropdown');
    const faqFallback = document.getElementById('faqFallback');
    const typedQuery = document.getElementById('typedQuery');
    const waFallbackBtn = document.getElementById('waFallbackBtn');
    const accordionItems = document.querySelectorAll('.faq-item');
    let answerModal;

    if(searchInput) {
        searchInput.addEventListener('input', function() {
            let val = this.value.toLowerCase().trim();
            searchDropdown.innerHTML = ''; 
            
            if (val === '') {
                searchDropdown.style.display = 'none';
                faqFallback.style.display = 'none';
                accordionItems.forEach(item => item.style.display = 'block');
                return;
            }

            let matches = extendedDatabase.filter(item => item.q.toLowerCase().includes(val));
            let visibleMatches = 0;
            
            accordionItems.forEach(function(item) {
                if (item.innerText.toLowerCase().includes(val)) {
                    item.style.display = 'block';
                    visibleMatches++;
                } else {
                    item.style.display = 'none';
                }
            });

            searchDropdown.style.display = 'block';

            if (matches.length > 0) {
                faqFallback.style.display = 'none';
                matches.forEach((match) => {
                    let div = document.createElement('div');
                    div.className = 'search-dropdown-item';
                    div.innerHTML = `<i class="bi bi-search"></i> <span>${match.q}</span>`;
                    
                    div.onclick = function() {
                        searchInput.value = match.q; 
                        searchDropdown.style.display = 'none'; 
                        
                        if (!answerModal) {
                            answerModal = new bootstrap.Modal(document.getElementById('answerModal'));
                        }
                        document.getElementById('answerModalTitle').innerText = match.q;
                        document.getElementById('answerModalBody').innerHTML = match.a;
                        answerModal.show();
                    };
                    searchDropdown.appendChild(div);
                });
            } else {
                faqFallback.style.display = 'block';
                typedQuery.innerText = this.value;
                
                let waMsg = "Halo Admin EventFTI, saya ingin bertanya terkait: *" + this.value + "*. Mohon bantuannya.";
                let waLink = "https://api.whatsapp.com/send?phone=6282137739897&text=" + encodeURIComponent(waMsg);
                
                waFallbackBtn.href = waLink;

                let div = document.createElement('div');
                div.className = 'search-dropdown-item wa-fallback-item';
                div.innerHTML = `<i class="bi bi-whatsapp"></i> <span>Tanyakan "${this.value}" via WhatsApp</span>`;
                div.onclick = function() {
                    window.open(waLink, '_blank');
                    searchDropdown.style.display = 'none';
                };
                searchDropdown.appendChild(div);
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (searchInput && !searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
            searchDropdown.style.display = 'none';
        }
    });
});
</script>
@endsection