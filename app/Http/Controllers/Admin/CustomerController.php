<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $customers = Customer::withCount('orders')
            ->when($q, fn($query) => $query->where(function ($s) use ($q) {
                $s->where('first_name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(30);

        return response()->json($customers);
    }

    public function show(string $id)
    {
        $customer = Customer::with(['orders' => fn($q) => $q->latest()->limit(20)])->findOrFail($id);
        return response()->json(compact('customer'));
    }
}
