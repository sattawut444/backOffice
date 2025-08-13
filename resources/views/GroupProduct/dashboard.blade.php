@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายชื่อหมวดหมู่สินค้าทั้งหมด </h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ route('addGroupProduct') }}"></a><a class="btn btn-primary btn-sm "
                                href="{{ route('addGroupProduct') }}"><i class="icon-plus"></i> Add</a>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>ชื่อหมวดหมู่สินค้า</th>
                                        <th>ส่วนลด %</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($group_product as $item)
                                        <tr>
                                            <td>{{ $group_product->firstItem() + $loop->index }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->discount }}</td>
                                            <td> <a class="icon" href="{{ route('editGroupProduct', ['id' => $item->group_product_id ]) }}"></a>
                                                <a class="btn btn-primary btn-sm" href="{{ route('editGroupProduct', ['id' => $item->group_product_id ]) }}">
                                                <i class="fa fa-pencil"></i> Edit</a>
                                                <a class="icon" href="{{ route('editGroupProduct', ['id' => $item->group_product_id ]) }}"></a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- Previous Page Link -->
                                    @if ($group_product->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $group_product->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @for ($i = 1; $i <= $group_product->lastPage(); $i++)
                                        <li class="page-item {{ $group_product->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ $group_product->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($group_product->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $group_product->nextPageUrl() }}">Next</a>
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
