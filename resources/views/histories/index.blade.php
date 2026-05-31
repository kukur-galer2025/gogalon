@extends('layouts.app')
@section('title', 'History')
@section('subtitle', 'Riwayat aktivitas pengguna')

@section('content')
<div class="space-y-6">
    <div class="card !p-0 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-800">Log Aktivitas</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $histories->total() }} aktivitas · Read-only audit trail</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span></span>
                <span class="text-[11px] text-slate-400 font-medium">Live</span>
            </div>
        </div>
        <!-- Filters -->
        <div class="px-5 pb-4">
            <form action="{{ route('histories.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2 flex-wrap">
                <select name="user_id" class="form-select sm:w-40">
                    <option value="">Semua User</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
                <select name="menu" class="form-select sm:w-32">
                    <option value="">Semua Menu</option>
                    @foreach(['Sales','Cost','Asset','Supply','Auth','Users'] as $m)
                        <option value="{{ $m }}" {{ request('menu') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
                <select name="action" class="form-select sm:w-32">
                    <option value="">Semua Aksi</option>
                    @foreach(['tambah','edit','hapus','login','logout'] as $a)
                        <option value="{{ $a }}" {{ request('action') == $a ? 'selected' : '' }}>{{ ucfirst($a) }}</option>
                    @endforeach
                </select>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-input sm:w-36">
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-input sm:w-36">
                <button type="submit" class="btn-secondary shrink-0">Filter</button>
                @if(request()->hasAny(['user_id','menu','action','start_date','end_date']))
                    <a href="{{ route('histories.index') }}" class="btn-secondary shrink-0">Reset</a>
                @endif
            </form>
        </div>
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-t border-slate-100">
                        <th class="table-th pl-5 w-10">#</th>
                        <th class="table-th">Waktu</th>
                        <th class="table-th">Pengguna</th>
                        <th class="table-th text-center">Menu</th>
                        <th class="table-th text-center">Aksi</th>
                        <th class="table-th">Deskripsi</th>
                        <th class="table-th text-center pr-5">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($histories as $index => $history)
                        @php
                            $actionBadge = match($history->action) {
                                'tambah' => 'badge-success',
                                'edit'   => 'badge-info',
                                'hapus'  => 'badge-danger',
                                default  => 'badge-gray',
                            };
                        @endphp
                        <tr class="border-t border-slate-50 hover:bg-slate-50/60 transition-colors duration-150">
                            <td class="table-td pl-5 text-slate-300 text-xs font-medium">{{ $histories->firstItem() + $index }}</td>
                            <td class="table-td">
                                <p class="text-xs font-medium text-slate-600">{{ $history->created_at->format('d M Y') }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $history->created_at->format('H:i:s') }}</p>
                            </td>
                            <td class="table-td">
                                @if($history->user)
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 text-[11px] font-bold shrink-0">
                                            {{ strtoupper(substr($history->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-slate-700">{{ $history->user->name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $history->user->role_label }}</p>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs">Sistem</span>
                                @endif
                            </td>
                            <td class="table-td text-center"><span class="badge-gray">{{ $history->menu }}</span></td>
                            <td class="table-td text-center"><span class="{{ $actionBadge }}">{{ ucfirst($history->action) }}</span></td>
                            <td class="table-td text-sm text-slate-500 max-w-xs truncate">{{ $history->description }}</td>
                            <td class="table-td text-center pr-5">
                                @if($history->before || $history->after)
                                    <button onclick="showDetail({{ $history->id }})" class="action-btn-edit" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </button>
                                @else
                                    <span class="text-slate-200">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-20 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <p class="text-sm text-slate-400">Belum ada riwayat aktivitas</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($histories->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $histories->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-[2px] modal-overlay" onclick="closeDetail()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl shadow-slate-200/50 w-full max-w-2xl ring-1 ring-slate-100 modal-card max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800">Detail Perubahan</h3>
                <button onclick="closeDetail()" class="p-2 rounded-lg text-slate-300 hover:text-slate-500 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Sebelum</p>
                    <pre id="detailBefore" class="bg-red-50/50 ring-1 ring-red-100 rounded-xl p-4 text-xs text-slate-600 overflow-x-auto whitespace-pre-wrap font-mono"></pre>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Sesudah</p>
                    <pre id="detailAfter" class="bg-emerald-50/50 ring-1 ring-emerald-100 rounded-xl p-4 text-xs text-slate-600 overflow-x-auto whitespace-pre-wrap font-mono"></pre>
                </div>
            </div>
        </div>
    </div>
</div>

@foreach($histories as $h)
    @if($h->before || $h->after)
        <script>window['history_{{ $h->id }}'] = { before: {!! json_encode($h->before, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) !!}, after: {!! json_encode($h->after, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) !!} };</script>
    @endif
@endforeach
@endsection

@section('scripts')
<script>
    function showDetail(id) {
        const data = window['history_' + id];
        if (!data) return;
        document.getElementById('detailBefore').textContent = data.before ? JSON.stringify(data.before, null, 2) : '(tidak ada)';
        document.getElementById('detailAfter').textContent = data.after ? JSON.stringify(data.after, null, 2) : '(tidak ada)';
        document.getElementById('detailModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeDetail() {
        document.getElementById('detailModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
</script>
@endsection
