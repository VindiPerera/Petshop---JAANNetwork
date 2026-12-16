@extends('layouts.app')
@section('title', 'Products')
@section('actions')<a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Product</a>@endsection

@section('content')
@include('partials.filters', ['search' => true, 'branch' => false, 'placeholder' => 'Name, SKU or barcode', 'selects' => [
    ['name' => 'category_id', 'label' => 'Category', 'options' => $categories],
    ['name' => 'status', 'label' => 'Status', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
]])
<div class="card shadow-sm"><table class="table table-hover mb-0">
    <thead><tr><th>SKU</th><th>Barcode</th><th>Name</th><th>Category</th><th class="text-end">Cost</th><th class="text-end">Price</th><th class="text-end">Reorder</th><th class="text-end">Warehouse qty</th><th>Status</th><th></th></tr></thead>
    @forelse($products as $p)
        <tr><td>{{ $p->sku }}</td><td><code>{{ $p->barcode }}</code></td><td>{{ $p->name }}</td><td>{{ $p->category?->name }}</td>
            <td class="text-end">{{ number_format($p->cost_price, 2) }}</td><td class="text-end">{{ number_format($p->sale_price, 2) }}</td><td class="text-end">{{ $p->reorder_level }}</td>
            @php $q = (int) ($whStock[$p->id] ?? 0); @endphp
            <td class="text-end fw-bold {{ $q <= $p->reorder_level ? 'text-danger' : 'text-success' }}">{{ $q }}</td>
            <td>{!! $p->is_active ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Inactive</span>' !!}</td>
            <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" title="Print barcode" href="{{ route('barcodes.index', ['product' => $p->id]) }}"><i class="bi bi-upc-scan"></i></a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.products.edit', $p) }}">Edit</a></td></tr>
    @empty
        <tr><td colspan="10" class="text-center text-muted py-4">No products found.</td></tr>
    @endforelse
</table></div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
