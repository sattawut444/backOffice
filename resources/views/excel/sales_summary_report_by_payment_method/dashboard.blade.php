@php

@endphp
@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">รายงานสรุปยอดขายตามประเภทชำระเงิน </h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header">
                    <a href="{{ route('sales_summary_report_by_payment_method_export', [
                                'start_date' => request('start_date'),
                                'end_date' => request('end_date'),
                                'source' => request('source')
                                    ]) }}" class="btn btn-success btn-sm">
                        <i class="fe fe-download"></i> Export to Excel
                    </a>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between flex-wrap align-items-center gap-3">
                        <!-- ช่องค้นหาและกรองวันที่ -->
                        <div class="d-flex gap-3 align-items-center">
                            <form method="GET" action="{{ route('sales_summary_report_by_payment_method_dashboard') }}" class="d-flex gap-2">
                                <input type="hidden" name="source" value="{{ request('source') }}">
                                <!-- <input type="text" class="form-control" name="search_term" placeholder="ค้นหา..."
                                    value="{{ request('search_term') }}" style="min-width: 200px;"> -->
                                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                                <button type="submit" class="btn btn-primary">ค้นหา</button>
                            </form>
                            <a href="{{ route('sales_summary_report_by_payment_method_dashboard') }}" class="btn btn-secondary">ล้าง</a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>วันที่</th>
                                <th>บัตรเครดิต</th>
                                <th>QR Code</th>
                                <th>PromptPay QR</th>
                                <!-- <th>เงินสด</th> -->
                                <!-- <th>โอนเงินผ่านธนาคาร</th> -->
                                <th>รวม</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order as $index => $item)
                            <tr>
                                <td>{{ $order->firstItem() + $loop->index }}</td>
                                <td>{{ $item->commit_date ?? '-' }}</td> <!-- วันที่ -->

                                <!-- บัตรเครดิต -->
                                <td>{{ number_format($item->credit_card, 2) }}</td>

                                <!-- QR Code -->
                                <td>{{ number_format($item->qr_code, 2) }}</td>

                                <!-- PromptPay QR -->
                                <td>{{ number_format($item->ppqr_code, 2) }}</td>

                                <!-- เงินสด -->
                                <!-- <td>{{ number_format($item->cash_payment, 2) }}</td> -->

                                <!-- โอนเงินผ่านธนาคาร -->
                                <!-- <td>{{ number_format($item->mobile_banking, 2) }}</td> -->

                                <!-- รวม -->
                                <td>{{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @if ($order->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $order->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($order->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $order->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($order->currentPage() - 1, 1);
                            $end = min($order->currentPage() + 1, $order->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $order->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $order->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($order->currentPage() < $order->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $order->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($order->currentPage() != $order->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $order->url($order->lastPage()) }}">Last</a>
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
