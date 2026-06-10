<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'products' => Product::with(['images', 'variants', 'category'])->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|min:1',
            'description' => 'nullable|string',
            'price'       => 'required|integer|min:0',
            'compare_at'  => 'nullable|integer|min:0',
            'sku'         => 'nullable|string|unique:products,sku',
            'stock_qty'   => 'integer|min:0',
            'status'      => 'in:ACTIVE,DRAFT',
            'category_id' => 'nullable|exists:categories,id',
            'images'      => 'nullable|array',
            'images.*.url'        => 'required|url',
            'images.*.alt'        => 'nullable|string',
            'images.*.sort_order' => 'nullable|integer',
            'variants'            => 'nullable|array',
            'variants.*.value'    => 'required|string',
            'variants.*.name'     => 'nullable|string',
            'variants.*.sku'      => 'nullable|string',
            'variants.*.price'    => 'nullable|integer|min:0',
            'variants.*.stock_qty'=> 'nullable|integer|min:0',
        ]);

        $product = Product::create($data);

        if (!empty($data['images'])) {
            foreach ($data['images'] as $img) {
                $product->images()->create(['url' => $img['url'], 'alt' => $img['alt'] ?? null, 'sort_order' => $img['sort_order'] ?? 0]);
            }
        }
        if (!empty($data['variants'])) {
            foreach ($data['variants'] as $v) {
                $product->variants()->create($v);
            }
        }

        return response()->json(['product' => $product->load(['images', 'variants'])], 201);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'title'       => 'sometimes|string|min:1',
            'description' => 'nullable|string',
            'price'       => 'sometimes|integer|min:0',
            'compare_at'  => 'nullable|integer|min:0',
            'sku'         => "nullable|string|unique:products,sku,{$id}",
            'stock_qty'   => 'sometimes|integer|min:0',
            'status'      => 'sometimes|in:ACTIVE,DRAFT',
            'category_id' => 'nullable|exists:categories,id',
        ]);
        $product->update($data);
        return response()->json(['product' => $product->load(['images', 'variants', 'category'])]);
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(null, 204);
    }
}
