@php
    $GlobalModel = new \App\Models\GlobalModel();
    $HomeController = new \App\Http\Controllers\HomeController();
    $auth = $HomeController->get_auth();
@endphp
@extends('layouts')
@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">User ที่ใช้งานระบบ BackOffice JAPAN ทั้งหมด</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ route('addhoteluser') }}"></a><a class="btn btn-primary btn-sm "
                                href="{{ route('addhoteluser') }}"><i class="icon-plus"></i> Add</a>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>รูปโปรไฟล์</th>
                                        <th>ชื่อโรงแรม</th>
                                        <th>ชื่อ - นามสกุล</th>
                                        <th>Username</th>
                                        <th>วันที่สร้าง</th>
                                        <th>สิทธิ์</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user_list as $item)
                                        <tr>
                                            <td>{{ $user_list->firstItem() + $loop->index }}</td>
                                            <td> <img id="image-preview"
                                                    src="{{ $item->profile_image ? url($item->profile_image) : asset('assets/images/dashboard/profile.png') }}"
                                                    alt="Profile Image" class="img-fluid"
                                                    style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;" />
                                            </td>
                                            <td>{{ $item->hotel_name }}</td>
                                            <td><a class="text-inherit" href="#">{{ $item->firstname }}
                                                    {{ $item->lastname }} </a></td>
                                            <td>{{ $item->username }}</td>
                                            <td><span
                                                    class="status-icon bg-success"></span>{{ $item->created_at->format('d-m-Y') }}
                                            </td>
                                            <td>{{ $GlobalModel->get_hotel_type($item->type) }}</td>
                                            @if($auth -> type == 2)
                                            <td class="text-end">
                                                <a class="icon" href="{{ route('edithoteluser', ['id' => $item->id]) }}"></a><a
                                                    class="btn btn-primary btn-sm"
                                                    href="{{ route('edithoteluser', ['id' => $item->id]) }}"><i
                                                        class="fa fa-pencil"></i> Edit</a><a class="icon"
                                                    href="{{ route('edithoteluser', ['id' => $item->id]) }}"></a>
                                                <button class="btn btn-danger btn-sm deleteUser"
                                                    data-user-id="{{ $item->id }}" type="button"><i class="fa fa-trash"></i>
                                                    Delete</button>
                                            </td>
                                            @endif
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- Previous Page Link -->
                                    @if ($user_list->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $user_list->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @for ($i = 1; $i <= $user_list->lastPage(); $i++)
                                        <li class="page-item {{ $user_list->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $user_list->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($user_list->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $user_list->nextPageUrl() }}">Next</a>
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
@endsection

@section('javascript')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.deleteUser');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const userId = button.getAttribute('data-user-id');
                Swal.fire({
                    title: 'คุณต้องการลบ user นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = "{{ route('delete_hoteluser', ['id' => ':userId']) }}".replace(
                            ':userId', userId);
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
                                    location
                                        .reload(); // Reload the page after a certain delay
                                }, 1000);
                            })
                            .catch(error => {
                                // จัดการข้อผิดพลาดที่เกิดขึ้น
                                console.log(error);
                                Swal.fire({
                                    title: '{{ __('company.error') }}',
                                    text: error.response.data
                                        .message, // Display the error message in the Swal alert
                                    icon: 'error',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                            });
                    }
                })


            });
        });
    });
    </script>
@endsection