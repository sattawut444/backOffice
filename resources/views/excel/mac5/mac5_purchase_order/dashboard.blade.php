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
                    <h4 class="card-title mb-0">รายงานMac5 ใบสั่งซื้อ</h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header">
                    <a href="{{ route('Mac5_purchase_order_export', [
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
                        <form method="GET" action="{{ route('Mac5_purchase_order_dashboard') }}" class="d-flex gap-2">
                            <input type="hidden" name="source" value="{{ request('source') }}">
                            <!-- <input type="text" class="form-control" name="search_term" placeholder="ค้นหา..."
                                value="{{ request('search_term') }}" style="min-width: 200px;"> -->
                            <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                            <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                            <button type="submit" class="btn btn-primary">ค้นหา</button>
                        </form>
                        <a href="{{ route('Mac5_purchase_order_dashboard') }}" class="btn btn-secondary">ล้าง</a>
                    </div>
                </div>


                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>วันที่ใบสำคัญ</th>
                                <th>ประเภทใบสำคัญ</th>
                                <th>เลขใบสำคัญ</th>
                                <th>รหัสลูกค้า</th>
                                <th>จำนวนราคาสินค้า</th>
                                <th>รวมราคาสินค้าในรายการ</th>
                                <th>ยอดรวมภาษี</th>
                                <th>ยอดเงินสุทธิ</th>
                                <th>หมายเหตุ</th>
                                <th>แสดงรายละเอียด</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order_query as $item)
                            @php
                            // กรองสินค้าให้ตรงกับ order_id และ order_product_id
                            $relatedProducts = $product_data->filter(fn($product) =>
                            isset($product->order_id, $product->order_product_id) &&
                            $product->order_id == $item->order_id &&
                            $product->order_product_id == $item->order_product_id
                            );

                            // กรองรายการใบสำคัญที่ดึงมาให้ตรงกับ order_id
                            $relatedDocuments = $list_data->filter(fn($doc) =>
                            isset($doc->order_id) && $doc->order_id == $item->order_id
                            );

                            $price = $item->price ?? 0; // ราคา
                            $tax = isset($item->number_order_vat) ? $item->price * 7 / 107 : 0; // คำนวณภาษีเฉพาะกรณีมี VAT
                            $orderCount = $item->order_count ?? 0;
                            $totalAmount = number_format($price * $orderCount, 2);
                            @endphp

                            <tr>
                                <td>{{ $order_query->firstItem() + $loop->index }}</td>
                                <td>{{ isset($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') : '-' }}</td>
                                <td>9</td>
                                <td>{{ $item->number_order_vat ?? $item->number_order_no_vat ?? '-' }}</td>
                                <td>{{ $item->code_user ?? '-' }}</td>
                                <td>{{ $item->order_count ?? 0 }}</td>
                                <td>{{ number_format(($item->price ?? 0) * ($item->order_count ?? 0), 2) }}</td>
                                <td>{{ number_format(($tax ?? 0) * ($item->order_count ?? 0), 2) }}</td>
                                <td>{{ number_format(($item->price ?? 0) * ($item->order_count ?? 0) + ($tax ?? 0), 2) }}</td>
                                <td>{{ $item->coupons_id ? $GlobalModel->get_name_coupons($item->coupons_id) : '-' }}</td>
                                <td>
                                    @if ($relatedProducts->isNotEmpty())
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#details-{{ $loop->index }}">
                                        ดูรายละเอียด
                                    </button>
                                    @else
                                    <span class="text-muted">ไม่มีสินค้า</span>
                                    @endif
                                </td>
                            </tr>

                            @if ($relatedProducts->isNotEmpty())
                            <tr class="collapse" id="details-{{ $loop->index }}">
                                <td colspan="11">
                                    <div class="table-responsive">
                                        <!-- ตารางที่ 1: รายละเอียดสินค้าที่เกี่ยวข้อง -->
                                        <table class="table card-table table-vcenter text-nowrap table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>วันที่</th>
                                                    <th>รหัสสินค้า</th>
                                                    <th>รหัสสโตร์</th>
                                                    <th>สินค้าถูกตัดสต๊อค</th>
                                                    <th>ปริมาณสินค้า</th>
                                                    <th>ชื่อหน่วยนับ</th>
                                                    <th>ราคาสินค้า</th>
                                                    <th>ยอดเงินหักส่วนลดรวมภาษี</th>
                                                    <th>รายละเอียดรายการ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($relatedProducts as $product)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($product->traveler_day)->format('Y-m-d') }}</td>
                                                    <td>
                                                        @if(!$product->code_products_plans)
                                                        {{ $product->code_products }}
                                                        @else
                                                        {{ $product->code_products_plans }}
                                                        @endif
                                                    </td>
                                                    <td>001</td>
                                                    <td>Y</td>
                                                    <td>1</td>
                                                    <td>ใบ</td>
                                                    <td>{{ number_format($product->price ?? 0, 2) }}</td>
                                                    <td>{{ number_format($product->price ?? 0, 2) }}</td>
                                                    <td>{{ $GlobalModel->get_name_product($product->products_id) }} {{ $product->plan_day ?? '-' }} {{ $product->plan_name ?? '-' }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        <!-- ตารางที่ 2: ข้อมูลใบสำคัญที่ดึงมา -->
                                        <table class="table card-table table-vcenter text-nowrap table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>เลขที่ใบสำคัญ</th>
                                                    <th>วันที่ใบสำคัญที่ดึงมา</th>
                                                    <th>ประเภทใบสำคัญที่ดึงมา</th>
                                                    <th>ราคาสินค้า</th>
                                                    <th>ภาษีมูลค่าเพิ่ม</th>
                                                    <th>ยอดรวมสุทธิ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($relatedDocuments->isNotEmpty())
                                                @foreach ($relatedDocuments as $doc)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->number_order_vat ?? $item->number_order_no_vat ?? '9' }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($doc->list_traveler_day)->format('Y-m-d') }}</td>
                                                    <td>9</td>
                                                    <td>{{ number_format($price - $tax, 2) }}</td>
                                                    <td>{{ number_format($tax, 2) }}</td>
                                                    <td>{{ number_format(($item->price ?? 0) * ($item->order_count ?? 0) + ($tax ?? 0), 2) }}</td>
                                                </tr>
                                                @endforeach
                                                @else
                                                <tr>
                                                    <td colspan="7" class="text-center">ไม่มีข้อมูล</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>


                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @if ($order_query ->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $order_query ->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($order_query ->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $order_query ->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($order_query ->currentPage() - 1, 1);
                            $end = min($order_query ->currentPage() + 1, $order_query ->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $order_query ->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $order_query ->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($order_query ->currentPage() < $order_query ->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $order_query ->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($order_query ->currentPage() != $order_query ->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $order_query->url($order_query ->lastPage()) }}">Last</a>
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