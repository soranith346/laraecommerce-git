@extends('admin.maindesign')
@section('add_category')
@push('styles')
<link rel="stylesheet"
    href="{{ asset('front-end/admin/add-category.css') }}">
@endpush
{{-- Success Alert --}}
@if(session('success'))
@push('scripts')
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: 'Add To Category!',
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

<div class="container-fluid py-2 py-md-4 px-1 px-sm-2 px-md-3 add-category-wrapper">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

            {{-- Header Banner --}}
            <div class="form-header-banner">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>
                    Add New Category
                </h5>

                <a href="{{ route('admin.viewcategory') }}" class="btn-view-all">
                    <i class="bi bi-list-task me-1"></i>
                    View All Categories
                </a>
            </div>

            {{-- Main Form Card --}}
            <div class="form-card-custom">
                <form action="{{ route('admin.storeCategory') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 g-md-4">

                        <div class="col-12 col-lg-8">
                            <div class="row g-3 mb-1 mb-md-2">

                                <div class="col-12 col-md-6">
                                    <label class="form-label">Category Name</label>
                                    <input type="text"
                                           name="category_name"
                                           class="form-control"
                                           placeholder="Enter category name"
                                           required>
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
                                <textarea name="description"
                                          class="form-control"
                                          rows="5"
                                          placeholder="Enter description..."></textarea>
                            </div>
                        </div>

                        <div class="col-12 col-lg-4 ps-lg-3">
                            <div class="mb-2">
                                <label class="form-label">Category Image</label>

                                <div class="upload-drop-box p-3 p-md-4 text-center">
                                    <i class="bi bi-cloud-arrow-up fs-1 text-primary opacity-75"></i>

                                    <input type="file"
                                           name="image"
                                           class="form-control mt-3">

                                    <p class="small text-muted mt-2 mb-0">
                                        Select category image
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Submit Button --}}
                    <div class="d-flex justify-content-stretch justify-content-sm-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn-save-custom shadow-sm w-100 w-sm-auto">
                            <i class="bi bi-check-circle-fill"></i>
                            Save Category
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

@endsection
