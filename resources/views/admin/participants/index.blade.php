@extends('layouts.admin')

@section('title', 'Verifikasi Peserta')
@section('page_title', 'Verifikasi Peserta')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Verifikasi Peserta</h1>
        <p class="page-subtitle">Tinjau kelengkapan KTM dan sahkan pendaftaran peserta kompetisi.</p>
    </div>
    {{-- Counter Badges --}}
    <div class="d-flex gap-2 flex-wrap">
        @php
            $pending = $participants->where('status','Menunggu Verifikasi')->count();
            $valid   = $participants->where('status','Berkas Valid')->count();
        @endphp
        <span class="badge-status badge-pending">
            <i class="bi bi-clock-fill"></i> {{ $pending }} Menunggu
        </span>
        <span class="badge-status badge-valid">
            <i class="bi bi-check-circle-fill"></i> {{ $valid }} Terverifikasi
        </span>
    </div>
</div>

<div class="card-admin overflow-hidden">
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID REG</th>
                    <th>PESERTA</th>
                    <th>EVENT KEJUARAAN</th>
                    <th>KONTAK</th>
                    <th>BIAYA & PEMBAYARAN</th>
                    <th>BERKAS KTM</th>
                    <th>STATUS</th>
                    <th class="text-end pe-4">TINDAKAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($participants as $row)
                <tr>
                    <td class="ps-4">
                        <span class="fw-bold" style="font-size:13px; color:var(--primary);">
                            #REG-{{ str_pad($row->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;flex-shrink:0;">
                                {{ strtoupper(substr($row->member->name ?? 'N', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-bold text-dark" style="font-size:13px;">{{ $row->member->name ?? 'N/A' }}</div>
                                <div class="text-muted" style="font-size:11px;">NIM: {{ $row->member_id }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold" style="font-size:13px; color:var(--primary);">
                            {{ $row->event->title ?? 'N/A' }}
                        </div>
                    </td>
                    <td>
                        <div style="font-size:12px; color:var(--text-1);">
                            <i class="bi bi-envelope me-1" style="color:var(--primary);"></i>
                            {{ $row->member->email ?? '—' }}
                        </div>
                        <div style="font-size:12px; color:var(--text-2);">
                            <i class="bi bi-whatsapp me-1" style="color:#10B981;"></i>
                            {{ $row->member->phone ?? '—' }}
                        </div>
                    </td>
                    <td>
                        @php
                            $fee = $row->event->registration_fee ?? 0;
                            $waAdmin = $row->event->whatsapp_admin ?? null;
                            $pesertaNama = urlencode($row->member->name ?? 'Peserta');
                            $eventJudul = urlencode($row->event->title ?? 'Kejuaraan');
                            $waMsg = urlencode("Halo Admin, saya *{$row->member->name}* (NIM: {$row->member_id}) ingin konfirmasi pembayaran pendaftaran *{$row->event->title}* sebesar *Rp " . number_format($fee, 0, ',', '.') . "*. Mohon panduan selanjutnya.");
                        @endphp
                        @if($fee > 0)
                            <div class="fw-bold mb-1" style="font-size:14px; color:var(--primary);">
                                Rp {{ number_format($fee, 0, ',', '.') }}
                            </div>
                            @if($waAdmin)
                                <a href="https://api.whatsapp.com/send?phone={{ $waAdmin }}&text={{ $waMsg }}"
                                   target="_blank"
                                   class="d-inline-flex align-items-center gap-1"
                                   style="background:#ECFDF5; color:#059669; border-radius:8px; padding:5px 10px; font-size:11px; font-weight:700; text-decoration:none; transition:all .2s;"
                                   onmouseover="this.style.background='#059669'; this.style.color='#fff';"
                                   onmouseout="this.style.background='#ECFDF5'; this.style.color='#059669';">
                                    <i class="bi bi-whatsapp"></i> Konfirmasi WA
                                </a>
                            @else
                                <span style="font-size:11px; color:var(--text-3);">No. WA belum diset</span>
                            @endif
                        @else
                            <span class="d-inline-flex align-items-center gap-1"
                                  style="background:#F0FDF4; color:#16A34A; border-radius:8px; padding:5px 10px; font-size:12px; font-weight:700;">
                                <i class="bi bi-gift-fill"></i> Gratis
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($row->ktm_path)
                            <button class="btn btn-sm d-inline-flex align-items-center gap-1 fw-semibold"
                                    style="background:#EFF6FF;color:var(--primary);border:none;border-radius:8px;font-size:12px;padding:6px 12px;"
                                    data-bs-toggle="modal" data-bs-target="#ktmModal{{ $row->id }}">
                                <i class="bi bi-file-earmark-image"></i> Lihat Berkas
                            </button>

                            {{-- Modal KTM --}}
                            <div class="modal fade" id="ktmModal{{ $row->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0" style="border-radius:20px; overflow:hidden; box-shadow:var(--shadow-md);">
                                        <div class="modal-header border-0 px-4 pt-4 pb-0">
                                            <div>
                                                <h5 class="modal-title fw-bold text-dark mb-0">
                                                    Berkas KTM — {{ $row->member->name ?? 'N/A' }}
                                                </h5>
                                                <div class="text-muted" style="font-size:12px;">NIM: {{ $row->member_id }}</div>
                                            </div>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body px-4 py-3 text-center">
                                            @if(strtolower(pathinfo($row->ktm_path, PATHINFO_EXTENSION)) === 'pdf')
                                                <div class="ratio ratio-16x9">
                                                    <iframe src="{{ asset($row->ktm_path) }}" allowfullscreen></iframe>
                                                </div>
                                            @else
                                                <img src="{{ asset($row->ktm_path) }}" alt="Bukti KTM"
                                                     class="img-fluid"
                                                     style="max-height:500px; border-radius:12px;">
                                            @endif
                                        </div>
                                        <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                                            <a href="{{ asset($row->ktm_path) }}" download
                                               class="btn-primary-admin d-inline-flex align-items-center gap-2"
                                               style="padding:9px 20px; font-size:13px;">
                                                <i class="bi bi-download"></i> Unduh Berkas
                                            </a>
                                            <button type="button" data-bs-dismiss="modal"
                                                    style="padding:9px 20px; border-radius:30px; background:var(--bg); border:1px solid var(--border); color:var(--text-2); font-weight:600; font-size:13px; cursor:pointer;">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <span style="color:var(--danger); font-size:12px;">
                                <i class="bi bi-x-circle-fill me-1"></i>Tidak ada berkas
                            </span>
                        @endif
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
                        <div class="d-flex gap-2 justify-content-end">
                            {{-- Toggle Verifikasi --}}
                            <form action="{{ route('admin.participants.verify', $row->id) }}" method="POST" class="m-0">
                                @csrf
                                @if($row->status !== 'Berkas Valid')
                                    <input type="hidden" name="status" value="Berkas Valid">
                                    <button type="submit"
                                            class="d-flex align-items-center justify-content-center"
                                            title="Validkan Berkas"
                                            style="width:34px;height:34px;border-radius:8px;background:#ECFDF5;border:none;color:#059669;cursor:pointer;transition:all .2s;"
                                            onmouseover="this.style.background='#059669';this.style.color='#fff'"
                                            onmouseout="this.style.background='#ECFDF5';this.style.color='#059669'">
                                        <i class="bi bi-check-lg" style="font-size:16px;"></i>
                                    </button>
                                @else
                                    <input type="hidden" name="status" value="Berkas Tidak Valid">
                                    <button type="submit"
                                            class="d-flex align-items-center justify-content-center"
                                            title="Batalkan Validasi"
                                            style="width:34px;height:34px;border-radius:8px;background:#EFF6FF;border:none;color:#2563EB;cursor:pointer;transition:all .2s;"
                                            onmouseover="this.style.background='#2563EB';this.style.color='#fff'"
                                            onmouseout="this.style.background='#EFF6FF';this.style.color='#2563EB'">
                                        <i class="bi bi-arrow-counterclockwise" style="font-size:15px;"></i>
                                    </button>
                                @endif
                            </form>

                            {{-- Hapus --}}
                            <form action="{{ route('admin.participants.destroy', $row->id) }}" method="POST" class="m-0"
                                  onsubmit="return confirm('Hapus data registrasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="d-flex align-items-center justify-content-center"
                                        title="Hapus Pendaftaran"
                                        style="width:34px;height:34px;border-radius:8px;background:#FEF2F2;border:none;color:#DC2626;cursor:pointer;transition:all .2s;"
                                        onmouseover="this.style.background='#DC2626';this.style.color='#fff'"
                                        onmouseout="this.style.background='#FEF2F2';this.style.color='#DC2626'">
                                    <i class="bi bi-trash-fill" style="font-size:14px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div style="color:var(--text-3); font-size:36px;" class="mb-2">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div class="fw-semibold text-muted">Belum ada peserta yang mendaftar</div>
                        <div class="text-muted small">Data peserta akan muncul setelah ada pendaftaran</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
