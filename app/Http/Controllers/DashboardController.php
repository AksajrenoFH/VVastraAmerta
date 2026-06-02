<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\StatusHistory;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'this_week');
        $fromDate = $request->input('from');
        $toDate = $request->input('to');
        $selectedStatus = $request->input('status_filter', 'all');

        $start = Carbon::today();
        $end = Carbon::today()->endOfDay();

        if($filter == 'today'){
            $start = Carbon::today();
            $end = Carbon::today()->endOfDay();
        } else if($filter == 'this_week'){
            $start = Carbon::now()->startOfWeek();
            $end = Carbon::now()->endOfWeek();
        } else if($filter == 'this_month'){
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
        } else if($filter == 'custom' && $fromDate && $toDate){
            $start = Carbon::parse($fromDate)->startOfDay();
            $end = Carbon::parse($toDate)->endOfDay();

            // no no kalo rangenya lebih dri 366 hari/setahun
            if($start->diffInDays($end) > 366){
                return redirect()->route('dashboard.index')->with(
                    'error',
                    'Range tanggal tidak boleh lebih dari 366 hari/1 tahun!'
                );
            }
        }

        // Buat donut hole eh chart
        $historiesQuery = StatusHistory::whereBetween('created_at', [$start, $end]);
        if ($selectedStatus !== 'all') {
            $historiesQuery->where('status', $selectedStatus);
        }
        $histories = $historiesQuery->get();

        $statusCounts = $histories->groupBy('status')->map(function($group){
            return $group->count();
        });

        $totalTransactions = $histories->count();

        // Buat statistik grafik envidia gtx5000 rammahalbangetsibal
        $txnChart = Transaction::whereBetween('created_at', [$start, $end])->get();

        $weekLabels = [];
        $weekValues = [];

        if($filter === 'today'){
            // kalo filter-nya hari ini, statistik jdi 00:00 - 23:00
            for($i = 0; $i < 24; $i++){
                $weekLabels[] = sprintf('%02d:00', $i);
                $weekValues[] = $txnChart->filter(function ($item) use ($i){
                    return $item->created_at->hour === $i;
                })->sum('total_price');
            };
        } else if($filter === 'this_week'){
            // kalo filter-nya minggu ini, statistik jdi mingguan. make tanggal sama hari (30 mei, gitu gitu)
            $current = $start->copy();
            while($current->lte($end)){
                $weekLabels[] = $current->translatedFormat('d M');
                $weekValues[] = $txnChart->filter(function ($item) use ($current){
                    return $item->created_at->isSameDay($current);
                })->sum('total_price');
                $current->addDay();
            }
        } else if($filter === 'this_month'){
            // kalo filter-nya bulan ini, statistik jdi per-pekan
            $startOfMonth = $start->copy();
            $weekNumber = 1;
            while($startOfMonth->lte($end)){
                $endOfWeek = $startOfMonth->copy()->endOfWeek()->min($end);
                $weekLabels[] = 'Minggu ' . $weekNumber;
                $weekValues[] = $txnChart->filter(function ($item) use ($startOfMonth, $endOfWeek){
                    return $item->created_at->between($startOfMonth, $endOfWeek);
                })->sum('total_price');

                $weekNumber++;
                $startOfMonth = $endOfWeek->copy()->addDay();
            }
        } else {
            // kalo filter-nya custom
            $daysDiff = $start->diffInDays($end);
            
            if ($daysDiff <= 31) {
                // klo rangenya bulan gk ampe sebulan atau kurang, jdi per-hari ajah
                $current = $start->copy();
                while($current->lte($end)){
                    $weekLabels[] = $current->translatedFormat('d M Y');
                    $weekValues[] = $txnChart->filter(function ($item) use ($current){
                        return $item->created_at->isSameDay($current);
                    })->sum('total_price');
                    $current->addDay();
                }
            } else {
                // klo rangenya lebih dri 31 hari, jdi per-bulan kyk mrate, april, mei, juni, dst
                $current = $start->copy()->startOfMonth();
                $endMonth = $end->copy()->endOfMonth();

                while($current->lte($endMonth)){
                    $weekLabels[] = $current->translatedFormat('M Y');
                    $weekValues[] = $txnChart->filter(function ($item) use ($current){
                        return $item->created_at->format('Y-m') === $current->format('Y-m');
                    })->sum('total_price');
                    $current->addMonth();
                }
            }
        }

        // Card stats
        $totalCustomers = Customer::count();
        $inProgress = Transaction::whereIn('status', ['queue', 'washed', 'ironed'])->count();
        $omzetPaid = Transaction::where('payment_status', 'paid')->sum('total_price');
        $ARMonet = Transaction::whereIn('payment_status', ['unpaid', 'partial'])
            ->selectRaw('SUM(total_price - IFNULL(paid_amount, 0)) as total_piutang')
            ->value('total_piutang') ?? 0;

        $recentTransactions = Transaction::with(['customer.user', 'services'])
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCustomers',
            'inProgress',
            'omzetPaid',
            'ARMonet',
            'recentTransactions',
            'statusCounts',
            'totalTransactions',
            'weekLabels',
            'weekValues',
            'filter',
            'fromDate',
            'toDate',
            'selectedStatus'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
