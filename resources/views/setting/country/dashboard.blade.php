@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายการรูปภาพ ทั้งหมด {{ $count }} รายการ </h4>
                            <div class="card-options"><a class="card-options-collapse" data-bs-toggle="card-collapse"><i
                                        class="fe fe-chevron-up"></i></a><a class="card-options-remove"
                                    data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                        </div>
                        {{-- <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ route('country_add') }}"></a><a
                                class="btn btn-primary btn-sm " href="{{ route('country_add') }}"><i
                                    class="icon-plus"></i> Add</a>
                        </div> --}}
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>ประเทศ</th>
                                        <th>รูปภาพ</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                @foreach ($country as $item)
                                    <tr>
                                        {{-- <td>{{ $country->firstItem() + $loop->index }}</td> --}}
                                        <td>{{ $country->firstItem() + $loop->index }}</td>

                                        <td class="text-truncate" >{{ $item->country_name }}</td>
                                        <td class="text-truncate" >{{ $item->country_image}}</td>
                                        <td class="text-end">
                                            <a class="icon"
                                                href="{{ route('country_edit', ['id' => $item->country_id ]) }}"></a><a
                                                class="btn btn-primary btn-sm"
                                                href="{{ route('country_edit', ['id' => $item->country_id ]) }}"><i
                                                    class="fa fa-pencil"></i> Edit</a><a class="icon"
                                                href="{{ route('country_edit', ['id' => $item->country_id ]) }}"></a>
                                            {{-- <button class="btn btn-danger btn-sm deleteprovince"
                                                data-user-id="{{ $item->country_id  }}"><i
                                                    class="fa fa-trash"></i>
                                                Delete</button> --}}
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
                                    @if ($country->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $country->url(1) }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($country->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $country->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($country->currentPage() - 1, 1);
                                        $end = min($country->currentPage() + 1, $country->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $country->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $country->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($country->currentPage() < $country->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $country->nextPageUrl() }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($country->currentPage() != $country->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $country->url($country->lastPage()) }}">Last</a>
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
        const deleteButtons = document.querySelectorAll('.deleteprovince');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const userId = button.getAttribute('data-user-id');
                Swal.fire({
                    title: 'คุณต้องการลบ จังหวัด นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url =
                            "{{ route('deletecountry', ['id' => ':userId']) }}"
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
