@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF ภาษาไทย</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'thsarabun', sans-serif;
            font-size: 18px;
        }

        img {
            width: 100%;
            height: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            font-size: 18px;
        }

        th {
            text-align: center;
        }

        /* Set the width for the "เวลา" (time) column */
        th.time-column,
        td.time-column {
            width: 150px;
        }

        .highlight {
            font-size: 22px;
            font-weight: bold;
            margin: 20px 0 0 0;
            /* เพิ่มระยะห่างด้านบน 20px */
        }

        .wide-column {
            width: 60%;
        }

        table,
        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }
    </style>
</head>

<body>
    <h1>{{ $trip_planner->name }}</h1>
    <img src="{{ $image_url }}" alt="แผนที่ของทริป">

    <h1>สรุปเเผนการเดินทางทั้งหมด</h1>

    <p class="highlight">สถานที่เที่ยว เเละการเดินทาง</p>

    @php
        $count = 1;
        $sum_jpy = 0;
        $sum_thb = 0;
        $sum_jpy_all = 0;
        $sum_thb_all = 0;
    @endphp
    @foreach ($trip_planner_by_day as $items)
        <p class="highlight">Day {{ $count }} {{ $items[0]['province_trip_name'] }}</p>
        <table>
            <thead>
                <tr>
                    <th class="time-column">เวลา</th>
                    <th>สถานที่เที่ยว/การเดินทาง</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td class="time-column">{{ $item['start_time'] }} - {{ $item['end_time'] }} น.</td>
                        <td>
                            @if (!empty($item['img']))
                                <!-- Display image and name inline -->
                                <span style="display: inline-block; vertical-align: middle;">
                                    <img src="{{ $item['img'] }}" alt="ภาพสถานที่"
                                        style="width: 100px; height: auto; vertical-align: middle;">
                                </span>
                            @endif
                            <!-- Display the name inline with the image and time -->
                            <span style="vertical-align: middle;">
                                {{ $item['name'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @php
            $count++;
        @endphp
    @endforeach

    <p class="highlight">ค่าใช้จ่าย</p>
    <table>
        <thead>
            <tr>
                <th rowspan="2" class="wide-column">รายการ</th>
                <th colspan="2">รวมกลุ่ม ({{ $number }} คน)</th>
                <th colspan="2">รายบุคคล</th>
            </tr>
            <tr>
                <th>เยน</th>
                <th>บาท</th>
                <th>เยน</th>
                <th>บาท</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #f0f0f0;">
                <td style="text-align: center;">ค่าเข้าสถานที่เที่ยว</td> 
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
            </tr>
            @foreach ($tourism_trip_list as $item)
                <tr>
                    <td>{{ $item->tourism_name }}</td>
                    <td>{{ $item->minPrice * $number }}</td>
                    <td>{{ $item->minPrice * $number * $currency_uob->price_thb }}</td>
                    <td>{{ $item->minPrice }}</td> <!-- ราคาสำหรับรายบุคคล -->
                    <td>{{ $item->minPrice * $currency_uob->price_thb }}</td> <!-- แปลงเป็นบาทสำหรับรายบุคคล -->
                </tr>
                @php 
                    $sum_jpy_all = $sum_jpy_all + ($item->minPrice * $number);
                    $sum_thb_all = $sum_thb_all + ($item->minPrice * $number * $currency_uob->price_thb);
                    $sum_jpy = $sum_jpy + $item->minPrice;
                    $sum_thb = $sum_thb + ($item->minPrice * $currency_uob->price_thb);
                @endphp
            @endforeach
            <tr style="background-color: #f0f0f0;">
                <td style="text-align: center;">ค่าสินค้าและอื่นๆ</td> 
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
            </tr>
            @foreach ($trip_planner_product as $item)
                <tr>
                    <td>{{ $item->product_name}} {{ $GlobalModel->get_name_plan_trip($item->products_plans_id,$item->source) }}</td>
                    <td>{{ number_format($GlobalModel->get_price_plan_trip($item->products_plans_id,"jpy",$currency_uob->price_thb,$number,1,$item->products_id))  }}</td>
                    <td>{{ number_format($GlobalModel->get_price_plan_trip($item->products_plans_id,"thb",$currency_uob->price_thb,$number,1,$item->products_id))  }}</td>
                    <td>{{ number_format($GlobalModel->get_price_plan_trip($item->products_plans_id,"jpy",$currency_uob->price_thb,1,1,$item->products_id))  }}</td>
                    <td>{{ number_format($GlobalModel->get_price_plan_trip($item->products_plans_id,"thb",$currency_uob->price_thb,1,0,$item->products_id))  }}</td>
                </tr>
                @php 
                    $sum_jpy_all = $sum_jpy_all + ($GlobalModel->get_price_plan_trip($item->products_plans_id,"jpy",$currency_uob->price_thb,$number,1,$item->products_id));
                    $sum_thb_all = $sum_thb_all + ($GlobalModel->get_price_plan_trip($item->products_plans_id,"thb",$currency_uob->price_thb,$number,1,$item->products_id));
                    $sum_jpy = $sum_jpy + $GlobalModel->get_price_plan_trip($item->products_plans_id,"jpy",$currency_uob->price_thb,1,1,$item->products_id);
                    $sum_thb = $sum_thb + ($GlobalModel->get_price_plan_trip($item->products_plans_id,"thb",$currency_uob->price_thb,1,0,$item->products_id));
                @endphp
            @endforeach
            @foreach ($trip_planner_product_other as $item)
                <tr>
                    <td>{{ $item->product_name}} {{ $GlobalModel->get_name_plan_trip($item->products_plans_id,$item->source) }}</td>
                    <td>{{ number_format($GlobalModel->get_price_plan_trip($item->products_plans_id,"jpy",$currency_uob->price_thb,$number,1,$item->products_id))  }}</td>
                    <td>{{ number_format($GlobalModel->get_price_plan_trip($item->products_plans_id,"thb",$currency_uob->price_thb,$number,1,$item->products_id))  }}</td>
                    <td>{{ number_format($GlobalModel->get_price_plan_trip($item->products_plans_id,"jpy",$currency_uob->price_thb,1,1,$item->products_id))  }}</td>
                    <td>{{ number_format($GlobalModel->get_price_plan_trip($item->products_plans_id,"thb",$currency_uob->price_thb,1,0,$item->products_id))  }}</td>
                </tr>
                @php 
                    $sum_jpy_all = $sum_jpy_all + ($GlobalModel->get_price_plan_trip($item->products_plans_id,"jpy",$currency_uob->price_thb,$number,1,$item->products_id));
                    $sum_thb_all = $sum_thb_all + ($GlobalModel->get_price_plan_trip($item->products_plans_id,"thb",$currency_uob->price_thb,$number,1,$item->products_id));
                    $sum_jpy = $sum_jpy + $GlobalModel->get_price_plan_trip($item->products_plans_id,"jpy",$currency_uob->price_thb,1,1,$item->products_id);
                    $sum_thb = $sum_thb + ($GlobalModel->get_price_plan_trip($item->products_plans_id,"thb",$currency_uob->price_thb,1,0,$item->products_id));
                @endphp
            @endforeach
            <tr style="background-color: #f0f0f0;">
                <td style="text-align: center;">รวม</td> 
                <td>{{ number_format($sum_jpy_all) }}</td>
                <td>{{ number_format($sum_thb_all) }}</td>
                <td>{{ number_format($sum_jpy) }}</td>
                <td>{{ number_format($sum_thb) }}</td>
            </tr>
        </tbody>
    </table>
    <p class="highlight">คำนวณอัตราเเลกเปลี่ยน 100 เยน = {{ $currency_uob->price_thb * 100 }} บาท</p>
    

</body>

</html>
