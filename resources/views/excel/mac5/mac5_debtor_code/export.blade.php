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

<div style="overflow-x: auto;"> <!-- ทำให้เลื่อนตารางได้ถ้ากว้างเกิน -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>วันที่</th>
                <th>รหัสลูกค้า</th>
                <th>รหัสกลุ่มลูกหนี้</th>
                <th>ชื่อลูกค้า(อังกฤษ)</th>
                <th>ที่อยู่ไทยบรรทัด</th>
                <th>เบอร์โทรศัพท์</th>
                <th>อีเมล</th>
                <th>ภาษี</th>
                <th>สาขา</th>
            </tr>
        </thead>
        <tbody>
            @php
            $shownNames = []; // ตัวแปรเก็บชื่อ-นามสกุลที่แสดงแล้ว
            @endphp
            @foreach ($order as $item)
            @php
            $fullName = $item->firstname . ' ' . $item->lastname; // รวมชื่อและนามสกุล
            @endphp
            @if(in_array($fullName, $shownNames))
            @continue {{-- ข้ามแถวที่มีชื่อ-นามสกุลซ้ำ --}}
            @endif
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ isset($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') : '-' }}</td>
                <td>{{ $item->code_user ?? '-' }}</td>
                <td>02</td>
                <td>{{ $item->firstname }} {{ $item->lastname }}</td>
                <td>{{ $item->address ?? 0 }}</td>
                <td>{{ $item->phone_number ?? '-' }}</td>
                <td>{{ $item->email ?? '-' }}</td>
                <td>7</td>
                <td>00000</td>
            </tr>
            @php
            $shownNames[] = $fullName; // เพิ่มชื่อ-นามสกุลที่แสดงแล้วเข้าไปในตัวแปร
            @endphp
            @endforeach
        </tbody>
    </table>
</div>