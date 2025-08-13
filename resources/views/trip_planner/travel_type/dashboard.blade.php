@extends('layouts')

@section('content')
    <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายการประเภทการเดินทาง ทั้งหมด {{ $count }} รายการ </h4>
                            <div class="card-options"><a class="card-options-collapse" data-bs-toggle="card-collapse"><i
                                        class="fe fe-chevron-up"></i></a><a class="card-options-remove"
                                    data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ route('travel_type_add') }}"></a><a class="btn btn-primary btn-sm " href="{{ route('travel_type_add') }}">
                            <i class="icon-plus"></i> Add</a>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>ประเภทการเดินทาง</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                @foreach ($travel_type as $item)
                                    <tr>
                                        <td>{{ $travel_type->firstItem() + $loop->index }}</td>
                                        <td class="text-truncate" >{{ $item->name }}</td>
                                      
                                        <td class="text-end">
                                            <a class="icon"
                                                href="{{ route('travel_type_edit', ['id' => $item->travel_type_id  ]) }}"></a><a
                                                class="btn btn-primary btn-sm"
                                                href="{{ route('travel_type_edit', ['id' => $item->travel_type_id  ]) }}"><i
                                                    class="fa fa-pencil"></i> Edit</a><a class="icon"
                                                href="{{ route('travel_type_edit', ['id' => $item->travel_type_id  ]) }}"></a>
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
                                    @if ($travel_type->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $travel_type->url(1) }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($travel_type->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $travel_type->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($travel_type->currentPage() - 1, 1);
                                        $end = min($travel_type->currentPage() + 1, $travel_type->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $travel_type->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $travel_type->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($travel_type->currentPage() < $travel_type->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $travel_type->nextPageUrl() }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($travel_type->currentPage() != $travel_type->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $travel_type->url($travel_type->lastPage()) }}">Last</a>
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