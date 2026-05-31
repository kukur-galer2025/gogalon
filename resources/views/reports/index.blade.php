@extends('layouts.app')
@section('title', 'Report')
@section('subtitle', 'Laporan keuangan dan analitik bisnis')

@section('content')
<div class="space-y-6">
    <!-- Filter -->
    <div class="card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">Laporan Keuangan</h2>
            <p class="text-xs text-slate-400 mt-0.5">
                {{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}
            </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2">
            <form action="{{ route('reports.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2" id="filterForm">
                <select name="periode" id="periode" class="form-select sm:w-36" onchange="toggleCustom()">
                    <option value="hari_ini" {{ $periode == 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="minggu_ini" {{ $periode == 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="bulan_ini" {{ $periode == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="custom" {{ $periode == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
                <div id="customDates" class="{{ $periode == 'custom' ? 'flex' : 'hidden' }} gap-2">
                    <input type="date" name="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}" class="form-input sm:w-36">
                    <input type="date" name="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}" class="form-input sm:w-36">
                </div>
                <button type="submit" class="btn-primary">Tampilkan</button>
                <a href="{{ route('reports.export', request()->all()) }}" class="btn-secondary flex items-center gap-2" target="_blank">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export PDF
                </a>
            </form>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card !p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400">Pendapatan</p>
            </div>
            <p class="text-xl font-bold text-slate-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="card !p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400">Pengeluaran</p>
            </div>
            <p class="text-xl font-bold text-slate-800">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
        </div>
        <div class="card !p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl {{ $labaBersih >= 0 ? 'bg-emerald-50' : 'bg-red-50' }} flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 {{ $labaBersih >= 0 ? 'text-emerald-500' : 'text-red-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400">{{ $labaBersih >= 0 ? 'Laba Bersih' : 'Rugi Bersih' }}</p>
            </div>
            <p class="text-xl font-bold {{ $labaBersih >= 0 ? 'text-emerald-600' : 'text-red-500' }}">Rp {{ number_format(abs($labaBersih), 0, ',', '.') }}</p>
            @if($totalPendapatan > 0)
                <p class="text-[11px] text-slate-400 mt-1">Margin: {{ round(($labaBersih / $totalPendapatan) * 100, 1) }}%</p>
            @endif
        </div>
        <div class="card !p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl bg-violet-50 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400">Galon Terjual</p>
            </div>
            <p class="text-xl font-bold text-slate-800">{{ number_format($totalGalon, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Unit</p>
        </div>
    </div>

    <!-- Chart -->
    <div class="card">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-slate-800">Tren Pendapatan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Berdasarkan periode filter</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-blue-400"></div>
                <span class="text-[11px] text-slate-400">Pendapatan</span>
            </div>
        </div>
        <div class="relative" style="height: 260px;">
            <canvas id="salesChart"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleCustom() {
        const v = document.getElementById('periode').value;
        const cd = document.getElementById('customDates');
        cd.classList.toggle('hidden', v !== 'custom');
        cd.classList.toggle('flex', v === 'custom');
    }

    const ctx = document.getElementById('salesChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(96,165,250,0.15)');
    gradient.addColorStop(1, 'rgba(96,165,250,0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartDates) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($chartSales) !!},
                backgroundColor: gradient,
                borderColor: 'rgb(96, 165, 250)',
                borderWidth: 2,
                pointBackgroundColor: 'white',
                pointBorderColor: 'rgb(96, 165, 250)',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#94a3b8',
                    bodyColor: '#f1f5f9',
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false,
                    callbacks: {
                        label: ctx => 'Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y)
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 11, family: 'Inter' } },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9', drawBorder: false },
                    border: { display: false },
                    ticks: {
                        color: '#94a3b8',
                        font: { size: 11, family: 'Inter' },
                        callback: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v)
                    }
                }
            }
        }
    });
</script>
@endsection
