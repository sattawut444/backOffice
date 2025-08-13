@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการเมือง ทั้งหมด {{ $count }} รายการ </h4>
                        <div class="card-options"><a class="card-options-collapse" data-bs-toggle="card-collapse"><i
                                    class="fe fe-chevron-up"></i></a><a class="card-options-remove"
                                data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <a class="icon" href="{{ route('city_trip_add') }}"></a><a class="btn btn-primary btn-sm "
                            href="{{ route('city_trip_add') }}">
                            <i class="icon-plus"></i> Add</a>
                    </div>

                    <!-- Search Section -->
                    <div class="card-body">
                        <form method="GET" action="{{ route('city_trip_dashboard') }}" class="row g-3">
                            <div class="col-md-4">
                                <label for="search_province" class="form-label">ค้นหาจังหวัด</label>
                                <input type="text" class="form-control" id="search_province" name="search_province"
                                       value="{{ request('search_province') }}" placeholder="กรอกชื่อจังหวัดที่ต้องการค้นหา">
                            </div>
                            <div class="col-md-4">
                                <label for="search_name" class="form-label">ค้นหาชื่อเมือง</label>
                                <input type="text" class="form-control" id="search_name" name="search_name"
                                       value="{{ request('search_name') }}" placeholder="กรอกชื่อเมืองที่ต้องการค้นหา">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fa fa-search"></i> ค้นหา
                                </button>
                                <a href="{{ route('city_trip_dashboard') }}" class="btn btn-secondary">
                                    <i class="fa fa-refresh"></i> ล้างการค้นหา
                                </a>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>จังหวัด</th>
                                    <th>เมือง</th>
                                    <th></th>
                                </tr>
                            </thead>
                            @foreach ($city_trip as $item)
                                <tr>
                                    <td>{{ $city_trip->firstItem() + $loop->index }}</td>
                                    <td class="text-truncate">{{ $item->province_trip_name }}</td>
                                    <td class="text-truncate">{{ $item->name }}</td>
                                    <td class="text-end">
                                        <a class="icon"
                                            href="{{ route('city_trip_edit', ['id' => $item->city_trip_id]) }}"></a><a
                                            class="btn btn-primary btn-sm"
                                            href="{{ route('city_trip_edit', ['id' => $item->city_trip_id]) }}"><i
                                                class="fa fa-pencil"></i> Edit</a><a class="icon"
                                            href="{{ route('city_trip_edit', ['id' => $item->city_trip_id]) }}"></a>
                                        <button class="btn btn-danger btn-sm deletecity_trip"
                                            data-user-id="{{ $item->city_trip_id }}"><i class="fa fa-trash"></i>
                                            Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- First Page Link -->
                                @if ($city_trip->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $city_trip->url(1) }}">First</a>
                                    </li>
                                @endif

                                <!-- Previous Page Link -->
                                @if ($city_trip->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $city_trip->previousPageUrl() }}"
                                            tabindex="-1">Previous</a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @php
                                    // Calculate the range of pages to show
                                    $start = max($city_trip->currentPage() - 1, 1);
                                    $end = min($city_trip->currentPage() + 1, $city_trip->lastPage());
                                @endphp

                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $city_trip->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $city_trip->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <!-- Next Page Link -->
                                @if ($city_trip->currentPage() < $city_trip->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $city_trip->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif

                                <!-- Last Page Link -->
                                @if ($city_trip->currentPage() != $city_trip->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $city_trip->url($city_trip->lastPage()) }}">Last</a>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script>
        const deleteButtons = document.querySelectorAll('.deletecity_trip');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const userId = button.getAttribute('data-user-id');
                Swal.fire({
                    title: 'คุณต้องการลบ เมือง นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url =
                            "{{ route('deletecity_trip', ['id' => ':userId']) }}"
                            .replace(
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
                                    title: 'error',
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
    </script>
@endsection
