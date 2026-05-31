@extends('layouts.app')
@section('title', 'Sales')
@section('subtitle', 'Kelola transaksi penjualan galon')

@section('content')
<div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="card flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Galon Terjual Hari Ini</p>
                <p class="text-2xl font-bold text-slate-800 mt-0.5">{{ $totalGalon }}</p>
            </div>
        </div>
        <div class="card flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-400">Pendapatan Hari Ini</p>
                <p class="text-xl font-bold text-slate-800 mt-0.5">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card !p-0 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-800">Daftar Transaksi</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $sales->total() }} transaksi tercatat</p>
            </div>
            <button onclick="openAddModal()" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                Tambah Penjualan
            </button>
        </div>
        <!-- Filters -->
        <div class="px-5 pb-4">
            <form action="{{ route('sales.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                <input type="text" name="search" placeholder="Cari nama pelanggan..." value="{{ request('search') }}" class="form-input flex-1">
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-input sm:w-36">
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-input sm:w-36">
                <button type="submit" class="btn-secondary shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Cari
                </button>
                @if(request('search') || request('start_date'))
                    <a href="{{ route('sales.index') }}" class="btn-secondary shrink-0">Reset</a>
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
                        <th class="table-th">Pelanggan</th>
                        <th class="table-th text-center">Jumlah</th>
                        <th class="table-th text-right">Harga/Galon</th>
                        <th class="table-th text-right">Total</th>
                        <th class="table-th text-center">Bayar</th>
                        <th class="table-th text-center pr-5">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $index => $sale)
                        <tr class="border-t border-slate-50 hover:bg-slate-50/60 transition-colors duration-150">
                            <td class="table-td pl-5 text-slate-300 text-xs font-medium">{{ $sales->firstItem() + $index }}</td>
                            <td class="table-td">
                                <span class="text-xs font-medium text-slate-600">{{ \Carbon\Carbon::parse($sale->transaction_date)->format('d M Y') }}</span>
                            </td>
                            <td class="table-td">
                                <p class="font-semibold text-slate-700">{{ $sale->customer_name }}</p>
                                @if($sale->customer_phone)
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $sale->customer_phone }}</p>
                                @endif
                            </td>
                            <td class="table-td text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 text-sm font-bold">{{ $sale->quantity }}</span>
                            </td>
                            <td class="table-td text-right text-xs text-slate-400">Rp {{ number_format($sale->price_per_gallon, 0, ',', '.') }}</td>
                            <td class="table-td text-right font-semibold text-slate-800">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                            <td class="table-td text-center">
                                @if($sale->payment_method === 'Cash')
                                    <span class="badge-success">Cash</span>
                                @elseif($sale->payment_method === 'Transfer')
                                    <span class="badge-info">Transfer</span>
                                @else
                                    <span class="badge-warning">Hutang</span>
                                @endif
                            </td>
                            <td class="table-td text-center pr-5">
                                <div class="flex items-center justify-center gap-0.5">
                                    <button onclick="editSale({{ json_encode($sale) }})" class="action-btn-edit" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="confirmDelete(event, this, 'Hapus transaksi ini?')">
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
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <p class="text-sm text-slate-400">Belum ada transaksi</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sales->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $sales->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

<!-- ═══ Modal ═══ -->
<div id="saleModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] modal-overlay" onclick="closeModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl shadow-slate-200/50 w-full max-w-lg ring-1 ring-slate-100 modal-card">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800" id="modalTitle">Tambah Penjualan</h3>
                <button onclick="closeModal()" class="p-2 rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="saleForm" action="{{ route('sales.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="customer_name" id="customer_name" required placeholder="Min. 3 karakter" class="form-input">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">No. HP</label>
                            <input type="text" name="customer_phone" id="customer_phone" placeholder="08xx" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="transaction_date" id="transaction_date" required value="{{ date('Y-m-d') }}" class="form-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Jumlah Galon</label>
                            <input type="number" name="quantity" id="quantity" min="1" max="999" required placeholder="0" class="form-input" oninput="calculateTotal()">
                        </div>
                        <div>
                            <label class="form-label">Harga/Galon (Rp)</label>
                            <input type="number" name="price_per_gallon" id="price_per_gallon" min="1" required placeholder="0" class="form-input" oninput="calculateTotal()">
                        </div>
                    </div>
                    <div class="rounded-xl bg-blue-50/70 ring-1 ring-blue-100 p-4 flex items-center justify-between">
                        <span class="text-xs font-semibold text-blue-500">Total Harga</span>
                        <span class="text-lg font-bold text-blue-700" id="total_price_display">Rp 0</span>
                    </div>
                    <div>
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" required class="form-select">
                            <option value="Cash">Cash</option>
                            <option value="Transfer">Transfer</option>
                            <option value="Hutang">Hutang</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Catatan</label>
                        <textarea name="note" id="note" rows="2" placeholder="Keterangan tambahan (opsional)..." class="form-input"></textarea>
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
    function calculateTotal() {
        const qty = parseFloat(document.getElementById('quantity').value) || 0;
        const price = parseFloat(document.getElementById('price_per_gallon').value) || 0;
        document.getElementById('total_price_display').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(qty * price);
    }
    function openAddModal() {
        document.getElementById('saleModal').classList.remove('hidden');
        document.getElementById('saleForm').reset();
        document.getElementById('saleForm').action = "{{ route('sales.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah Penjualan";
        document.getElementById('transaction_date').value = "{{ date('Y-m-d') }}";
        document.getElementById('total_price_display').textContent = 'Rp 0';
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('saleModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    function editSale(sale) {
        document.getElementById('saleModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = "Edit Penjualan";
        document.getElementById('saleForm').action = "/sales/" + sale.id;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('customer_name').value = sale.customer_name;
        document.getElementById('customer_phone').value = sale.customer_phone || '';
        document.getElementById('transaction_date').value = sale.transaction_date ? sale.transaction_date.substring(0, 10) : '';
        document.getElementById('quantity').value = sale.quantity;
        document.getElementById('price_per_gallon').value = sale.price_per_gallon;
        document.getElementById('payment_method').value = sale.payment_method;
        document.getElementById('note').value = sale.note || '';
        calculateTotal();
        document.body.style.overflow = 'hidden';
    }
</script>
@endsection
