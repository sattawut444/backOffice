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
                        <h4 class="card-title mb-0">รายการ Sale report by customer</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>

                    {{-- <div class="card-header">

                        <a class="icon" href="{{ route('sales_report_customer_add') }}"></a>
                        <a class="btn btn-primary btn-sm" href="{{ route('sales_report_customer_add') }}">
                            <i class="icon-plus"></i> เพิ่มแพ็คเกจ
                        </a>

                    </div> --}}

                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ใบเสนอราคา</th>
                                    <th>เลขที่ใบสั่งขาย</th>
                                    <th>Code1</th>
                                    <th>Code2</th>
                                    <th>ลูกค้า</th>
                                    <th>สถานะใบเสนอราคา</th>
                                    <th>pay type</th>
                                    <th>pay channel</th>
                                    <th>วัน เวลาที่ซื้อ</th>
                                    <th>ราคาก่อนลด</th>
                                    <th>ส่วนลด</th>
                                    <th>ราคาหลังลด</th>
                                    <th>ค่า Vat</th>
                                    <th>รวมสุทธิ</th>
                                    <th>Product List</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sales_report_customer_list as $item)
                                <tr>
                                    <td>{{ $sales_report_customer_list->firstItem() + $loop->index }}</td>
                                        <td>{{ $item->quotation_number }}</td>
                                        <td>{{ $item->order_number }}</td>
                                        <td>{{ $item->code1 }}</td>
                                        <td>{{ $item->code2 }}</td>
                                        <td>{{ $item->customer }}</td>
                                        <td>{{ $item->quotation_status }}</td>
                                        <td>{{ $item->pay_type }}</td>
                                        <td>{{ $item->pay_channel }}</td>
                                        <td>{{ $item->purchase_datetime }}</td>
                                        <td>{{ $item->price_before_discount }}</td>
                                        <td>{{ $item->discount }}</td>
                                        <td>{{ $item->price_after_discount }}</td>
                                        <td>{{ $item->vat }}</td>
                                        <td>{{ $item->net_price }}</td>
                                        <td>{{ $item->product_list }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                @if ($sales_report_customer_list->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sales_report_customer_list->url(1) }}">First</a>
                                    </li>
                                @endif
                                @if ($sales_report_customer_list->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sales_report_customer_list->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                @endif
                                @php
                                    $start = max($sales_report_customer_list->currentPage() - 1, 1);
                                    $end = min($sales_report_customer_list->currentPage() + 1, $sales_report_customer_list->lastPage());
                                @endphp
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $sales_report_customer_list->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $sales_report_customer_list->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($sales_report_customer_list->currentPage() < $sales_report_customer_list->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sales_report_customer_list->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif
                                @if ($sales_report_customer_list->currentPage() != $sales_report_customer_list->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sales_report_customer_list->url($sales_report_customer_list->lastPage()) }}">Last</a>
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


