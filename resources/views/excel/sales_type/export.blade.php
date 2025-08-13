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
                <th>Date</th>
                <th>Product Code</th>
                <th>Partner</th>
                <th>Product Name</th>
                <th>Product Type</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order_traveler as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}</td>
                <td>{{ $item->code_products }}</td>
                <td>{{ $item->partner_name }}</td>
                <td>{{ $GlobalModel->get_name_product($item->products_id) }} </td>
                <td>{{ $GlobalModel->get_name_product_type($item->product_type_id) }} </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
