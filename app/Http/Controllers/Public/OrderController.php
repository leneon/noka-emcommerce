<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer.firstName' => 'required|string|min:1',
            'customer.phone'     => 'required|string|min:6',
            'customer.address'   => 'required|string|min:3',
            'items'              => 'required|array|min:1',
            'items.*.productId'  => 'required|string',
            'items.*.variantId'  => 'nullable|string',
            'items.*.quantity'   => 'required|integer|min:1',
            'discountCode'       => 'nullable|string',
        ]);

        $productIds = collect($data['items'])->pluck('productId')->unique()->all();
        $products   = Product::with('variants')->whereIn('id', $productIds)->get()->keyBy('id');

        if ($products->count() !== count($productIds)) {
            return response()->json(['message' => 'Invalid products'], 400);
        }

        $orderItems = [];
        foreach ($data['items'] as $item) {
            $product = $products[$item['productId']];
            if ($product->status !== 'ACTIVE') {
                return response()->json(['message' => 'Product not available'], 400);
            }
            $variant   = isset($item['variantId'])
                ? $product->variants->firstWhere('id', $item['variantId'])
                : null;
            $unitPrice = $variant?->price ?? $product->price;
            $orderItems[] = [
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'quantity'   => $item['quantity'],
                'unit_price' => $unitPrice,
            ];
        }

        $subtotal      = array_sum(array_map(fn($i) => $i['unit_price'] * $i['quantity'], $orderItems));
        $discountAmount = 0;
        $discountCode   = null;

        if (!empty($data['discountCode'])) {
            $discount = Discount::where('code', $data['discountCode'])->first();
            if ($discount && $discount->isValid($subtotal)) {
                $discountAmount = $discount->computeAmount($subtotal);
                $discountCode   = $discount->code;
            }
        }

        $total       = max(0, $subtotal - $discountAmount);
        $orderNumber = 'KS-' . strtoupper(base_convert(time(), 10, 36));

        $order = DB::transaction(function () use ($data, $orderItems, $total, $discountCode, $discountAmount, $orderNumber) {
            $custData = $data['customer'];
            $customer = Customer::where('phone', $custData['phone'])
                ->where('address', $custData['address'])
                ->first();

            if ($customer) {
                $customer->update(['first_name' => $custData['firstName']]);
            } else {
                $customer = Customer::create([
                    'first_name' => $custData['firstName'],
                    'phone'      => $custData['phone'],
                    'address'    => $custData['address'],
                ]);
            }

            if ($discountCode) {
                Discount::where('code', $discountCode)->increment('used_count');
            }

            $order = Order::create([
                'order_number'         => $orderNumber,
                'customer_id'          => $customer->id,
                'total'                => $total,
                'applied_discount_code'=> $discountCode,
                'discount_amount'      => $discountAmount,
            ]);

            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            OrderStatusLog::create([
                'order_id'   => $order->id,
                'from_status'=> null,
                'to_status'  => 'A_TRAITER',
                'comment'    => 'Commande créée (COD)',
            ]);

            return $order->load('customer');
        });

        // Auto-assignation (simplifiée — à compléter avec la logique métier)
        $this->assignToCloser($order->id);

        return response()->json([
            'order' => [
                'id'          => $order->id,
                'orderNumber' => $order->order_number,
                'status'      => $order->status,
                'total'       => $order->total,
                'customer'    => $order->customer,
            ],
        ], 201);
    }

    public function lookup(Request $request)
    {
        $data = $request->validate([
            'phone'       => 'required|string|min:6',
            'orderNumber' => 'nullable|string|min:3',
        ]);

        $orders = Order::with(['items.product', 'items.variant'])
            ->whereHas('customer', fn($q) => $q->where('phone', $data['phone']))
            ->when(isset($data['orderNumber']), fn($q) => $q->where('order_number', $data['orderNumber']))
            ->latest()
            ->get();

        return response()->json([
            'orders' => $orders->map(fn($o) => [
                'orderNumber'   => $o->order_number,
                'status'        => $o->status,
                'statusComment' => $o->status_comment,
                'total'         => $o->total,
                'createdAt'     => $o->created_at,
                'items'         => $o->items->map(fn($it) => [
                    'title'     => $it->product->title,
                    'variant'   => $it->variant?->value,
                    'quantity'  => $it->quantity,
                    'unitPrice' => $it->unit_price,
                ]),
            ]),
        ]);
    }

    private function assignToCloser(int $orderId): void
    {
        // Sélectionner un closer ACTIVE disponible (round-robin simplifié)
        $closer = \App\Models\User::whereHas('role', function ($q) {
                $q->where('code', 'CLOSER');
            })
            ->where('worker_status', 'ACTIVE')
            ->inRandomOrder()
            ->first();

        if ($closer) {
            Order::where('id', $orderId)->update(['assigned_closer_id' => $closer->id]);
        }
    }
}
