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
                            <h4 class="card-title mb-0">รายการ เเผนทริปยอดนิยม ที่ใช้งานระบบทั้งหมด</h4>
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
                                        <th>เดือน</th>
                                        <th>ประเภททริป</th>
                                        <th>ชื่อทริป</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($popular_trip as $item)
                                        <tr>
                                            <td>{{ $popular_trip->firstItem() + $loop->index }}</td>
                                            <td>{{ $GlobalModel->get_list_month($item->month) }}</td>
                                            <td>{{ $item->type_name }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>
                                                <button class="btn btn-danger btn-sm deleteUser"
                                                    data-user-id="{{ $item->popular_trip_id }}">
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
                                    @if ($popular_trip->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $popular_trip->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @for ($i = 1; $i <= $popular_trip->lastPage(); $i++)
                                        <li class="page-item {{ $popular_trip->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $popular_trip->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($popular_trip->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $popular_trip->nextPageUrl() }}">Next</a>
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
                    <h5 class="modal-title" id="addProductModalLabel">เพิ่ม เเผนทริปยอดนิยม</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addProductForm">
                        <div class="mb-3">
                            <label for="listmonth" class="form-label">เดือน</label>
                            <select class="form-select" id="listmonth" name="listmonth" required>
                                <option value="">กรุณาเลือก -- เดือน --</option>
                                @foreach ($list_month as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                            <label for="typename" class="form-label">ประเภททริป</label>
                            <input type="text" class="form-control" id="type_name" name="type_name" required>
                            <label for="trip_planner_id" class="form-label">ชื่อทริป</label>
                            <select class="form-select" id="trip_planner_id" name="trip_planner_id" required>
                                <option value="">กรุณาเลือก -- ชื่อทริป --</option>
                                @foreach ($trip_planner as $item)
                                    <option value="{{ $item->trip_planner_id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>

                        </div>
                        <button type="submit" class="btn btn-primary">เพิ่ม เเผนทริปยอดนิยม</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        const deleteUserButtons = document.querySelectorAll('.deleteUser');
        deleteUserButtons.forEach(button => {
            button.addEventListener('click', function() {
                const userId = button.getAttribute('data-user-id');
                Swal.fire({
                    title: 'คุณแน่ใจหรือไม่?',
                    text: 'คุณต้องการลบ เเผนทริปยอดนิยม นี้ใช่หรือไม่?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'ใช่',
                    cancelButtonText: 'ไม่',
                }).then(result => {
                    if (result.isConfirmed) {
                        const url = "{{ route('deletepopulartrip', ['id' => ':userId']) }}"
                            .replace(':userId', userId);
                        axios.delete(url).then(response => {
                                Swal.fire({
                                    title: 'ลบ เเผนทริปยอดนิยม สำเร็จ!',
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
                                    title: 'ไม่สามารถลบ เเผนทริปยอดนิยม ได้!',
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

            axios.post("{{ route('popular_trip_add') }}", formData)
                .then(response => {
                    Swal.fire({
                        title: 'บันทึก เเผนทริปยอดนิยม สำเร็จ!',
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
                        title: 'ไม่สามารถบันทึก เเผนทริปยอดนิยม ได้!',
                        text: error.response.data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });
        });
    </script>
@endsection
