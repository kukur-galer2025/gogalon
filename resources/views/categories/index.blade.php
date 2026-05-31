@extends('layouts.app')
@section('title', 'Kategori')
@section('subtitle', 'Manajemen daftar kategori (Pengeluaran, Aset, Stok)')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">Master Data Kategori</h2>
            <p class="text-xs text-slate-400 mt-0.5">Total {{ $totalCategories }} kategori terdaftar di sistem</p>
        </div>
        <button onclick="openAddModal()" class="btn-primary shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Tambah Kategori
        </button>
    </div>

    <!-- Tabs -->
    <div class="flex border-b border-slate-200">
        <a href="{{ route('categories.index', ['type' => 'cost']) }}" class="px-6 py-3 font-semibold text-sm transition-colors border-b-2 {{ $type == 'cost' ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
            Kategori Pengeluaran
        </a>
        <a href="{{ route('categories.index', ['type' => 'asset']) }}" class="px-6 py-3 font-semibold text-sm transition-colors border-b-2 {{ $type == 'asset' ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
            Kategori Inventaris (Aset)
        </a>
        <a href="{{ route('categories.index', ['type' => 'supply']) }}" class="px-6 py-3 font-semibold text-sm transition-colors border-b-2 {{ $type == 'supply' ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
            Kategori Stok (Supply)
        </a>
    </div>

    <!-- Table Card -->
    <div class="card !p-0 overflow-hidden mt-4">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="table-th pl-5 w-10">#</th>
                        <th class="table-th">Nama Kategori</th>
                        <th class="table-th w-32 text-center">Tipe Kategori</th>
                        <th class="table-th text-center pr-5 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/60 transition-colors duration-150">
                            <td class="table-td pl-5 text-slate-300 text-xs font-medium">{{ $categories->firstItem() + $index }}</td>
                            <td class="table-td font-semibold text-slate-700">
                                {{ $category->name }}
                            </td>
                            <td class="table-td text-center">
                                @if($category->type == 'cost')
                                    <span class="badge-danger">Pengeluaran</span>
                                @elseif($category->type == 'asset')
                                    <span class="badge-info">Aset</span>
                                @else
                                    <span class="badge-success">Stok</span>
                                @endif
                            </td>
                            <td class="table-td text-center pr-5">
                                <div class="flex items-center justify-center gap-0.5">
                                    <button onclick="editCategory({{ json_encode($category) }})" class="action-btn-edit" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="confirmDelete(event, this, 'Hapus kategori {{ $category->name }}? Data yang menggunakan kategori ini bisa jadi kehilangan referensi kategori.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn-delete" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-20 text-center text-sm text-slate-400">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <p>Belum ada kategori untuk tipe ini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="px-5 py-4 bg-slate-50/50">{{ $categories->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

<!-- ═══ Modal ═══ -->
<div id="categoryModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] modal-overlay" onclick="closeModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl shadow-slate-200/50 w-full max-w-lg ring-1 ring-slate-100 modal-card">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800" id="modalTitle">Tambah Kategori Baru</h3>
                <button onclick="closeModal()" class="p-2 rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="categoryForm" action="{{ route('categories.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="form-label">Tipe Kategori</label>
                        <select name="type" id="type" required class="form-select bg-slate-50 pointer-events-none" tabindex="-1">
                            <option value="cost" {{ $type == 'cost' ? 'selected' : '' }}>Pengeluaran</option>
                            <option value="asset" {{ $type == 'asset' ? 'selected' : '' }}>Inventaris (Aset)</option>
                            <option value="supply" {{ $type == 'supply' ? 'selected' : '' }}>Stok (Supply)</option>
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">* Tipe kategori mengikuti tab yang sedang Anda buka</p>
                    </div>
                    <div>
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="name" id="name" required placeholder="Contoh: Pajak / Kendaraan..." class="form-input">
                    </div>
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
        document.getElementById('categoryModal').classList.remove('hidden');
        document.getElementById('categoryForm').reset();
        document.getElementById('categoryForm').action = "{{ route('categories.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah Kategori Baru";
        document.getElementById('type').value = "{{ $type }}";
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('categoryModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    function editCategory(category) {
        document.getElementById('categoryModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = "Edit Kategori";
        document.getElementById('categoryForm').action = "/categories/" + category.id;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('type').value = category.type;
        document.getElementById('name').value = category.name;
        document.body.style.overflow = 'hidden';
    }
</script>
@endsection
