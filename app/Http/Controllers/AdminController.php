<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'Pending')->count();

        $totalRevenue = Order::sum('total_price');

        $recentOrders = Order::latest()
            ->take(5)
            ->get();

        return response()->json([
            'totalUsers' => $totalUsers,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'totalRevenue' => $totalRevenue,
            'recentOrders' => $recentOrders
        ]);
    }
}