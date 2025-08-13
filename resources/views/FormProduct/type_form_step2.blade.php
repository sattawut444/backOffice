@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการสินค้า ทั้งหมด</h4>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <form id="form_search" action="{{ route('type_form_product_step2', ['id' => $id]) }}" method="GET" class="w-100">
                            @csrf
                            <div class="row align-items-center w-100">
                                <div class="col ml-auto"></div>
                                <div class="col-auto">
                                    <input type="text" class="form-control" name="search" placeholder="ค้นหา..."
                                        value="{{ $search ?? '' }}" style="width: auto; min-width: 200px;">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('type_form_product_step2', ['id' => $id]) }}" class="btn btn-light">ล้าง</a>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('type_form_product') }}" class="btn btn-light">กลับ</a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="table-responsive add-project">
                        @if($list->isEmpty())
                            <div class="alert alert-warning" role="alert">
                                ไม่พบข้อมูลสินค้า
                            </div>
                        @else
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>ชื่อสินค้า</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($list as $item)
                                        <tr>
                                            <td>{{ $list->firstItem() + $loop->index }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">{{ $item->product_name }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- Previous Page Link -->
                                @if ($list->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">Previous</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $list->previousPageUrl() }}"
                                            tabindex="-1">Previous</a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @for ($i = 1; $i <= $list->lastPage(); $i++)
                                    <li class="page-item {{ $list->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $list->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <!-- Next Page Link -->
                                @if ($list->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $list->nextPageUrl() }}">Next</a>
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
        document.getElementById('clearBtn').addEventListener('click', function() {
            document.querySelector('input[name="search"]').value = '';
            document.getElementById('form_search').submit();
        });

        // Add any additional JavaScript you need here
    </script>
@endsection
