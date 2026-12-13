@extends('maindesign')
@section('content')
<style>
    body {
        background-color: #f4f7f9;
    }
    .product-container {
        margin-top: 50px;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    .product-image-section {
        background: #0F284E; /* ពណ៌ដែលអ្នកចូលចិត្ត */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }
    .product-image-section img {
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        transition: transform 0.3s ease;
        object-fit: cover;
    }
    .product-image-section img:hover {
        transform: scale(1.05);
    }
    .product-info-section {
        padding: 50px;
    }
    .price-tag {
        font-size: 2rem;
        color: #0f52b6;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .btn-generate {
        background: linear-gradient(135deg, #28a745, #218838);
        border: none;
        padding: 15px 30px;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
        color: white;
        width: 100%;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-generate:hover {
        box-shadow: 0 8px 15px rgba(40, 167, 69, 0.3);
        transform: translateY(-2px);
        color: white;
    }
</style>

<div class="container">
    <div class="row product-container">
        <!-- ផ្នែកខាងឆ្វេង៖ រូបភាពផលិតផល -->
        <div class="col-md-6 product-image-section">
            @if ($product->image)
                <img src="{{ asset('uploads/' . $product->image) }}" width="350px" height="350px" alt="{{ $product->name }}">
            @else
                <img src="{{ asset('noimage/noimage.png') }}" width="350px" height="350px" alt="No Image">
            @endif
        </div>

        <!-- ផ្នែកខាងស្តាំ៖ ព័ត៌មាន និង Form សម្រាប់បំពេញព័ត៌មានអ្នកទទួល -->
        <div class="col-md-6 product-info-section">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('index') }}">Shop</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Product Details</li>
                </ol>
            </nav>
            
            <h1 class="display-5 fw-bold mb-3" style="color: #333;">{{ $product->name }}</h1>
            <p class="text-muted mb-3" style="line-height: 1.8; font-size: 1.1rem;">
                {{ $product->description }}
            </p>

            <div class="price-tag">
                {{ number_format($product->price, 0) }} ៛
            </div>

            <hr class="my-3">

            <!-- Form បញ្ចូលទិន្នន័យអតិថិជន និងចំនួន (តភ្ជាប់ជាមួយ PaymentController@checkout) -->
            <form action="{{ route('checkout', $product->id) }}" method="POST">
                @csrf

                <!-- 1. ឈ្មោះអ្នកទទួល (Customer Name) -->
                <div class="mb-3 text-start">
                    <label for="customer_name" class="form-label fw-bold small text-secondary">Full Name (ឈ្មោះអ្នកទទួល)</label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name" 
                           placeholder="Enter customer or receiver name..." required>
                </div>

                <!-- 2. លេខទូរស័ព្ទ (Phone Number) -->
                <div class="mb-3 text-start">
                    <label for="phone" class="form-label fw-bold small text-secondary">Phone Number (លេខទូរស័ព្ទ)</label>
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           placeholder="e.g. 012 345 678" required>
                </div>

                <!-- 3. ទីតាំងដឹកជញ្ជូន (Delivery Location) -->
                <div class="mb-3 text-start">
                    <label for="address" class="form-label fw-bold small text-secondary">Delivery Location (ទីតាំងដឹកជញ្ជូន)</label>
                    <textarea class="form-control" id="address" name="address" rows="2" 
                              placeholder="House number, Street, Khan, City..." required></textarea>
                </div>

                <!-- 4. ចំនួនទំនិញ (Quantity) -->
                <div class="mb-3 text-start">
                    <label for="quantity" class="form-label fw-bold small text-secondary">Quantity (ចំនួន)</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" required>
                </div>

                <!-- ប៊ូតុង Submit ទៅកាន់ Generate KHQR -->
                <button type="submit" class="btn btn-generate shadow-sm mt-2">
                    <i class="bi bi-qr-code-scan me-2"></i> Generate KHQR to Pay
                </button>
            </form>

            <div class="mt-4 d-flex align-items-center text-muted small">
                <div class="me-4"><i class="bi bi-shield-check text-success me-1"></i> Secure Payment</div>
                <div><i class="bi bi-truck text-primary me-1"></i> Fast Delivery</div>
            </div>
        </div>
    </div>
</div>
@endsection