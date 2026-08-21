@extends('template')

@section('page-heading')
    <h4>Leads</h4>
    <p>Data share link & tracking</p>
@endsection

@section('style')
    <style>
        .leads-table th { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #999; font-weight: 600; background: #fafafa; }
        .leads-table td { vertical-align: middle; font-size: 14px; }
        .views-badge { background: #eaf5ec; color: #3a7d44; font-weight: 700; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .summary-card { border: none; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .summary-item { padding: 12px 16px; border-bottom: 1px solid #f5f5f5; display: flex; justify-content: space-between; align-items: center; }
        .summary-item:last-child { border-bottom: none; }
        .summary-count { font-weight: 700; color: #3a7d44; }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <!-- Sales Summary -->
        <div class="col-md-6">
            <div class="card summary-card">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-2" style="font-size:13px;color:#666;">TOP VIEWED REFERENCE (by sales)</h6>
                    @php
                        $salesSummary = $leads->groupBy('sales_name')->map(function($items, $name) {
                            return ['name' => $name ?: '-', 'leads' => $items->count(), 'views' => $items->sum('views')];
                        })->sortByDesc('leads')->take(5);
                    @endphp
                    @foreach($salesSummary as $s)
                        <div class="summary-item">
                            <span style="font-size:14px;">{{ $s['name'] }}</span>
                            <span><span class="summary-count">{{ $s['leads'] }}</span> leads · <span style="color:#888;">{{ $s['views'] }} views</span></span>
                        </div>
                    @endforeach
                    @if($salesSummary->isEmpty())
                        <p class="text-muted text-center py-2" style="font-size:13px;">Belum ada data</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Product Summary -->
        <div class="col-md-6">
            <div class="card summary-card">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-2" style="font-size:13px;color:#666;">PRODUK TERPOPULER (by views)</h6>
                    @php
                        $productSummary = $leads->groupBy('product_uuid')->map(function($items) {
                            $product = $items->first()->product;
                            $name = $product ? ($product->parent_name . ' - ' . $product->category_name) : '-';
                            return ['name' => $name, 'views' => $items->sum('views'), 'leads' => $items->count()];
                        })->sortByDesc('views')->take(5);
                    @endphp
                    @foreach($productSummary as $p)
                        <div class="summary-item">
                            <span style="font-size:14px;">{{ $p['name'] }}</span>
                            <span><span class="summary-count">{{ $p['views'] }}</span> views · <span style="color:#888;">{{ $p['leads'] }} leads</span></span>
                        </div>
                    @endforeach
                    @if($productSummary->isEmpty())
                        <p class="text-muted text-center py-2" style="font-size:13px;">Belum ada data</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="d-flex gap-2 mb-3 flex-wrap">
        <select id="filterSales" class="form-select" style="max-width:200px;">
            <option value="">Semua Sales</option>
            @php $salesNames = $leads->pluck('sales_name')->filter()->unique()->sort(); @endphp
            @foreach($salesNames as $name)
                <option value="{{ $name }}">{{ $name }}</option>
            @endforeach
        </select>
        <select id="filterProduct" class="form-select" style="max-width:250px;">
            <option value="">Semua Produk</option>
            @php
                $productNames = $leads->map(function($l) {
                    return $l->product ? ($l->product->parent_name . ' - ' . $l->product->category_name) : null;
                })->filter()->unique()->sort();
            @endphp
            @foreach($productNames as $name)
                <option value="{{ $name }}">{{ $name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Table -->
    <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 leads-table" id="leadsTable">
                    <thead>
                        <tr>
                            <th class="ps-4">Sales</th>
                            <th>Customer</th>
                            <th>No. Customer</th>
                            <th>Produk</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                            @php
                                $productName = $lead->product ? ($lead->product->parent_name . ' - ' . $lead->product->category_name) : '-';
                            @endphp
                            <tr data-sales="{{ $lead->sales_name ?? '-' }}" data-product="{{ $productName }}">
                                <td class="ps-4 fw-medium">{{ $lead->sales_name ?? '-' }}</td>
                                <td>{{ $lead->customer_name }}</td>
                                <td>{{ $lead->customer_phone }}</td>
                                <td>{{ $productName }}</td>
                                <td><span class="views-badge">{{ $lead->views }}×</span></td>
                                <td>
                                    <form action="{{ url('cms/leads/'.$lead->id.'/toggle') }}" method="POST" class="d-inline">
                                        @csrf
                                        @if($lead->is_active)
                                            <button type="submit" class="btn btn-sm btn-outline-success" style="font-size:11px;">Aktif</button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" style="font-size:11px;">Mati</button>
                                        @endif
                                    </form>
                                </td>
                                <td style="font-size:12px;color:#888;">{{ $lead->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data leads.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function filterTable() {
            const salesVal = document.getElementById('filterSales').value.toLowerCase();
            const productVal = document.getElementById('filterProduct').value.toLowerCase();

            document.querySelectorAll('#leadsTable tbody tr').forEach(row => {
                const sales = (row.dataset.sales || '').toLowerCase();
                const product = (row.dataset.product || '').toLowerCase();

                let show = true;
                if (salesVal && sales !== salesVal) show = false;
                if (productVal && product !== productVal) show = false;
                row.style.display = show ? '' : 'none';
            });
        }

        document.getElementById('filterSales').addEventListener('change', filterTable);
        document.getElementById('filterProduct').addEventListener('change', filterTable);
    </script>
@endpush
