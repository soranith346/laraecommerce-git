
@extends('admin.maindesign')

@section('viewproduct')

{{-- Update Alert --}}
@if(session('update_success'))
    @push('scripts')
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Update !',
                text: "{{ session('update_success') }}",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                width: '320px',
                padding: '12px',
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                }
            });
        </script>
    @endpush
@endif

{{-- Delete Alert --}}
@if(session('delete_success'))
    @push('scripts')
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Deleted !',
                text: "{{ session('delete_success') }}",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                width: '320px',
                padding: '12px',
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                }
            });
        </script>
    @endpush
@endif
@push('styles')
    <link rel="stylesheet" href="../front-end/admin/view-product.css">
@endpush
<!--  -->
<div class="container-fluid mt-2 mt-md-4 px-1 px-sm-2 px-md-3 product-page-wrapper">

    <div class="card order-card-custom shadow-sm">

        {{-- Header --}}
        <div class="card-header header-custom p-3">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">

                <h4 class="mb-0 text-dark fw-bold fs-5 fs-md-4">
                    <i class="bi bi-box-seam-fill me-2 text-primary"></i>
                    Product Management List
                </h4>

                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2">
                    Items: {{ $product->total() }}
                </span>

            </div>
        </div>

        <div class="card-body main-bg p-2 p-sm-3 p-md-4">

            {{-- Search and Add Product --}}
            <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 toolbar-box shadow-sm mb-3">

                <form action="{{ route('admin.searchproduct') }}" method="GET" class="search-form-box">

                    <div class="input-group w-100" style="background-color: #fff; border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden;">

                        <input type="text"
                            name="search"
                            class="form-control border-0 bg-white text-dark"
                            placeholder="Search product..."
                            value="{{ request('search') }}">

                        <button class="btn btn-search-custom text-white px-3" type="submit">
                            Search
                        </button>

                    </div>
                </form>

                <a href="{{ route('admin.add_product') }}"
                    class="btn btn-primary btn-sm px-3 py-2 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center"
                    style="background-color: #1d4ed8; border: none; border-radius: 6px; white-space: nowrap; width: fit-content;">

                    <i class="bi bi-plus-circle-fill me-1"></i>
                    Add Product

                </a>

            </div>

            {{-- Product Table --}}
            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>
                        <tr class="text-secondary text-uppercase small fw-bold">
                            <th class="ps-3 ps-md-4">ID</th>
                            <th class="prod-name-col">Product Name</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th class="text-center">Stock</th>
                            <th>Price</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-3 pe-md-4">Action</th>
                        </tr>
                    </thead>

                    @if($product->isEmpty())

                        <tbody>
                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png"
                                        width="60"
                                        class="mb-2 opacity-50">

                                    <p class="text-muted">Product not found</p>

                                </td>
                            </tr>
                        </tbody>

                    @else

                        <tbody>

                            @foreach ($product as $products)

                                <tr>

                                    <td class="ps-3 ps-md-4 fw-bold text-dark align-middle">
                                        #{{ $products->id }}
                                    </td>

                                    <td class="prod-name-col">

                                        <div class="d-flex align-items-center">

                                            @if($products->image)
                                                <img src="{{ asset('uploads/'.$products->image) }}"
                                                    class="prod-img me-2 me-md-3">
                                            @else
                                                <img src="{{ asset('noimage/noimage.png') }}"
                                                    class="prod-img me-2 me-md-3">
                                            @endif

                                            <div>
                                                <div class="fw-bold text-dark">
                                                    {{ $products->product_name }}
                                                </div>

                                                <div class="text-muted small prod-desc">
                                                    {{ $products->description }}
                                                </div>
                                            </div>

                                        </div>

                                    </td>

                                    <td class="align-middle">
                                        <span class="badge bg-light text-primary border">
                                            {{ $products->category }}
                                        </span>
                                    </td>

                                    <td class="text-muted align-middle">
                                        {{ $products->brand }}
                                    </td>

                                    <td class="text-center align-middle">
                                        <span class="fw-bold {{ $products->quantity < 5 ? 'text-danger' : 'text-dark' }}">
                                            {{ $products->quantity }}
                                        </span>
                                    </td>

                                    <td class="align-middle">
                                        <span class="fw-bold text-success">
                                            ${{ number_format($products->price, 2) }}
                                        </span>
                                    </td>

                                    <td class="text-center align-middle">

                                        @if($products->status == '1' || $products->status == 'Available')
                                            <span class="status-active">Active</span>
                                        @else
                                            <span class="status-inactive">Inactive</span>
                                        @endif

                                    </td>

                                    <td class="text-end pe-3 pe-md-4 align-middle">

                                        <div class="d-flex justify-content-end gap-2">

                                            <a href="{{ route('admin.editProduct', $products->id) }}"
                                                class="btn-action-circle btn-edit-prod"
                                                title="Edit">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                            <a href="{{ route('admin.deleteProduct', $products->id) }}"
                                                class="btn-action-circle btn-delete-prod btn-delete"
                                                title="Delete">

                                                <i class="bi bi-trash"></i>

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    @endif

                </table>

            </div>

            {{-- Pagination --}}
            <div class="p-3 border-top overflow-auto">
                {{ $product->links() }}
            </div>

        </div>
    </div>
</div>

@endsection
