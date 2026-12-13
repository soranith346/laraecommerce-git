@extends('admin.maindesign')
@section('addProduct')
{{-- CSS --}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('front-end/admin/add-product.css') }}">
@endpush
{{-- Success Alert Logic from your old code --}}
@if(session('success'))
@push('scripts')
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: 'Product Added!',
    text: "{{ session('success') }}",
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    width: '320px',
    padding: '12px',
});
</script>
@endpush
@endif


<div class="container-fluid py-2 py-md-4 px-1 px-sm-2 px-md-3 add-product-wrapper">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">
            
            {{-- Header Banner --}}
            <div class="form-header-banner">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-plus-circle me-2 text-primary"></i> Add New Product
                </h5>
                <a href="{{ route('admin.view_product') }}" class="btn-view-all">
                    <i class="bi bi-grid-3x3-gap me-1"></i> View All Products
                </a>
            </div>

            {{-- Main Form Card --}}
            <div class="form-card-custom">
                <form action="{{ route('admin.storeProduct') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 g-md-4">
                        <div class="col-12 col-lg-8">
                            <div class="row g-3 mb-1 mb-md-2">
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" name="product_name" class="form-control" placeholder="Enter product name" required>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label">Display Status</label>
                                    <select name="status" class="form-select">
                                        <option value="1">Show</option>
                                        <option value="0">Hide</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3 mb-md-4">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="5" placeholder="Enter description..."></textarea>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label class="form-label">Product Category</label>
                                    <select name="category" class="form-select" required>
                                        <option value="">-- Select Category --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->category }}">
                                                {{ $category->category }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label class="form-label">Brand Name</label>
                                    <input type="text" name="brand" class="form-control" placeholder="Enter brand">
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label">Price ($)</label>
                                    <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-4 ps-lg-3">
                            <div class="mb-3 mb-md-4">
                                <label class="form-label">Stock</label>
                                <input type="number" name="quantity" class="form-control" placeholder="Enter quantity" required>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Product Image</label>
                                <div class="upload-drop-box p-3 p-md-4 text-center">
                                    <i class="bi bi-cloud-arrow-up fs-1 text-primary opacity-75"></i>
                                    <input type="file" name="image" class="form-control mt-3">
                                    <p class="small text-muted mt-2 mb-0">Select high-quality product image</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="d-flex justify-content-stretch justify-content-sm-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn-save-custom shadow-sm w-100 w-sm-auto">
                            <i class="bi bi-check-circle-fill"></i> Save Product
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection