@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">ฟอร์มสินค้า ทั้งหมด</h4>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <a class="icon" href="{{ route('add_formproduct') }}"></a><a class="btn btn-primary btn-sm "
                            href="{{ route('add_formproduct') }}"><i class="icon-plus"></i> Add</a>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>ชื่อ ฟอร์มสินค้า</th>

                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($formproduct as $item)
                                    <tr>
                                        <td>{{ $formproduct->firstItem() + $loop->index }}</td>
                                        <td class="text-truncate" style="max-width: 600px;">{{ $item->name }}</td>
                                        <td class="text-end">
                                            <a class="icon" href="{{ route('edit_formproduct', ['id' => $item->form_product_id ]) }}"></a><a
                                                class="btn btn-primary btn-sm"
                                                href="{{ route('edit_formproduct', ['id' => $item->form_product_id ]) }}"><i
                                                    class="fa fa-pencil"></i> Edit</a><a class="icon"
                                                href="{{ route('edit_formproduct', ['id' => $item->form_product_id ]) }}"></a>
                                            {{-- <button class="btn btn-danger btn-sm deleteUser"
                                                data-user-id="{{ $item->form_product_id  }}"><i class="fa fa-trash"></i>
                                                Delete</button> --}}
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
                                @if ($formproduct->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">Previous</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $formproduct->previousPageUrl() }}"
                                            tabindex="-1">Previous</a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @for ($i = 1; $i <= $formproduct->lastPage(); $i++)
                                    <li class="page-item {{ $formproduct->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $formproduct->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <!-- Next Page Link -->
                                @if ($formproduct->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $formproduct->nextPageUrl() }}">Next</a>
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
@endsection
@section('javascript')
    <script>
        const deleteButtons = document.querySelectorAll('.deleteUser');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const userId = button.getAttribute('data-user-id');
                Swal.fire({
                    title: 'คุณต้องการลบ ฟอร์มสินค้า นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = "{{ route('delete_formproduct', ['id' => ':userId']) }}".replace(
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