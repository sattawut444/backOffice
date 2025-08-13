@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')
@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายการ สินค้ายอดนิยม ที่ใช้งานระบบทั้งหมด</h4>
                            <div class="card-options">
                                <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse">
                                    <i class="fe fe-chevron-up"></i>
                                </a>
                                <a class="card-options-remove" href="#" data-bs-toggle="card-remove">
                                    <i class="fe fe-x"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                <i class="icon-plus"></i> Add
                            </button>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>ชื่อสินค้า</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($popular_products as $item)
                                        <tr>
                                            <td>{{ $popular_products->firstItem() + $loop->index }}</td>
                                            <td><a
                                                    href="{{ route('editproduct', ['id' => $item->products_id]) }}">{{ $item->product_name }}</a>
                                            </td>
                                            <td>
                                                <button class="btn btn-danger btn-sm deleteUser"
                                                    data-user-id="{{ $item->popular_product_id }}">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- Previous Page Link -->
                                    @if ($popular_products->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $popular_products->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @for ($i = 1; $i <= $popular_products->lastPage(); $i++)
                                        <li class="page-item {{ $popular_products->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ $popular_products->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($popular_products->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $popular_products->nextPageUrl() }}">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">Next</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addProductForm">
                        <div class="mb-3">
                            <label for="productName" class="form-label">Product Name</label>
                            <select class="form-select" id="productName" name="product_name" required>
                                <option value="">กรุณาเลือก -- Product Name --</option>
                                @foreach ($product as $item)
                                    <option value="{{ $item->products_id }}">{{ $item->product_name }}</option>
                                @endforeach
                            </select>
                          
                        </div>
                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.deleteUser');

            deleteButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const userId = button.getAttribute('data-user-id');
                    Swal.fire({
                        title: 'คุณต้องการลบ สินค้ายอดนิยม นี้หรือไม่',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'ตกลง',
                        cancelButtonText: 'ยกเลิก'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const url = "{{ route('deletepopular', ['id' => ':userId']) }}"
                                .replace(':userId', userId);
                            axios.delete(url)
                                .then(response => {
                                    console.log(response);
                                    Swal.fire({
                                        title: response.data.message,
                                        icon: 'success',
                                        showConfirmButton: false,
                                        showCancelButton: false,
                                    });
                                    setTimeout(() => {
                                        location.reload();
                                    }, 1000);
                                })
                                .catch(error => {
                                    console.log(error);
                                    Swal.fire({
                                        title: 'Error',
                                        text: error.response.data.message,
                                        icon: 'error',
                                        showConfirmButton: false,
                                        showCancelButton: false,
                                    });
                                });
                        }
                    });
                });
            });

            const addProductForm = document.getElementById('addProductForm');
            addProductForm.addEventListener('submit', function(event) {
                event.preventDefault();
                const formData = new FormData(addProductForm);

                axios.post("{{ route('post_popular_products_add') }}", formData)
                    .then(response => {
                        Swal.fire({
                            title: 'Product added successfully!',
                            icon: 'success',
                            showConfirmButton: false,
                            showCancelButton: false,
                        });
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    })
                    .catch(error => {
                        Swal.fire({
                            title: 'Error adding product',
                            text: error.response.data.message,
                            icon: 'error',
                            showConfirmButton: false,
                            showCancelButton: false,
                        });
                    });
            });
        });
    </script>
@endsection
