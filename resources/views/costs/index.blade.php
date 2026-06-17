@extends('layouts.app')
@section('title', 'Cost')
@section('subtitle', 'Pantau biaya operasional usaha')

@section('content')
<div class="space-y-6">
    <!-- Summary -->
    <div class="card flex items-center gap-4">
        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <div>
            <p class="text-xs font-medium text-slate-400">Total Pengeluaran Bulan Ini</p>
            <p class="text-xl font-bold text-slate-800 mt-0.5">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card !p-0 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-800">Daftar Pengeluaran</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $costs->total() }} pengeluaran tercatat</p>
            </div>
            <button onclick="openAddModal()" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                Tambah Pengeluaran
            </button>
        </div>
        <!-- Filters -->
        <div class="px-5 pb-4">
            <form action="{{ route('costs.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="category" class="form-select sm:w-44">
                    <option value="Semua">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-input sm:w-36">
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-input sm:w-36">
                <button type="submit" class="btn-secondary shrink-0">Filter</button>
                @if(request('category') || request('start_date'))
                    <a href="{{ route('costs.index') }}" class="btn-secondary shrink-0">Reset</a>
                @endif
            </form>
        </div>
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-t border-slate-100">
                        <th class="table-th pl-5 w-10">#</th>
                        <th class="table-th">Tanggal</th>
                        <th class="table-th">Kategori</th>
                        <th class="table-th">Deskripsi</th>
                        <th class="table-th text-right">Jumlah (Rp)</th>
                        <th class="table-th text-center pr-5">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($costs as $index => $cost)
                        @php
                            $catColors = [
                                'Listrik' => 'badge-warning', 'Gaji Karyawan' => 'badge-info',
                                'Sewa Tempat' => 'badge-gray', 'Servis Mesin' => 'badge-danger',
                                'Bahan Baku' => 'badge-success', 'Transportasi' => 'badge-info',
                            ];
                            $badge = $catColors[$cost->category] ?? 'badge-gray';
                        @endphp
                        <tr class="border-t border-slate-50 hover:bg-slate-50/60 transition-colors duration-150">
                            <td class="table-td pl-5 text-slate-300 text-xs font-medium">{{ $costs->firstItem() + $index }}</td>
                            <td class="table-td text-xs font-medium text-slate-600">{{ \Carbon\Carbon::parse($cost->cost_date)->format('d M Y') }}</td>
                            <td class="table-td"><span class="{{ $badge }}">{{ $cost->category }}</span></td>
                            <td class="table-td text-slate-600">{{ $cost->description }}</td>
                            <td class="table-td text-right font-semibold text-slate-800">Rp {{ number_format($cost->amount, 0, ',', '.') }}</td>
                            <td class="table-td text-center pr-5">
                                <div class="flex items-center justify-center gap-0.5">
                                    <button onclick="editCost({{ json_encode($cost) }})" class="action-btn-edit" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <form action="{{ route('costs.destroy', $cost) }}" method="POST" onsubmit="confirmDelete(event, this, 'Hapus pengeluaran ini?')">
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
                            <td colspan="6" class="py-20 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <p class="text-sm text-slate-400">Belum ada pengeluaran</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($costs->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $costs->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

<!-- ═══ Modal ═══ -->
<div id="costModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] modal-overlay" onclick="closeModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl shadow-slate-200/50 w-full max-w-lg ring-1 ring-slate-100 modal-card">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800" id="modalTitle">Tambah Pengeluaran</h3>
                <button onclick="closeModal()" class="p-2 rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="costForm" action="{{ route('costs.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category" id="category" required class="form-select">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="cost_date" id="cost_date" required value="{{ date('Y-m-d') }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <input type="text" name="description" id="description" required placeholder="Keterangan pengeluaran" class="form-input">
                    </div>
                    
                    <div id="supply-fields" class="hidden space-y-4">
                        <div>
                            <label class="form-label">Pilih Barang (Supply)</label>
                            <select name="supply_id" id="supply_id" class="form-select">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($supplies as $supply)
                                    <option value="{{ $supply->id }}">{{ $supply->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Jumlah (Qty)</label>
                                <input type="number" name="quantity" id="quantity" min="1" placeholder="0" class="form-input" oninput="calculateAmount()">
                            </div>
                            <div>
                                <label class="form-label">Harga Satuan (Rp)</label>
                                <input type="number" name="unit_price" id="unit_price" min="0" placeholder="0" class="form-input" oninput="calculateAmount()">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Jumlah (Rp) Total</label>
                        <input type="number" name="amount" id="amount" min="1" required placeholder="0" class="form-input">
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
    document.getElementById('category').addEventListener('change', function() {
        toggleSupplyFields(this.value);
    });

    function toggleSupplyFields(category) {
        if(category === 'Bahan Baku') {
            document.getElementById('supply-fields').classList.remove('hidden');
            document.getElementById('amount').setAttribute('readonly', true);
            document.getElementById('amount').classList.add('bg-slate-100', 'cursor-not-allowed');
        } else {
            document.getElementById('supply-fields').classList.add('hidden');
            document.getElementById('amount').removeAttribute('readonly');
            document.getElementById('amount').classList.remove('bg-slate-100', 'cursor-not-allowed');
        }
    }

    function calculateAmount() {
        let qty = document.getElementById('quantity').value;
        let price = document.getElementById('unit_price').value;
        if(qty && price) {
            document.getElementById('amount').value = qty * price;
        }
    }

    function openAddModal() {
        document.getElementById('costModal').classList.remove('hidden');
        document.getElementById('costForm').reset();
        document.getElementById('costForm').action = "{{ route('costs.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah Pengeluaran";
        document.getElementById('cost_date').value = "{{ date('Y-m-d') }}";
        toggleSupplyFields(document.getElementById('category').value);
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('costModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    function editCost(cost) {
        document.getElementById('costModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = "Edit Pengeluaran";
        document.getElementById('costForm').action = "/costs/" + cost.id;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('category').value = cost.category;
        document.getElementById('cost_date').value = cost.cost_date ? cost.cost_date.substring(0, 10) : '';
        document.getElementById('description').value = cost.description;
        document.getElementById('amount').value = cost.amount;
        document.getElementById('supply_id').value = cost.supply_id || '';
        document.getElementById('quantity').value = cost.quantity || '';
        document.getElementById('unit_price').value = cost.unit_price || '';
        toggleSupplyFields(cost.category);
        document.body.style.overflow = 'hidden';
    }
</script>
@endsection
