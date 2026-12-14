<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\ServiceOrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function resolvePeriod(Request $request): array
    {
        $period = $request->query('period', 'bulanan');

        if ($period === 'harian') {
            $date = $request->query('date') ? Carbon::parse($request->query('date')) : Carbon::today();
            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();
            $label = 'Harian (' . $date->translatedFormat('d F Y') . ')';
        } elseif ($period === 'mingguan') {
            $start = Carbon::now()->startOfWeek();
            $end = Carbon::now()->endOfWeek();
            $label = 'Mingguan (' . $start->translatedFormat('d M') . ' - ' . $end->translatedFormat('d M Y') . ')';
        } elseif ($period === 'custom' && $request->query('start_date') && $request->query('end_date')) {
            $start = Carbon::parse($request->query('start_date'))->startOfDay();
            $end = Carbon::parse($request->query('end_date'))->endOfDay();
            $label = $start->translatedFormat('d M Y') . ' - ' . $end->translatedFormat('d M Y');
        } else {
            $period = 'bulanan';
            $month = $request->query('month', Carbon::now()->format('Y-m'));
            $parsed = Carbon::createFromFormat('Y-m', $month) ?: Carbon::now();
            $start = $parsed->copy()->startOfMonth();
            $end = $parsed->copy()->endOfMonth();
            $label = 'Bulanan (' . $parsed->translatedFormat('F Y') . ')';
        }

        return [$period, $start, $end, $label];
    }

    public function index(Request $request): View
    {
        [$period, $start, $end, $periodLabel] = $this->resolvePeriod($request);

        $payments = Payment::with(['serviceOrder.customer', 'serviceOrder.vehicle'])
            ->whereBetween('paid_at', [$start, $end])
            ->orderByDesc('paid_at')
            ->get();

        $totalRevenue = (int) $payments->sum('amount');
        $transactionCount = $payments->count();

        $byMethod = [];
        foreach (Payment::METHODS as $key => $label) {
            $byMethod[$key] = [
                'label' => $label,
                'total' => (int) $payments->where('payment_method', $key)->sum('amount'),
                'count' => $payments->where('payment_method', $key)->count(),
            ];
        }

        $orderIds = $payments->pluck('service_order_id')->unique();
        $jasaRevenue = (int) ServiceOrderItem::whereIn('service_order_id', $orderIds)->where('type', 'jasa')->sum('subtotal');
        $sparepartRevenue = (int) ServiceOrderItem::whereIn('service_order_id', $orderIds)->where('type', 'sparepart')->sum('subtotal');

        // Daily chart within period
        $groupedDaily = $payments->groupBy(fn ($p) => $p->paid_at->format('Y-m-d'));
        $chartLabels = [];
        $chartValues = [];
        $cursor = $start->copy()->startOfDay();
        $limit = $end->copy()->startOfDay();
        while ($cursor->lte($limit)) {
            $key = $cursor->format('Y-m-d');
            $chartLabels[] = $cursor->translatedFormat('d M');
            $chartValues[] = isset($groupedDaily[$key]) ? (int) $groupedDaily[$key]->sum('amount') : 0;
            $cursor->addDay();
        }

        return view('dashboard.reports.index', compact(
            'period',
            'start',
            'end',
            'periodLabel',
            'payments',
            'totalRevenue',
            'transactionCount',
            'byMethod',
            'jasaRevenue',
            'sparepartRevenue',
            'chartLabels',
            'chartValues'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$period, $start, $end, $periodLabel] = $this->resolvePeriod($request);

        $payments = Payment::with(['serviceOrder.customer', 'serviceOrder.vehicle'])
            ->whereBetween('paid_at', [$start, $end])
            ->orderByDesc('paid_at')
            ->get();

        $filename = 'laporan-pendapatan-' . $start->format('Ymd') . '-' . $end->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($payments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal Bayar', 'Kode Booking', 'Pelanggan', 'Kendaraan', 'Plat Nomor', 'Metode', 'Referensi', 'Nominal (Rp)', 'Catatan']);

            foreach ($payments as $p) {
                fputcsv($handle, [
                    $p->paid_at->format('Y-m-d H:i'),
                    $p->serviceOrder->booking_code ?? '-',
                    $p->serviceOrder->customer->name ?? '-',
                    $p->serviceOrder->vehicle->full_name ?? '-',
                    $p->serviceOrder->vehicle->plate_number ?? '-',
                    $p->method_label,
                    $p->reference_number ?? '-',
                    $p->amount,
                    $p->notes ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
