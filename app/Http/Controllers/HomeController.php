<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTraveler;
use App\Models\RoleModel;
use App\Models\UsersApplications;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Log;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function calculateSalesComparison()
    {
        // Get sum for the current month
        $currentMonthSum = Order::where('status', '=', 4)
            ->whereMonth('updated_at', now()->month) // Get records from the current month
            ->sum('sum_price');

        // Get sum for the previous month
        $previousMonthSum = Order::where('status', '=', 4)
            ->whereMonth('updated_at', now()->subMonth()->month) // Get records from the previous month
            ->sum('sum_price');

        // Calculate percentage compared to last month
        if ($previousMonthSum > 0) {
            $percentageComparedToLastMonth = (($currentMonthSum - $previousMonthSum) / $previousMonthSum) * 100;
        } else {
            $percentageComparedToLastMonth = 0; // If no data for the previous month
        }

        // Determine if it's an increase or decrease
        $increaseOrDecreaseClass = $percentageComparedToLastMonth >= 0 ? 'text-success' : 'text-danger';
        $arrowIcon = $percentageComparedToLastMonth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';
        $percentageLabel = number_format(abs($percentageComparedToLastMonth), 2); // Use abs() to ensure it's positive in the label

        return [
            'currentMonthSum' => $currentMonthSum,
            'previousMonthSum' => $previousMonthSum,
            'percentageComparedToLastMonth' => $percentageComparedToLastMonth,
            'increaseOrDecreaseClass' => $increaseOrDecreaseClass,
            'arrowIcon' => $arrowIcon,
            'percentageLabel' => $percentageLabel,
        ];
    }

    public function compareOrderCount()
    {
        // Get order count for the current month
        $currentMonthOrderCount = Order::where('status', '=', 4)
            ->whereMonth('updated_at', now()->month) // Filter by current month
            ->count();

        // Get order count for the previous month
        $previousMonthOrderCount = Order::where('status', '=', 4)
            ->whereMonth('updated_at', now()->subMonth()->month) // Filter by previous month
            ->count();

        // Calculate percentage change compared to last month
        if ($previousMonthOrderCount > 0) {
            $percentageComparedToLastMonth = (($currentMonthOrderCount - $previousMonthOrderCount) / $previousMonthOrderCount) * 100;
        } else {
            $percentageComparedToLastMonth = 0; // If no data for the previous month
        }

        // Determine if it's an increase or decrease
        $increaseOrDecreaseClass = $percentageComparedToLastMonth >= 0 ? 'text-success' : 'text-danger';
        $arrowIcon = $percentageComparedToLastMonth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';
        $percentageLabel = number_format(abs($percentageComparedToLastMonth), 2); // Use abs() to ensure it's positive in the label

        return [
            'currentMonthOrderCount' => $currentMonthOrderCount,
            'previousMonthOrderCount' => $previousMonthOrderCount,
            'percentageComparedToLastMonth' => $percentageComparedToLastMonth,
            'increaseOrDecreaseClass' => $increaseOrDecreaseClass,
            'arrowIcon' => $arrowIcon,
            'percentageLabel' => $percentageLabel,
        ];
    }

    public function showSalesTrend()
    {
        // Get the last 6 months labels (e.g., Jan, Feb, Mar, ...)
        $lastSixMonths = collect();
        for ($i = 5; $i >= 0; $i--) {
            // Store the last 6 months (e.g., "Jan", "Feb", etc.)
            $lastSixMonths[] = Carbon::now()->subMonths($i)->format('M');
        }

        // Get the sum of price for the last 6 months
        $salesData = [];
        foreach ($lastSixMonths as $index => $month) {
            $query = Order::where('status', '=', 4)
                ->whereMonth('updated_at', Carbon::now()->subMonths(5 - $index)->month); // Get data by month
            $salesData[] = $query->sum('sum_price');
        }

        return [
            'salesData' => $salesData,  // Sales data for the last 6 months
            'months' => $lastSixMonths, // Last 6 months (Jan, Feb, Mar, etc.)
        ];
    }

    public function getProductSalesBreakdown()
    {
        $productSales = OrderTraveler::join('order', 'order.order_id', '=', 'order_traveler.order_id')
            ->join('products', 'products.products_id', '=', 'order_traveler.products_id')
            ->where('order.status', '=', 4)
            ->select('products.source', DB::raw('COUNT(*) as product_count'))
            ->groupBy('products.source')
            ->get();

        // Prepare data for Pie Chart
        $labels = [];
        $data = [];
        $backgroundColors = ["#007bff", "#28a745", "#ffc107", "#dc3545"]; // You can add more colors if needed

        foreach ($productSales as $index => $sale) {
            $labels[] = $sale->source;
            $data[] = $sale->product_count;
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'backgroundColors' => $backgroundColors
        ];
    }

    public function getTopSellingProducts()
    {
        // Get the top 3 selling products with their count
        $topSellingProducts = OrderTraveler::join('order', 'order.order_id', '=', 'order_traveler.order_id')
            ->join('products', 'products.products_id', '=', 'order_traveler.products_id')
            ->where('order.status', '=', 4) // Only consider active orders
            ->select('products.product_name', DB::raw('COUNT(order_traveler.products_id) as product_count'))
            ->groupBy('order_traveler.products_id', 'products.product_name') // Group by product_id and name
            ->orderByDesc('product_count') // Order by product count in descending order
            ->take(3) // Get the top 3 products
            ->get();

        return $topSellingProducts;
    }


    public function index()
    {
        // Sales
        $total_sum_price = Order::where('status', '=', 4)->sum('sum_price');
        $salesComparison = $this->calculateSalesComparison();

        // Orders
        $order_count = Order::where('status', '=', 4)->count();
        $orderComparison = $this->compareOrderCount();

        // Users
        $total_customers = UsersApplications::count();
        $new_customers_this_month = UsersApplications::whereMonth('created_at', now()->month)->count();

        //Products
        $products_sold_count = OrderTraveler::join('order', 'order.order_id', '=', 'order_traveler.order_id')
            ->where('order.status', '=', 4)  // Ensure the order status is 1
            ->count();

        // Get sales trend data (last 6 months sales data and months)
        $salesTrend = $this->showSalesTrend();

        // Get product sales breakdown for the pie chart
        $productSalesBreakdown = $this->getProductSalesBreakdown();

        // Get the last 3 orders
        $latestOrders = Order::join('order_traveler', 'order_traveler.order_id', '=', 'order.order_id')
            ->orderBy('order.created_at', 'desc')
            ->take(3)  // Fetch the last 3 orders
            ->get([
                'order.number_order',
                'order.firstname',
                'order.lastname',
                'order.status',
                'order.status_cancel',
                'order.sum_price',
                'order.created_at',
            ])
            ->map(function ($order) {
                // Applying the logic for status and status_cancel
                if ($order->status == 0 && $order->status_cancel == 0) {
                    $order->status_label = 'Waiting to pay';
                } else if ($order->status == 0 && $order->status_cancel == 1) {
                    $order->status_label = 'Cancelled';
                } elseif ($order->status >= 1 && $order->status < 4) {
                    $order->status_label = 'Pending';
                } elseif ($order->status == 4) {
                    $order->status_label = 'Success';
                } else {
                    $order->status_label = 'Unknown';
                }
                return $order;
            });

        // Fetch top selling products
        $topSellingProducts = $this->getTopSellingProducts();

        return view('dashboard', [
            'total_sum_price' => $total_sum_price,
            'currentMonthSum' => $salesComparison['currentMonthSum'],
            'previousMonthSum' => $salesComparison['previousMonthSum'],
            'percentageComparedToLastMonth' => $salesComparison['percentageComparedToLastMonth'],
            'increaseOrDecreaseClass' => $salesComparison['increaseOrDecreaseClass'],
            'arrowIcon' => $salesComparison['arrowIcon'],
            'percentageLabel' => $salesComparison['percentageLabel'],

            'order_count' => $order_count,
            'currentMonthOrderCount' => $orderComparison['currentMonthOrderCount'],
            'previousMonthOrderCount' => $orderComparison['previousMonthOrderCount'],
            'percentageComparedToLastMonthOrder' => $orderComparison['percentageComparedToLastMonth'],

            'total_customers' => $total_customers,
            'new_customers_this_month' => $new_customers_this_month,

            'products_sold_count' => $products_sold_count,

            'salesData' => $salesTrend['salesData'],
            'months' => $salesTrend['months'],

            // Pass product sales breakdown for pie chart
            'productSalesLabels' => $productSalesBreakdown['labels'],
            'productSalesData' => $productSalesBreakdown['data'],
            'productSalesBackgroundColors' => $productSalesBreakdown['backgroundColors'],

            'latestOrders' => $latestOrders,

            'topSellingProducts' => $topSellingProducts, // Pass top selling products
        ]);
    }

    public function get_auth()
    {
        $user = Auth::user();
        $role = RoleModel::find($user->type);
        // $user->role =  $role->name;
        return $user;

    }


}
