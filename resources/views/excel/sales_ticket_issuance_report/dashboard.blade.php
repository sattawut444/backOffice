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
                    <h4 class="card-title mb-0">รายงานออกตั๋ว </h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header d-flex justify-content-between align-items-center">
                    <a href="{{ route('sales_ticket_issuance_report_export', [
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
                        <!-- ปุ่มสำหรับกรองประเภทสินค้า -->
                        <div class="d-flex gap-3 flex-wrap">
                            <a class="btn btn-outline-primary {{ request('source') == null ? 'active' : '' }}"
                                href="{{ route('sales_ticket_issuance_report_dashboard', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}">
                                All
                            </a>
                            @foreach ($sources as $source)
                            <a class="btn btn-outline-primary {{ request('source') == $source ? 'active' : '' }}"
                                href="{{ route('sales_ticket_issuance_report_dashboard', ['source' => $source, 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}">
                                {{ $source }}
                            </a>
                            @endforeach
                        </div>

                        <!-- ช่องค้นหาและกรองวันที่ -->
                        <div class="d-flex gap-3 align-items-center">
                            <form method="GET" action="{{ route('sales_ticket_issuance_report_dashboard') }}" class="d-flex gap-2">
                                <input type="hidden" name="source" value="{{ request('source') }}">
                                <input type="text" class="form-control" name="search_term" placeholder="ค้นหา..."
                                    value="{{ request('search_term') }}" style="min-width: 200px;">
                                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                                <button type="submit" class="btn btn-primary">ค้นหา</button>
                            </form>
                            <a href="{{ route('sales_ticket_issuance_report_dashboard') }}" class="btn btn-secondary">ล้าง</a>
                        </div>
                    </div>
                </div>




                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>วันที่</th>
                                <th>เลขออเดอร์</th>
                                <th>เลขที่ใบเสร็จ</th>
                                <th>รหัสสินค้า</th>
                                <th>ประเภทสินค้า</th>
                                <th>รายการสินค้า</th>
                                <th>ชื่อ-สกุล</th>
                                <th>จำนวนQuantity</th>
                                <th>Unit Price</th>
                                <th>Amount</th>
                                <!-- <th>ราคาเงินเยนก่อนหักค่าคอม ¥</th>
                                <th>รวมเงิน ¥</th> -->
                                <th>อัตราแลกเปลี่ยน</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order_traveler as $item)
                            <tr>
                                <td>{{ $order_traveler->firstItem() + $loop->index }}</td>
                                <td>{{ $item->created_at}}</td>

                                <td
                                    style="position: sticky; left: 50px; background-color: white; z-index: 2; width: 50px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">
                                    <a href="{{ route('sales_ticket_issuance_report_list', ['id' => $item->order_product_id]) }}"
                                        target="_blank">
                                        {{ $item->number_order }} </a>
                                </td>
                                <td>
                                    @if($item->number_order_vat)
                                    {{ $item->number_order_vat }}
                                    @else
                                    {{ $item->number_order_no_vat }}
                                    @endif
                                </td>

                                <td>{{ $item->code_products }}</td>
                                <td>{{ $item->source}}</td>
                                <td>
                                    @php
                                        $productName = $GlobalModel->get_name_product($item->products_id);
                                        $fullText = $productName . ' (' . $item->plan_day . ') (' . $item->plan_name . ')';
                                        $shortText = strlen($fullText) > 50 ? substr($fullText, 0, 50) . '...' : $fullText;
                                    @endphp
                                    
                                    @if(strlen($fullText) > 50)
                                        <span>{{ $shortText }}</span>
                                        <button type="button" class="btn btn-sm btn-outline-info ms-1" 
                                                onclick="showFullText(this)" 
                                                data-full-text="{{ $fullText }}">
                                            ดูเพิ่มเติม
                                        </button>
                                    @else
                                        {{ $fullText }}
                                    @endif
                                </td>

                                <td>{{ $item->firstname}} {{$item->lastname}}</td>
                                <td>{{ $item->total_order }}</td>
                                <td>{{ number_format($item->order_traveler_price, 2)}}</td>
                                <td>{{ number_format($item->total_order * $item->order_traveler_price, 2) }}</td>
                                <td>{{ $item->currency_price }}</td>

                            </tr>
                            @endforeach

                        </tbody>

                    </table>

                    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="detailModalLabel">รายละเอียดทั้งหมด</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" id="fullTextContent"
                                    style="max-height: 450px; overflow-y: auto;">
                                    <!-- ข้อความจะแสดงที่นี่ -->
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
<script>
    function showFullText(button) {
        // ดึงข้อความเต็มจาก attribute data-full-text
        const fullText = button.getAttribute('data-full-text');
        // ใส่ข้อความใน Modal
        document.getElementById('fullTextContent').innerText = fullText;
        // เปิด Modal
        const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
        detailModal.show();
    }
</script>

@endsection
