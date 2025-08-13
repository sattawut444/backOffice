@extends('layouts')

@section('content')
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
                            <span class="table-cell-truncate" title="{{ $row->product_name }}">
                                {{ substr($row->product_name, 0, 70) }}...
                            </span>
                            <button class="btn btn-sm btn-outline-primary show-more-btn" onclick="showModal('{{ $row->product_name }}', 'ชื่อสินค้า')">
                                ดูเพิ่มเติม
                            </button>
                        @else
                            {{ $row->product_name }}
                        @endif
                    </td>
                    <td>{{ $row->company ?? "-" }}</td>
                    <td>{{ $row->code_products }}</td>
                    <td>{{ number_format($row->total_sales, 2) }}</td>
                    <td>{{ $row->total_orders }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
