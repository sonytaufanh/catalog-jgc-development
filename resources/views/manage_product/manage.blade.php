@extends('template')

@section('page-heading')
    <h4>Products</h4>
    <p>Kelola data produk perumahan</p>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <section id="input-style">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Kelola Data Produk</h4>
                        <a href="{{ url('cms/manage-product/create') }}">
                            <button type="button" class="btn btn-success">
                                + Tambah Produk
                            </button>
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="dataTable-wrapper dataTable-loading no-footer sortable searchable fixed-columns">
                                <div class="dataTable-container">
                                    <table class="table table-striped dataTable-table" id="table_data">
                                        <thead>
                                            <tr>
                                                <th data-sortable="">No</th>
                                                <th data-sortable="">Cluster</th>
                                                <th data-sortable="">Tipe</th>
                                                <th data-sortable="">Awalan Harga</th>
                                                <th data-sortable="">Harga</th>
                                                <th data-sortable="">Status</th>
                                                <th data-sortable="">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($products as $product)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $product->parent_name }}</td>
                                                    <td>{{ $product->category_name }}</td>
                                                    <td>{{ $product->price_prefix }}</td>
                                                    <td>{{ $product->price_formatted }}</td>
                                                    <td>
                                                        @if ($product->status === 'published')
                                                            <span class="badge bg-success">✅ Tayang</span>
                                                        @else
                                                            <span class="badge bg-secondary">📝 Draf</span>
                                                        @endif
                                                    </td>
                                                    <td class="d-flex gap-2">
                                                        <a href="{{ url('cms/manage-product/edit/' . $product->uuid . '/' . $product->uuid) }}"
                                                            class="btn-edit-product">
                                                            <button type="button" class="btn btn-primary">Edit
                                                                Produk</button>
                                                        </a>
                                                        <form
                                                            action="{{ url('cms/manage-product/delete/' . $product->uuid) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Yakin hapus produk ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-4">
                                                        Belum ada produk.
                                                        <a href="{{ url('cms/manage-product/create') }}">Tambah produk
                                                            pertama</a>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script type="text/javascript"
        src="https://cdn.datatables.net/v/bs4-4.1.1/jszip-2.5.0/dt-1.10.23/b-1.6.5/b-colvis-1.6.5/b-flash-1.6.5/b-html5-1.6.5/b-print-1.6.5/cr-1.5.3/r-2.2.7/sb-1.0.1/sp-1.2.2/datatables.min.js">
    </script>

    <script>
        $(function() {
            var table = $('#table_data').DataTable({
                processing: true,
                serverSide: false,
                dom: 'T<"clear">lfrtip<"bottom"B>',
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "Semua"]
                ],
                buttons: [
                    'copyHtml5',
                    {
                        extend: 'excelHtml5',
                        title: 'Ekspor Data {{ \Carbon\Carbon::now()->year }}'
                    },
                    'csvHtml5',
                ],
            });

            var urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('returned') === '1') {
                var savedPage = sessionStorage.getItem('productListPage');
                if (savedPage !== null) {
                    table.page(parseInt(savedPage)).draw('page');
                    window.history.replaceState({}, document.title, window.location.pathname);
                    sessionStorage.removeItem('productListPage');
                }
            }
        });

        $(document).on('click', '.btn-edit-product', function(e) {
            e.preventDefault();
            var table = $('#table_data').DataTable();
            var currentPage = table.page.info().page;
            sessionStorage.setItem('productListPage', currentPage);
            window.location.href = $(this).attr('href');
        });
    </script>
@endpush
