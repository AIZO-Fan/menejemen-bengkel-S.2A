<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\ServiceOrder;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();

        $todayRevenue = (int) Payment::whereDate('paid_at', $today)->sum('amount');
        $weekRevenue = (int) Payment::whereBetween('paid_at', [$weekStart, Carbon::now()->endOfWeek()])->sum('amount');
        $monthRevenue = (int) Payment::whereBetween('paid_at', [$monthStart, Carbon::now()->endOfMonth()])->sum('amount');

        $activeOrdersCount = ServiceOrder::whereIn('status', ['menunggu', 'diperiksa', 'dikerjakan'])->count();
        $readyToPickupCount = ServiceOrder::where('status', 'selesai')->count();
        $unpaidOrdersCount = ServiceOrder::whereIn('status', ['selesai', 'diambil'])
            ->where('payment_status', '!=', 'lunas')
            ->count();

        $totalCustomers = Customer::count();
        $totalVehicles = Vehicle::count();

        // Active queue / recent orders
        $activeOrders = ServiceOrder::with(['customer', 'vehicle', 'service'])
            ->whereIn('status', ['menunggu', 'diperiksa', 'dikerjakan', 'selesai'])
            ->orderByRaw("CASE status WHEN 'dikerjakan' THEN 1 WHEN 'diperiksa' THEN 2 WHEN 'menunggu' THEN 3 WHEN 'selesai' THEN 4 ELSE 5 END")
            ->orderBy('scheduled_date')
            ->take(8)
            ->get();

        // 7-day revenue chart
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            $chartData[] = (int) Payment::whereDate('paid_at', $date)->sum('amount');
        }

        // Source breakdown
        $sourceCounts = [
            'online' => ServiceOrder::where('source', 'online')->count(),
            'whatsapp' => ServiceOrder::where('source', 'whatsapp')->count(),
            'telepon' => ServiceOrder::where('source', 'telepon')->count(),
            'walk_in' => ServiceOrder::where('source', 'walk_in')->count(),
        ];

        return view('dashboard.index', compact(
            'todayRevenue',
            'weekRevenue',
            'monthRevenue',
            'activeOrdersCount',
            'readyToPickupCount',
            'unpaidOrdersCount',
            'totalCustomers',
            'totalVehicles',
            'activeOrders',
            'chartLabels',
            'chartData',
            'sourceCounts'
        ));
    }
}
