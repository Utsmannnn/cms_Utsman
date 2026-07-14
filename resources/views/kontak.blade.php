@extends('layouts.main')

@section('title', 'Hubungi Kami - EventFTI')

@section('custom_css')
<style>
    :root {
        --primary: #2563EB;
        --primary-dark: #1D4ED8;
        --primary-light: #EFF6FF;
        --accent: #2563EB;
        --text-1: #0F172A;
        --text-2: #475569;
        --border: #E2E8F0;
        --radius-card: 20px;
        --radius-input: 12px;
        --shadow-premium: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .contact-layout-container {
        max-width: 1220px;
        margin: 0 auto;
        padding-left: 24px;
        padding-right: 24px;
    }

    /* Styling Header */
    .contact-hero {
        background: linear-gradient(135deg, #F8FAFC 0%, var(--primary-light) 100%);
        border-radius: 32px;
        padding: 60px 40px;
        text-align: center;
        margin-top: 40px;
        margin-bottom: 60px;
        border: 1px solid var(--border);
    }

    /* Styling Kartu Info */
    .info-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        padding: 30px 24px;
        text-align: center;
        height: 100%;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(37, 99, 235, 0.08);
        border-color: #BFDBFE;
    }
    .info-icon-wrapper {
        width: 64px;
        height: 64px;
        background-color: var(--primary-light);
        color: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin: 0 auto 20px auto;
    }

    /* Styling Form */
    .custom-form-control {
        background-color: #FAFBFC;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-input);
        padding: 14px 20px;
        font-size: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.2s;
    }
    .custom-form-control:focus {
        background-color: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    .form-label {
        font-weight: 700;
        color: var(--text-2);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    /* Styling Map Container */
    .map-container {
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-premium);
    }
</style>
@endsection

@section('content')
<div class="bg-white pb-5">
    <div class="contact-layout-container">
        
        <!-- HEADER -->
        <div class="contact-hero">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-3 small" style="letter-spacing: 1px;">LAYANAN DUKUNGAN</span>
            <h1 class="fw-bold text-dark mb-3" style="font-size: 42px; letter-spacing: -1px;">Hubungi Tim EventFTI</h1>
            <p class="text-muted fs-5 mb-0 mx-auto" style="max-width: 600px;">
                Punya kendala teknis, pertanyaan regulasi, atau tawaran kerja sama? Silakan hubungi sekretariat kami melalui jalur di bawah ini.
            </p>
        </div>

        <!-- KARTU INFO KONTAK (GRID 3 KOLOM) -->
        <div class="row g-4 mb-5 pb-4 border-bottom">
            <!-- Kartu Alamat -->
            <div class="col-lg-4 col-md-6">
                <div class="info-card">
                    <div class="info-icon-wrapper"><i class="bi bi-geo-alt-fill"></i></div>
                    <h5 class="fw-bold text-dark mb-2">Sekretariat FTI</h5>
                    <p class="text-muted small mb-4" style="line-height: 1.6;">
                        Kampus 3 Universitas Mercu Buana Yogyakarta.<br>
                        Jl. Ring Road Utara, Condongcatur, Depok, Sleman.
                    </p>
                    <a href="#map-section" class="fw-bold text-primary text-decoration-none small">Lihat di Peta <i class="bi bi-arrow-down ms-1"></i></a>
                </div>
            </div>

            <!-- Kartu WhatsApp -->
            <div class="col-lg-4 col-md-6">
                <div class="info-card">
                    <div class="info-icon-wrapper" style="background-color: #dcfce7; color: #16a34a;"><i class="bi bi-whatsapp"></i></div>
                    <h5 class="fw-bold text-dark mb-2">Hotline Support</h5>
                    <p class="text-muted small mb-4" style="line-height: 1.6;">
                        Tim admin kami siap membantu Anda melalui pesan WhatsApp selama jam operasional kerja.
                    </p>
                    <a href="https://api.whatsapp.com/send?phone=6282137739897&text=Halo%20Admin%20EventFTI,%20saya%20butuh%20bantuan." target="_blank" class="fw-bold text-success text-decoration-none small">Chat Sekarang <i class="bi bi-box-arrow-up-right ms-1"></i></a>
                </div>
            </div>

            <!-- Kartu Email -->
            <div class="col-lg-4 col-md-12">
                <div class="info-card">
                    <div class="info-icon-wrapper" style="background-color: #fee2e2; color: #dc2626;"><i class="bi bi-envelope-paper-fill"></i></div>
                    <h5 class="fw-bold text-dark mb-2">Email Institusi</h5>
                    <p class="text-muted small mb-4" style="line-height: 1.6;">
                        Untuk keperluan administrasi persuratan, pengiriman proposal, dan kolaborasi sponsorship.
                    </p>
                    <a href="mailto:support@eventfti.id" class="fw-bold text-danger text-decoration-none small">support@eventfti.id <i class="bi bi-envelope ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- FORMULIR & PETA (GRID 2 KOLOM) -->
        <div class="row g-5 mt-2" id="map-section">
            
            <!-- KOLOM KIRI: FORMULIR -->
            <div class="col-lg-6">
                <div class="pe-lg-4">
                    <h3 class="fw-bold text-dark mb-2">Kirim Pesan Langsung</h3>
                    <p class="text-muted small mb-4">Isi formulir di bawah ini dan tim kami akan membalas ke alamat email Anda dalam 1x24 jam.</p>
                    
                    <!-- FORMULIR KONTAK -->
                    <!-- Gunakan Formspree untuk mengirim langsung ke utsmannur101@gmail.com -->
                    <form id="contactForm" action="https://formspree.io/f/mlgylpko" method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <!-- Tambahkan atribut name="" agar data terbaca di email -->
                                <input type="text" name="Nama Lengkap" class="form-control custom-form-control" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Alamat Email</label>
                                <input type="email" name="Email Pengirim" class="form-control custom-form-control" placeholder="nama@email.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori Pertanyaan</label>
                            <select name="Kategori" class="form-select custom-form-control" required>
                                <option value="" selected disabled>-- Pilih Kategori --</option>
                                <option value="Kendala Pendaftaran">Kendala Pendaftaran</option>
                                <option value="Konfirmasi Pembayaran">Konfirmasi Pembayaran</option>
                                <option value="Penerbitan E-Sertifikat">Penerbitan E-Sertifikat</option>
                                <option value="Kerja Sama & Sponsorship">Kerja Sama & Sponsorship</option>
                                <option value="Pertanyaan Lainnya">Pertanyaan Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Isi Pesan Detail</label>
                            <textarea name="Isi Pesan" class="form-control custom-form-control" rows="5" placeholder="Tuliskan pesan, pertanyaan, atau keluhan Anda secara detail di sini..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm" id="btnSubmit">
                            <i class="bi bi-send-fill me-2"></i> Kirim Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>

            <!-- KOLOM KANAN: PETA & INFO OPERASIONAL -->
            <div class="col-lg-6">
                <div class="map-container mb-4">
                    <!-- Google Maps Iframe UMBY Kampus 3 -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.2842417937397!2d110.39572971525791!3d-7.759600179093867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a599bd3bdc4ef%3A0x6f1714b0c4544586!2sUniversitas%20Mercu%20Buana%20Yogyakarta%20Kampus%203!5e0!3m2!1sid!2sid!4v1687900000000!5m2!1sid!2sid" width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                <!-- Info Operasional Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-light p-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Jam Operasional Kepanitiaan</h6>
                    
                    <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                        <span class="text-secondary small fw-medium">Senin - Jumat</span>
                        <span class="text-dark small fw-bold">08:00 - 16:00 WIB</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                        <span class="text-secondary small fw-medium">Sabtu</span>
                        <span class="text-dark small fw-bold">09:00 - 13:00 WIB</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary small fw-medium">Minggu & Libur Nasional</span>
                        <span class="text-danger small fw-bold">Tutup</span>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <h6 class="fw-bold text-dark mb-2 small">Media Sosial Resmi</h6>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-youtube"></i></a>
                            <a href="#" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-browser-chrome"></i></a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- ======================================================== -->
<!-- MODAL POP-UP KEBERHASILAN -->
<!-- ======================================================== -->
<div class="modal fade" id="successContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg text-center">
            <div class="modal-body p-5">
                <div class="text-success mb-4" style="font-size: 5rem; line-height: 1;">
                    <i class="bi bi-envelope-check-fill"></i>
                </div>
                <h3 class="fw-bold text-dark mb-3">Pesan Berhasil Terkirim!</h3>
                <p class="text-secondary mb-4 fs-6" style="line-height: 1.6;">
                    Terima kasih telah menghubungi EventFTI. Pesan Anda telah diteruskan ke email <strong>utsmannur101@gmail.com</strong>. Tim kami akan segera membalasnya.
                </p>
                <button type="button" class="btn btn-primary rounded-pill w-100 fw-bold py-3" data-bs-dismiss="modal">
                    Tutup Jendela Ini
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- SCRIPT PENGENDALI FORM MENCEGAH ERROR & MUNCULKAN POPUP -->
<!-- ======================================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const btnSubmit = document.getElementById('btnSubmit');

    contactForm.addEventListener('submit', function(event) {
        event.preventDefault(); // Menghentikan reload halaman agar tidak terjadi error POST Laravel
        
        // Ubah tombol menjadi loading
        const originalBtnText = btnSubmit.innerHTML;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Mengirim...';
        btnSubmit.disabled = true;

        // Ambil data form
        const formData = new FormData(contactForm);

        // Kirim data ke Formspree di latar belakang (AJAX)
        fetch(contactForm.action, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                // Jika berhasil, munculkan Modal Pop-up Sukses
                var successModal = new bootstrap.Modal(document.getElementById('successContactModal'));
                successModal.show();
                
                // Kosongkan isian form
                contactForm.reset();
            } else {
                alert("Maaf, terjadi kesalahan saat mengirim pesan.");
            }
        }).catch(error => {
            alert("Terjadi kesalahan jaringan.");
        }).finally(() => {
            // Kembalikan tombol ke keadaan semula
            btnSubmit.innerHTML = originalBtnText;
            btnSubmit.disabled = false;
        });
    });
});
</script>
@endsection