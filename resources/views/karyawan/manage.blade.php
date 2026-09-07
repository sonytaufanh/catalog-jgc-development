@extends('template')

@section('page-heading')
    <h4>Manajemen User</h4>
    <p>Kelola akun pengguna CMS</p>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <!-- User List -->
    <div class="card mb-3" style="border:none;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Daftar User</h6>
                <button type="button" class="btn btn-sm text-white" style="background:#3a7d44;border-radius:8px;" onclick="$('#createUserModal').modal('show')">
                    <i class="bi bi-plus me-1"></i>Tambah User
                </button>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th style="font-size:11px;text-transform:uppercase;color:#999;font-weight:600;">Nama</th>
                            <th style="font-size:11px;text-transform:uppercase;color:#999;font-weight:600;">Email</th>
                            <th style="font-size:11px;text-transform:uppercase;color:#999;font-weight:600;">No. Telp</th>
                            <th style="font-size:11px;text-transform:uppercase;color:#999;font-weight:600;">Role</th>
                            <th style="font-size:11px;text-transform:uppercase;color:#999;font-weight:600;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="fw-medium">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td>
                                    @if($user->role === 'super_admin')
                                        <span class="badge" style="background:#1a1a1a;color:#fff;font-size:11px;">Super Admin</span>
                                    @elseif($user->role === 'approval')
                                        <span class="badge" style="background:#e8f5e9;color:#2e7d32;font-size:11px;">Approval</span>
                                    @elseif($user->role === 'sales')
                                        <span class="badge" style="background:#e3f2fd;color:#1565c0;font-size:11px;">Sales</span>
                                    @else
                                        <span class="badge" style="background:#f5f5f5;color:#666;font-size:11px;">Admin</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="openEditUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}', '{{ addslashes($user->phone ?? '') }}', '{{ $user->role }}')"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-warning me-1" onclick="openResetPw({{ $user->id }}, '{{ addslashes($user->name) }}')" title="Reset Password"><i class="bi bi-key"></i></button>
                                    @if($user->id !== Auth::id())
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="openDeleteUser({{ $user->id }}, '{{ addslashes($user->name) }}')"><i class="bi bi-trash"></i></button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(false)
    <!-- PIN moved to Approval page -->
    @endif

    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold">Tambah User</h6>
                    <button type="button" style="background:none;border:none;font-size:24px;cursor:pointer;" onclick="$('#createUserModal').modal('hide')">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('user/store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium">Nama</label>
                            <input type="text" name="user_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <input type="email" name="user_email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">No. Telp</label>
                            <input type="text" name="user_phone" class="form-control" placeholder="0812xxxxxxx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Role</label>
                            <select name="user_role" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="approval">Approval</option>
                                <option value="sales">Sales</option>
                                @if(Auth::user()->role === 'super_admin')
                                    <option value="super_admin">Super Admin</option>
                                @endif
                            </select>
                        </div>
                        <p class="text-muted" style="font-size:12px;"><i class="bi bi-info-circle me-1"></i>Password default: <strong>modern888</strong></p>
                        <input type="hidden" name="user_password" value="modern888">
                        <button type="submit" class="btn text-white w-100" style="background:#3a7d44;border-radius:8px;">Buat Akun</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold">Edit User</h6>
                    <button type="button" style="background:none;border:none;font-size:24px;cursor:pointer;" onclick="$('#editUserModal').modal('hide')">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ url('user/update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" id="editUserId">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Nama</label>
                            <input type="text" name="user_name" id="editUserName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <input type="email" name="user_email" id="editUserEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">No. Telp</label>
                            <input type="text" name="user_phone" id="editUserPhone" class="form-control" placeholder="0812xxxxxxx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Role</label>
                            <select name="user_role" id="editUserRole" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="approval">Approval</option>
                                <option value="sales">Sales</option>
                                @if(Auth::user()->role === 'super_admin')
                                    <option value="super_admin">Super Admin</option>
                                @endif
                            </select>
                        </div>
                        <button type="submit" class="btn text-white w-100" style="background:#3a7d44;border-radius:8px;">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div class="modal fade" id="resetPwModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-key" style="font-size:36px;color:#f59e0b;"></i>
                    <h6 class="fw-bold mt-2">Reset Password?</h6>
                    <p class="text-muted" style="font-size:13px;" id="resetPwText"></p>
                    <p style="font-size:12px;">Password akan di-reset ke: <strong>modern888</strong></p>
                    <div class="d-flex gap-2 justify-content-center mt-3">
                        <button type="button" class="btn btn-light px-3" onclick="$('#resetPwModal').modal('hide')">Batal</button>
                        <form id="resetPwForm" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-warning px-3">Reset</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-triangle" style="font-size:36px;color:#e65100;"></i>
                    <h6 class="fw-bold mt-2">Hapus User?</h6>
                    <p class="text-muted" style="font-size:13px;" id="deleteUserText"></p>
                    <div class="d-flex gap-2 justify-content-center mt-3">
                        <button type="button" class="btn btn-light px-3" onclick="$('#deleteUserModal').modal('hide')">Batal</button>
                        <a id="deleteUserLink" href=""><button type="button" class="btn btn-danger px-3">Hapus</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function openEditUser(id, name, email, phone, role) {
            document.getElementById('editUserId').value = id;
            document.getElementById('editUserName').value = name;
            document.getElementById('editUserEmail').value = email;
            document.getElementById('editUserPhone').value = phone;
            document.getElementById('editUserRole').value = role;
            $('#editUserModal').modal('show');
        }
        function openResetPw(id, name) {
            document.getElementById('resetPwText').textContent = 'Password "' + name + '" akan direset.';
            document.getElementById('resetPwForm').action = '/user/' + id + '/reset-password';
            $('#resetPwModal').modal('show');
        }
        function openDeleteUser(id, name) {
            document.getElementById('deleteUserLink').href = '/user/' + id + '/delete';
            document.getElementById('deleteUserText').textContent = '"' + name + '" akan dihapus permanen.';
            $('#deleteUserModal').modal('show');
        }
    </script>
@endpush
