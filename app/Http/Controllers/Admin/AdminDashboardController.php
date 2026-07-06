<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalRevenue = Order::whereIn('status', ['settlement', 'capture'])->sum('total');
        $totalSales = Order::whereIn('status', ['settlement', 'capture'])->count();
        $totalOrders = Order::count();
        $totalUsers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        
        $pendingActivations = Complaint::where('status', 'pending')
            ->where('reason', 'Aktivasi Produk')
            ->count();
            
        $pendingComplaints = Complaint::where('status', 'pending')
            ->where('reason', '!=', 'Aktivasi Produk')
            ->count();

        // Chart data - monthly revenue for the last 6 months
        $monthlyRevenue = Order::select(
            DB::raw('SUM(total) as revenue'),
            DB::raw("DATE_FORMAT(created_at, '%b %Y') as month")
        )
        ->whereIn('status', ['settlement', 'capture'])
        ->groupBy(DB::raw("DATE_FORMAT(created_at, '%b %Y')"))
        ->orderBy(DB::raw("MIN(created_at)"), 'asc')
        ->limit(6)
        ->get();

        $chartLabels = $monthlyRevenue->pluck('month')->toArray();
        $chartData = $monthlyRevenue->pluck('revenue')->toArray();

        // Recent orders
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalSales',
            'totalOrders',
            'totalUsers',
            'totalProducts',
            'pendingActivations',
            'pendingComplaints',
            'chartLabels',
            'chartData',
            'recentOrders'
        ));
    }

    public function transactions(Request $request)
    {
        $query = Order::with(['user', 'details.product', 'details.variant']);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('midtrans_order_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.transactions.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,settlement,failed,expire,deny,cancel',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        if ($oldStatus !== $newStatus) {
            DB::transaction(function() use ($order, $newStatus, $oldStatus) {
                $order->update(['status' => $newStatus]);

                // Handle stock increment if transition to failed/canceled from active status
                if (in_array($newStatus, ['failed', 'expire', 'deny', 'cancel']) && !in_array($oldStatus, ['failed', 'expire', 'deny', 'cancel'])) {
                    foreach ($order->details as $detail) {
                        $detail->product->increment('stock', $detail->qty);
                    }
                }
                // Handle stock decrement if transitioning back to active status from failed
                elseif (!in_array($newStatus, ['failed', 'expire', 'deny', 'cancel']) && in_array($oldStatus, ['failed', 'expire', 'deny', 'cancel'])) {
                    foreach ($order->details as $detail) {
                        $detail->product->decrement('stock', $detail->qty);
                    }
                }
            });

            // [FIX #15] Audit log
            Log::info('Order status updated by admin', [
                'order_id' => $order->id,
                'midtrans_order_id' => $order->midtrans_order_id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'admin_id' => Auth::id(),
            ]);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
