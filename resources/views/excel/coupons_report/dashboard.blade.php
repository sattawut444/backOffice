@php
$GlobalModel = new \App\Models\GlobalModel();
// จัดกลุ่มข้อมูลตาม order_id และนับจำนวน
@endphp
@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">รายงานcoupons </h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header">
                    <a href="{{ route('coupons_export', [
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date'),
                            'search_term' => request('search_term'),
                            'source' => request('source')
                        ]) }}" class="btn btn-success btn-sm">
                        <i class="fe fe-download"></i> Export to Excel
                    </a>
                </div>


                <div class="card-body">
                    <!-- ช่องค้นหาและกรองวันที่ -->
                    <div class="d-flex justify-content-between flex-wrap align-items-center gap-3">
                        <form method="GET" action="{{ route('coupons_dashboard') }}" class="d-flex gap-2">
                            <input type="hidden" name="source" value="{{ request('source') }}">
                            <input type="text" class="form-control" name="search_term" placeholder="ค้นหา..."
                                value="{{ request('search_term') }}" style="min-width: 200px;">
                            <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                            <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                            <button type="submit" class="btn btn-primary">ค้นหา</button>
                            <a href="{{ route('coupons_dashboard') }}" class="btn btn-secondary">ล้าง</a>
                        </form>
                    </div>
                </div>


                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>วันที่</th>
                                <th>คำสั่งซื้อ</th>
                                <th>สถานะ</th>
                                <th>ลูกค้า</th>
                                <th>จำนวน</th>
                                <th>คูปอง</th>
                                <th>ส่วนลด</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $item)
                            <tr>
                                <td>{{ $orders->firstItem() + $loop->index }}</td>
                                <td>{{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}</td>
                                <td>{{ $item->number_order }}</td>
                                <td>
                                    @if($item->status == 4)
                                    Complete
                                    @elseif($item->status == 1)
                                    Pending
                                    @else
                                    {{ $item->status }}
                                    @endif
                                </td>

                                <td>{{ $item->firstname }} {{ $item->lastname}}</td>
                                <td>
                                    @if($item->coupons_id)
                                    {{ count(explode(',', $item->coupons_id)) }} <!-- นับจำนวนคูปอง -->
                                    @else
                                    0
                                    @endif
                                </td>
                                <td>
                                    @if($item->coupons_id)
                                    @php
                                    $couponIds = explode(',', $item->coupons_id); // แปลงเป็น array
                                    $couponNames = array_map(fn($id) => $GlobalModel->get_name_coupons(trim($id)), $couponIds);
                                    @endphp
                                    {{ implode(', ', $couponNames) }} <!-- แสดงผลเป็นข้อความที่มี , คั่น -->
                                    @else
                                    -
                                    @endif
                                </td>

                                <td>{{ $item->coupons_price}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @if ($orders->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $orders->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($orders->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $orders->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($orders->currentPage() - 1, 1);
                            $end = min($orders->currentPage() + 1, $orders->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $orders->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $orders->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($orders->currentPage() < $orders->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $orders->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($orders->currentPage() != $orders->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $orders->url($orders->lastPage()) }}">Last</a>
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
