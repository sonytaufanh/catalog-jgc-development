@extends('template')

@section('page-heading')
    <h4>{{ $cluster->name }}</h4>
    <p>Kelola unit dalam cluster ini</p>
@endsection

@section('style')
    <style>
        .unit-table { border-radius: 14px; overflow: hidden; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .unit-table th { background: #fafafa; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #999; font-weight: 600; border: none; }
        .unit-table td { vertical-align: middle; border-color: #f5f5f5; }
        .cluster-header { background: #fff; border-radius: 14px; padding: 20px 24px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px; }
        .cluster-header-logo { width: 56px; height: 56px; border-radius: 10px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; }
        .cluster-header-logo img { width: 100%; height: 100%; object-fit: contain; }
        .badge-pub { background: #eaf5ec; color: #3a7d44; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        .badge-drf { background: #f5f5f5; color: #888; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <!-- Cluster Info Header -->
    <div class="cluster-header">
        <div class="cluster-header-logo">
            @if($cluster->logo_path)
                <img src="{{ asset($cluster->logo_path) }}" alt="{{ $cluster->name }}">
            @else
                <i class="bi bi-buildings" style="font-size: 24px; color: #ccc;"></i>
            @endif
        </div>
        <div class="flex-grow-1">
            <h5 class="fw-bold mb-0">{{ $cluster->name }}</h5>
            <span class="text-muted" style="font-size:13px;">{{ $products->count() }} unit</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('cms/manage-product/cluster/'.$cluster->id.'/edit') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit Cluster</a>
            <a href="{{ url('cms/manage-product/cluster/'.$cluster->id.'/unit/create') }}" class="btn btn-sm text-white" style="background:#3a7d44;"><i class="bi bi-plus me-1"></i>Tambah Unit</a>
        </div>
    </div>

    <!-- Search -->
    <div class="mb-3">
        <input type="text" id="searchUnit" class="form-control" placeholder="Cari tipe atau blok/unit..." style="max-width:300px;">
    </div>

    <!-- Units Table -->
    <div class="card unit-table">
        <div class="card-body p-0">
            <table class="table mb-0" id="unitTable">
                <thead>
                    <tr>
                        <th class="ps-4">Tipe</th>
                        <th>Blok/Unit</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $product->category_name }}</td>
                            <td>{{ $product->block_unit ?? '-' }}</td>
                            <td>
                                @if($product->price)
                                    {{ $product->price->prefix }} Rp {{ number_format($product->price->price, 0, ',', '.') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($product->status === 'published')
                                    <span class="badge-pub">Published</span>
                                @else
                                    <span class="badge-drf">Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ url('cms/manage-product/edit/'.$product->uuid.'/'.$product->uuid) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ url('cms/manage-product/delete/'.$product->uuid) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus unit ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada unit. <a href="{{ url('cms/manage-product/cluster/'.$cluster->id.'/unit/create') }}">Tambah unit pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ url('cms/manage-product') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Kembali ke Semua Cluster</a>
    </div>
@endsection

@push('script')
    <script>
        document.getElementById('searchUnit').addEventListener('input', function() {
            const query = this.value.toLowerCase();
            document.querySelectorAll('#unitTable tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    </script>
@endpush
