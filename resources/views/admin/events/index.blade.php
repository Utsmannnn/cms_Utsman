@extends('layouts.admin')

@section('title', 'Manajemen Event')
@section('page_title', 'Data Kejuaraan')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Event</h1>
        <p class="page-subtitle">Kelola daftar kejuaraan dan kompetisi FTI.</p>
    </div>
    <a href="{{ route('admin.events.create') }}" class="btn-primary-admin d-inline-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Tambah Event Baru
    </a>
</div>

<div class="card-admin overflow-hidden">
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="width:80px;">POSTER</th>
                    <th>JUDUL EVENT</th>
                    <th>KATEGORI</th>
                    <th>LOKASI</th>
                    <th>TANGGAL</th>
                    <th>GRADE & STATUS</th>
                    <th class="text-end pe-4">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                @php
                    $today = now()->startOfDay();
                    $startDate = $event->start_date ? \Carbon\Carbon::parse($event->start_date)->startOfDay() : null;
                    
                    if (!$startDate) {
                        $statusText = 'Ditutup';
                        $statusBg = '#FEF2F2';
                        $statusColor = '#DC2626';
                        $statusIcon = 'bi-x-circle-fill';
                    } else {
                        $tglBukaMinus7 = $startDate->copy()->subDays(7);
                        if ($today->gt($startDate)) {
                            $statusText = 'Pendaftaran Ditutup';
                            $statusBg = '#F1F5F9';
                            $statusColor = '#64748B';
                            $statusIcon = 'bi-lock-fill';
                        } elseif ($today->gt($tglBukaMinus7) && $today->lte($startDate)) {
                            $statusText = 'Pendaftaran Dibuka';
                            $statusBg = '#ECFDF5';
                            $statusColor = '#059669';
                            $statusIcon = 'bi-play-circle-fill';
                        } else {
                            $statusText = 'Segera Dibuka';
                            $statusBg = '#EFF6FF';
                            $statusColor = '#2563EB';
                            $statusIcon = 'bi-calendar2-event';
                        }
                    }
                @endphp
                <tr>
                    <td class="ps-4">
                        <img src="{{ $event->image ?? 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=100' }}"
                             alt="Poster"
                             style="width:56px; height:56px; object-fit:cover; border-radius:10px; border:1px solid var(--border);">
                    </td>
                    <td>
                        <div class="fw-bold text-dark" style="font-size:14px;">{{ $event->title }}</div>
                        <div class="text-muted d-flex align-items-center gap-1" style="font-size:12px; margin-top:2px;">
                            <i class="bi bi-person"></i> {{ $event->organizer ?? '—' }}
                        </div>
                    </td>
                    <td>
                        <span style="background:var(--primary-light); color:var(--primary); border-radius:20px; padding:4px 12px; font-size:11px; font-weight:700; text-transform: uppercase;">
                            {{ $event->category ?? 'Umum' }}
                        </span>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark" style="font-size:13px;">{{ $event->location ?? '—' }}</div>
                        <div class="text-muted" style="font-size:12px;"><i class="bi bi-geo-alt me-1"></i>{{ $event->city ?? '—' }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark" style="font-size:13px;">
                            {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('d M Y') : '—' }}
                        </div>
                        <div class="text-muted" style="font-size:12px;">
                            s/d {{ $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('d M Y') : '—' }}
                        </div>
                    </td>
                    <td>
                        {{-- Grade Badge --}}
                        @php
                            $gradeColors = ['GRADE A' => ['#ECFDF5','#059669'], 'GRADE B' => ['#EFF6FF','#2563EB'], 'GRADE C' => ['#FEF2F2','#DC2626']];
                            $gc = $gradeColors[$event->grade] ?? ['#F1F5F9','#64748B'];
                        @endphp
                        <div class="d-flex flex-column gap-1 align-items-start">
                            <span style="background:{{ $gc[0] }}; color:{{ $gc[1] }}; border-radius:20px; padding:3px 10px; font-size:11px; font-weight:700;">
                                {{ $event->grade ?? 'N/A' }}
                            </span>
                            {{-- Status Badge --}}
                            <span style="background:{{ $statusBg }}; color:{{ $statusColor }}; border-radius:8px; padding:3px 10px; font-size:11px; font-weight:700; display:inline-flex; align-items:center; gap:4px;">
                                <i class="bi {{ $statusIcon }}"></i> {{ $statusText }}
                            </span>
                        </div>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.events.edit', $event->id) }}"
                               class="btn btn-sm fw-semibold"
                               style="background:#EFF6FF; color:var(--primary); border-radius:8px; padding:6px 14px; font-size:12px; border:none;">
                                <i class="bi bi-pencil-fill me-1"></i>Edit
                            </a>
                            <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus event ini? Semua data terkait akan ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm fw-semibold"
                                        style="background:#FEF2F2; color:var(--danger); border-radius:8px; padding:6px 14px; font-size:12px; border:none;">
                                    <i class="bi bi-trash-fill me-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div style="color:var(--text-3); font-size:32px;" class="mb-2">
                            <i class="bi bi-calendar-x"></i>
                        </div>
                        <div class="fw-semibold text-muted">Belum ada event kejuaraan</div>
                        <div class="text-muted small mb-3">Tambahkan event pertama untuk memulai</div>
                        <a href="{{ route('admin.events.create') }}" class="btn-primary-admin"
                           style="padding:8px 20px; font-size:13px;">
                            <i class="bi bi-plus-lg me-1"></i>Tambah Event
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
