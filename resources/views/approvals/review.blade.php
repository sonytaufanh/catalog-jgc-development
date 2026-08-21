@extends('template')

@section('page-heading')
    <h4>Review Produk</h4>
    <p>{{ $product->parent_name }} - {{ $product->category_name }} {{ $product->block_unit }}</p>
@endsection

@section('style')
    <style>
        .review-card { border: none; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .review-section { padding: 20px; border-bottom: 1px solid #f5f5f5; }
        .review-section:last-child { border-bottom: none; }
        .review-label { font-size: 12px; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .review-value { font-size: 14px; color: #1a1a1a; font-weight: 500; }
        .review-img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
        .action-bar { position: sticky; bottom: 0; background: #fff; border-top: 1px solid #eee; padding: 16px 24px; margin: 0 -24px; box-shadow: 0 -4px 12px rgba(0,0,0,0.05); }
    </style>
@endsection

@section('page-content')
    <!-- Cluster Info -->
    <div class="card review-card mb-3">
        <div class="review-section">
            <div class="d-flex align-items-center gap-3">
                @if($cluster && $cluster->logo_path)
                    <img src="{{ asset($cluster->logo_path) }}" style="width:50px;height:50px;object-fit:contain;border-radius:8px;border:1px solid #eee;">
                @endif
                <div>
                    <div class="review-label">Cluster</div>
                    <div class="review-value" style="font-size:16px;">{{ $cluster->name ?? $product->parent_name }}</div>
                    <small class="text-muted">{{ ucfirst($cluster->category ?? 'perumahan') }}</small>
                </div>
            </div>
            @if($cluster && $cluster->description)
                <p class="text-muted mt-2 mb-0" style="font-size:13px;">{{ $cluster->description }}</p>
            @endif
        </div>
    </div>

    <!-- Unit Info -->
    <div class="card review-card mb-3">
        <div class="review-section">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="review-label">Tipe</div>
                    <div class="review-value">{{ $product->category_name }}</div>
                </div>
                <div class="col-md-4">
                    <div class="review-label">Blok / No. Unit</div>
                    <div class="review-value">{{ $product->block_unit ?: '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="review-label">Harga</div>
                    <div class="review-value">{{ $price ? 'Rp ' . number_format($price->price, 0, ',', '.') : '-' }}</div>
                </div>
            </div>
        </div>

        @if($product->promo)
            <div class="review-section">
                <div class="review-label">Promo</div>
                <div class="d-flex flex-wrap gap-2 mt-1">
                    @php
                        $promoRaw = $product->promo;
                        $isBestDeal = str_starts_with($promoRaw, 'BEST_DEAL');
                        $promoText = str_replace(['BEST_DEAL||', 'BEST_DEAL'], '', $promoRaw);
                        $promoItems = array_filter(array_map('trim', explode("\n", $promoText)));
                    @endphp
                    @if($isBestDeal)
                        <span class="badge bg-danger">BEST DEAL</span>
                    @endif
                    @foreach($promoItems as $p)
                        <span class="badge" style="background:#eaf5ec;color:#2e7d32;">{{ $p }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Spesifikasi -->
        <div class="review-section">
            <div class="review-label">Detail & Spesifikasi</div>
            <div class="row g-2 mt-1">
                @if($detail)
                    @if($detail->luas_tanah)<div class="col-4 col-md-3"><small class="text-muted">Luas Tanah</small><div class="review-value">{{ intval($detail->luas_tanah) }} m²</div></div>@endif
                    @if($detail->luas_bangunan)<div class="col-4 col-md-3"><small class="text-muted">Luas Bangunan</small><div class="review-value">{{ intval($detail->luas_bangunan) }} m²</div></div>@endif
                    @if($detail->floor)<div class="col-4 col-md-3"><small class="text-muted">Lantai</small><div class="review-value">{{ $detail->floor }}</div></div>@endif
                    @if($detail->bedroom)<div class="col-4 col-md-3"><small class="text-muted">Kamar Tidur</small><div class="review-value">{{ $detail->bedroom }}@if($detail->bedroom_bonus)+{{ $detail->bedroom_bonus }}@endif</div></div>@endif
                    @if($detail->bathroom)<div class="col-4 col-md-3"><small class="text-muted">Kamar Mandi</small><div class="review-value">{{ $detail->bathroom }}@if($detail->bathroom_bonus)+{{ $detail->bathroom_bonus }}@endif</div></div>@endif
                    @if($detail->kitchen)<div class="col-4 col-md-3"><small class="text-muted">Dapur</small><div class="review-value">{{ $detail->kitchen }}</div></div>@endif
                    @if($detail->carport)<div class="col-4 col-md-3"><small class="text-muted">Carport</small><div class="review-value">{{ $detail->carport }}</div></div>@endif
                    @if($detail->electricity)<div class="col-4 col-md-3"><small class="text-muted">Listrik</small><div class="review-value">{{ $detail->electricity }} W</div></div>@endif
                    @if($detail->sumber_air)<div class="col-4 col-md-3"><small class="text-muted">Sumber Air</small><div class="review-value">{{ $detail->sumber_air }}</div></div>@endif
                    @if($detail->furnished)<div class="col-4 col-md-3"><small class="text-muted">Furnished</small><div class="review-value">{{ $detail->furnished }}</div></div>@endif
                    @if($detail->view_direction)<div class="col-4 col-md-3"><small class="text-muted">View</small><div class="review-value">{{ $detail->view_direction }}</div></div>@endif
                @else
                    <p class="text-muted" style="font-size:13px;">Belum ada spesifikasi.</p>
                @endif
            </div>
        </div>

        <!-- Gambar Unit -->
        <div class="review-section">
            <div class="review-label">Gambar Unit</div>
            <div class="d-flex flex-wrap gap-2 mt-2">
                @foreach($unitImages as $img)
                    <img src="{{ asset('storage/' . $img->image) }}" class="review-img" alt="Unit" style="cursor:pointer;" onclick="openReviewLightbox('{{ asset('storage/' . $img->image) }}')">
                @endforeach
                @if($unitImages->isEmpty())
                    <p class="text-muted" style="font-size:13px;">Belum ada gambar.</p>
                @endif
            </div>
        </div>

        <!-- Gambar Fasad -->
        @if($fasadImages->count() > 0)
        <div class="review-section">
            <div class="review-label">Gambar Fasad (Denah Lantai)</div>
            <div class="d-flex flex-wrap gap-2 mt-2">
                @foreach($fasadImages as $idx => $img)
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $img->image) }}" class="review-img" alt="Fasad" style="cursor:pointer;" onclick="openReviewLightbox('{{ asset('storage/' . $img->image) }}')">
                        <span style="position:absolute;bottom:4px;left:4px;background:rgba(0,0,0,0.6);color:#fff;padding:2px 6px;border-radius:4px;font-size:10px;">Lantai {{ $idx + 1 }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Fasilitas Cluster -->
        @if($fasilitas->count() > 0)
        <div class="review-section">
            <div class="review-label">Fasilitas Cluster</div>
            <div class="d-flex flex-wrap gap-2 mt-1">
                @foreach($fasilitas as $f)
                    <span class="badge" style="background:#f5f5f5;color:#333;font-size:12px;">{{ $f->fasilitas->name ?? '' }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Action Bar -->
    <div class="card review-card mb-5">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <a href="{{ url('cms/approvals') }}" class="btn btn-light px-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-danger px-3" onclick="$('#rejectReviewModal').modal('show')">
                        <i class="bi bi-x-circle me-1"></i>Tolak
                    </button>
                    <form action="{{ url('cms/approvals/'.$request->id.'/approve') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn text-white px-4" style="background:#3a7d44;border-radius:8px;">
                            <i class="bi bi-check-circle me-1"></i>Approve & Publish
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectReviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold">Tolak Permintaan</h6>
                    <button type="button" style="background:none;border:none;font-size:24px;cursor:pointer;" onclick="$('#rejectReviewModal').modal('hide')">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('cms/approvals/'.$request->id.'/reject') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium">Alasan Penolakan</label>
                            <textarea name="rejection_note" class="form-control" rows="3" placeholder="Jelaskan apa yang perlu diperbaiki..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100" style="border-radius:8px;">Tolak & Kirim ke Admin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Zoom Lightbox -->
    <div id="reviewLightbox" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.85);align-items:center;justify-content:center;" onclick="closeReviewLightbox()">
        <button style="position:absolute;top:16px;right:20px;background:none;border:none;color:#fff;font-size:32px;cursor:pointer;">&times;</button>
        <img id="reviewLightboxImg" src="" style="max-width:90vw;max-height:90vh;object-fit:contain;border-radius:8px;" onclick="event.stopPropagation()">
    </div>
@endsection

@push('script')
<script>
    function openReviewLightbox(src) {
        document.getElementById('reviewLightboxImg').src = src;
        document.getElementById('reviewLightbox').style.display = 'flex';
    }
    function closeReviewLightbox() {
        document.getElementById('reviewLightbox').style.display = 'none';
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeReviewLightbox();
    });
</script>
@endpush
