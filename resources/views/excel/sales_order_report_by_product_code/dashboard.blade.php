@php
$GlobalModel = new \App\Models\GlobalModel();
// จัดกลุ่มข้อมูลตาม order_id และนับจำนวน
$orderCounts = $order_traveler->groupBy('order_id')->map->count();
@endphp
@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">รายงานใบสั่งขาย ตามรหัสสินค้า </h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header">
                    <a href="{{ route('export_sales_order_report_by_product_code', [
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date'),
                            'search_term' => request('search_term'),
                            'source' => request('source')
                        ]) }}" class="btn btn-success btn-sm">
                        <i class="fe fe-download"></i> Export to Excel
                    </a>
                </div>


                <div class="card-body">
                    <div class="d-flex justify-content-between flex-wrap align-items-center gap-3">
                       

                        <!-- ช่องค้นหาและกรองวันที่ -->
                        <div class="d-flex justify-content-between flex-wrap align-items-center gap-3">
                            <form method="GET" action="{{ route('sales_order_report_by_product_code_dashboard') }}" class="d-flex gap-2">
                                <input type="hidden" name="source" value="{{ request('source') }}">
                                <input type="text" class="form-control" name="search_term" placeholder="ค้นหา..."
                                    value="{{ request('search_term') }}" style="min-width: 200px;">
                                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                                <button type="submit" class="btn btn-primary">ค้นหา</button>
                            </form>
                            <a href="{{ route('sales_order_report_by_product_code_dashboard') }}" class="btn btn-secondary">ล้าง</a>
                        </div>
                    </div>
                </div>


                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>วันที่</th>
                                <th>Code 1</th>
                                <th>ชื่อ-สกุล</th>
                                <th>รหัสสินค้า</th>
                                <th>ชื่อสินค้า</th>
                                <th>จำนวนQuantity</th>
                                <th>Note</th>
                                <th>ยอดรวม</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order_traveler as $item)
                            <tr>
                                <td>{{ $order_traveler->firstItem() + $loop->index }}</td>
                                <td>{{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}</td>
                                <td>{{ $item->code_user }}</td>
                                <td>{{ $item->firstname }} {{ $item->lastname }}</td>
                                <td>{{ $item->code_products }}</td>
                                <td>{{ $GlobalModel->get_name_product($item->products_id) }} {{ $item->plan_day }} {{ $item->plan_name }}</td>
                                <td>{{ $item->order_count }}</td>
                                <td>
                                    @if($item->note)
                                    {{ $item->note }}
                                    @else
                                    -
                                    @endif
                                </td>

                                <td>{{ number_format($item->price * $item->order_count, 2) }}</td> <!-- แสดง price * order_count -->

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @if ($order_traveler->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $order_traveler->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($order_traveler->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $order_traveler->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($order_traveler->currentPage() - 1, 1);
                            $end = min($order_traveler->currentPage() + 1, $order_traveler->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $order_traveler->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $order_traveler->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($order_traveler->currentPage() < $order_traveler->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $order_traveler->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($order_traveler->currentPage() != $order_traveler->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $order_traveler->url($order_traveler->lastPage()) }}">Last</a>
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


@endsection
