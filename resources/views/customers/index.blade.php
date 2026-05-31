@extends('layouts.app')
@section('title', 'Pelanggan')
@section('subtitle', 'Daftar pelanggan dan riwayat transaksi')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">Data Pelanggan</h2>
            <p class="text-xs text-slate-400 mt-0.5">Total {{ $totalCustomers }} pelanggan terdaftar</p>
        </div>
        <button onclick="openAddModal()" class="btn-primary shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Tambah Pelanggan
        </button>
    </div>

    <!-- Table Card -->
    <div class="card !p-0 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50">
            <form action="{{ route('customers.index') }}" method="GET" class="flex items-center gap-2 max-w-md">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau nomor HP..." class="form-input pl-9 w-full bg-white">
                </div>
                <button type="submit" class="btn-secondary shrink-0">Cari</button>
                @if(request('search'))
                    <a href="{{ route('customers.index') }}" class="btn-secondary shrink-0 text-slate-400">Reset</a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="table-th pl-5 w-10">#</th>
                        <th class="table-th">Nama Pelanggan</th>
                        <th class="table-th">Nomor HP</th>
                        <th class="table-th">Alamat</th>
                        <th class="table-th text-center">Total Galon Dibeli</th>
                        <th class="table-th text-center pr-5">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $index => $customer)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/60 transition-colors duration-150">
                            <td class="table-td pl-5 text-slate-300 text-xs font-medium">{{ $customers->firstItem() + $index }}</td>
                            <td class="table-td font-semibold text-slate-700">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-50 to-blue-50 border border-blue-100 flex items-center justify-center text-blue-500 font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                                    </div>
                                    {{ $customer->name }}
                                </div>
                            </td>
                            <td class="table-td text-sm text-slate-500">
                                @if($customer->phone)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank" class="flex items-center gap-1.5 text-emerald-600 hover:text-emerald-700 transition-colors">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                                        {{ $customer->phone }}
                                    </a>
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="table-td text-sm text-slate-500 max-w-[200px] truncate">
                                {{ $customer->address ?: '—' }}
                            </td>
                            <td class="table-td text-center">
                                @if($customer->sales_sum_quantity > 0)
                                    <span class="badge-success">{{ number_format($customer->sales_sum_quantity, 0, ',', '.') }} Galon</span>
                                @else
                                    <span class="badge-gray">Belum ada</span>
                                @endif
                            </td>
                            <td class="table-td text-center pr-5">
                                <div class="flex items-center justify-center gap-0.5">
                                    <button onclick="editCustomer({{ json_encode($customer) }})" class="action-btn-edit" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="confirmDelete(event, this, 'Hapus pelanggan ini?')">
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
                            <td colspan="6" class="py-20 text-center text-sm text-slate-400">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <p>Belum ada data pelanggan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
            <div class="px-5 py-4 bg-slate-50/50">{{ $customers->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

<!-- ═══ Modal ═══ -->
<div id="customerModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] modal-overlay" onclick="closeModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl shadow-slate-200/50 w-full max-w-lg ring-1 ring-slate-100 modal-card">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800" id="modalTitle">Tambah Pelanggan Baru</h3>
                <button onclick="closeModal()" class="p-2 rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="customerForm" action="{{ route('customers.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="name" id="name" required placeholder="Cth: Budi Santoso" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="phone" id="phone" placeholder="Cth: 08123456789" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="address" id="address" rows="3" placeholder="Alamat rumah atau toko..." class="form-input resize-none"></textarea>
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
        document.getElementById('customerModal').classList.remove('hidden');
        document.getElementById('customerForm').reset();
        document.getElementById('customerForm').action = "{{ route('customers.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Tambah Pelanggan Baru";
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('customerModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    function editCustomer(customer) {
        document.getElementById('customerModal').classList.remove('hidden');
        document.getElementById('modalTitle').innerText = "Edit Pelanggan";
        document.getElementById('customerForm').action = "/customers/" + customer.id;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('name').value = customer.name;
        document.getElementById('phone').value = customer.phone || '';
        document.getElementById('address').value = customer.address || '';
        document.body.style.overflow = 'hidden';
    }
</script>
@endsection
