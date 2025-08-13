@extends('layouts')

@section('css')
<style>
    @media (max-width: 768px) {
        .search-form {
            flex-direction: column !important;
            gap: 10px !important;
        }
        .search-form .form-control {
            width: 100% !important;
            min-width: auto !important;
        }
        .search-form .btn {
            width: 100% !important;
        }
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการสถานที่ ทั้งหมด {{ $count }} รายการ </h4>
                        <div class="card-options"><a class="card-options-collapse" data-bs-toggle="card-collapse"><i
                                    class="fe fe-chevron-up"></i></a><a class="card-options-remove"
                                data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <form id="form_search" action="{{ route('tourism_trip_dashboard') }}" method="GET" class="d-flex gap-2 flex-wrap search-form">
                            <input type="text" class="form-control" placeholder="ค้นหาชื่อสถานที่" style="width: auto; min-width: 150px;" value="{{ $search }}" name="search">
                            <input type="text" class="form-control" placeholder="ค้นหาจังหวัด" style="width: auto; min-width: 120px;" value="{{ $province_search }}" name="province_search">
                            <input type="text" class="form-control" placeholder="ค้นหาชื่อเมือง" style="width: auto; min-width: 120px;" value="{{ $city_search }}" name="city_search">
                            <select class="form-control" name="type_search" style="width: auto; min-width: 120px;">
                                <option value="">ทุกประเภท</option>
                                <option value="station" {{ $type_search == 'station' ? 'selected' : '' }}>สถานี</option>
                                <option value="place" {{ $type_search == 'place' ? 'selected' : '' }}>สถานที่เที่ยว</option>
                                <option value="restaurant" {{ $type_search == 'restaurant' ? 'selected' : '' }}>ร้านอาหาร</option>
                            </select>
                            <button class="btn btn-success" type="submit">ค้นหา</button>
                            <a href="{{ route('tourism_trip_dashboard') }}" class="btn btn-secondary">ล้างการค้นหา</a>
                        </form>
                        <a class="icon" href="{{ route('tourism_trip_add') }}"></a><a class="btn btn-primary btn-sm "
                            href="{{ route('tourism_trip_add') }}">
                            <i class="icon-plus"></i> Add</a>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>จังหวัด</th>
                                    <th>ชื่อเมือง</th>
                                    <th>ชื่อสถานที่</th>
                                    <th>latitude</th>
                                    <th>longitude</th>
                                    <th>QR Code</th>
                                    <th>จำนวนยอดเช็คอิน</th>
                                    <th>ประเภท</th>
                                    <th></th>
                                </tr>
                            </thead>
                            @foreach ($tourism_trip as $item)
                                <tr>
                                    <td>{{ $tourism_trip->firstItem() + $loop->index }}</td>
                                    <td class="text-truncate">{{ $item->province_name }}</td>
                                    <td class="text-truncate">{{ $item->city_name }}</td>
                                    <td class="text-truncate">{{ $item->tourism_name }}</td>
                                    <td class="text-truncate">{{ $item->latitude }}</td>
                                    <td class="text-truncate">{{ $item->longitude }}</td>
                                    <td class="text-truncate"><a href="{{ route('getQrCodetourism_trip', ['id' => $item->tourism_trip_id]) }}">Link</a></td>
                                    <td class="text-truncate">{{ $item->view_check_in }}</td>
                                    <td class="text-truncate">{{ $item->type }}</td>
                                    <td class="text-end">
                                        <a class="icon"
                                            href="{{ route('tourism_trip_edit', ['id' => $item->tourism_trip_id]) }}"></a><a
                                            class="btn btn-primary btn-sm"
                                            href="{{ route('tourism_trip_edit', ['id' => $item->tourism_trip_id]) }}"><i
                                                class="fa fa-pencil"></i> Edit</a><a class="icon"
                                            href="{{ route('tourism_trip_edit', ['id' => $item->tourism_trip_id]) }}"></a>
                                        <button class="btn btn-danger btn-sm deletetourism"
                                            data-user-id="{{ $item->tourism_trip_id }}"><i class="fa fa-trash"></i>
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
                                @if ($tourism_trip->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $tourism_trip->url(1) }}">First</a>
                                    </li>
                                @endif

                                <!-- Previous Page Link -->
                                @if ($tourism_trip->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $tourism_trip->previousPageUrl() }}"
                                            tabindex="-1">Previous</a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @php
                                    // Calculate the range of pages to show
                                    $start = max($tourism_trip->currentPage() - 1, 1);
                                    $end = min($tourism_trip->currentPage() + 1, $tourism_trip->lastPage());
                                @endphp

                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $tourism_trip->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $tourism_trip->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <!-- Next Page Link -->
                                @if ($tourism_trip->currentPage() < $tourism_trip->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $tourism_trip->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif

                                <!-- Last Page Link -->
                                @if ($tourism_trip->currentPage() != $tourism_trip->lastPage())
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $tourism_trip->url($tourism_trip->lastPage()) }}">Last</a>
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
        const deleteButtons = document.querySelectorAll('.deletetourism');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const userId = button.getAttribute('data-user-id');
                Swal.fire({
                    title: 'คุณต้องการลบ สถานที่ นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url =
                            "{{ route('deletetourism_trip', ['id' => ':userId']) }}"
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
