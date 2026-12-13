@extends('admin.maindesign')
@section('vieworder')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow p-4 border-0 rounded-3">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
                    <h4 class="mb-0 text-primary">
                        <i class="bi bi-pencil-square me-2"></i>Update Order #{{ $order->id }}
                    </h4>
                    <a href="{{ route('admin.view_order') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Orders
                    </a>
                </div>

                <!-- Form Body -->
                <form action="{{ route('admin.update_order', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- Customer Name --}}
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Customer Name</label>
                            <input type="text"
                                   class="form-control"
                                   id="name"
                                   name="name"
                                   value="{{ $order->name ?? ($order->user->name ?? 'Guest Customer') }}"
                                   required>
                        </div>

                        {{-- Receiver Phone --}}
                        <div class="col-md-6 mb-3">
                            <label for="receiver_phone" class="form-label">Receiver Phone</label>
                            <input type="text"
                                   class="form-control"
                                   id="receiver_phone"
                                   name="receiver_phone"
                                   value="{{ $order->receiver_phone }}"
                                   required>
                        </div>
                    </div>

                    {{-- Receiver Address --}}
                    <div class="mb-3">
                        <label for="receiver_address" class="form-label">Receiver Address</label>
                        <textarea class="form-control"
                                  id="receiver_address"
                                  name="receiver_address"
                                  rows="3"
                                  required>{{ $order->receiver_address }}</textarea>
                    </div>

                    {{-- Order Status --}}
                    <div class="mb-4">
                        <label for="status" class="form-label">Order Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <!-- Product Summary Info Box -->
                    <div class="p-3 mb-4 rounded bg-light border">
                        <h6 class="text-dark fw-bold mb-2">
                            <i class="bi bi-box-seam me-1 text-primary"></i>Order Items Summary
                        </h6>
                        <ul class="list-unstyled mb-0 small text-secondary">
                            @foreach($order->items as $item)
                                <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                    <span class="text-dark">{{ $item->product->product_name ?? 'Product' }} (x{{ $item->quantity }})</span>
                                    <span class="text-dark fw-semibold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="d-flex justify-content-between mt-3 pt-1 fw-bold">
                            <span class="text-dark">Total Amount:</span>
                            <span class="text-primary">${{ number_format($order->total_amount ?? 0, 2) }}</span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.view_order') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
