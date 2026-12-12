<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $customers = User::where('role', 'pelanggan')
        ->withCount('orders')
        ->when($request->q, fn ($q, $v) => $q->where(fn ($w) =>
            $w->where('name', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%")))
        ->latest()->paginate(10)->withQueryString();
    return view('admin.customers.index', compact('customers'));
}

public function show(User $customer)
{
    $orders = $customer->orders()->latest()->paginate(10);
    return view('admin.customers.show', compact('customer', 'orders'));
}

public function edit(User $customer)
{
    return view('admin.customers.edit', compact('customer'));
}

public function update(Request $request, User $customer)
{
    $data = $request->validate([
        'name' => 'required|string|max:100',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
    ]);
    $customer->update($data);
    return redirect()->route('admin.customers.index')->with('success', 'Data pelanggan diperbarui.');
}

// destroy = nonaktifkan / aktifkan kembali (data pesanan tetap aman)
public function destroy(User $customer)
{
    $customer->update(['is_active' => ! $customer->is_active]);
    return back()->with('success', 'Status akun pelanggan diubah.');
}
}