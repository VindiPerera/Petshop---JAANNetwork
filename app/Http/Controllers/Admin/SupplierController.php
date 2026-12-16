<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $suppliers = Supplier::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('address', 'like', "%$s%")))
            ->orderBy('name')->get();
        return view('admin.suppliers', ['suppliers' => $suppliers]);
    }

    public function store(Request $request)
    {
        Supplier::create($request->validate([
            'name' => 'required|string|max:255', 'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email', 'address' => 'nullable|string|max:255',
        ]));
        return back()->with('ok', 'Supplier added.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('ok', 'Supplier deleted.');
    }
}
