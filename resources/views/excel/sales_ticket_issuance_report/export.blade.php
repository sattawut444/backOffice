@php
$GlobalModel = new \App\Models\GlobalModel();
// จัดกลุ่มข้อมูลตาม order_id และนับจำนวน
$orderCounts = $order_traveler->groupBy('order_id')->map->count();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <table>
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
                <th>จำนวน Quantity</th>
                <th>Unit Price</th>
                <th>Amount</th>
                <th>ราคาเงินเยนก่อนหักค่าคอม ¥</th>
                <th>รวมเงิน ¥</th>
                <th>อัตราแลกเปลี่ยน</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order_traveler as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->created_at }}</td>
                <td>{{ $item->number_order }}</td>
                <td>{{ $item->number_order_vat ?: $item->number_order_no_vat }}</td>
                <td>{{ $item->code_products }}</td>
                <td>{{ $item->source }}</td>
                <td>{{ $item->product_name }} ({{ $item->plan_day }}) ({{ $item->plan_name }})</td>
                <td>{{ $item->firstname }} {{ $item->lastname }}</td>
                <td>{{ $item->total_order }}</td>
                <td>{{ number_format($item->order_traveler_price, 2) }}</td>
                <td>{{ number_format($item->total_order * $item->order_traveler_price, 2) }}</td>
                <td>{{ number_format($item->original_amount, 2) }}</td>
                <td>{{ number_format($item->original_amount * $item->total_order, 2) }}</td>
                <td>{{ number_format($item->rateprice, 4) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
