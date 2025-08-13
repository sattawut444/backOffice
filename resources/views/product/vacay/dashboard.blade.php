@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายการสินค้า Vacay (Esim) ทั้งหมด {{ $count }} รายการ</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <form id="form_search" action="{{ route('dashboardVacay') }}" method="GET">
                            @csrf
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center search-container ms-auto">
                                    <input type="text" class="form-control me-2" name="search" placeholder="ค้นหา..."
                                        value="{{ $search }}" style="flex-grow: 1;">
                                    <select name="search2" class="form-control me-2">
                                        <option value="">country...</option>
                                        @foreach ($country as $item)
                                            <option value="{{ $item }}">{{ $item }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-primary me-2">ค้นหา</button>
                                    <button type="button" id="clearBtn" class="btn btn-light me-2">ล้าง</button>
                                </div>
                            </div>
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <a href="{{ route('createproductVacay') }}"class="btn btn-warning btn-sm">
                                    <i></i> Create Product +
                                </a>
                            </div>
                        </form>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th scope="col">ลำดับ</th>
                                        <th scope="col">ชื่อ</th>
                                        <th scope="col">country</th>
                                        <th scope="col">สถานะ</th>
                                        <th scope="col"></th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">{{ $item->name }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">
                                                {{ $item->supported_countries }}</td>
                                            <td><span class="badge bg-success p-2">Active</span></td>
                                            <td class="btn-group d-flex justify-content-center gap-3">
                                                <a href="{{ route('addproductVacay', ['id' => $item->id, 'partner_id' => $partner_id]) }}"
                                                    class="btn btn-primary btn-sm rounded-pill">
                                                    <i class="fa fa-pencil">Add</i> 
                                                </a>
                                                <a href="{{ route('editcreateproductVacay', ['id' => $item->id]) }}"
                                                    class="btn btn-light btn-sm rounded-pill">
                                                    <i class="fa fa-pencil">Edit</i> 
                                                </a>
                                                <button class="btn btn-danger btn-sm deleteVacay rounded-pill"
                                                    data-vacay-id="{{ $item->id }}"><i class="fa fa-trash"></i> Delete
                                                </button>

                                                <script>
                                                    function confirmDelete() {
                                                        return confirm('คุณแน่ใจหรือว่าต้องการลบ?'); // แสดงกล่องยืนยัน
                                                    }
                                                </script>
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
                                    @if ($data->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $data->url(1) }}{{ strpos($data->url(1), '?') ? '&' : '?' }}search2={{ $search2 }}&search={{ $search }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($data->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $data->previousPageUrl() }}{{ strpos($data->previousPageUrl(), '?') ? '&' : '?' }}search2={{ $search2 }}&search={{ $search }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($data->currentPage() - 1, 1);
                                        $end = min($data->currentPage() + 1, $data->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $data->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ $data->url($i) }}{{ strpos($data->url($i), '?') ? '&' : '?' }}search2={{ $search2 }}&search={{ $search }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($data->currentPage() < $data->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $data->nextPageUrl() }}{{ strpos($data->nextPageUrl(), '?') ? '&' : '?' }}search2={{ $search2 }}&search={{ $search }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($data->currentPage() != $data->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $data->url($data->lastPage()) }}{{ strpos($data->url($data->lastPage()), '?') ? '&' : '?' }}search2={{ $search2 }}&search={{ $search }}">Last</a>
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
        document.getElementById('clearBtn').addEventListener('click', function() {
            window.location.href = "{{ route('dashboardVacay') }}";
        });
    </script>
    <script>
        // -----------------------------------------
        const deleteButtons = document.querySelectorAll('.deleteVacay');
console.log("deleteButtons: ",deleteButtons)
        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const id = button.getAttribute('data-vacay-id');
console.log("id: ",id)

                Swal.fire({
                    title: 'คุณต้องการลบ Vacay นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = "{{ route('delete_createproductVacay', ['id' => ':id']) }}".replace(
                            ':id', id);
                        axios.get(url)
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
    </script>
@endsection
