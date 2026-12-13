@extends('admin.maindesign')
@section('viewcategory')
<!-- CSS -->
@push('styles')
    <link rel="stylesheet" href="../front-end/admin/view-category.css">
@endpush
{{-- Success Alerts --}}
@if(session('delete_success') || session('update_success'))
    @push('scripts')
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Success!',
                text: "{{ session('delete_success') ?? session('update_success') }}",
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

<div class="container-fluid mt-2 mt-md-4 px-1 px-sm-2 px-md-3 category-page-wrapper">

    <div class="card order-card-custom shadow-sm">

        {{-- Header --}}
        <div class="card-header header-custom p-3">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">

                <h4 class="mb-0 text-dark fw-bold fs-5 fs-md-4">
                    <i class="bi bi-tag-fill me-2 text-primary"></i>
                    Category Management List
                </h4>

                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2">
                    Total: {{ $category->total() }}
                </span>

            </div>
        </div>

        <div class="card-body main-bg p-2 p-sm-3 p-md-4">

            {{-- Search and Add Category --}}
            <div class="p-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 toolbar-box shadow-sm mb-3">

                <form action="{{ route('admin.searchCategory') }}" method="GET" class="search-form-box">

                    <div class="input-group w-100" style="background-color: #fff; border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden;">

                        <input type="text"
                            name="search"
                            class="form-control border-0 bg-white text-dark"
                            placeholder="Search category..."
                            value="{{ request('search') }}">

                        <button class="btn btn-search-custom text-white px-3" type="submit">
                            Search
                        </button>

                    </div>
                </form>

                <a href="{{ route('admin.addcategory') }}"
                    class="btn btn-primary btn-sm px-3 py-2 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center   "
                    style="background-color: #1d4ed8; border: none; border-radius: 6px; white-space: nowrap; width: fit-content;">

                    <i class="bi bi-plus-circle-fill me-1"></i>
                    Add Category

                </a>

            </div>

            {{-- Category Table --}}
            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>
                        <tr class="text-secondary text-uppercase small fw-bold">
                            <th class="ps-3 ps-md-4">ID</th>
                            <th class="cat-name-col">Category Details</th>
                            <th>Description</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-3 pe-md-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($category as $item)

                        <tr>

                            <td class="ps-3 ps-md-4 fw-bold text-dark align-middle">
                                #{{ $item->id }}
                            </td>

                            <td class="cat-name-col align-middle">

                                <div class="d-flex align-items-center">

                                    @if($item->image)
                                        <img src="{{ asset('uploads/'.$item->image) }}"
                                            class="cat-img me-2 me-md-3">
                                    @else
                                        <img src="{{ asset('noimage/noimage.png') }}"
                                            class="cat-img me-2 me-md-3">
                                    @endif

                                    <div>
                                        <div class="fw-bold text-dark">
                                            {{ $item->category }}
                                        </div>

                                        <div class="text-muted small">
                                            Ref: CAT-{{ $item->id }}
                                        </div>
                                    </div>

                                </div>

                            </td>

                            <td class="text-muted small align-middle">
                                <div class="cat-desc">
                                    {{ $item->description }}
                                </div>
                            </td>

                            <td class="text-center align-middle">

                                @if($item->status == '1')
                                    <span class="status-active">Active</span>
                                @else
                                    <span class="status-inactive">Inactive</span>
                                @endif

                            </td>

                            <td class="text-end pe-3 pe-md-4 align-middle">

                                <div class="d-flex justify-content-end gap-2">

                                    <a href="{{ route('admin.editCategory', $item->id) }}"
                                        class="btn-action-circle btn-edit-cat"
                                        title="Edit">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <a href="{{ route('admin.deleteCategory', $item->id) }}"
                                        class="btn-action-circle btn-delete-cat btn-delete"
                                        title="Delete">

                                        <i class="bi bi-trash"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-5">

                                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png"
                                    width="60"
                                    class="mb-2 opacity-50">

                                <p class="text-muted">Category not found</p>

                            </td>
                        </tr>

                    @endforelse
                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="p-3 border-top overflow-auto">
                {{ $category->links() }}
            </div>

        </div>
    </div>
</div>

@endsection