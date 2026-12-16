@extends('layouts.app')
@section('title', 'Suppliers')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <form method="post" action="{{ route('admin.suppliers.store') }}" class="card shadow-sm">@csrf
            <div class="card-body">
                <div class="mb-2"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
                <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                <div><label class="form-label">Address</label><input name="address" class="form-control"></div>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-primary">Add supplier</button></div>
        </form>
    </div>
    <div class="col-md-8">
        <form class="mb-2 d-flex gap-2"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, phone, email or address"></div>
            <button class="btn btn-sm btn-primary">Search</button>@if(request('q'))<a href="{{ url()->current() }}" class="btn btn-sm btn-link">Reset</a>@endif</form>
        <div class="card shadow-sm"><table class="table mb-0">
        <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th></th></tr></thead>
        @forelse($suppliers as $s)
            <tr><td>{{ $s->name }}</td><td>{{ $s->phone }}</td><td>{{ $s->email }}</td>
                <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.purchases.index', ['supplier_id' => $s->id]) }}">Receipts</a>
                    <form method="post" action="{{ route('admin.suppliers.destroy', $s) }}" class="d-inline" onsubmit="return confirm('Delete this supplier?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-4">No suppliers found.</td></tr>
        @endforelse
    </table></div></div>
</div>
@endsection
