<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\VisitEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MetricController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->query('from', now()->subDays(7)->toDateString());
        $to   = $request->query('to', now()->toDateString());

        $orders = Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to]);

        $totalRevenue  = (clone $orders)->sum('total');
        $orderCount    = (clone $orders)->count();
        $visitorCount  = VisitEvent::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])->count();
        $convRate      = $visitorCount > 0 ? round(($orderCount / $visitorCount) * 100, 2) : 0;

        // Statuts
        $statusBreakdown = (clone $orders)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // Chiffre d'affaires par jour
        $dailyRevenue = (clone $orders)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        return response()->json(compact('totalRevenue', 'orderCount', 'visitorCount', 'convRate', 'statusBreakdown', 'dailyRevenue'));
    }
}
