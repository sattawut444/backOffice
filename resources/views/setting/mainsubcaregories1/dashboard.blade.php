@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายการประเภทสินค้า ทั้งหมด {{ $count }} รายการ </h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ route('mainsubcategories_dashboard1_add') }}"></a><a class="btn btn-primary btn-sm "
                                href="{{ route('mainsubcategories_dashboard1_add') }}"><i class="icon-plus"></i> Add</a>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>ชื่อ ประเภทสินค้า</th>
                                        <th>หมวดหมู่ย่อยในสินค้าแต่ละประเภท</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                    @foreach ($mainsubcategories as $item)
                                    <tr>
                                        <td>{{ $mainsubcategories->firstItem() + $loop->index }}</td>
                                        <td class="text-truncate" style="max-width: 600px;"> 
                                        {{ $item->name }}
                                        </td>
                                        <td>
                                        @if ($loop->index === 1)
                                        <a class="btn btn-dark btn-sm"  href="{{ route('mainsubcategories_dashboard2') }}">รถไฟญี่ปุ่น (Train type)</a>
                                        <a class="btn btn-dark btn-sm"  href="{{ route('mainsubcategories_dashboard3') }}">บัตรโดยสารรถไฟ (Train Ticket)</a>
                                        <a class="btn btn-dark btn-sm"  href="{{ route('mainsubcategories_dashboard5') }}">รถบัตร (Bus)</a>
                                        @else
                                        <a class="btn btn-dark btn-sm"  href="{{ route('mainsubcategories_dashboard4') }}">ประเภทของสถานที่ท่องเที่ยวต่างๆ (Admission)</a>
                                        @endif
                                        </td>
                                        <td class="text-end">
                                            <a  class="icon" href="{{ route('mainsubcategories_dashboard1_edit', ['id' => $item->main_sub_categories1_id ]) }}"></a><a
                                                class="btn btn-primary btn-sm"
                                                href="{{ route('mainsubcategories_dashboard1_edit', ['id' => $item->main_sub_categories1_id ]) }}"><i
                                                    class="fa fa-pencil"></i> Edit</a><a class="icon"
                                                href="{{ route('mainsubcategories_dashboard1_edit', ['id' => $item->main_sub_categories1_id ]) }}"></a>
                                            <button class="btn btn-danger btn-sm deleteUser"
                                                data-user-id="{{ $item->main_sub_categories1_id  }}"><i class="fa fa-trash"></i>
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
                                    <!-- Previous Page Link -->
                                    @if ($mainsubcategories->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $mainsubcategories->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif
    
                                    <!-- Pagination Elements -->
                                    @for ($i = 1; $i <= $mainsubcategories->lastPage(); $i++)
                                        <li class="page-item {{ $mainsubcategories->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $mainsubcategories->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor
    
                                    <!-- Next Page Link -->
                                    @if ($mainsubcategories->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $mainsubcategories->nextPageUrl() }}">Next</a>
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
        const deleteButtons = document.querySelectorAll('.deleteUser');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const userId = button.getAttribute('data-user-id');
                Swal.fire({
                    title: 'คุณต้องการลบ หมวดหมู่สินค้าย่อย1 นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = "{{ route('delete_mainsubcategories_dashboard1', ['id' => ':userId']) }}".replace(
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
    </script>
@endsection