@extends('layouts.app')

@push('scripts')
<script>
// JavaScript for dynamic material dropdown based on category selection
$(document).ready(function() {
    // When category selection changes
    $('#category_id').change(function() {
        var categoryId = $(this).val();
        
        if (categoryId) {
            // AJAX call to get materials for selected category
            $.ajax({
                url: '/api/materials-by-category/' + categoryId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#material_id').empty();
                    $('#material_id').append('<option value="">Select Material</option>');
                    
                    // Populate material dropdown with fetched data
                    $.each(data, function(key, value) {
                        $('#material_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        } else {
            // If no category selected, clear material dropdown
            $('#material_id').empty();
            $('#material_id').append('<option value="">Select Category First</option>');
        }
    });
});
</script>
@endpush

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h2>Add Inward/Outward Quantity</h2>
        
        <!-- Inward-Outward Form - Step 2 -->
        <div class="card">
            <div class="card-body">
                <form action="{{ route('inward-outward.store') }}" method="POST">
                    @csrf
                    
                    <!-- Material Category Selection -->
                    <div class="form-group mb-3">
                        <label for="category_id">Material Category *</label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Material Name Selection -->
                    <div class="form-group mb-3">
                        <label for="material_id">Material Name *</label>
                        <select name="material_id" id="material_id" class="form-control @error('material_id') is-invalid @enderror" required>
                            <option value="">Select Category First</option>
                        </select>
                        @error('material_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date Selection -->
                    <div class="form-group mb-3">
                        <label for="transaction_date">Date *</label>
                        <input type="date" name="transaction_date" id="transaction_date" class="form-control @error('transaction_date') is-invalid @enderror" 
                               value="{{ date('Y-m-d') }}" required>
                        @error('transaction_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Quantity (can be negative) -->
                    <div class="form-group mb-3">
                        <label for="quantity">Inward/Outward Quantity * (Max 2 decimal places, negative for outward)</label>
                        <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                               value="{{ old('quantity') }}" required step="0.01" placeholder="e.g., 10.50 or -5.25">
                        <small class="text-muted">Use negative values for outward quantity (e.g., -10.50)</small>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Save Button -->
                    <button type="submit" class="btn btn-primary">Save Transaction</button>
                    <a href="{{ route('materials.index') }}" class="btn btn-secondary">Cancel</a>
                </form>

                <!-- Note about Inward ID -->
                <div class="alert alert-info mt-3">
                    <small>Note: Inward ID will be auto-generated when saved.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection