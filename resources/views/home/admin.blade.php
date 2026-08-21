@extends('template')

@section('page-heading')
    <h4>Dashboard</h4>
    <p>Ringkasan data E-Catalog</p>
@endsection

@section('style')
    <style>
        .stat-card {
            border: none;
            border-radius: 14px;
            padding: 24px;
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
            color: inherit;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            color: inherit;
            text-decoration: none;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: #eaf5ec;
            color: #3a7d44;
            margin: 0 auto 12px;
        }
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-top: 14px;
            line-height: 1;
            color: #1a1a1a;
        }
        .stat-label {
            font-size: 13px;
            color: #888;
            margin-top: 4px;
            font-weight: 500;
        }
        .welcome-card {
            background: #3a7d44;
            border-radius: 16px;
            padding: 28px 32px;
            color: white;
        }
        .welcome-card h4 {
            font-weight: 700;
            margin-bottom: 4px;
            color: #fff;
        }
        .welcome-card p {
            opacity: 0.8;
            margin: 0;
            font-size: 14px;
            color: #fff;
        }
        .recent-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            background: #fff;
        }
        .recent-table th {
            background: #fafafa;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #999;
            font-weight: 600;
            border: none;
        }
        .recent-table td {
            vertical-align: middle;
            font-size: 14px;
            color: #333;
            border-color: #f0f0f0;
        }
        .badge-published { background: #eaf5ec; color: #3a7d44; font-weight: 600; }
        .badge-draft { background: #fff3e0; color: #e65100; font-weight: 600; }
    </style>
@endsection

@section('page-content')
    <!-- Welcome -->
    <section class="mb-4">
        <div class="welcome-card">
            <h4>Selamat Datang, {{ Auth::user()->name ?? 'Admin' }} 👋</h4>
            <p>Kelola konten website E-Catalog Jakarta Garden City dari sini.</p>
        </div>
    </section>

    <!-- Stats -->
    <section class="mb-4">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <a href="{{ url('cms/manage-product') }}" class="stat-card">
                    <div class="stat-icon"><i class="bi bi-house-door"></i></div>
                    <div class="stat-number">{{ $totalProducts }}</div>
                    <div class="stat-label">Total Produk</div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ url('cms/manage-product') }}" class="stat-card">
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stat-number">{{ $totalPublished }}</div>
                    <div class="stat-label">Published</div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ url('company-profile/slider') }}" class="stat-card">
                    <div class="stat-icon"><i class="bi bi-images"></i></div>
                    <div class="stat-number">{{ $totalBanners }}</div>
                    <div class="stat-label">Banner Aktif</div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ url('cms/fasilitas') }}" class="stat-card">
                    <div class="stat-icon"><i class="bi bi-tools"></i></div>
                    <div class="stat-number">{{ $totalFasilitas }}</div>
                    <div class="stat-label">Fasilitas</div>
                </a>
            </div>
        </div>
    </section>

    <!-- Recent Products -->
    <section>
        <div class="card recent-card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0" style="color: #1a1a1a;">Produk Terbaru</h5>
                    <a href="{{ url('cms/manage-product') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">Lihat Semua</a>
                </div>

                @if($recentProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table recent-table mb-0">
                            <thead>
                                <tr>
                                    <th>Cluster</th>
                                    <th>Tipe</th>
                                    <th>Blok/Unit</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Terakhir Update</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentProducts as $product)
                                    <tr>
                                        <td class="fw-medium">{{ $product->parent_name ?? '-' }}</td>
                                        <td>{{ $product->category_name ?? '-' }}</td>
                                        <td>{{ $product->block_unit ?? '-' }}</td>
                                        <td>
                                            @if($product->price)
                                                Rp {{ number_format($product->price->price, 0, ',', '.') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($product->status === 'published')
                                                <span class="badge badge-published px-2 py-1">Published</span>
                                            @else
                                                <span class="badge badge-draft px-2 py-1">Draft</span>
                                            @endif
                                        </td>
                                        <td style="color: #888; font-size: 13px;">
                                            {{ \Carbon\Carbon::parse($product->updated_at)->format('d M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4" style="color: #aaa;">
                        <i class="bi bi-inbox d-block" style="font-size: 32px; opacity: 0.4;"></i>
                        <p class="mt-2 mb-0">Belum ada produk.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
