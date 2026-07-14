@extends('layouts.admin')

@section('title', 'Edit Event')
@section('page_title', 'Edit Event')

@section('content')

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="{{ route('admin.events.index') }}"
       style="width:36px;height:36px;border-radius:10px;background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-2);text-decoration:none;transition:all .2s;"
       onmouseover="this.style.background='var(--primary-light)';this.style.color='var(--primary)'"
       onmouseout="this.style.background='var(--bg)';this.style.color='var(--text-2)'">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="page-title mb-0">Edit Event</h1>
        <p class="page-subtitle mb-0">Perbarui detail kejuaraan: <strong>{{ $event->title }}</strong></p>
    </div>
</div>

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

<form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- SECTION 1: Info Dasar --}}
    <div class="card-admin p-4 mb-4">
        <div class="fw-bold text-dark mb-1" style="font-size:14px;">
            <i class="bi bi-info-circle me-2" style="color:var(--primary);"></i>Informasi Dasar
        </div>
        <div class="text-muted mb-4" style="font-size:12px;">Judul, kategori, dan tingkatan kejuaraan.</div>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label-admin">Judul Kejuaraan / Event <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control-admin w-100"
                       value="{{ old('title', $event->title) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Kategori Kompetisi</label>
                <input type="text" name="category" class="form-control-admin w-100"
                       value="{{ old('category', $event->category) }}"
                       placeholder="Desain Digital, Artificial Intelligence">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Grade Kejuaraan</label>
                <select name="grade" class="form-select-admin w-100">
                    <option value="GRADE A" {{ old('grade', $event->grade) === 'GRADE A' ? 'selected' : '' }}>GRADE A — Nasional / Internasional</option>
                    <option value="GRADE B" {{ old('grade', $event->grade) === 'GRADE B' ? 'selected' : '' }}>GRADE B — Regional / Wilayah</option>
                    <option value="GRADE C" {{ old('grade', $event->grade) === 'GRADE C' ? 'selected' : '' }}>GRADE C — Lokal / Internal Kampus</option>
                </select>
            </div>
        </div>
    </div>

    {{-- SECTION 2: Lokasi & Waktu --}}
    <div class="card-admin p-4 mb-4">
        <div class="fw-bold text-dark mb-1" style="font-size:14px;">
            <i class="bi bi-geo-alt me-2" style="color:var(--primary);"></i>Lokasi & Waktu Pelaksanaan
        </div>
        <div class="text-muted mb-4" style="font-size:12px;">Perbarui tempat dan jadwal event.</div>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label-admin">Nama Ruangan / Gedung</label>
                <input type="text" name="location" class="form-control-admin w-100"
                       value="{{ old('location', $event->location) }}"
                       placeholder="Aula Utama Kampus 3 UMBY">
            </div>
            <div class="col-md-4">
                <label class="form-label-admin">Kota Pelaksanaan</label>
                <input type="text" name="city" class="form-control-admin w-100"
                       value="{{ old('city', $event->city) }}"
                       placeholder="Yogyakarta">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control-admin w-100"
                       value="{{ old('start_date', $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('Y-m-d') : '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Tanggal Selesai</label>
                <input type="date" name="end_date" class="form-control-admin w-100"
                       value="{{ old('end_date', $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('Y-m-d') : '') }}">
            </div>
        </div>
    </div>

    {{-- SECTION 3: Penyelenggara --}}
    <div class="card-admin p-4 mb-4">
        <div class="fw-bold text-dark mb-1" style="font-size:14px;">
            <i class="bi bi-person-gear me-2" style="color:var(--primary);"></i>Penyelenggara & Kontak
        </div>
        <div class="text-muted mb-4" style="font-size:12px;">Pihak yang bertanggung jawab atas event ini.</div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-admin">Nama Penyelenggara</label>
                <input type="text" name="organizer" class="form-control-admin w-100"
                       value="{{ old('organizer', $event->organizer) }}"
                       placeholder="Himpunan Mahasiswa Sistem Informasi">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Nomor WhatsApp Resmi (Kontak Panitia)</label>
                <input type="text" name="contact" class="form-control-admin w-100"
                       value="{{ old('contact', $event->contact) }}"
                       placeholder="0812-3456-7890">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Biaya Pendaftaran (Rp) <span style="color:var(--text-3); font-weight:400;">— Isi 0 jika Gratis</span></label>
                <input type="number" name="registration_fee" class="form-control-admin w-100"
                       placeholder="Contoh: 50000"
                       min="0" value="{{ old('registration_fee', $event->registration_fee ?? 0) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Nomor WA Admin Pembayaran <span style="color:var(--text-3); font-weight:400;">— Untuk konfirmasi biaya</span></label>
                <input type="text" name="whatsapp_admin" class="form-control-admin w-100"
                       placeholder="628xxxxxxxxxx (format internasional)"
                       value="{{ old('whatsapp_admin', $event->whatsapp_admin) }}">
            </div>
        </div>
    </div>

    {{-- SECTION 4: Poster & Deskripsi --}}
    <div class="card-admin p-4 mb-4">
        <div class="fw-bold text-dark mb-1" style="font-size:14px;">
            <i class="bi bi-image me-2" style="color:var(--primary);"></i>Poster & Deskripsi
        </div>
        <div class="text-muted mb-4" style="font-size:12px;">Gambar dan keterangan lengkap kejuaraan.</div>

        {{-- Preview poster saat ini --}}
        @if($event->image)
        <div class="mb-3 d-flex align-items-center gap-3 p-3"
             style="background:var(--bg); border-radius:12px; border:1px solid var(--border);">
            <img src="{{ $event->image }}" alt="Poster Saat Ini"
                 style="width:64px; height:64px; object-fit:cover; border-radius:8px; flex-shrink:0;">
            <div>
                <div class="fw-semibold text-dark" style="font-size:13px;">Poster Saat Ini</div>
                <a href="{{ $event->image }}" target="_blank"
                   class="text-muted text-decoration-none" style="font-size:12px;">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Lihat gambar asli
                </a>
            </div>
        </div>
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-admin">Ganti Poster (Maks. 2MB)</label>
                <input type="file" name="image_file" class="form-control-admin w-100" accept="image/*"
                       style="padding:10px 16px;">
            </div>
            <div class="col-md-6">
                <label class="form-label-admin">Atau Ganti dengan URL Gambar</label>
                <input type="url" name="image_url" class="form-control-admin w-100"
                       placeholder="https://images.unsplash.com/..."
                       value="{{ old('image_url', str_starts_with($event->image ?? '', 'http') ? $event->image : '') }}">
            </div>
            <div class="col-12">
                <label class="form-label-admin">Deskripsi & Ketentuan Lomba</label>
                <textarea name="description" class="form-control-admin w-100" rows="6"
                          placeholder="Tuliskan detail ketentuan lomba, kriteria penilaian...">{{ old('description', $event->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3 justify-content-end">
        <a href="{{ route('admin.events.index') }}"
           style="padding:10px 24px; border-radius:30px; background:var(--bg); border:1px solid var(--border); color:var(--text-2); font-weight:600; font-size:14px; text-decoration:none;">
            Batal
        </a>
        <button type="submit" class="btn-primary-admin d-inline-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i> Simpan Perubahan
        </button>
    </div>
</form>

@endsection
