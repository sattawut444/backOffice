@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp

<style>
    /* คงสไตล์เดิมไว้ */
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-size: 16px;
        text-align: left;
        table-layout: fixed;
    }

    /* ...สไตล์อื่นๆ คงเดิม... */
</style>

<!-- Main Container -->
<div class="main-table-container" style="overflow-x: auto;">
    <!-- Order Table -->
    <div class="order-table-section">
        <table class="table table-bordered">
            <tbody>
                @if (!empty($order_query) && $order_query->count())
                @foreach ($order_query as $key => $order)
                @php
                $relatedProducts = $product_data->where('order_id', $order->order_id)
                ->where('order_product_id', $order->order_product_id)
                ->where('products_id', $order->products_id) // เพิ่มเงื่อนไข products_id
                ->where('products_plans_id', $order->products_plans_id);
                $relatedDocuments = $list_data->where('order_id', $order->order_id)
                ->where('order_product_id', $order->order_product_id)
                ->where('products_id', $order->products_id) // เพิ่มเงื่อนไข products_id
                ->where('products_plans_id', $order->products_plans_id);
                $price = $order->price ?? 0; // ราคา
                $tax = isset($order->number_order_vat) ? $order->price * 7 / 107 : 0; // คำนวณภาษีเฉพาะกรณีมี VAT
                $orderCount = $order->order_count ?? 0;
                $totalAmount = number_format($price * $orderCount, 2);
                @endphp

                <!-- Order Header -->
                <div class="order-header">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>วันที่ใบสำคัญ</th>
                            <th>ประเภทใบสำคัญ</th>
                            <th>เลขใบสำคัญ</th>
                            <th>รหัสลูกค้า</th>
                            <th>จำนวนราคาสินค้า</th>
                            <th>รวมราคาสินค้าในรายการ</th>
                            <th>ยอดรวมภาษี</th>
                            <th>ยอดเงินสุทธิ</th>
                            <th>คูปอง</th>
                        </tr>
                    </thead>
                </div>

                <!-- Order Details -->
                <div class="order-details">
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse(optional($order)->created_at)->format('Y-m-d') }}</td>
                        <td>9</td>
                        <td>{{ optional($order)->number_order_vat }}</td>
                        <td>{{ $order->number_order_vat ?? $order->number_order_no_vat ?? '-' }}</td>
                        <td>{{ optional($order)->code_user ?? '-' }}</td>
                        <td>{{ optional($order)->order_count ?? 0 }}</td>
                        <td>{{ number_format((optional($order)->price ?? 0) * (optional($order)->order_count ?? 0), 2) }}</td>
                        <td>{{ number_format(($tax ?? 0)* ($order->order_count ?? 0), 2) }}</td>
                        <td>{{ number_format((optional($order)->price ?? 0) * (optional($order)->order_count ?? 0) + (optional($order)->tax ?? 0), 2) }}</td>
                        <td>{{ optional($order)->coupons_id ? $GlobalModel->get_name_coupons(optional($order)->coupons_id) : '-' }}</td>
                    </tr>
                </div>

                <!-- Products Section -->
                @if (!empty($relatedProducts) && $relatedProducts->isNotEmpty())
                <div class="products-section">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>วันที่</th>
                            <th>รหัสสินค้า</th>
                            <th>รหัสสโตร์</th>
                            <th>สินค้าถูกตัดสต๊อค</th>
                            <th>ปริมาณสินค้า</th>
                            <th>ชื่อหน่วยนับ</th>
                            <th>ราคาสินค้า</th>
                            <th>ยอดเงินหักส่วนลดรวมภาษี</th>
                            <th>รายละเอียดรายการ</th>
                        </tr>
                    </thead>
                    @foreach ($relatedProducts as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($product->traveler_day)->format('Y-m-d') }}</td>
                        <td>{{ $product->code_products_plans ?? $product->code_products }}</td>
                        <td>001</td>
                        <td>Y</td>
                        <td>1</td>
                        <td>ใบ</td>
                        <td>{{ number_format($product->price ?? 0, 2) }}</td>
                        <td>{{ number_format($product->price ?? 0, 2) }}</td>
                        <td>{{ $GlobalModel->get_name_product($product->products_id) }} {{ $product->plan_day ?? '-' }} {{ $product->plan_name ?? '-' }}</td>
                    </tr>
                    @endforeach
                </div>
                @endif

                <!-- Documents Section -->
                @if ($relatedDocuments->isNotEmpty())
                <div class="documents-section" style="padding-top: 20px;">
                    <tr>
                        <td colspan="1"> </td> <!-- แถวว่างเพื่อเว้นบรรทัด -->
                    </tr>
                    <tr>
                        <td colspan="9">
                            <table class="table table-bordered">
                                <!-- ย้าย thead ออกมาอยู่ใต้ table โดยตรง -->
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>เลขใบสำคัญสำคัญที่ดึงมา</th>
                                        <th>วันที่ใบสำคัญที่ดึงมา</th>
                                        <th>ประเภทใบสำคัญที่ดึงมา</th>
                                        <th>ราคาสินค้า</th>
                                        <th>ภาษีมูลค่าเพิ่ม</th>
                                        <th>ยอดรวมสุทธิ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($relatedDocuments as $doc)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>9</td>
                                        <td>{{ \Carbon\Carbon::parse($doc->list_traveler_day)->format('Y-m-d') }}</td>
                                        <td>9</td>
                                        <td>{{ number_format($price - $tax, 2) }}</td>
                                        <td>{{ number_format(($tax ?? 0)* ($order->order_count ?? 0), 2) }}</td>
                                        <td>{{ $totalAmount }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </div>
                @endif

                @endforeach
                @else
                <!-- No Data Section -->
                <div class="no-data-section">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>วันที่ใบสำคัญ</th>
                            <th>เลขใบสำคัญ</th>
                            <th>รหัสลูกค้า</th>
                            <th>จำนวนราคาสินค้า</th>
                            <th>รวมราคาสินค้าในรายการ</th>
                            <th>ยอดรวมภาษี</th>
                            <th>ยอดเงินสุทธิ</th>
                            <th>คูปอง</th>
                        </tr>
                    </thead>
                    <tr>
                        <td colspan="9" class="text-center">ไม่มีข้อมูลคำสั่งซื้อ</td>
                    </tr>
                </div>
                @endif
            </tbody>
        </table>
    </div>
</div>