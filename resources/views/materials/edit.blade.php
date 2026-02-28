@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h2>Edit Material: {{ $material->name }}</h2>
        
        <!-- Material Edit Form -->
        <div class="card">
            <div class="card-body">
                <form action="{{ route('materials.update', $material) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Category Selection -->
                    <div class="form-group mb-3">
                        <label for="category_id">Material Category *</label>
                        <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $material->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Material Name -->
                    <div class="form-group mb-3">
                        <label for="name">Material Name * (Alphanumeric)</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $material->name) }}" required pattern="[a-zA-Z0-9\s]+" 
                               title="Only alphanumeric characters and spaces are allowed">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Opening Balance -->
                    <div class="form-group mb-3">
                        <label for="opening_balance">Opening Balance * (Max 2 decimal places)</label>
                        <input type="number" name="opening_balance" id="opening_balance" class="form-control @error('opening_balance') is-invalid @enderror" 
                               value="{{ old('opening_balance', $material->opening_balance) }}" required step="0.01" min="0">
                        <small class="text-muted">Note: Changing opening balance will recalculate current balance</small>
                        @error('opening_balance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Display current balance info -->
                    <div class="alert alert-info">
                        <strong>Current Balance:</strong> {{ number_format($material->current_balance, 2) }}<br>
                        <small>This will be recalculated after save based on opening balance and all transactions.</small>
                    </div>

                    <!-- Save Button -->
                    <button type="submit" class="btn btn-primary">Update Material</button>
                    <a href="{{ route('materials.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection