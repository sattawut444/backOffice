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
        table-layout: fixed;
        /* ป้องกันการบีบตาราง */
    }

    th,
    td {
        border: 1px solid #000;
        /* เส้นกรอบสีดำ */
        padding: 10px;
        /* เพิ่มระยะห่างในเซลล์ */
        word-wrap: break-word;
        /* ตัดคำถ้ายาวเกิน */
        text-align: center;
        /* ข้อมูลจัดกลาง */
        vertical-align: middle;
        /* ข้อความอยู่ตรงกลางแนวตั้ง */
    }

    th {
        background-color: #4CAF50;
        /* พื้นหลังสีเขียว */
        color: white;
        /* สีตัวอักษร */
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
        /* สีพื้นหลังสำหรับแถวคู่ */
    }

    tr:hover {
        background-color: #f1f1f1;
        /* สีพื้นหลังเมื่อชี้เมาส์ */
    }

    /* กำหนดความกว้างของคอลัมน์ */
    th:nth-child(1),
    td:nth-child(1) {
        width: 5%;
    }

    /* ลำดับ */
    th:nth-child(2),
    td:nth-child(2) {
        width: 15%;
    }

    /* วันที่ */
    th:nth-child(3),
    td:nth-child(3) {
        width: 15%;
    }

    /* Mac5 Number */
    th:nth-child(4),
    td:nth-child(4) {
        width: 10%;
    }

    /* รหัสสินค้า */
    th:nth-child(5),
    td:nth-child(5) {
        width: 25%;
    }

    /* ชื่อสินค้า */
    th:nth-child(6),
    td:nth-child(6) {
        width: 15%;
    }

    /* ชื่อ-สกุล */
    th:nth-child(7),
    td:nth-child(7) {
        width: 10%;
    }

    /* Quantity */
    th:nth-child(8),
    td:nth-child(8) {
        width: 10%;
    }

    /* Unit Price */
    th:nth-child(9),
    td:nth-child(9) {
        width: 15%;
    }

    /* Total Price */
</style>

<div style="overflow-x: auto;">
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
                    <td>{{ $loop->iteration }}</td>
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
</div>
