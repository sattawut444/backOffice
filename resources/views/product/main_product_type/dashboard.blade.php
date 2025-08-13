@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">รายการประเภทสินค้าหลัก</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>

                    <div class="card-header">

                        <a class="icon" href="{{ route('main_product_type_add') }}"></a>
                        <a class="btn btn-primary btn-sm" href="{{ route('main_product_type_add') }}">
                            <i class="icon-plus"></i> เพิ่มประเภท
                        </a>

                    </div>

                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>partner</th>
                                    <th>name type</th>
                                    <th>short type</th>
                                    <th>created_at</th>
                                    <th>updated_at</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($product_type as $item)
                                    <tr>
                                        <td>{{ $product_type->firstItem() + $loop->index }}</td>
                                        <td>{{ $GlobalModel->get_name_partner_name($item->partner_id) }}</td>
                                        <td>{{ $item->name_type }}</td>
                                        <td>{{ $item->short_type }}</td>
                                        <td>{{ $item->created_at }}</td>
                                        <td>{{ $item->updated_at }}</td>
                                        <td class="text-end">
                                            <a class="icon" href="{{ route('main_product_type_edit', ['id' => $item->product_type_id]) }}"></a>
                                            <a class="btn btn-primary btn-sm" href="{{ route('main_product_type_edit', ['id' => $item->product_type_id]) }}"><i class="fa fa-pencil"></i> Edit</a>
                                            <button class="btn btn-danger btn-sm delete_main_product_type" data-product-type-id="{{ $item->product_type_id }}"><i class="fa fa-trash"></i> Delete</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                @if ($product_type->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $product_type->url(1) }}">First</a>
                                    </li>
                                @endif
                                @if ($product_type->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $product_type->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                @endif
                                @php
                                    $start = max($product_type->currentPage() - 1, 1);
                                    $end = min($product_type->currentPage() + 1, $product_type->lastPage());
                                @endphp
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $product_type->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $product_type->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($product_type->currentPage() < $product_type->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $product_type->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif
                                @if ($product_type->currentPage() != $product_type->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $product_type->url($product_type->lastPage()) }}">Last</a>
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
const deleteButtons = document.querySelectorAll('.delete_main_product_type');

deleteButtons.forEach(button => {
    button.addEventListener('click', () => {
        const productTypeId = button.getAttribute('data-product-type-id');
        Swal.fire({
            title: 'คุณต้องการลบรายการนี้หรือไม่?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'ตกลง',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                const url = "{{ route('delete_main_product_type', ['id' => ':product_type_id']) }}".replace(':product_type_id', productTypeId);
                axios.delete(url)
                    .then(response => {
                        Swal.fire({
                            title: response.data.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1000
                        });
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    })
                    .catch(error => {
                        Swal.fire({
                            title: 'เกิดข้อผิดพลาด',
                            text: error.response.data.message || 'ไม่สามารถลบข้อมูลได้',
                            icon: 'error',
                            showConfirmButton: true
                        });
                    });
            }
        });
    });
});

    </script>

@endsection


