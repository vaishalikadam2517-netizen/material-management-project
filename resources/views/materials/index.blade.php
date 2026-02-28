@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>Materials Management</h2>
        
        <!-- Materials List -->
        <div class="card">
            <div class="card-header">
                <h4>All Materials</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Material ID</th>
                            <th>Category</th>
                            <th>Material Name</th>
                            <th>Opening Balance</th>
                            <th>Current Balance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materials as $material)
                        <tr>
                            <td>{{ $material->id }}</td>
                            <td>{{ $material->category->name }}</td>
                            <td>{{ $material->name }}</td>
                            <td>{{ number_format($material->opening_balance, 2) }}</td>
                            <td>
                                <span class="{{ $material->calculated_balance < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($material->calculated_balance, 2) }}
                                </span>
                            </td>
                            <td>
                                <!-- Edit Option -->
                                <a href="{{ route('materials.edit', $material) }}" class="btn btn-sm btn-warning">Edit</a>
                                
                                <!-- Delete Option (Soft Delete) -->
                                <form action="{{ route('materials.destroy', $material) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this material? This action can be reversed.')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No materials found. <a href="{{ route('materials.create') }}">Add your first material</a></td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Balance Calculation Note -->
                <div class="alert alert-secondary mt-3">
                    <small>
                        <strong>Note:</strong> Current Balance = Opening Balance + Sum of all Inward Quantities - Sum of all Outward Quantities<br>
                        Red color indicates negative balance (if outward exceeds inward + opening).
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection