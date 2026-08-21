@extends('template')

@section('page-heading')
    <h4>Ganti Password</h4>
    <p>Ubah password akun Anda</p>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);max-width:400px;">
        <div class="card-body p-4">
            <form action="{{ url('change-password') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-medium">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Password Baru</label>
                    <input type="password" name="new_password" class="form-control" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn text-white w-100" style="background:#3a7d44;border-radius:8px;">Ubah Password</button>
            </form>
        </div>
    </div>
@endsection
