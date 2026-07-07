@extends('layouts.app')

@section('content')
<h2>Add New Medicine</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.medicines.store') }}" class="col-md-6">
    @csrf
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Price ($)</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" min="0" name="stock" value="{{ old('stock') }}" class="form-control" required>
    </div>
    <button class="btn btn-success">Save Medicine</button>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-link">Cancel</a>
</form>
@endsection
