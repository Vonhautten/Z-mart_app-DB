<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'selesai')->sum('total_price') /1;
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // Data grafik pesanan per bulan
        $ordersPerMonth = Order::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[] = $ordersPerMonth[$i] ?? 0;
        }

        $ordersChartData = [
            'labels' => $labels,
            'data' => $data,
        ];

        return view('home.index', compact(
            'totalCategories',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'recentOrders',
            'ordersChartData'
        ));
    }
}