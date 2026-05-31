<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Cost;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'bulan_ini');
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        if ($periode == 'hari_ini') {
            $startDate = Carbon::today();
            $endDate = Carbon::today();
        } elseif ($periode == 'minggu_ini') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();
        } elseif ($periode == 'custom' && $request->has('start_date') && $request->has('end_date')) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
        }

        // Summary calculations
        $totalPendapatan = Sale::whereBetween('transaction_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->sum('total_price');
        $totalPengeluaran = Cost::whereBetween('cost_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->sum('amount');
        $labaBersih = $totalPendapatan - $totalPengeluaran;
        $totalGalon = Sale::whereBetween('transaction_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->sum('quantity');

        // Chart Data (Dynamic based on selected period)
        $chartDates = [];
        $chartSales = [];
        
        $salesData = Sale::whereBetween('transaction_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->selectRaw('DATE(transaction_date) as date, SUM(total_price) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $currentDate = $startDate->copy();
        
        // Prevent infinite loops / too many points if date range is very large
        $maxDays = 90; 
        if ($startDate->diffInDays($endDate) <= $maxDays) {
            while ($currentDate->lte($endDate)) {
                $dateString = $currentDate->format('Y-m-d');
                $chartDates[] = $currentDate->format('d M');
                $chartSales[] = isset($salesData[$dateString]) ? $salesData[$dateString] : 0;
                $currentDate->addDay();
            }
        } else {
            // Fallback for very large ranges: just show the available data points
            foreach ($salesData as $date => $total) {
                $chartDates[] = Carbon::parse($date)->format('d M y');
                $chartSales[] = $total;
            }
        }

        return view('reports.index', compact(
            'periode', 'startDate', 'endDate', 
            'totalPendapatan', 'totalPengeluaran', 'labaBersih', 'totalGalon',
            'chartDates', 'chartSales'
        ));
    }

    public function exportPdf(Request $request)
    {
        $periode = $request->get('periode', 'bulan_ini');
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        if ($periode == 'hari_ini') {
            $startDate = Carbon::today();
            $endDate = Carbon::today();
        } elseif ($periode == 'minggu_ini') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();
        } elseif ($periode == 'custom' && $request->has('start_date') && $request->has('end_date')) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
        }

        // Summary calculations
        $totalPendapatan = Sale::whereBetween('transaction_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->sum('total_price');
        $totalPengeluaran = Cost::whereBetween('cost_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->sum('amount');
        $labaBersih = $totalPendapatan - $totalPengeluaran;
        $totalGalon = Sale::whereBetween('transaction_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->sum('quantity');

        $sales = Sale::whereBetween('transaction_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->orderBy('transaction_date', 'asc')->get();
        $costs = Cost::whereBetween('cost_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->orderBy('cost_date', 'asc')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', compact(
            'periode', 'startDate', 'endDate',
            'totalPendapatan', 'totalPengeluaran', 'labaBersih', 'totalGalon',
            'sales', 'costs'
        ));

        // Setting paper to A4 landscape
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_GoGalon_' . $startDate->format('d-M-Y') . '.pdf');
    }
}
