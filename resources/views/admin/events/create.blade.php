@extends('layouts.admin')

@section('title', 'Tambah Event Baru')
@section('page_title', 'Tambah Event Baru')

@section('content')

{{-- Back link + header --}}
<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('admin.events.index') }}"
       style="width:36px;height:36px;border-radius:10px;background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-2);text-decoration:none;transition:all .2s;"
       onmouseover="this.style.background='var(--primary-light)';this.style.color='var(--primary)'"
       onmouseout="this.style.background='var(--bg)';this.style.color='var(--text-2)'">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="page-title mb-0">Tambah Event Baru</h1>
        <p class="page-subtitle mb-0">Isi seluruh data kejuaraan untuk dipublikasikan.</p>
    </div>
</div>

{{-- Error Alert --}}
@if($errors->any())
<div class="alert-admin alert-danger-admin mb-4">
    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
    <div>
        <div class="fw-bold mb-1">Harap perbaiki kesalahan berikut:</div>
        <ul class="mb-0 ps-3" style="font-size:13px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- ── SECTION 1: Info Dasar ── --}}
    <div class="card-admin p-4 mb-4">
        <div class="fw-bold text-dark mb-1" style="font-size:14px;">
            <i class="bi bi-info-circle me-2" style="color:var(--primary);"></i>Informasi Dasar
        </div>
        <div class="text-muted mb-4" style="font-size:12px;">Judul, kategori, dan tingkatan kejuaraan.</div>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label-admin">Judul Kejuaraan / Event <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control-admin w-100"
                       placeholder="Contoh: NATIONAL UI/UX DESIGN CHAMPIONSHIP 2026"
                       value="{{ old('title') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Kategori Kompetisi</label>
                <input type="text" name="category" class="form-control-admin w-100"
                       placeholder="Contoh: Desain Digital, Artificial Intelligence"
                       value="{{ old('category') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Grade Kejuaraan</label>
                <select name="grade" class="form-select-admin w-100">
                    <option value="GRADE A" {{ old('grade') === 'GRADE A' ? 'selected' : '' }}>GRADE A — Nasional / Internasional</option>
                    <option value="GRADE B" {{ old('grade') === 'GRADE B' ? 'selected' : '' }}>GRADE B — Regional / Wilayah</option>
                    <option value="GRADE C" {{ old('grade') === 'GRADE C' ? 'selected' : '' }}>GRADE C — Lokal / Internal Kampus</option>
                </select>
            </div>
        </div>
    </div>

    {{-- ── SECTION 2: Lokasi & Waktu ── --}}
    <div class="card-admin p-4 mb-4">
        <div class="fw-bold text-dark mb-1" style="font-size:14px;">
            <i class="bi bi-geo-alt me-2" style="color:var(--primary);"></i>Lokasi & Waktu Pelaksanaan
        </div>
        <div class="text-muted mb-4" style="font-size:12px;">Tentukan tempat dan jadwal event.</div>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label-admin">Nama Ruangan / Gedung</label>
                <input type="text" name="location" class="form-control-admin w-100"
                       placeholder="Contoh: Aula Utama Kampus 3 UMBY"
                       value="{{ old('location') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label-admin">Kota Pelaksanaan</label>
                <input type="text" name="city" class="form-control-admin w-100"
                       placeholder="Yogyakarta"
                       value="{{ old('city') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control-admin w-100"
                       value="{{ old('start_date') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control-admin w-100"
                       value="{{ old('end_date') }}">
            </div>
        </div>
    </div>

    {{-- ── SECTION 3: Penyelenggara & Kontak ── --}}
    <div class="card-admin p-4 mb-4">
        <div class="fw-bold text-dark mb-1" style="font-size:14px;">
            <i class="bi bi-person-gear me-2" style="color:var(--primary);"></i>Penyelenggara & Kontak
        </div>
        <div class="text-muted mb-4" style="font-size:12px;">Pihak yang bertanggung jawab atas event ini.</div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-admin">Nama Penyelenggara</label>
                <input type="text" name="organizer" class="form-control-admin w-100"
                       placeholder="Contoh: Himpunan Mahasiswa Sistem Informasi"
                       value="{{ old('organizer') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Nomor WhatsApp Resmi (Kontak Panitia)</label>
                <input type="text" name="contact" class="form-control-admin w-100"
                       placeholder="0812-3456-7890"
                       value="{{ old('contact') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Biaya Pendaftaran (Rp) <span style="color:var(--text-3); font-weight:400;">— Isi 0 jika Gratis</span></label>
                <input type="number" name="registration_fee" class="form-control-admin w-100"
                       placeholder="Contoh: 50000"
                       min="0" value="{{ old('registration_fee', 0) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Nomor WA Admin Pembayaran <span style="color:var(--text-3); font-weight:400;">— Untuk konfirmasi biaya</span></label>
                <input type="text" name="whatsapp_admin" class="form-control-admin w-100"
                       placeholder="628xxxxxxxxxx (format internasional)"
                       value="{{ old('whatsapp_admin') }}">
            </div>
        </div>
    </div>

    {{-- ── SECTION 4: Poster & Deskripsi ── --}}
    <div class="card-admin p-4 mb-4">
        <div class="fw-bold text-dark mb-1" style="font-size:14px;">
            <i class="bi bi-image me-2" style="color:var(--primary);"></i>Poster & Deskripsi
        </div>
        <div class="text-muted mb-4" style="font-size:12px;">Gambar dan keterangan lengkap kejuaraan.</div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-admin">Unggah Poster (Maks. 2MB)</label>
                <input type="file" name="image_file" class="form-control-admin w-100" accept="image/*"
                       style="padding:10px 16px;">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Atau Gunakan URL Gambar</label>
                <input type="url" name="image_url" class="form-control-admin w-100"
                       placeholder="https://images.unsplash.com/..."
                       value="{{ old('image_url') }}">
            </div>
            <div class="col-12">
                <label class="form-label-admin">Deskripsi & Ketentuan Lomba</label>
                <textarea name="description" class="form-control-admin w-100" rows="6"
                          placeholder="Tuliskan detail ketentuan lomba, kriteria penilaian, dan hak-hak yang didapatkan peserta...">{{ old('description') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="d-flex gap-3 justify-content-end">
        <a href="{{ route('admin.events.index') }}"
           style="padding:10px 24px; border-radius:30px; background:var(--bg); border:1px solid var(--border); color:var(--text-2); font-weight:600; font-size:14px; text-decoration:none; transition:all .2s;">
            Batal
        </a>
        <button type="submit" class="btn-primary-admin d-inline-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i> Simpan Event
        </button>
    </div>
</form>

@endsection
