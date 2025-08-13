@php
$GlobalModel = new \App\Models\GlobalModel();
// จัดกลุ่มข้อมูลตาม order_id และนับจำนวน
$orderCounts = $order_traveler->groupBy('order_id')->map->count();
@endphp
@extends('layouts')

@section('content')
<style>
    .table-cell-truncate {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        position: relative;
    }
    
    .table-cell-truncate:hover {
        overflow: visible;
        white-space: normal;
        word-wrap: break-word;
        background-color: #f8f9fa;
        z-index: 1000;
        position: relative;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 4px;
        padding: 8px;
    }
    
    .table-cell-truncate[title]:hover::after {
        content: attr(title);
        position: absolute;
        left: 0;
        top: 100%;
        background: #333;
        color: white;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        white-space: normal;
        max-width: 300px;
        z-index: 1001;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .table th, .table td {
        vertical-align: middle;
    }
    
    .show-more-btn {
        margin-left: 5px;
        font-size: 0.75rem;
        padding: 2px 8px;
    }
    
    .truncated-text {
        display: inline;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">รายงานสรุปยอดขายตามประเภทสินค้า </h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header">
                    <a href="{{ route('sales_summary_report_by_product_type_export', [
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
                                href="{{ route('sales_summary_report_by_product_type_dashboard', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}">
                                All
                            </a>
                            @foreach ($sources as $source)
                            <a class="btn btn-outline-primary {{ request('source') == $source ? 'active' : '' }}"
                                href="{{ route('sales_summary_report_by_product_type_dashboard', ['source' => $source, 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}">
                                {{ $source }}
                            </a>
                            @endforeach
                        </div>

                        <!-- ช่องค้นหาและกรองวันที่ -->
                        <div class="d-flex gap-3 align-items-center">
                            <form method="GET" action="{{ route('sales_summary_report_by_product_type_dashboard') }}" class="d-flex gap-2">
                                <input type="hidden" name="source" value="{{ request('source') }}">
                                <input type="text" class="form-control" name="search_term" placeholder="ค้นหา..."
                                    value="{{ request('search_term') }}" style="min-width: 200px;">
                                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                                <button type="submit" class="btn btn-primary">ค้นหา</button>
                            </form>
                            <a href="{{ route('sales_summary_report_by_product_type_dashboard') }}" class="btn btn-secondary">ล้าง</a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
    <thead>
        <tr>
            <th>เดือน</th>
            <th>ปี</th>
            <th>ประเภทสินค้า</th>
            <th>บริษัท</th>
            <th>รหัสสินค้า</th>
            <th>ยอดขายรวม (บาท)</th>
            <th>จำนวนคำสั่งซื้อ</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order_traveler as $row)
            <tr>
                <td>{{ $row->month }}</td>
                <td>{{ $row->year }}</td>
                <td>
                    @if(strlen($row->product_name) > 70)
                        <span class="truncated-text">
                            {{ substr($row->product_name, 0, 70) }}...
                        </span>
                        <button class="btn btn-sm btn-outline-primary show-more-btn" onclick="showModal('{{ $row->product_name }}', 'ชื่อสินค้า')">
                            ดูเพิ่มเติม
                        </button>
                    @else
                        {{ $row->product_name }}
                    @endif
                </td>
                <td>
                    @php
                        $companyData = $row->company;
                        if (is_string($companyData) && !empty($companyData)) {
                            $decoded = json_decode($companyData, true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                $companyData = $decoded;
                            }
                        }
                    @endphp
                    
                    @if(is_array($companyData))
                        @if(empty($companyData))
                            -
                        @else
                            {{ implode(',', $companyData) }}
                        @endif
                    @elseif(empty($companyData) || $companyData === '[]')
                        -
                    @else
                        {{ $companyData }}
                    @endif
                </td>
                <td>{{ $row->code_products }}</td>
                <td>{{ number_format($row->total_sales, 2) }}</td>
                <td>{{ $row->total_orders }}</td>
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

<!-- Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">รายละเอียด</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong id="modalFieldLabel">ชื่อสินค้า:</strong>
                    </div>
                    <div class="col-md-9">
                        <p id="modalContent" class="mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
<script>
function showModal(content, fieldLabel) {
    // ตั้งค่าข้อมูลใน Modal
    document.getElementById('modalContent').textContent = content;
    document.getElementById('modalFieldLabel').textContent = fieldLabel + ':';
    
    // แสดง Modal
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
}
</script>
@endsection

<!-- Pagination Links -->
