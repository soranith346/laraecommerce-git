@extends('admin.maindesign')
@section('vieworder')

<!-- CSS -->
 @push('styles')
    <link rel="stylesheet" href="../front-end/admin/view-order.css">
 @endpush
 <!--  -->
<div class="container-fluid mt-2 mt-md-4 px-1 px-sm-2 px-md-3 order-page-wrapper">
    <div class="card order-card-custom shadow-sm">
        <div class="card-header header-custom p-3">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                <h4 class="mb-0 text-dark fw-bold fs-5 fs-md-4">
                    <i class="bi bi-receipt-cutoff me-2 text-primary"></i> Order Management List
                </h4>
                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2">
                    Total: {{ $orders->count() }}
                </span>
            </div>
        </div>

        <div class="card-body main-bg p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-secondary text-uppercase small fw-bold">
                            <th class="ps-3 ps-md-4">Order ID</th>
                            <th class="customer-col">Customer & Address</th>
                            <th class="product-col">Product List & Unit Price</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Total Amount</th>
                            <th class="text-center">Action</th>
                            <th class="text-center pe-3 pe-md-4">PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                        <tr>
                            {{-- 1. ID --}}
                            <td class="ps-3 ps-md-4 align-middle">
                                <span class="fw-bold text-dark">#{{ $order->id }}</span>
                                <div class="small text-muted">{{ $order->created_at->format('d/m/Y') }}</div>
                            </td>

                            {{-- 2. User Info --}}
                            <td class="customer-col align-middle">
                                <div class="d-flex align-items-center">
                                    @php
                                        $customerName = $order->user->name ?? ($order->name ?? 'Guest Customer');
                                    @endphp
                                    <div class="avatar-circle me-2 bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 35px; height: 35px; border-radius: 50%; font-size: 0.85rem;">
                                        {{ strtoupper(substr($customerName, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="fw-bold text-dark text-truncate">{{ $customerName }}</div>
                                        <div class="small text-muted"><i class="bi bi-telephone-fill me-1"></i>{{ $order->receiver_phone ?? 'N/A' }}</div>
                                        <div class="small text-muted text-truncate" style="max-width: 200px;">
                                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $order->receiver_address ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- 3. Products --}}
                            <td class="product-col align-middle">
                                <ul class="list-unstyled mb-0">
                                    @foreach($order->items as $item)
                                    <li class="mb-1 border-bottom pb-1">
                                        <span class="text-dark fw-medium">{{ $item->product->product_name ?? 'Product' }}</span>
                                        <div class="small text-muted">
                                            ${{ number_format($item->price, 2) }} x {{ $item->quantity }} 
                                            - <span class="text-primary fw-bold ms-1">(${{ number_format($item->price * $item->quantity, 2) }})</span>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </td>

                            {{-- 4. Status --}}
                            <td class="text-center align-middle">
                                @if($order->status == 'pending')
                                    <span class="status-badge-pill status-pending"><i class="bi bi-hourglass-split me-1"></i>Pending</span>
                                @elseif($order->status == 'completed')
                                    <span class="status-badge-pill status-completed">
                                        <i class="bi bi-check-all me-1"></i> Completed
                                    </span>
                                @else
                                    <span class="status-badge-pill status-other">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>

                            {{-- 5. Total Amount & Status Form --}}
                            <td class="text-end align-middle">
                                <h6 class="fw-bold text-danger mb-0">${{ number_format($order->total_amount ?? 0, 2) }}</h6> 
                                <div class="mt-2">
                                    <form action="{{ route('admin.change_status', $order->id) }}" method="POST" class="d-flex align-items-center justify-content-end gap-1">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm status-form-select" 
                                            {{ $order->status == 'completed' ? 'disabled' : '' }}>
                                            <option value="{{ $order->status }}">{{ ucfirst($order->status) }}</option>
                                            @if($order->status != 'completed')
                                                <option value="pending">Pending</option>
                                                <option value="delivered">Delivered</option>
                                                <option value="paid">Paid</option>
                                                <option value="completed">Completed</option>
                                            @endif
                                        </select>

                                        @if($order->status != 'completed')
                                            <button type="submit" onclick="return confirm('Are you sure you want to change this order status?')" class="btn btn-sm btn-submit-status px-2">
                                                Submit
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-light border text-muted" disabled>
                                                <i class="bi bi-lock-fill"></i>
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </td>

                            {{-- 6. Action Column (Edit & Delete Added Here before PDF) --}}
                            <td class="align-middle text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Edit Button --}}
                                    <a href="{{ route('admin.edit_order', $order->id) }}" class="btn-action-circle btn-edit-order" title="Edit Order">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Delete Form --}}
                                    <form action="{{ route('admin.delete_order', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this order?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action-circle btn-delete-order" title="Delete Order">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                            {{-- 7. PDF Column --}}
                            <td class="align-middle text-center pe-3 pe-md-4">
                                <a href="{{ route('admin.downloadpdf', $order->id) }}" class="btn btn-sm btn-pdf-custom px-2 py-1" title="Download PDF">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="70" class="mb-3 opacity-50">
                                <h6 class="text-muted mb-0">No orders found at the moment.</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection