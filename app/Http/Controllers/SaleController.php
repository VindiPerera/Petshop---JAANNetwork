<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $branchId = $this->scopeBranchId($request);
        $sales = Sale::with('branch', 'customer', 'user')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when(in_array($request->channel, ['pos', 'online'], true), fn ($q) => $q->where('channel', $request->channel))
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when(in_array($request->payment_method, ['cash', 'card', 'transfer', 'split'], true), fn ($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('invoice_no', 'like', "%$s%")
                ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%"))))
            ->latest()->paginate(25)->withQueryString();
        return view('sales.index', ['sales' => $sales, 'branches' => $this->branchOptions()]);
    }

    public function show(Request $request, Sale $sale)
    {
        abort_unless($request->user()->isAdmin() || $sale->branch_id === $request->user()->branch_id, 403);
        $sale->load('branch', 'customer', 'user', 'items.product', 'payments', 'order');
        return view('sales.show', compact('sale'));
    }
}
