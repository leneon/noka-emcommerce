<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q          = $request->query('q');
        $categoryId = $request->query('categoryId');
        $page       = max(1, (int) $request->query('page', 1));
        $limit      = min(50, max(1, (int) $request->query('limit', 20)));

        $query = Product::active()
            ->with(['images', 'variants', 'category'])
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->when($q, fn($query) => $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            }))
            ->latest();

        $total = (clone $query)->count();
        $items = $query->skip(($page - 1) * $limit)->take($limit)->get();

        return response()->json(compact('items', 'page', 'limit', 'total'));
    }

    public function show(string $id)
    {
        $product = Product::active()->with(['images', 'variants', 'category'])->findOrFail($id);
        return response()->json(compact('product'));
    }
}
