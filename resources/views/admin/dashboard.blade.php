@extends('admin.maindesign')
@section('dashboard')
<!-- CSS -->
@push('styles')
    <link rel="stylesheet" href="../front-end/admin/dashboard.css">
@endpush
<div class="container-fluid px-0 dashboard-light-wrapper">
    <!-- Greeting Section & View Orders Button -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
        <div>
            <p class="mb-1 dash-date">{{ strtoupper(now()->format('l, F d, Y')) }}</p>
            <h2 class="dash-title fw-bold mb-1">Good morning, {{ Auth::user()->name ?? 'Admin' }}</h2>
            <p class="small mb-0 dash-subtitle">Here's what's happening with your store today.</p>
        </div>
        <a href="{{ route('admin.view_order') }}" class="btn btn-view-orders btn-sm px-3 py-2 rounded-pill fw-semibold">
            <i class="bi bi-receipt me-1"></i> View orders
        </a>
    </div>

    <!-- 3 Metric Cards Row -->
    <div class="row g-3 mb-4">
        <!-- Total Orders -->
        <div class="col-12 col-md-4">
            <div class="dash-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="small dash-label">Orders</span>
                    <span class="stat-icon-box stat-icon-orders">
                        <i class="bi bi-receipt"></i>
                    </span>
                </div>
                <h3 class="fw-bold mt-1 mb-2 dash-value">{{ $totalInvoices ?? 0 }}</h3>
                <div class="text-success small fw-medium">
                    <i class="bi bi-caret-up-fill"></i> Total store orders
                </div>
            </div>
        </div>

        <!-- Products Count -->
        <div class="col-12 col-md-4">
            <div class="dash-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="small dash-label">Products</span>
                    <span class="stat-icon-box stat-icon-products">
                        <i class="bi bi-box-seam"></i>
                    </span>
                </div>
                <h3 class="fw-bold mt-1 mb-2 dash-value">{{ $totalProducts ?? 0 }}</h3>
                <div class="text-success small fw-medium">
                    <i class="bi bi-check text-success"></i> Managed in system
                </div>
            </div>
        </div>

        <!-- Categories Count -->
        <div class="col-12 col-md-4">
            <div class="dash-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="small dash-label">Categories</span>
                    <span class="stat-icon-box stat-icon-categories">
                        <i class="bi bi-folder"></i>
                    </span>
                </div>
                <h3 class="fw-bold mt-1 mb-2 dash-value">{{ $totalCategories ?? 0 }}</h3>
                <div class="text-success small fw-medium">
                    <i class="bi bi-check-circle me-1"></i> Organized store
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table Section -->
    <div class="dash-card p-3 p-md-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1 dash-title"><i class="bi bi-receipt me-2 text-primary"></i>Recent orders</h5>
                <p class="small mb-0 dash-subtitle">Your latest customer purchases</p>
            </div>
            <a href="{{ route('admin.view_order') }}" class="btn btn-sm rounded-3 px-3 py-1.5 text-decoration-none btn-view-all-link">View all</a>
        </div>

        <div class="table-responsive">
            <table class="table custom-light-table align-middle mb-0">
                <thead>
                    <tr class="small text-uppercase">
                        <th class="py-3">ORDER</th>
                        <th class="py-3">CUSTOMER</th>
                        <th class="py-3">PRODUCT</th>
                        <th class="py-3">TOTAL</th>
                        <th class="py-3">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders ?? [] as $order)
                        <tr>
                            <td class="fw-semibold text-dark">
                                #ORD-{{ $order->id }}<br>
                                <small class="fw-normal dash-subtitle" style="font-size: 11px;">{{ $order->created_at->format('M d, Y') }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 10px;">
                                        {{ strtoupper(substr($order->user->name ?? 'Guest', 0, 2)) }}
                                    </span>
                                    <span class="text-dark">{{ $order->user->name ?? 'Guest Customer' }}</span>
                                </div>
                            </td>
                            <td class="text-dark">
                                @if($order->items && $order->items->count() > 0)
                                    {{ $order->items->first()->product->product_name ?? 'Product item' }}
                                    @if($order->items->count() > 1)
                                        <span class="dash-subtitle">(+{{ $order->items->count() - 1 }} more)</span>
                                    @endif
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="fw-semibold text-dark">${{ number_format($order->total_price ?? 0, 2) }}</td>
                            <td>
                                @php
                                    $status = strtolower($order->status ?? 'pending');
                                @endphp

                                @if($status == 'pending')
                                    <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                                @elseif($status == 'paid' || $status == 'completed')
                                    <span class="badge bg-success px-2 py-1">Paid</span>
                                @elseif($status == 'cancelled')
                                    <span class="badge bg-danger px-2 py-1">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary px-2 py-1">{{ ucfirst($status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 dash-subtitle">No recent orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection