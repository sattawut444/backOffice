@extends('layouts')

@section('content')
    <div class="container-fluid">
        <!-- Dashboard Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">JAPAN ALL PASS | NOOXS Dashboard </h2>
            <!-- <button class="btn btn-primary"><i class="fa fa-chart-line me-2"></i> View Reports</button> -->
        </div>

        <!-- Overview Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="card shadow-sm p-3" style="height: 200px">
                    <h6 class="text-muted mb-2">Total Sales</h6>
                    <h4 class="fw-bold">฿{{ number_format($total_sum_price, 2) }}</h4>
                    <p class="{{ $increaseOrDecreaseClass }}">
                        <i class="fa {{ $arrowIcon }}"></i> {{ $percentageLabel }}% from last month
                    </p>
                    <p>Sales this month: ฿{{ number_format($currentMonthSum, 2) }}</p>
                    <p>Sales last month: ฿{{ number_format($previousMonthSum, 2) }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm p-3" style="height: 200px">
                    <h6 class="text-muted mb-2">Orders</h6>
                    <h4 class="fw-bold">{{ number_format($order_count) }}</h4>
                    <p class="{{ $increaseOrDecreaseClass }}">
                        <i class="fa {{ $arrowIcon }}"></i> {{ $percentageLabel }}% from last month
                    </p>
                    <p>Orders this month: {{ number_format($currentMonthOrderCount) }}</p>
                    <p>Orders last month: {{ number_format($previousMonthOrderCount) }}</p>

                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm p-3" style="height: 200px">
                    <h6 class="text-muted mb-2">Customers</h6>
                    <h4 class="fw-bold">{{ number_format($total_customers) }}</h4>
                    <p class="text-success"><i class="fa fa-user"></i> New {{ number_format($new_customers_this_month) }}
                        this month</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm p-3" style="height: 200px">
                    <h6 class="text-muted mb-2">Products Sold</h6>
                    <h4 class="fw-bold">{{ number_format($products_sold_count) }}</h4>
                    <!-- <p class="text-success"><i class="fa fa-check-circle"></i> High demand</p> -->
                </div>
            </div>
        </div>

        <!-- Graphs Section -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card shadow-sm" style="min-height:400px">
                    <div class="card-header bg-white fw-bold">Monthly Sales Trend</div>
                    <div class="card-body">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm" style="min-height:400px">
                    <div class="card-header bg-white fw-bold">Product Sales Breakdown From Each Partner</div>
                    <div class="card-body">
                        <canvas id="productChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Orders & Top Selling Products -->
        <div class="row mt-4">
            <!-- Latest Orders -->
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">Latest Orders</div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestOrders as $order)
                                    <tr>
                                        <td>#{{ $order->number_order }}</td>
                                        <td>{{ $order->firstname }} {{ $order->lastname }}</td>
                                        <td>
                                            @if($order->status_label == 'Waiting to pay')
                                                <span class="badge bg-primary">{{ $order->status_label }}</span>
                                            @elseif($order->status_label == 'Cancelled')
                                                <span class="badge bg-danger">{{ $order->status_label }}</span>
                                            @elseif($order->status_label == 'Pending')
                                                <span class="badge bg-warning">{{ $order->status_label }}</span>
                                            @elseif($order->status_label == 'Success')
                                                <span class="badge bg-success">{{ $order->status_label }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $order->status_label }}</span>
                                            @endif
                                        </td>
                                        <td>฿{{ number_format($order->sum_price, 2) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Top Selling Products -->
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">Top Selling Products</div>
                    <div class="card-body">
                        @foreach($topSellingProducts as $product)
                            <div class="d-flex justify-content-between mb-3">
                                <span  style="max-width: 1000px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $product->product_name }}</span>
                                <span class="badge bg-primary">{{ $product->product_count }} Sold</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- User Activity -->
        <!-- <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-bold">Recent Admin Activity</div>
                        <div class="card-body">
                            <ul class="list-group">
                                <li class="list-group-item">Admin John updated stock levels</li>
                                <li class="list-group-item">Admin Sarah processed a refund</li>
                                <li class="list-group-item">Admin Mike added new products</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> -->

    </div>
@endsection
@section('javascript')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Line Chart: Monthly Sales Trend
            var salesCtx = document.getElementById("salesChart").getContext("2d");
            new Chart(salesCtx, {
                type: "line",
                data: {
                    labels: @json($months),  // Pass months dynamically
                    datasets: [{
                        label: "Sales ($)",
                        data: @json($salesData),  // Pass sales data dynamically
                        borderColor: "#007bff",
                        backgroundColor: "rgba(0, 123, 255, 0.2)",
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Pie Chart: Product Sales Breakdown
            var productCtx = document.getElementById("productChart").getContext("2d");
            new Chart(productCtx, {
                type: "pie",
                data: {
                    labels: @json($productSalesLabels),  // Product sources
                    datasets: [{
                        data: @json($productSalesData),  // Product counts
                        backgroundColor: @json($productSalesBackgroundColors), // Dynamic colors
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
@endsection