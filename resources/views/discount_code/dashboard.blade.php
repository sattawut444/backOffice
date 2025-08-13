@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการโค้คส่วนลด ทั้งหมด {{ $count }} รายการ</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i
                                    class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>
                    <div class="card-header py-4 d-flex justify-content-end">
                        <!-- Button to trigger modal -->
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDiscountModal">+
                            เพิ่มโค๊ดส่วนลด
                        </button>
                        <form id="form_search" action="{{ route('discount_code_dashboard') }}" method="GET"
                            class="d-flex align-items-center search-container ms-auto">
                            <input type="text" class="form-control me-2" name="search" placeholder="ค้นหาจากชื่อโค๊ดส่วนลด"
                                value="{{ $search }}" style="flex-grow: 1;">
                            <button type="submit" class="btn btn-primary me-2">ค้นหา</button>
                        </form>
                    </div>

                    <!-- Displaying the discount codes in a table -->
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Link</th>
                                    <th>Image</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($discountCodes as $index => $discountCode)
                                    <tr>
                                        <td>{{(($discountCodes->currentPage() - 1) * 10) + ($index + 1) }}</td>
                                        <td>{{ $discountCode->name }}</td>
                                        <td><a href="{{ url($discountCode->link) }}" target="_blank">Click</a></td>
                                        <td>
                                            @if($discountCode->image)
                                                <img src="{{ asset($discountCode->image) }}" alt="{{ $discountCode->name }}"
                                                    width="50" height="50">
                                            @else
                                                No Image
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($discountCode->created_at)->format('M d, Y') }}</td>
                                        <td>
                                            <!-- Edit button -->
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#editDiscountModal"
                                                data-id="{{ $discountCode->discount_code_id }}"
                                                data-name="{{ $discountCode->name }}" data-link="{{ $discountCode->link }}"
                                                data-image="{{ asset($discountCode->image) }}">
                                                Edit
                                            </button>
                                            <!-- Delete button -->
                                            <form id="deleteForm_{{ $discountCode->discount_code_id }}"
                                                action="{{ route('delete_discount_code', $discountCode->discount_code_id) }}"
                                                method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="confirmDelete({{ $discountCode->discount_code_id }})">Delete</button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- First Page Link -->
                                @if ($discountCodes->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $discountCodes->url(1) }}{{ strpos($discountCodes->url(1), '?') ? '&' : '?' }}search={{ $search }}">First</a>
                                    </li>
                                @endif

                                <!-- Previous Page Link -->
                                @if ($discountCodes->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $discountCodes->previousPageUrl() }}{{ strpos($discountCodes->previousPageUrl(), '?') ? '&' : '?' }}search={{ $search }}"
                                            tabindex="-1">Previous</a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @php
                                    // Calculate the range of pages to show
                                    $start = max($discountCodes->currentPage() - 1, 1);
                                    $end = min($discountCodes->currentPage() + 1, $discountCodes->lastPage());
                                @endphp

                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $discountCodes->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link"
                                            href="{{ $discountCodes->url($i) }}{{ strpos($discountCodes->url($i), '?') ? '&' : '?' }}search={{ $search }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <!-- Next Page Link -->
                                @if ($discountCodes->currentPage() < $discountCodes->lastPage())
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $discountCodes->nextPageUrl() }}{{ strpos($discountCodes->nextPageUrl(), '?') ? '&' : '?' }}search={{ $search }}">Next</a>
                                    </li>
                                @endif

                                <!-- Last Page Link -->
                                @if ($discountCodes->currentPage() != $discountCodes->lastPage())
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $discountCodes->url($discountCodes->lastPage()) }}{{ strpos($discountCodes->url($discountCodes->lastPage()), '?') ? '&' : '?' }}search={{ $search }}">Last</a>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal to Add Discount Code -->
    <div class="modal fade" id="addDiscountModal" tabindex="-1" aria-labelledby="addDiscountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addDiscountModalLabel">Add Discount Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('store_discount_code') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Discount Code Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image (768 x 432) | WEBP <span
                                    class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/webp"
                                onchange="previewImage()" required>
                        </div>
                        <!-- Image preview -->
                        <div class="mb-3">
                            <img id="imagePreview" src="#" alt="Image Preview" class="img-fluid"
                                style="display:none; width: 100%; max-height: 300px;">
                        </div>
                        <div class="mb-3">
                            <label for="link" class="form-label">Link <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="link" name="link" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal to Edit Discount Code -->
    <div class="modal fade" id="editDiscountModal" tabindex="-1" aria-labelledby="editDiscountModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editDiscountModalLabel">Edit Discount Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('update_discount_code') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="discount_code_id" name="discount_code_id">

                        <div class="mb-3">
                            <label for="name" class="form-label">Discount Code Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image (768 x 432) | WEBP <span
                                    class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="edit_image" name="edit_image" accept="image/webp"
                                onchange="previewEditImage()">
                        </div>
                        <!-- Image preview -->
                        <div class="mb-3">
                            <img id="imagePreviewEdit" alt="Image Preview" class="img-fluid"
                                style="display:none; width: 100%; max-height: 300px;">
                        </div>
                        <div class="mb-3">
                            <label for="link" class="form-label">Link <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_link" name="link" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        // Preview the selected image
        function previewImage() {
            const file = document.getElementById("image").files[0];
            const reader = new FileReader();
            reader.onload = function (e) {
                const imagePreview = document.getElementById("imagePreview");
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block'; // Show the image preview
            };
            reader.readAsDataURL(file);
        }

        function previewEditImage() {
            const file = document.getElementById("edit_image").files[0];
            const reader = new FileReader();
            reader.onload = function (e) {
                const imagePreview = document.getElementById("imagePreviewEdit");
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block'; // Show the image preview
            };
            reader.readAsDataURL(file);
        }

        // This function will pre-fill the Edit modal with data from the clicked row
        document.addEventListener("DOMContentLoaded", function () {
            const editButtons = document.querySelectorAll('[data-bs-toggle="modal"]');

            editButtons.forEach(button => {
                button.addEventListener("click", function () {
                    document.getElementById("discount_code_id").value = this.getAttribute("data-id");
                    document.getElementById("edit_name").value = this.getAttribute("data-name");
                    document.getElementById("edit_link").value = this.getAttribute("data-link");
                    document.getElementById("imagePreviewEdit").src = this.getAttribute("data-image");
                    document.getElementById("imagePreviewEdit").style.display = "block"; // Show the image preview
                });
            });
        });

        const confirmDelete = (discountCodeId) => {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You won\'t be able to delete this!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, keep it',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // If confirmed, submit the delete form
                    document.getElementById('deleteForm_' + discountCodeId).submit();
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Check if there's a session success message (optional)
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
            });
        @endif
        @if(session(key: 'error'))
            Swal.fire({
                icon: 'error',
                title: 'error!',
                text: '{{ session('error') }}',
            });
        @endif
    </script>
@endsection