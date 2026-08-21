@extends('template')

@section('page-heading')
    <h4>Approval</h4>
    <p>Kelola permintaan publish & pengaturan PIN</p>
@endsection

@section('style')
    <style>
        .req-card { border: none; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .req-item { padding: 16px 20px; border-bottom: 1px solid #f0f0f0; }
        .req-item:last-child { border-bottom: none; }
        .status-pending { color: #e65100; font-size: 11px; font-weight: 600; }
        .status-approved { color: #2e7d32; font-size: 11px; font-weight: 600; }
        .status-rejected { color: #dc3545; font-size: 11px; font-weight: 600; }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Pending -->
            @php $pending = $requests->where('status', 'pending'); @endphp
            @if($pending->count() > 0)
            <div class="card req-card mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Menunggu Approval ({{ $pending->count() }})</h6>
                    @foreach($pending as $req)
                        <div class="req-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-medium">{{ $req->product->parent_name ?? '' }} - {{ $req->product->category_name ?? '' }}</span>
                                    <br><small class="text-muted">{{ $req->requester->name ?? '-' }} · {{ $req->created_at->format('d M Y, H:i') }}</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ url('cms/approvals/'.$req->id.'/review') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                    <form action="{{ url('cms/approvals/'.$req->id.'/approve') }}" method="POST" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-success">Approve</button></form>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="openReject({{ $req->id }})">Tolak</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- History -->
            @php $history = $requests->whereIn('status', ['approved', 'rejected']); @endphp
            <div class="card req-card">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Riwayat</h6>
                    @if($history->count() > 0)
                        @foreach($history as $req)
                            <div class="req-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-medium">{{ $req->product->parent_name ?? '' }} - {{ $req->product->category_name ?? '' }}</span>
                                        <br><small class="text-muted">{{ $req->requester->name ?? '-' }} · {{ $req->created_at->format('d M Y, H:i') }}</small>
                                        @if($req->rejection_note)
                                            <br><small style="color:#888;">Alasan: {{ $req->rejection_note }}</small>
                                        @endif
                                    </div>
                                    <span class="{{ $req->status === 'approved' ? 'status-approved' : 'status-rejected' }}">
                                        {{ $req->status === 'approved' ? '✓ Approved' : '✕ Ditolak' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center py-2" style="font-size:13px;">Belum ada riwayat.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- PIN Settings -->
        <div class="col-lg-4">
            <div class="card req-card">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Pengaturan PIN</h6>
                    @php $setting = \App\Models\ApprovalSetting::first(); @endphp
                    <form action="{{ url('cms/approval-settings/update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="pin" class="form-control text-center fw-bold" value="{{ $setting->pin ?? '1234' }}" maxlength="6" style="font-size:20px;letter-spacing:6px;" required>
                        </div>
                        <div class="mb-3">
                            <label class="d-flex align-items-center gap-2 mb-2" style="cursor:pointer;">
                                <input type="radio" name="is_open" value="1" {{ ($setting->is_open ?? 1) ? 'checked' : '' }} class="form-check-input m-0">
                                <span style="font-size:13px;"><strong style="color:#2e7d32;">Open</strong> — PIN aktif</span>
                            </label>
                            <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                                <input type="radio" name="is_open" value="0" {{ !($setting->is_open ?? 1) ? 'checked' : '' }} class="form-check-input m-0">
                                <span style="font-size:13px;"><strong style="color:#c62828;">Closed</strong> — Harus approve</span>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-sm text-white w-100" style="background:#3a7d44;border-radius:8px;">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold">Tolak Permintaan</h6>
                    <button type="button" style="background:none;border:none;font-size:24px;cursor:pointer;" onclick="$('#rejectModal').modal('hide')">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium">Alasan</label>
                            <textarea name="rejection_note" class="form-control" rows="3" placeholder="Apa yang perlu diperbaiki?" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100" style="border-radius:8px;">Tolak</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function openReject(id) {
            document.getElementById('rejectForm').action = '/cms/approvals/' + id + '/reject';
            $('#rejectModal').modal('show');
        }
    </script>
@endpush
