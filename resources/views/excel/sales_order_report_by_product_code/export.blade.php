@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp

<style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-size: 16px;
        text-align: left;
        table-layout: fixed; /* ป้องกันการบีบตาราง */
    }
    th, td {
        border: 1px solid #000; /* เส้นกรอบสีดำ */
        padding: 10px; /* เพิ่มระยะห่างในเซลล์ */
        word-wrap: break-word; /* ตัดคำถ้ายาวเกิน */
        text-align: center; /* ข้อมูลจัดกลาง */
        vertical-align: middle; /* ข้อความอยู่ตรงกลางแนวตั้ง */
    }
    th {
        background-color: #4CAF50; /* พื้นหลังสีเขียว */
        color: white; /* สีตัวอักษร */
        font-weight: bold;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9; /* สีพื้นหลังสำหรับแถวคู่ */
    }
    tr:hover {
        background-color: #f1f1f1; /* สีพื้นหลังเมื่อชี้เมาส์ */
    }
    /* กำหนดความกว้างของคอลัมน์ */
    th:nth-child(1), td:nth-child(1) { width: 5%; } /* ลำดับ */
    th:nth-child(2), td:nth-child(2) { width: 15%; } /* วันที่ */
    th:nth-child(3), td:nth-child(3) { width: 15%; } /* Mac5 Number */
    th:nth-child(4), td:nth-child(4) { width: 10%; } /* รหัสสินค้า */
    th:nth-child(5), td:nth-child(5) { width: 25%; } /* ชื่อสินค้า */
    th:nth-child(6), td:nth-child(6) { width: 15%; } /* ชื่อ-สกุล */
    th:nth-child(7), td:nth-child(7) { width: 10%; } /* Quantity */
    th:nth-child(8), td:nth-child(8) { width: 10%; } /* Unit Price */
    th:nth-child(9), td:nth-child(9) { width: 15%; } /* Total Price */
</style>

<div style="overflow-x: auto;"> <!-- ทำให้เลื่อนตารางได้ถ้ากว้างเกิน -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Commit Date</th>
                <th>Code 1</th>
                <th>Full Name</th>
                <th>Product Code</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Note</th>
                <th>Total Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order_traveler as $item)
                <tr>
                    <!-- ลำดับที่ -->
                    <td>{{ $loop->iteration }}</td>

                    <!-- วันที่ -->
                    <td>{{ $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : '-' }}</td>

                    <!-- รหัส Code 1 -->
                    <td>{{ $item->code_user }}</td>

                    <!-- ชื่อ-สกุล -->
                    <td>{{ $item->firstname }} {{ $item->lastname }}</td>

                    <!-- รหัสสินค้า -->
                    <td>{{ $item->code_products }}</td>

                    <!-- ชื่อสินค้า -->
                    <td>{{ $GlobalModel->get_name_product($item->products_id) }} {{ $item->plan_day }} {{ $item->plan_name }}</td>

                    <!-- จำนวน (Quantity) -->
                    <td>{{ $item->order_count }}</td>

                    <!-- หมายเหตุ (Note) -->
                    <td>{{ $item->note ?? '-' }}</td>

                    <!-- ราคาสุทธิ (Total Price) -->
                    <td>{{ number_format($item->price * $item->order_count, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8" style="text-align: right; font-weight: bold;">Grand Total:</td>
                <td style="text-align: right; font-weight: bold;">
                    {{ number_format($order_traveler->sum(fn($item) => $item->price * $item->order_count), 2) }}
                </td>
            </tr>
        </tfoot>
    </table>
</div>
