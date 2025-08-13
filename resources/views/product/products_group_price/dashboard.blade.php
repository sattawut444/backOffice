
@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการ จัดกลุ่มราคาแพ็คเกจสินค้า</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <form id="form_search" action="{{ route('products_group_price_dashboard') }}" method="GET" class="w-100">
                            @csrf
                            {{-- <div class="row align-items-center w-100">
                                <div class="col ml-auto"></div>
                                <div class="col-auto">
                                    <input type="text" class="form-control" name="search" placeholder="ค้นหา..."
                                        value="{{ $search }}" style="width: auto; min-width: 200px;">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                                </div>
                                <div class="col-auto">
                                    <button type="button" id="clearBtn" class="btn btn-light">ล้าง</button>
                                </div>
                            </div> --}}
                        </form>
                        <a class="icon" href="{{ route('addGroupPackagePrice') }}"></a>
                        <a class="btn btn-primary btn-sm" href="{{ route('addGroupPackagePrice') }}">
                            <i class="icon-plus"></i> เพิ่มแพ็คเกจ
                        </a>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ชื่อกลุ่มสินค้า</th>
                                    <th>ราคา</th>
                                    <th>รายละเอียด</th>
                                    {{-- <th>ชื่อผู้สร้าง</th> --}}

                                    <th></th>
                                </tr>
                            </thead>
                            @foreach ($products_group_price as $item)
                                <tr>
                                    <td>{{ $products_group_price->firstItem() + $loop->index }}</td>


                                        {{-- <td><a href="{{ route('products_group_price_list', ['id' => $item->products_group_price_id]) }}">
                                            {{ $item->group_price_name }} </a></td> --}}

                                    {{-- <td class="text-truncate">{{ $item->product_group_price_name }}</td> --}}

                                    <td class="text-truncate">
                                        <a href="{{ route('products_group_price_list', ['id' => $item->products_group_price_id]) }}">
                                            {{ $item->product_group_price_name }}
                                        </a>
                                    </td>

                                    <td class="text-truncate">{{ $item->price }}</td>
                                    
                                    <td style="max-width: 500px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        @php
                                            $detail = $item->detail;
                                        @endphp
                                        {{ \Illuminate\Support\Str::limit($detail, 45, '...') }}
                                        @if (mb_strlen($detail) > 45)
                                            <button type="button" class="btn btn-link" onclick="showFullText('{{ addslashes($detail) }}')">ดูเพิ่มเติม</button>
                                        @endif
                                    </td>


                                    {{-- <td class="text-truncate"> {{ $GlobalModel->get_full_name_user($item->user_id) }}</td> --}}

                                    <td class="text-end">

                                        <button class="btn btn-danger btn-sm deletegroupprice" data-products-group-price-id="{{ $item->products_group_price_id }}">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>

                                    </td>
                                </tr>
                            @endforeach

                        </table>

                          <!-- Modal สำหรับแสดงข้อความทั้งหมด -->

                        <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailModalLabel">รายละเอียดทั้งหมด</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" id="fullTextContent" style="max-height: 400px; overflow-y: auto;">
                                        <!-- เนื้อหาจะถูกเติมจาก JavaScript -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                @if ($products_group_price->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products_group_price->url(1) }}">First</a>
                                    </li>
                                @endif
                                @if ($products_group_price->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products_group_price->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                @endif
                                @php
                                    $start = max($products_group_price->currentPage() - 1, 1);
                                    $end = min($products_group_price->currentPage() + 1, $products_group_price->lastPage());
                                @endphp
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $products_group_price->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $products_group_price->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($products_group_price->currentPage() < $products_group_price->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products_group_price->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif
                                @if ($products_group_price->currentPage() != $products_group_price->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products_group_price->url($products_group_price->lastPage()) }}">Last</a>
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
function showFullText(content) {
    const modalBody = document.getElementById('fullTextContent');
    modalBody.textContent = content;
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
}


const deleteButtons = document.querySelectorAll('.deletegroupprice');

deleteButtons.forEach(button => {
    button.addEventListener('click', () => {
        const products_group_price_id = button.getAttribute('data-products-group-price-id');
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
                const url = "{{ route('delete_product_group_price', ['id' => ':products_group_price_id']) }}".replace(':products_group_price_id', products_group_price_id);

                console.log(url);
                axios.delete(url)
                    .then(response => {
                        Swal.fire({
                            title: response.data.message,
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
                            title: 'error',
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

    </script>
@endsection
