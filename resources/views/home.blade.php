@extends('layouts.app')

@section('title', 'Dashboard - Material Management System')

@section('content')
<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-tachometer-alt me-3"></i>Dashboard</h1>
        <p>Welcome to Material Management System - Track your materials efficiently</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="dashboard-stats">
    @php
        use App\Models\Material;
        use App\Models\Category;
        use App\Models\InwardOutward;
        
        $totalMaterials = Material::count();
        $totalCategories = Category::count();
        $totalTransactions = InwardOutward::count();
        $lowStockMaterials = Material::where('current_balance', '<', 10)->count();
        $negativeStockMaterials = Material::where('current_balance', '<', 0)->count();
        $totalValue = Material::sum('current_balance');
    @endphp
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-cubes" style="color: var(--primary-color);"></i>
        </div>
        <div class="stat-label">Total Materials</div>
        <div class="stat-value">{{ $totalMaterials }}</div>
        <small class="text-muted">Across all categories</small>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-tags" style="color: var(--success-color);"></i>
        </div>
        <div class="stat-label">Categories</div>
        <div class="stat-value">{{ $totalCategories }}</div>
        <small class="text-muted">Material categories</small>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-exchange-alt" style="color: var(--warning-color);"></i>
        </div>
        <div class="stat-label">Transactions</div>
        <div class="stat-value">{{ $totalTransactions }}</div>
        <small class="text-muted">Inward/Outward records</small>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-rupee-sign" style="color: var(--danger-color);"></i>
        </div>
        <div class="stat-label">Total Stock Value</div>
        <div class="stat-value">₹{{ number_format($totalValue, 2) }}</div>
        <small class="text-muted">Current inventory value</small>
    </div>
</div>

<!-- Alert Cards -->
<div class="row mb-4">
    @if($lowStockMaterials > 0)
    <div class="col-md-6">
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>{{ $lowStockMaterials }}</strong> material(s) have low stock (below 10 units)
        </div>
    </div>
    @endif
    
    @if($negativeStockMaterials > 0)
    <div class="col-md-6">
        <div class="alert alert-danger">
            <i class="fas fa-times-circle me-2"></i>
            <strong>{{ $negativeStockMaterials }}</strong> material(s) have negative stock
        </div>
    </div>
    @endif
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-bolt me-2"></i>Quick Actions</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('materials.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus-circle me-2"></i>Add Material
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('inward-outward.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-arrow-down me-2"></i>Add Inward
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('inward-outward.create') }}" class="btn btn-warning w-100">
                            <i class="fas fa-arrow-up me-2"></i>Add Outward
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('materials.index') }}" class="btn btn-info w-100">
                            <i class="fas fa-list me-2"></i>View All Materials
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Materials -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-clock me-2"></i>Recently Added Materials</h4>
            </div>
            <div class="card-body">
                @php
                    $recentMaterials = Material::with('category')
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
                @endphp
                
                @if($recentMaterials->count() > 0)
                    <div class="list-group">
                        @foreach($recentMaterials as $material)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $material->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $material->category->name }}</small>
                                </div>
                                <span class="badge {{ $material->current_balance > 0 ? 'badge-success' : 'badge-danger' }}">
                                    {{ number_format($material->current_balance, 2) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No materials added yet.</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Recent Transactions -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-history me-2"></i>Recent Transactions</h4>
            </div>
            <div class="card-body">
                @php
                    $recentTransactions = InwardOutward::with('material')
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
                @endphp
                
                @if($recentTransactions->count() > 0)
                    <div class="list-group">
                        @foreach($recentTransactions as $transaction)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $transaction->material->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $transaction->transaction_date->format('d M, Y') }}</small>
                                </div>
                                <span class="badge {{ $transaction->quantity > 0 ? 'badge-success' : 'badge-danger' }}">
                                    {{ $transaction->quantity > 0 ? '+' : '' }}{{ number_format($transaction->quantity, 2) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No transactions yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection