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
                <td>{{ $index + 1 }}</td> <!-- ใช้ $index + 1 แทน firstItem() -->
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
</body>

</html>
