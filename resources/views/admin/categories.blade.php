@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <form method="post" action="{{ route('admin.categories.store') }}" class="card shadow-sm">@csrf
            <div class="card-body"><label class="form-label">New category</label><input name="name" class="form-control" required></div>
            <div class="card-footer bg-white"><button class="btn btn-primary">Add</button></div>
        </form>
    </div>
    <div class="col-md-8">
        <form class="mb-2 d-flex gap-2"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search categories"></div>
            <button class="btn btn-sm btn-primary">Search</button>@if(request('q'))<a href="{{ url()->current() }}" class="btn btn-sm btn-link">Reset</a>@endif</form>
        <div class="card shadow-sm"><table class="table mb-0">
        <thead><tr><th>Name</th><th>Products</th><th></th></tr></thead>
        @forelse($categories as $c)
            <tr><td>{{ $c->name }}</td><td><a href="{{ route('admin.products.index', ['category_id' => $c->id]) }}">{{ $c->products_count }}</a></td>
                <td class="text-end"><form method="post" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted py-4">No categories found.</td></tr>
        @endforelse
    </table></div></div>
</div>
@endsection
