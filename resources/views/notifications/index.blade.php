@extends('template')

@section('page-heading')
    <h4>Notifikasi</h4>
    <p>Status approval & riwayat</p>
@endsection

@section('style')
    <style>
        .notif-card { border: none; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .notif-item { padding: 14px 20px; border-bottom: 1px solid #f5f5f5; display: flex; align-items: flex-start; gap: 12px; }
        .notif-item:last-child { border-bottom: none; }
        .notif-dot { width: 10px; height: 10px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
        .dot-pending { background: #f59e0b; }
        .dot-approved { background: #3a7d44; }
        .dot-rejected { background: #dc3545; }
        .notif-content { flex: 1; }
        .notif-title { font-size: 14px; font-weight: 600; color: #1a1a1a; }
        .notif-sub { font-size: 13px; color: #666; margin-top: 2px; }
        .notif-reason { font-size: 13px; color: #444; margin-top: 6px; padding: 6px 10px; background: #f5f5f5; border-radius: 6px; font-style: italic; }
        .notif-meta { font-size: 11px; color: #aaa; margin-top: 6px; }
        .notif-status { font-size: 11px; font-weight: 700; flex-shrink: 0; padding: 3px 10px; border-radius: 12px; }
        .st-pending { background: #fff8e1; color: #f59e0b; }
        .st-approved { background: #eaf5ec; color: #3a7d44; }
        .st-rejected { background: #fdecea; color: #dc3545; }
        .filter-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 16px; }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    @if(request('sent'))
        <div style="background:#eaf5ec;color:#2e7d32;padding:12px 16px;border-radius:10px;font-size:14px;margin-bottom:16px;">
            ✓ Permintaan publish berhasil dikirim. Menunggu approval.
        </div>
    @endif

    <!-- Filter -->
    <div class="filter-bar">
        <form method="GET" class="d-flex gap-2 align-items-center">
            <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}" style="max-width:140px;">
            <span style="color:#ccc;">—</span>
            <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}" style="max-width:140px;">
            <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
            @if(request('from') || request('to'))
                <a href="{{ url('notifications') }}" class="btn btn-sm btn-light">Reset</a>
            @endif
        </form>
    </div>

    @php
        // Combine: pending requests + notifications into one timeline
        $myPending = \App\Models\ApprovalRequest::with('product')
            ->where('requested_by', auth()->id())
            ->where('status', 'pending')
            ->get()
            ->map(function($r) {
                return (object)[
                    'type' => 'pending',
                    'title' => ($r->product->parent_name ?? '') . ' - ' . ($r->product->category_name ?? ''),
                    'sub' => 'Menunggu approval',
                    'reason' => null,
                    'link' => null,
                    'date' => $r->created_at,
                ];
            });

        $notifItems = $notifications->map(function($n) {
            $reason = null;
            $sub = $n->message;
            if (str_contains($n->message, '. Alasan: ')) {
                $parts = explode('. Alasan: ', $n->message, 2);
                $sub = $parts[0];
                $reason = $parts[1];
            }
            return (object)[
                'type' => $n->type === 'approval_approved' ? 'approved' : ($n->type === 'approval_rejected' ? 'rejected' : 'info'),
                'title' => $n->title,
                'sub' => $sub,
                'reason' => $reason,
                'link' => $n->link,
                'date' => $n->created_at,
            ];
        });

        $allItems = $myPending->concat($notifItems)->sortByDesc('date');
    @endphp

    <div class="card notif-card">
        <div class="card-body p-0">
            @forelse($allItems as $item)
                <div class="notif-item">
                    <div class="notif-dot {{ $item->type === 'pending' ? 'dot-pending' : ($item->type === 'approved' ? 'dot-approved' : 'dot-rejected') }}"></div>
                    <div class="notif-content">
                        <div class="notif-title">{{ $item->title }}</div>
                        <div class="notif-sub">{{ $item->sub }}</div>
                        @if($item->reason)
                            <div class="notif-reason">"{{ $item->reason }}"</div>
                        @endif
                        <div class="notif-meta">
                            {{ $item->date->format('d M Y, H:i') }}
                            @if($item->link)
                                · <a href="{{ $item->link }}" style="color:#3a7d44;font-weight:600;">Lihat Produk →</a>
                            @endif
                        </div>
                    </div>
                    <span class="notif-status {{ $item->type === 'pending' ? 'st-pending' : ($item->type === 'approved' ? 'st-approved' : 'st-rejected') }}">
                        {{ $item->type === 'pending' ? 'Pending' : ($item->type === 'approved' ? 'Approved' : 'Ditolak') }}
                    </span>
                </div>
            @empty
                <div class="text-center py-5 text-muted" style="font-size:14px;">Tidak ada aktivitas.</div>
            @endforelse
        </div>
    </div>
@endsection
