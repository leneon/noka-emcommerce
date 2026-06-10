<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Order::with(['customer', 'items.product', 'assignedCloser', 'assignedCourier', 'assignedService', 'logs.changedByUser']);

        // Filtrer selon les permissions du rôle
        if ($user->hasPermission('read_assigned_deliveries') && !$user->hasPermission('read_orders')) {
            $query->where('assigned_courier_id', $user->id);
        }

        $status = $request->query('status');
        if ($status) {
            $query->where('status', $status);
        }

        return response()->json(['orders' => $query->latest()->get()]);
    }

    public function show(string $id)
    {
        $order = Order::with(['customer', 'items.product', 'items.variant', 'logs.changedByUser', 'assignedCloser', 'assignedCourier', 'assignedService'])->findOrFail($id);
        return response()->json(compact('order'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $data  = $request->validate([
            'status'  => 'required|string',
            'comment' => 'nullable|string',
        ]);

        $from = $order->status;
        $order->update(['status' => $data['status'], 'status_comment' => $data['comment'] ?? null]);

        OrderStatusLog::create([
            'order_id'          => $order->id,
            'from_status'       => $from,
            'to_status'         => $data['status'],
            'comment'           => $data['comment'] ?? null,
            'changed_by_user_id'=> $request->user()->id,
        ]);

        return response()->json(['order' => $order->fresh()->load(['logs.changedByUser'])]);
    }

    public function assign(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $data  = $request->validate([
            'type'    => 'required|in:closer,courier,service',
            'user_id' => 'required|exists:users,id',
        ]);

        $field = match($data['type']) {
            'closer'  => 'assigned_closer_id',
            'courier' => 'assigned_courier_id',
            'service' => 'assigned_service_id',
        };

        $order->update([$field => $data['user_id']]);
        return response()->json(['order' => $order->fresh()]);
    }
}
