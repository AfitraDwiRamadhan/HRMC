<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicineOrder;
use App\Models\Medicine;

class ApotekerController extends Controller
{
    public function dashboard()
    {
        $pendingOrders = MedicineOrder::where('status', 'pending')->count();
        $totalMedicines = Medicine::where('is_active', true)->count();
        $lowStockMedicines = Medicine::where('stock', '<', 20)->get();
        $totalSales = MedicineOrder::whereIn('status', ['confirmed', 'delivered'])->sum('total_price');
        $monthlySales = MedicineOrder::whereIn('status', ['confirmed', 'delivered'])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_price');
        
        return view('apoteker.dashboard', [
            'pendingOrders' => $pendingOrders,
            'totalMedicines' => $totalMedicines,
            'lowStockMedicines' => $lowStockMedicines,
            'totalSales' => $totalSales,
            'monthlySales' => $monthlySales,
        ]);
    }

    public function orders()
    {
        $orders = MedicineOrder::orderBy('created_at', 'desc')->paginate(15);
        return view('apoteker.orders', ['orders' => $orders]);
    }

    public function inventory()
    {
        $medicines = Medicine::where('is_active', true)->paginate(20);
        return view('apoteker.inventory', ['medicines' => $medicines]);
    }

    public function updateStock(Request $request, $medicineId)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $medicine = Medicine::findOrFail($medicineId);
        $medicine->update([
            'stock' => $validated['stock'],
            'price' => $validated['price'] ?? $medicine->price,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Stok obat berhasil diperbarui.');
    }

    public function updateOrder(Request $request, $orderId)
    {
        $order = MedicineOrder::find($orderId);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan diperbarui!');
    }

    public function analytics()
    {
        $orders = MedicineOrder::with('medicine')
            ->whereIn('status', ['confirmed', 'delivered'])
            ->latest()
            ->get();

        $topMedicines = $orders
            ->groupBy('medicine_id')
            ->map(function ($items) {
                return [
                    'medicine' => $items->first()->medicine->name ?? 'Obat tidak ditemukan',
                    'quantity' => $items->sum('quantity'),
                    'sales' => $items->sum('total_price'),
                ];
            })
            ->sortByDesc('quantity')
            ->take(5);

        return view('apoteker.analytics', [
            'totalSales' => $orders->sum('total_price'),
            'totalOrders' => $orders->count(),
            'weeklySales' => MedicineOrder::whereIn('status', ['confirmed', 'delivered'])
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->sum('total_price'),
            'monthlySales' => MedicineOrder::whereIn('status', ['confirmed', 'delivered'])
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total_price'),
            'topMedicines' => $topMedicines,
        ]);
    }

    public function exportSales(Request $request)
    {
        $period = $request->query('periode', 'mingguan');
        $start = $period === 'bulanan' ? now()->startOfMonth() : now()->startOfWeek();
        $end = $period === 'bulanan' ? now()->endOfMonth() : now()->endOfWeek();
        $orders = MedicineOrder::with('medicine')
            ->whereIn('status', ['confirmed', 'delivered'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->get();

        $filename = 'laporan-penjualan-'.$period.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Pembeli', 'Obat', 'Qty', 'Total', 'Status']);
            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->created_at->format('Y-m-d H:i'),
                    $order->name,
                    $order->medicine->name ?? '-',
                    $order->quantity,
                    $order->total_price,
                    $order->status,
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
