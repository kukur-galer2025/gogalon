@extends('layouts.app')
@section('title', 'Kelola User')
@section('subtitle', 'Manajemen akun pengguna dan hak akses')

@section('content')
<div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-3 gap-4">
        @php
            $allUsers = \App\Models\User::all();
            $adminCount    = $allUsers->where('role', 'admin')->count();
            $pemilikCount  = $allUsers->where('role', 'pemilik')->count();
            $karyawanCount = $allUsers->where('role', 'karyawan')->count();
        @endphp
        <div class="card !p-4 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Admin</p>
                <p class="text-2xl font-bold text-slate-800">{{ $adminCount }}</p>
            </div>
        </div>
        <div class="card !p-4 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Pemilik</p>
                <p class="text-2xl font-bold text-slate-800">{{ $pemilikCount }}</p>
            </div>
        </div>
        <div class="card !p-4 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Karyawan</p>
                <p class="text-2xl font-bold text-slate-800">{{ $karyawanCount }}</p>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card !p-0 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-800">Daftar Pengguna</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $users->total() }} akun terdaftar</p>
            </div>
            <button onclick="openAddModal()" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                Tambah User
            </button>
        </div>
        <div class="px-5 pb-4">
            <form action="{{ route('users.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="role" class="form-select sm:w-40">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="pemilik" {{ request('role') == 'pemilik' ? 'selected' : '' }}>Pemilik</option>
                    <option value="karyawan" {{ request('role') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                </select>
                <button type="submit" class="btn-secondary shrink-0">Filter</button>
                @if(request('role'))
                    <a href="{{ route('users.index') }}" class="btn-secondary shrink-0">Reset</a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-t border-slate-100">
                        <th class="table-th pl-5 w-10">#</th>
                        <th class="table-th">Nama</th>
                        <th class="table-th">Email</th>
                        <th class="table-th text-center">Role</th>
                        <th class="table-th text-center">Bergabung</th>
                        <th class="table-th text-center pr-5">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $u)
                        <tr class="border-t border-slate-50 hover:bg-slate-50/60 transition-colors duration-150 {{ $u->id === auth()->id() ? 'bg-blue-50/20' : '' }}">
                            <td class="table-td pl-5 text-slate-300 text-xs font-medium">{{ $users->firstItem() + $index }}</td>
                            <td class="table-td">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center text-slate-600 font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-700">{{ $u->name }}</p>
                                        @if($u->id === auth()->id())
                                            <p class="text-[11px] text-blue-500 font-medium">Akun Anda</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="table-td text-slate-500 text-sm">{{ $u->email }}</td>
                            <td class="table-td text-center">
                                @if($u->role === 'admin')
                                    <span class="badge-info">Admin</span>
                                @elseif($u->role === 'pemilik')
                                    <span class="badge-success">Pemilik</span>
                                @else
                                    <span class="badge-warning">Karyawan</span>
                                @endif
                            </td>
                            <td class="table-td text-center text-xs text-slate-400">{{ $u->created_at->format('d M Y') }}</td>
                            <td class="table-td text-center pr-5">
                                <div class="flex items-center justify-center gap-0.5">
                                    <button onclick="editUser({{ json_encode($u) }})" class="action-btn-edit" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="confirmDelete(event, this, 'Hapus user {{ $u->name }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="action-btn-delete" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center text-sm text-slate-400">Belum ada user</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $users->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

<!-- ═══ Modal ═══ -->
<div id="userModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] modal-overlay" onclick="closeModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl shadow-slate-200/50 w-full max-w-lg ring-1 ring-slate-100 modal-card">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800" id="modalTitle">Tambah User Baru</h3>
                <button onclick="closeModal()" class="p-2 rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="userForm" action="{{ route('users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" id="name" required placeholder="Nama lengkap" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="email" required placeholder="email@contoh.com" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Role</label>
                        <select name="role" id="role" required class="form-select">
                            <option value="karyawan">Karyawan — Sales & Supply</option>
                            <option value="pemilik">Pemilik — Full akses</option>
                            <option value="admin">Admin — Full + kelola user</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label" id="passwordLabel">Password</label>
                            <input type="password" name="password" id="password" placeholder="Min. 6 karakter" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Konfirmasi</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password" class="form-input">
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-400" id="passwordHint"></p>
                </div>
                <div class="px-6 py-4 bg-slate-50/50 rounded-b-2xl flex justify-end gap-2 border-t border-slate-100">
                    <button type="button" onclick="closeModal()" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openAddModal() {
        document.getElementById('userModal').classList.remove('hidden');
        document.getElementById('userForm').reset();
        document.getElementById('userForm').action = "{{ route('users.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah User Baru";
        document.getElementById('passwordLabel').innerText = "Password";
        document.getElementById('passwordHint').innerText = "";
        document.getElementById('password').required = true;
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('userModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    function editUser(user) {
        document.getElementById('userModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = "Edit User";
        document.getElementById('userForm').action = "/users/" + user.id;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('name').value = user.name;
        document.getElementById('email').value = user.email;
        document.getElementById('role').value = user.role;
        document.getElementById('password').value = '';
        document.getElementById('password').required = false;
        document.getElementById('passwordLabel').innerText = "Password (opsional)";
        document.getElementById('passwordHint').innerText = "Kosongkan jika tidak ingin mengganti password.";
        document.body.style.overflow = 'hidden';
    }
</script>
@endsection
