@extends('layouts.app')
@section('title', 'Supply')
@section('subtitle', 'Pantau ketersediaan stok bahan operasional')

@section('content')
<div class="space-y-6">
    <!-- Status Cards -->
    <div class="grid grid-cols-3 gap-4">
        <div class="card !p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400">Aman</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $stokAman }}</p>
                </div>
            </div>
        </div>
        <div class="card !p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400">Menipis</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $stokMenipis }}</p>
                </div>
            </div>
        </div>
        <div class="card !p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400">Habis</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $stokHabis }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($stokHabis > 0 || $stokMenipis > 0)
    <div class="flex items-start gap-3 bg-amber-50/60 ring-1 ring-amber-100 rounded-2xl p-4">
        <svg class="w-5 h-5 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        <p class="text-sm text-amber-700">Terdapat <strong>{{ $stokHabis }} item habis</strong> dan <strong>{{ $stokMenipis }} item menipis</strong>. Segera lakukan restock.</p>
    </div>
    @endif

    <!-- Table Card -->
    <div class="card !p-0 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-800">Daftar Stok Barang</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $supplies->total() }} item terdaftar</p>
            </div>
            <button onclick="openAddModal()" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                Tambah Stok
            </button>
        </div>
        <div class="px-5 pb-4">
            <form action="{{ route('supplies.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="category" class="form-select sm:w-40">
                    <option value="Semua">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select sm:w-36">
                    <option value="Semua">Semua Status</option>
                    <option value="Aman" {{ request('status') == 'Aman' ? 'selected' : '' }}>Aman</option>
                    <option value="Menipis" {{ request('status') == 'Menipis' ? 'selected' : '' }}>Menipis</option>
                    <option value="Habis" {{ request('status') == 'Habis' ? 'selected' : '' }}>Habis</option>
                </select>
                <button type="submit" class="btn-secondary shrink-0">Filter</button>
                @if(request('category') || request('status'))
                    <a href="{{ route('supplies.index') }}" class="btn-secondary shrink-0">Reset</a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-t border-slate-100">
                        <th class="table-th pl-5 w-10">#</th>
                        <th class="table-th">Nama Barang</th>
                        <th class="table-th">Kategori</th>
                        <th class="table-th text-center">Stok</th>
                        <th class="table-th text-center">Min.</th>
                        <th class="table-th text-center">Level</th>
                        <th class="table-th text-center">Status</th>
                        <th class="table-th text-center pr-5">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($supplies as $index => $supply)
                        @php
                            $isHabis = $supply->current_stock <= 0;
                            $isMenipis = !$isHabis && $supply->current_stock < ($supply->min_stock * 2);
                            $pct = $supply->min_stock > 0 ? min(100, ($supply->current_stock / ($supply->min_stock * 2)) * 100) : 100;
                            $barColor = $isHabis ? 'bg-red-400' : ($isMenipis ? 'bg-amber-400' : 'bg-emerald-400');
                        @endphp
                        <tr class="border-t border-slate-50 hover:bg-slate-50/60 transition-colors duration-150 {{ $isHabis ? 'bg-red-50/20' : ($isMenipis ? 'bg-amber-50/15' : '') }}">
                            <td class="table-td pl-5 text-slate-300 text-xs font-medium">{{ $supplies->firstItem() + $index }}</td>
                            <td class="table-td font-semibold text-slate-700">{{ $supply->name }}</td>
                            <td class="table-td"><span class="badge-gray">{{ $supply->category }}</span></td>
                            <td class="table-td text-center">
                                <span class="text-lg font-bold {{ $isHabis ? 'text-red-500' : ($isMenipis ? 'text-amber-500' : 'text-slate-700') }}">{{ $supply->current_stock }}</span>
                            </td>
                            <td class="table-td text-center text-xs text-slate-400">{{ $supply->min_stock }}</td>
                            <td class="table-td">
                                <div class="w-20 mx-auto">
                                    <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="{{ $barColor }} h-full rounded-full transition-all" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="table-td text-center">
                                @if($isHabis)
                                    <span class="badge-danger">Habis</span>
                                @elseif($isMenipis)
                                    <span class="badge-warning">Menipis</span>
                                @else
                                    <span class="badge-success">Aman</span>
                                @endif
                            </td>
                            <td class="table-td text-center pr-5">
                                <div class="flex items-center justify-center gap-0.5">
                                    <button onclick="editSupply({{ json_encode($supply) }})" class="action-btn-edit" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <form action="{{ route('supplies.destroy', $supply) }}" method="POST" onsubmit="confirmDelete(event, this, 'Hapus item ini?')">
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
                            <td colspan="8" class="py-20 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    </div>
                                    <p class="text-sm text-slate-400">Belum ada stok barang</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($supplies->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $supplies->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

<!-- ═══ Modal ═══ -->
<div id="supplyModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] modal-overlay" onclick="closeModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl shadow-slate-200/50 w-full max-w-lg ring-1 ring-slate-100 modal-card">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800" id="modalTitle">Tambah Stok Baru</h3>
                <button onclick="closeModal()" class="p-2 rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="supplyForm" action="{{ route('supplies.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="name" id="name" required placeholder="Cth: Filter Sedimen 10 inch" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category" id="category" required class="form-select">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Stok Saat Ini</label>
                            <input type="number" name="current_stock" id="current_stock" min="0" required placeholder="0" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Stok Minimum</label>
                            <input type="number" name="min_stock" id="min_stock" min="0" required placeholder="0" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Jumlah Pembelian Stok Baru</label>
                        <input type="number" name="add_stock" id="add_stock" min="0" placeholder="0" class="form-input">
                        <p class="text-xs text-slate-400 mt-1">Isi ini jika ingin menambah jumlah stok saat ini (opsional).</p>
                    </div>
                    <div class="rounded-xl bg-blue-50/60 ring-1 ring-blue-100 p-3 text-xs text-blue-600">
                        <strong>Status otomatis:</strong> Aman jika ≥ 2× stok min · Menipis jika &lt; 2× stok min · Habis jika ≤ 0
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
        document.getElementById('supplyModal').classList.remove('hidden');
        document.getElementById('supplyForm').reset();
        document.getElementById('supplyForm').action = "{{ route('supplies.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah Stok Baru";
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('supplyModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    function editSupply(supply) {
        document.getElementById('supplyModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = "Update Stok";
        document.getElementById('supplyForm').action = "/supplies/" + supply.id;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('name').value = supply.name;
        document.getElementById('category').value = supply.category;
        document.getElementById('current_stock').value = supply.current_stock;
        document.getElementById('min_stock').value = supply.min_stock;
        document.getElementById('add_stock').value = '';
        document.body.style.overflow = 'hidden';
    }
</script>
@endsection
