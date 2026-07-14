@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page_title', 'Dashboard Utama')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Ringkasan Sistem</h1>
        <p class="page-subtitle">Pantau aktivitas dan status event secara real-time.</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-admin mb-0">
            <li class="breadcrumb-item"><a href="#">Admin</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div>

{{-- ── STAT CARDS ── --}}
@if($pendingAdmins->count() > 0)
<div class="alert-admin alert-warning-admin mb-4 d-block p-4" style="background: #FFFBEB; border: 1px solid #FDE68A; color: #B45309; border-radius: var(--radius-card); box-shadow: var(--shadow-card);">
    <div class="d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-shield-fill-exclamation fs-4 text-warning"></i>
        <div class="fw-bold text-dark" style="font-size:16px;">Konfirmasi Pendaftaran Admin Baru ({{ $pendingAdmins->count() }})</div>
    </div>
    <p class="small text-muted mb-4">Pengguna berikut mendaftar sebagai administrator dan memerlukan persetujuan Anda sebelum mereka dapat mengakses dashboard.</p>
    
    <div class="table-responsive rounded-3 bg-white border">
        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
            <thead>
                <tr class="table-light">
                    <th class="ps-3 py-2 text-muted">Nama</th>
                    <th class="py-2 text-muted">Email</th>
                    <th class="py-2 text-muted">Waktu Daftar</th>
                    <th class="pe-3 py-2 text-end text-muted">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingAdmins as $pAdmin)
                <tr>
                    <td class="ps-3 py-3 fw-bold text-dark">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:28px; height:28px; border-radius:50%; background:#EFF6FF; color:#2563EB; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:12px;">
                                {{ strtoupper(substr($pAdmin->name, 0, 1)) }}
                            </div>
                            <span>{{ $pAdmin->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 text-muted">{{ $pAdmin->email }}</td>
                    <td class="py-3 text-muted">
                        {{ $pAdmin->created_at->format('d M Y, H:i') }} WIB
                    </td>
                    <td class="pe-3 py-3 text-end">
                        <div class="d-flex gap-2 justify-content-end">
                            <form action="{{ route('admin.users.approve', $pAdmin->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-sm fw-bold text-white" style="background:#059669; border-radius:20px; font-size:12px; padding:5px 14px; border:none; cursor:pointer;">
                                    <i class="bi bi-check-lg me-1"></i> Setujui
                                </button>
                            </form>
                            <form action="{{ route('admin.users.reject', $pAdmin->id) }}" method="POST" class="m-0" onsubmit="return confirm('Tolak dan hapus pendaftaran admin {{ $pAdmin->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm fw-bold text-white" style="background:#DC2626; border-radius:20px; font-size:12px; padding:5px 14px; border:none; cursor:pointer;">
                                    <i class="bi bi-x-lg me-1"></i> Tolak
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="row g-4 mb-5">

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#EFF6FF;">
                <i class="bi bi-trophy-fill" style="color:#2563EB;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $totalEvents }}</div>
                <div class="stat-label">Total Event</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#EFF6FF;">
                <i class="bi bi-hourglass-split" style="color:#2563EB;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $needVerification }}</div>
                <div class="stat-label">Perlu Verifikasi</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ECFDF5;">
                <i class="bi bi-people-fill" style="color:#059669;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $activeParticipants }}</div>
                <div class="stat-label">Peserta Aktif</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#F0FDF4;">
                <i class="bi bi-wallet2" style="color:#10B981;"></i>
            </div>
            <div>
                <div class="stat-value" style="font-size:20px;">{{ $totalIncomeFormatted }}</div>
                <div class="stat-label">Estimasi Pemasukan</div>
            </div>
        </div>
    </div>

</div>

{{-- ── TABEL PENDAFTAR TERBARU ── --}}
<div class="card-admin overflow-hidden">
    <div class="d-flex align-items-center justify-content-between px-4 py-3"
         style="border-bottom:1px solid var(--border);">
        <div>
            <div class="fw-bold text-dark" style="font-size:15px;">Pendaftar Terbaru</div>
            <div class="text-muted" style="font-size:12px;">Menunggu verifikasi berkas KTM</div>
        </div>
        <a href="{{ route('admin.participants.index') }}"
           class="btn-primary-admin" style="padding:8px 18px; font-size:13px;">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID REG</th>
                    <th>Nama Peserta</th>
                    <th>Event Kejuaraan</th>
                    <th>Tanggal Daftar</th>
                    <th>Status Berkas</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestRegistrations as $row)
                <tr>
                    <td class="ps-4">
                        <span class="fw-bold text-dark" style="font-size:13px;">#REG-{{ str_pad($row->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td>
                        <div class="fw-bold text-dark" style="font-size:14px;">{{ $row->member->name ?? 'N/A' }}</div>
                        <div class="text-muted" style="font-size:12px;">ID: {{ $row->member_id }}</div>
                    </td>
                    <td>
                        <span class="fw-semibold" style="font-size:13px; color:var(--primary);">
                            {{ $row->event->title ?? 'N/A' }}
                        </span>
                    </td>
                    <td>
                        <span class="text-muted" style="font-size:13px;">
                            {{ $row->created_at->format('d M Y') }}
                        </span>
                        <div class="text-muted" style="font-size:11px;">{{ $row->created_at->format('H:i') }} WIB</div>
                    </td>
                    <td>
                        @if($row->status === 'Menunggu Verifikasi')
                            <span class="badge-status badge-pending">
                                <i class="bi bi-clock-fill"></i> Menunggu
                            </span>
                        @elseif($row->status === 'Berkas Valid')
                            <span class="badge-status badge-valid">
                                <i class="bi bi-check-circle-fill"></i> Valid
                            </span>
                        @else
                            <span class="badge-status badge-invalid">
                                <i class="bi bi-x-circle-fill"></i> Tidak Valid
                            </span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.participants.index') }}"
                           class="btn btn-sm fw-semibold"
                           style="background:var(--primary-light); color:var(--primary); border-radius:8px; font-size:12px; padding:6px 14px;">
                            Review
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted mb-2"><i class="bi bi-inbox fs-2"></i></div>
                        <div class="fw-semibold text-muted">Belum ada pendaftar baru</div>
                        <div class="text-muted small">Semua berkas sudah diverifikasi</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection