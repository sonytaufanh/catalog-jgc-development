@extends('template')

@section('page-heading')
    <h4>Sales</h4>
    <p>Kelola data sales</p>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <!-- Add Sales -->
    <div class="card mb-3" style="border:none;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);max-width:500px;">
        <div class="card-body p-4">
            <form action="{{ url('cms/sales/store') }}" method="POST" class="d-flex gap-2 align-items-end">
                @csrf
                <div class="flex-grow-1">
                    <label class="form-label fw-medium">Nama</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama sales" required>
                </div>
                <div>
                    <label class="form-label fw-medium">Telepon</label>
                    <div class="input-group">
                        <span class="input-group-text">+62</span>
                        <input type="text" name="phone" class="form-control" placeholder="8123456789">
                    </div>
                </div>
                <button type="submit" class="btn text-white" style="background:#3a7d44;border-radius:8px;">Tambah</button>
            </form>
        </div>
    </div>

    <!-- Sales List -->
    <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nama</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $s)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $s->name }}</td>
                            <td>{{ $s->phone ?? '-' }}</td>
                            <td>
                                <form action="{{ url('cms/sales/'.$s->id.'/toggle') }}" method="POST" class="d-inline">
                                    @csrf
                                    @if($s->is_active)
                                        <button type="submit" class="btn btn-sm btn-outline-success" style="font-size:11px;">Aktif</button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" style="font-size:11px;">Nonaktif</button>
                                    @endif
                                </form>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="openEditSales({{ $s->id }}, '{{ addslashes($s->name) }}', '{{ $s->phone }}')"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="openDeleteSales({{ $s->id }}, '{{ addslashes($s->name) }}')"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editSalesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold">Edit Sales</h6>
                    <button type="button" style="background:none;border:none;font-size:24px;cursor:pointer;color:#333;" onclick="$('#editSalesModal').modal('hide')">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="editSalesForm" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium">Nama</label>
                            <input type="text" name="name" id="editSalesName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Telepon</label>
                            <div class="input-group">
                                <span class="input-group-text">+62</span>
                                <input type="text" name="phone" id="editSalesPhone" class="form-control" placeholder="8123456789">
                            </div>
                        </div>
                        <button type="submit" class="btn text-white w-100" style="background:#3a7d44;border-radius:8px;">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteSalesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-triangle" style="font-size:36px;color:#e65100;"></i>
                    <h6 class="fw-bold mt-2">Hapus Sales?</h6>
                    <p class="text-muted" style="font-size:13px;" id="deleteSalesText"></p>
                    <div class="d-flex gap-2 justify-content-center mt-3">
                        <button type="button" class="btn btn-light px-3" onclick="$('#deleteSalesModal').modal('hide')">Batal</button>
                        <form id="deleteSalesForm" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger px-3">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function openEditSales(id, name, phone) {
            document.getElementById('editSalesForm').action = '/cms/sales/' + id + '/update';
            document.getElementById('editSalesName').value = name;
            var p = (phone || '').replace(/^\+62/, '').replace(/^62/, '').replace(/^0/, '');
            document.getElementById('editSalesPhone').value = p;
            $('#editSalesModal').modal('show');
        }

        function openDeleteSales(id, name) {
            document.getElementById('deleteSalesForm').action = '/cms/sales/' + id + '/delete';
            document.getElementById('deleteSalesText').textContent = '"' + name + '" akan dihapus permanen.';
            $('#deleteSalesModal').modal('show');
        }
    </script>
@endpush
