@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Admin Dashboard</h2>
    <a href="{{ route('admin.medicines.create') }}" class="btn btn-success">+ Add Medicine</a>
</div>

<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($medicines as $medicine)
            <tr>
                <td>{{ $medicine->name }}</td>
                <td>${{ number_format($medicine->price, 2) }}</td>
                <td>{{ $medicine->stock }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.medicines.destroy', $medicine) }}"
                          onsubmit="return confirm('Delete this medicine?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">No medicines yet.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $medicines->links() }}
@endsection
