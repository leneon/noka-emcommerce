<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index()
    {
        return response()->json(['discounts' => Discount::latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'            => 'required|string|unique:discounts,code',
            'type'            => 'required|in:PERCENT,FIXED',
            'value'           => 'required|integer|min:0',
            'active'          => 'boolean',
            'starts_at'       => 'nullable|date',
            'ends_at'         => 'nullable|date',
            'usage_limit'     => 'nullable|integer|min:1',
            'min_order_total' => 'nullable|integer|min:0',
        ]);
        return response()->json(['discount' => Discount::create($data)], 201);
    }

    public function update(Request $request, string $id)
    {
        $discount = Discount::findOrFail($id);
        $data = $request->validate([
            'active'          => 'sometimes|boolean',
            'ends_at'         => 'nullable|date',
            'usage_limit'     => 'nullable|integer|min:1',
            'min_order_total' => 'nullable|integer|min:0',
        ]);
        $discount->update($data);
        return response()->json(compact('discount'));
    }

    public function destroy(string $id)
    {
        Discount::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
