@extends('layouts.app')
@section('title', 'Asset')
@section('subtitle', 'Kelola inventaris peralatan usaha')

@section('content')
<div class="space-y-6">
    <!-- Summary -->
    <div class="card flex items-center gap-4">
        <div class="w-11 h-11 rounded-xl bg-violet-50 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        </div>
        <div>
            <p class="text-xs font-medium text-slate-400">Total Nilai Aset Aktif</p>
            <p class="text-xl font-bold text-slate-800 mt-0.5">Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card !p-0 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-800">Daftar Aset</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $assets->total() }} aset terdaftar</p>
            </div>
            <button onclick="openAddModal()" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                Tambah Aset
            </button>
        </div>
        <!-- Filters -->
        <div class="px-5 pb-4">
            <form action="{{ route('assets.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="category" class="form-select sm:w-44">
                    <option value="Semua">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="condition" class="form-select sm:w-40">
                    <option value="Semua">Semua Kondisi</option>
                    <option value="Baik" {{ request('condition') == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Perlu Servis" {{ request('condition') == 'Perlu Servis' ? 'selected' : '' }}>Perlu Servis</option>
                    <option value="Rusak" {{ request('condition') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
                <button type="submit" class="btn-secondary shrink-0">Filter</button>
                @if(request('category') || request('condition'))
                    <a href="{{ route('assets.index') }}" class="btn-secondary shrink-0">Reset</a>
                @endif
            </form>
        </div>
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-t border-slate-100">
                        <th class="table-th pl-5 w-10">#</th>
                        <th class="table-th">Nama Aset</th>
                        <th class="table-th">Kategori</th>
                        <th class="table-th text-center">Unit</th>
                        <th class="table-th text-right">Nilai Beli</th>
                        <th class="table-th text-right">Total Nilai</th>
                        <th class="table-th text-center">Kondisi</th>
                        <th class="table-th text-center pr-5">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assets as $index => $asset)
                        @php
                            $isRusak = $asset->condition === 'Rusak';
                            $isServis = $asset->condition === 'Perlu Servis';
                        @endphp
                        <tr class="border-t border-slate-50 hover:bg-slate-50/60 transition-colors duration-150 {{ $isRusak ? 'bg-red-50/30' : ($isServis ? 'bg-amber-50/20' : '') }}">
                            <td class="table-td pl-5 text-slate-300 text-xs font-medium">{{ $assets->firstItem() + $index }}</td>
                            <td class="table-td font-semibold text-slate-700">{{ $asset->name }}</td>
                            <td class="table-td"><span class="badge-gray">{{ $asset->category }}</span></td>
                            <td class="table-td text-center font-semibold text-slate-700">{{ $asset->unit }}</td>
                            <td class="table-td text-right text-xs text-slate-400">Rp {{ number_format($asset->price, 0, ',', '.') }}</td>
                            <td class="table-td text-right font-semibold text-slate-800">Rp {{ number_format($asset->unit * $asset->price, 0, ',', '.') }}</td>
                            <td class="table-td text-center">
                                @if($asset->condition === 'Baik')
                                    <span class="badge-success">Baik</span>
                                @elseif($isServis)
                                    <span class="badge-warning">Perlu Servis</span>
                                @else
                                    <span class="badge-danger">Rusak</span>
                                @endif
                            </td>
                            <td class="table-td text-center pr-5">
                                <div class="flex items-center justify-center gap-0.5">
                                    <button onclick="editAsset({{ json_encode($asset) }})" class="action-btn-edit" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <form action="{{ route('assets.destroy', $asset) }}" method="POST" onsubmit="confirmDelete(event, this, 'Hapus aset ini?')">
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
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <p class="text-sm text-slate-400">Belum ada aset</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($assets->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $assets->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

<!-- ═══ Modal ═══ -->
<div id="assetModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] modal-overlay" onclick="closeModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl shadow-slate-200/50 w-full max-w-lg ring-1 ring-slate-100 modal-card">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800" id="modalTitle">Tambah Aset</h3>
                <button onclick="closeModal()" class="p-2 rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="assetForm" action="{{ route('assets.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="form-label">Nama Aset</label>
                        <input type="text" name="name" id="name" required placeholder="Cth: Mesin RO" class="form-input">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Kategori</label>
                            <select name="category" id="category" required class="form-select">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Kondisi</label>
                            <select name="condition" id="condition" required class="form-select">
                                <option value="Baik">Baik</option>
                                <option value="Perlu Servis">Perlu Servis</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Jumlah Unit</label>
                            <input type="number" name="unit" id="unit" min="1" required placeholder="0" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Harga/Unit (Rp)</label>
                            <input type="number" name="price" id="price" min="0" required placeholder="0" class="form-input">
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Beli</label>
                        <input type="date" name="purchase_date" id="purchase_date" class="form-input">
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
        document.getElementById('assetModal').classList.remove('hidden');
        document.getElementById('assetForm').reset();
        document.getElementById('assetForm').action = "{{ route('assets.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah Aset";
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('assetModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    function editAsset(asset) {
        document.getElementById('assetModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = "Edit Aset";
        document.getElementById('assetForm').action = "/assets/" + asset.id;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('name').value = asset.name;
        document.getElementById('category').value = asset.category;
        document.getElementById('condition').value = asset.condition;
        document.getElementById('unit').value = asset.unit;
        document.getElementById('price').value = asset.price;
        document.getElementById('purchase_date').value = asset.purchase_date ? asset.purchase_date.substring(0, 10) : '';
        document.body.style.overflow = 'hidden';
    }
</script>
@endsection
