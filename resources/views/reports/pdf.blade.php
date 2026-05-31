<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan GO GALON</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1565C0;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #1565C0;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-box td {
            width: 25%;
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .summary-box h3 {
            margin: 0 0 5px;
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }
        .summary-box p {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            color: #1565C0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #1565C0;
            color: white;
        }
        h2 {
            font-size: 16px;
            color: #1565C0;
            margin-bottom: 10px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .profit { color: #2E7D32; }
        .loss { color: #C62828; }
    </style>
</head>
<body>

    <div class="header">
        <h1>GO GALON</h1>
        <p>Laporan Keuangan & Operasional</p>
        <p>Periode: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
    </div>

    <table class="summary-box">
        <tr>
            <td>
                <h3>Total Pendapatan</h3>
                <p>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </td>
            <td>
                <h3>Total Pengeluaran</h3>
                <p>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
            </td>
            <td>
                <h3>Laba Bersih</h3>
                <p class="{{ $labaBersih >= 0 ? 'profit' : 'loss' }}">
                    Rp {{ number_format($labaBersih, 0, ',', '.') }}
                </p>
            </td>
            <td>
                <h3>Galon Terjual</h3>
                <p>{{ number_format($totalGalon, 0, ',', '.') }} Galon</p>
            </td>
        </tr>
    </table>

    <h2>Rincian Penjualan (Pemasukan)</h2>
    @if(count($sales) > 0)
    <table class="table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="30%">Pelanggan</th>
                <th width="15%" class="text-center">Qty Galon</th>
                <th width="15%" class="text-right">Harga/Galon</th>
                <th width="20%" class="text-right">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $index => $sale)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($sale->transaction_date)->format('d/m/Y') }}</td>
                <td>{{ $sale->customer_name }}</td>
                <td class="text-center">{{ $sale->quantity }}</td>
                <td class="text-right">Rp {{ number_format($sale->price_per_gallon, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>Tidak ada data penjualan pada periode ini.</p>
    @endif

    <h2>Rincian Pengeluaran (Biaya)</h2>
    @if(count($costs) > 0)
    <table class="table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="25%">Kategori</th>
                <th width="35%">Deskripsi</th>
                <th width="20%" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($costs as $index => $cost)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($cost->cost_date)->format('d/m/Y') }}</td>
                <td>{{ $cost->category }}</td>
                <td>{{ $cost->description }}</td>
                <td class="text-right">Rp {{ number_format($cost->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>Tidak ada data pengeluaran pada periode ini.</p>
    @endif

</body>
</html>
