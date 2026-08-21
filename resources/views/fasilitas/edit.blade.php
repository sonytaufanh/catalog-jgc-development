@extends('template')

@section('page-heading')
    <h4>Edit Fasilitas</h4>
    <p>Perbarui icon atau nama fasilitas</p>
@endsection

@section('style')
    <style>
        .edit-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            max-width: 500px;
        }
        .current-icon {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .current-icon img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <section>
        <div class="card edit-card">
            <div class="card-body p-4">
                <form action="{{ route('fasilitas.update', $fasilitas->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Icon -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Icon Saat Ini</label>
                        <div class="current-icon mb-2">
                            @if ($fasilitas->icon)
                                <img src="{{ asset('storage/' . $fasilitas->icon) }}" alt="{{ $fasilitas->name }}">
                            @else
                                <i class="bi bi-image" style="font-size: 24px; color: #ccc;"></i>
                            @endif
                        </div>
                        <input type="file" class="form-control" name="icon" accept="image/png,image/jpeg,image/svg+xml">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    </div>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama</label>
                        <input type="text" class="form-control" name="name"
                               value="{{ old('name', $fasilitas->name) }}" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('fasilitas.index') }}" class="btn btn-light px-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn text-white px-3" style="background: #3a7d44; border-radius: 8px;">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
