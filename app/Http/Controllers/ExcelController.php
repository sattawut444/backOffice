<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromView;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Imports\SalesImport;
use App\Models\CurrencyDaily;
use App\Models\Order;
use App\Models\OrderTraveler;
use App\Models\ProductsPlans;
use App\Models\Partner;
use App\Models\ListProducts;
use App\Models\OrderProduct;
use App\Models\Products;
use App\Models\SalesReportCustomer;
use App\Models\SalesReportCustomerList;
use App\Models\SalesReportDate;
use App\Models\SalesReportDateList;
use App\Models\SalesReportProduct;
use App\Models\SalesReportProductList;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Counts;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx\Rels;

class ExcelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // public function sales_report_customer_dashboard(Request $request)
    // {
    //     $sales_report_customer = SalesReportCustomer::paginate(20);
    //     return view('excel.sales_report_customer.dashboard', compact('sales_report_customer'));
    // }

    // public function sales_report_customer_list($id, Request $request)
    // {
    //     $sales_report_customer_list = SalesReportCustomerList::where('sales_report_customer_id', $id)->paginate(20);
    //     return view('excel.sales_report_customer.list', compact('id', 'sales_report_customer_list'));
    // }

    // public function sales_report_customer_add(Request $request)
    // {
    //     $sales_report_customer = SalesReportCustomer::paginate(10);
    //     $sales_report_customer_list = SalesReportCustomerList::all();

    //     if ($request->hasFile('file')) {
    //         $request->validate([
    //             'file' => 'required|mimes:xlsx,xls,csv',
    //         ]);

    //         Excel::import(new SalesImport, $request->file('file'));
    //         return back()->with('success', 'Data Imported Successfully.');
    //     }

    //     return view('excel.sales_report_customer.add', compact('sales_report_customer', 'sales_report_customer_list'));
    // }


    //      public function post_sales_report_customer(Request $request)
    //     {
    //         // ตรวจสอบข้อมูลที่ส่งเข้ามาก่อนการประมวลผล
    //         \Log::info("Received Data in post_sales_report_customer:", [
    //             'data' => $request->input('data'),
    //             'detail' => $request->input('detail')
    //         ]);


    //             try {
    //                 // ดึงค่า detail จาก request
    //                 $detail = $request->input('detail');

    //                 // บันทึกฟิลด์ detail ลงใน SalesReportCustomer
    //                 $salesReportCustomer = new SalesReportCustomer();

    //                 $salesReportCustomer->detail= $detail;
    //                 $salesReportCustomer->save();


    //         //   // เช็คว่ามี ID จาก SalesReportCustomer
    //         //   if (!$salesReportCustomer->id) {
    //         //     throw new \Exception("Failed to save SalesReportCustomer and retrieve ID.");
    //         // }

    //         $data = $request->input('data');
    //         $data = array_slice($data, 4); // ข้ามแถวที่ไม่ต้องการ

    //         foreach ($data as $row) {
    //             if (isset($row['__EMPTY']) && trim($row['__EMPTY']) === 'Total') {
    //                 $totalAmount = floatval(str_replace(',', '', $row['__EMPTY_11'] ?? 0));
    //                 $discount = floatval(str_replace(',', '', $row['__EMPTY_12'] ?? 0));
    //                 $netAmount = floatval(str_replace(',', '', $row['__EMPTY_13'] ?? 0));

    //                 SalesReportCustomerList::create([
    //                     'sales_report_customer_id' => $salesReportCustomer->sales_report_customer_id,
    //                     'quotation_number' => null,
    //                     'order_number' => null,
    //                     'code1' => null,
    //                     'code2' => null,
    //                     'customer' => null,
    //                     'quotation_status' => null,
    //                     'pay_type' => null,
    //                     'pay_channel' => null,
    //                     'purchase_datetime' => null,
    //                     'price_before_discount' => $totalAmount,
    //                     'discount' => $discount,
    //                     'price_after_discount' => $netAmount,
    //                     'vat' => 0.00,
    //                     'net_price' => $netAmount,
    //                     'product_list' => null,
    //                     'is_summary' => 1,
    //                 ]);

    //                 continue;
    //             }

    //             // บันทึกข้อมูลปกติใน SalesReportCustomerList
    //             SalesReportCustomerList::create([
    //                 'sales_report_customer_id' => $salesReportCustomer->sales_report_customer_id,
    //                 'quotation_number' => $row['__EMPTY_2'] ?? null,
    //                 'order_number' => $row['__EMPTY_3'] ?? null,
    //                 'code1' => $row['__EMPTY_4'] ?? null,
    //                 'code2' => $row['__EMPTY_5'] ?? null,
    //                 'customer' => $row['__EMPTY_6'] ?? null,
    //                 'quotation_status' => $row['__EMPTY_7'] ?? null,
    //                 'pay_type' => $row['__EMPTY_8'] ?? null,
    //                 'pay_channel' => $row['__EMPTY_9'] ?? null,
    //                 'purchase_datetime' => \DateTime::createFromFormat('d/m/Y H:i', $row['__EMPTY_10'] ?? '') ? \DateTime::createFromFormat('d/m/Y H:i', $row['__EMPTY_10'])->format('Y-m-d H:i:s') : null,
    //                 'price_before_discount' => floatval(str_replace(',', '', $row['__EMPTY_11'] ?? 0)),
    //                 'discount' => floatval(str_replace(',', '', $row['__EMPTY_12'] ?? 0)),
    //                 'price_after_discount' => floatval(str_replace(',', '', $row['__EMPTY_13'] ?? 0)),
    //                 'vat' => floatval(str_replace(',', '', $row['__EMPTY_14'] ?? 0)),
    //                 'net_price' => floatval(str_replace(',', '', $row['__EMPTY_15'] ?? 0)),
    //                 'product_list' => $row['__EMPTY_16'] ?? null,
    //                 'is_summary' => 0,
    //             ]);
    //         }

    //             return response()->json(['success' => 'Data processed successfully']);
    //             } catch (\Exception $e) {
    //             // เพิ่มการบันทึกข้อผิดพลาดไปยัง log ของ Laravel
    //             \Log::error("Error in post_sales_report_customer: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

    //             return response()->json([
    //                 'error' => $e->getMessage(),
    //                 'trace' => $e->getTraceAsString()
    //             ], 500);
    //             }
    //         }

    //     public function sales_report_date_dashboard(Request $request)
    //     {
    //         $sales_report_date = SalesReportDate::paginate(20);
    //         return view('excel.sales_report_date.dashboard', compact('sales_report_date'));
    //     }

    //     public function sales_report_date_list($id, Request $request)
    //     {
    //         $sales_report_date_list = SalesReportDateList::where('sales_report_date_id', $id)->paginate(20);
    //         return view('excel.sales_report_date.list', compact('id', 'sales_report_date_list'));
    //     }

    //     public function sales_report_date_add(Request $request)
    //     {
    //         $sales_report_date = SalesReportDate::paginate(10);
    //         $sales_report_date_list = SalesReportDateList::all();

    //         if ($request->hasFile('file')) {
    //             $request->validate([
    //                 'file' => 'required|mimes:xlsx,xls,csv',
    //             ]);

    //             Excel::import(new SalesImport, $request->file('file'));
    //             return back()->with('success', 'Data Imported Successfully.');
    //         }

    //         return view('excel.sales_report_date.add', compact('sales_report_date', 'sales_report_date_list'));
    //     }
    //     public function post_sales_report_date(Request $request)
    //         {
    //             // Log received data for debugging
    //             \Log::info("Received Data in post_sales_report_date:", [
    //                 'data' => $request->input('data'),
    //                 'detail' => $request->input('detail')
    //             ]);

    //             try {
    //                 // Retrieve and save detail from request
    //                 $detail = $request->input('detail');
    //                 $salesReportDate = new SalesReportDate();
    //                 $salesReportDate->detail = $detail;
    //                 $salesReportDate->save();

    //                 // Process each row of data after skipping the first 3 rows
    //                 $data = $request->input('data');
    //                 $data = array_slice($data, 3);

    //                 foreach ($data as $row) {
    //                     SalesReportDateList::create([
    //                         'sales_report_date_id' => $salesReportDate->sales_report_date_id,
    //                         'commit_date' => $row['__EMPTY_1'] ?? null,
    //                         'code1' => $row['__EMPTY_2'] ?? null,
    //                         'code2' => $row['__EMPTY_3'] ?? null,
    //                         'customer_name' => $row['__EMPTY_4'] ?? null,
    //                         'phone' => $row['__EMPTY_5'] ?? null,
    //                         'email' => $row['__EMPTY_6'] ?? null,
    //                         'status' => $row['__EMPTY_7'] ?? null,
    //                         'pay_type' => $row['__EMPTY_8'] ?? null,
    //                         'pay_channel' => $row['__EMPTY_9'] ?? null,
    //                         'total_amount' => isset($row['__EMPTY_10']) ? str_replace(',', '', $row['__EMPTY_10']) : null,
    //                         'discount' => $row['__EMPTY_11'] ?? null,
    //                         'remaining_balance' => $row['__EMPTY_12'] ?? null,
    //                         'product_code' => $row['__EMPTY_13'] ?? null,
    //                         'product_name' => $row['__EMPTY_14'] ?? null,
    //                         'qty' => intval($row['__EMPTY_15'] ?? null),
    //                     ]);
    //                 }


    //                 return response()->json(['success' => 'Data processed successfully']);
    //             } catch (\Exception $e) {
    //                 // Log error details for troubleshooting
    //                 \Log::error("Error in post_sales_report_date: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

    //                 return response()->json([
    //                     'error' => $e->getMessage(),
    //                     'trace' => $e->getTraceAsString()
    //                 ], 500);
    //             }
    //         }

    //     public function sales_report_product_dashboard(Request $request)
    //     {
    //         $sales_report_product = SalesReportProduct::paginate(20);
    //         return view('excel.sales_report_product.dashboard', compact('sales_report_product'));
    //     }

    //     public function sales_report_product_list($id, Request $request)
    //     {
    //         $sales_report_product_list = SalesReportProductList::where('sales_report_product_id', $id)->paginate(20);
    //         return view('excel.sales_report_product.list', compact('id', 'sales_report_product_list'));
    //     }
    //     public function sales_report_product_add(Request $request)
    //     {
    //         $sales_report_product = SalesReportProduct::paginate(10);
    //         $sales_report_product_list = SalesReportProductList::all();

    //         if ($request->hasFile('file')) {
    //             $request->validate([
    //                 'file' => 'required|mimes:xlsx,xls,csv',
    //             ]);

    //             Excel::import(new SalesImport, $request->file('file'));
    //             return back()->with('success', 'Data Imported Successfully.');
    //         }

    //         return view('excel.sales_report_product.add', compact('sales_report_product', 'sales_report_product_list'));
    //     }

    //     public function post_sales_report_product(Request $request)
    //     {
    //         // Log received data for debugging
    //         \Log::info("Received Data in post_sales_report_product:", [
    //             'data' => $request->input('data'),
    //             'detail' => $request->input('detail')
    //         ]);

    //         try {
    //             // Retrieve and save detail from request
    //             $detail = $request->input('detail');
    //             $salesReportProduct = new SalesReportProduct();
    //             $salesReportProduct->detail = $detail;
    //             $salesReportProduct->save();

    //             // Process each row of data after skipping the first 3 rows
    //             $data = $request->input('data');
    //             $data = array_slice($data, 3);

    //             foreach ($data as $row) {
    //                 SalesReportProductList::create([
    //                     'sales_report_product_id' => $salesReportProduct->sales_report_product_id,
    //                     'product_type' => $row['__EMPTY_3'] ?? null,
    //                     'product_code' => $row['__EMPTY_4'] ?? null,
    //                     'product_name' => $row['__EMPTY_5'] ?? null,
    //                     'sales_order_quantity' => $row['__EMPTY_6'] ?? null,
    //                     'product_quantity' => $row['__EMPTY_7'] ?? null,

    //                 ]);
    //             }


    //             return response()->json(['success' => 'Data processed successfully']);
    //         } catch (\Exception $e) {
    //             // Log error details for troubleshooting
    //             \Log::error("Error in post_sales_report_product: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

    //             return response()->json([
    //                 'error' => $e->getMessage(),
    //                 'trace' => $e->getTraceAsString()
    //             ], 500);
    //         }
    //     }

    public function sales_ticket_issuance_report_list($id, Request $request)
    {
        
        $order = OrderProduct::where('order_product_id', $id)
               ->join('order', 'order.order_id', '=', 'order_product.order_id')
              ->where('status', '=', 4)
              ->first();
             $order_traveler = OrderTraveler::where('order_product_id', $id)
    ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
    ->join('list_products', function ($join) {
        $join->on('order_traveler.products_id', '=', 'list_products.products_id')
             ->on('order_traveler.products_plans_id', '=', 'list_products.products_plans_id');
    })
    
    
    ->orderBy('order_traveler.order_id', 'desc') // Sort by order_id descending
    ->paginate(10); // Paginate with 10 items per page

        // Return the view with data
        return view('excel.sales_ticket_issuance_report.list', compact('id', 'order', 'order_traveler'));
    }
    // รายงานออกตั๋ว
    public function sales_ticket_issuance_report_dashboard(Request $request)
    {
        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $source = $request->input('source');

        $sources = DB::table('products')->distinct()->pluck('source');

        // Build the query
        $order_traveler = DB::table('order_traveler')
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)

            ->select(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                DB::raw('COUNT(*) as total_order'), // Count rows per group
                'order_traveler.created_at',
                'order_traveler.price as order_traveler_price',
                'order.firstname',
                'order.lastname',
                'order.number_order_no_vat',
                'order.number_order_vat',
                'products.product_name',
                'products.code_products',
                'products.source',
                'products.id_api',
                'products_plans.day as plan_day',
                'products_plans.name as plan_name',
                'products_plans.original_amount',
                'products_plans.initial_price',
                

                'order.number_order',
                DB::raw('(
                    SELECT price
                    FROM currency_daily
                    WHERE created_at = (
                        SELECT MAX(created_at)
                        FROM currency_daily
                        WHERE created_at <= order_traveler.created_at
                    )
                ) as currency_price') // Correlated subquery for currency price
            )
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.created_at',
                'order_traveler.price',
                'products_plans.day',
                'products_plans.name',
                'order.firstname',
                'order.lastname',
                'order.number_order_vat',
                'order.number_order_no_vat',
                'products.product_name',
                'products.source',
                'products.id_api',
                'products.code_products',
                'products_plans.original_amount',
                'products_plans.initial_price',

                'order.number_order'
            )
            ->orderBy('order_traveler.order_id', 'desc'); // Sort by ID


        // Apply source filter if provided
        if (!empty($source)) {
            $order_traveler->where('products.source', $source);
        }

        // Apply date range filter if provided
        if (!empty($start_date) && !empty($end_date)) {
            // เพิ่มช่วงเวลาให้ครอบคลุมทั้งวัน
            $start_date = $start_date . ' 00:00:00';
            $end_date = $end_date . ' 23:59:59';

            $order_traveler->whereBetween('order_traveler.created_at', [$start_date, $end_date]);
        }



        // Apply search term filter if provided
        if (!empty($search_term)) {
            $order_traveler->where(function ($query) use ($search_term) {
                $query->where('products.product_name', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.firstname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.lastname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order_no_vat', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order_vat', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order', 'LIKE', "%{$search_term}%")
                    ->orWhere('products.code_products', 'LIKE', "%{$search_term}%");
            });
        }

        // Paginate the results
        $order_traveler = $order_traveler->paginate(20);

        // Return the view with data
        return view('excel.sales_ticket_issuance_report.dashboard', compact('order_traveler', 'sources'));
    }

    public function sales_ticket_issuance_report_export(Request $request)
    {
        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $source = $request->input('source');

        // Query data
        $order_traveler = DB::table('order_traveler')
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->join('order', 'order_traveler.order_id', '=', 'order.order_id')->where('order.status', '=', 4)
            ->leftJoin('currency_daily', function ($join) {
                $join->on(DB::raw('DATE(currency_daily.created_at)'), '=', DB::raw('DATE(order_traveler.created_at)'))
                    ->orOn(DB::raw('DATE(currency_daily.created_at)'), '<', DB::raw('DATE(order_traveler.created_at)'))
                    ->whereRaw('currency_daily.created_at = (SELECT MAX(c2.created_at) 
                    FROM currency_daily c2 
                    WHERE DATE(c2.created_at) <= DATE(order_traveler.created_at))');
            })
            ->select(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                DB::raw('COUNT(*) as total_order'),
                'order_traveler.created_at',
                'order_traveler.price as order_traveler_price',
                'order.firstname',
                'order.lastname',
                'order.number_order_no_vat',
                'order.number_order_vat',
                'products.product_name',
                'products.code_products',
                'products.id_api',
                'products.source',
                'products_plans.day as plan_day',
                'products_plans.name as plan_name',
                'products_plans.original_amount',
                'products_plans.initial_price',
                'currency_daily.price as rateprice',
                'order.number_order'
            )
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.created_at',
                'order_traveler.price',
                'products_plans.day',
                'products_plans.name',
                'order.firstname',
                'order.lastname',
                'order.number_order_vat',
                'order.number_order_no_vat',
                'products.product_name',
                'products.source',
                'products.id_api',
                'products.code_products',
                'products_plans.original_amount',
                'products_plans.initial_price',
                'currency_daily.price',
                'order.number_order'
            );

        // Apply filters
        if (!empty($source)) {
            $order_traveler->where('products.source', $source);
        }
        if (!empty($start_date) && !empty($end_date)) {
            $order_traveler->whereBetween('order_traveler.created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        }
        if (!empty($search_term)) {
            $order_traveler->where(function ($query) use ($search_term) {
                $query->where('products.product_name', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.firstname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.lastname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order_no_vat', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order_vat', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order', 'LIKE', "%{$search_term}%")
                    ->orWhere('products.code_products', 'LIKE', "%{$search_term}%");
            });
        }

        $data = $order_traveler->get();

        // Export data to Excel
        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                return view('excel.sales_ticket_issuance_report.export', ['order_traveler' => $this->data]);
            }
        }, 'sales_ticket_issuance_report.xlsx');
    }


    // รายงานสรุปยอดขายตามประเภทสินค้า
    public function sales_summary_report_by_product_type_dashboard(Request $request)
    {
        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $source = $request->input('source');

        // ดึงแหล่งที่มาทั้งหมด
        $sources = DB::table('products')->distinct()->pluck('source');

        // สร้าง Query Builder
        $query = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
        ->where('order.status', '=', 4)
        ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
        ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
        ->selectRaw(
            "MONTH(order_traveler.created_at) as month,
            YEAR(order_traveler.created_at) as year,
            products.product_name,
            products.code_products,
            products.source,
            products.company,
            SUM(order_traveler.price) as total_sales,
            COUNT(*) as total_orders"
        )
        ->groupBy(
            'month',
            'year',
            'products.product_name',
            'products.code_products',
            'products.source',
            'products.company'
        )
        ->orderBy('year', 'DESC')
        ->orderBy('month', 'DESC');
    

        // Apply filters
        if (!empty($source)) {
            $query->where('products.source', $source);
        }
        if (!empty($start_date) && !empty($end_date)) {
            $query->whereBetween('order_traveler.created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        }
        if (!empty($search_term)) {
            $query->where(function ($q) use ($search_term) {
                $q->where('products.product_name', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.firstname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.lastname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order', 'LIKE', "%{$search_term}%")
                    ->orWhere('products.code_products', 'LIKE', "%{$search_term}%")
                    ->orWhere('products.company', 'LIKE', "%{$search_term}%");
            });
        }
        

        // แบ่งหน้า
        $order_traveler = $query->paginate(20);

        return view('excel.sales_summary_report_by_product_type.dashboard', compact('order_traveler', 'sources'));
    }


    public function sales_summary_report_by_product_type_export(Request $request)
    {
        ini_set('memory_limit', '1024M');
        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $source = $request->input('source');

        // สร้าง Query Builder ตาม dashboard
        $query = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
        ->where('order.status', '=', 4)
        ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
        ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
        ->selectRaw(
            "MONTH(order_traveler.created_at) as month,
            YEAR(order_traveler.created_at) as year,
            products.product_name,
            products.code_products,
            products.source,
            products.company,
            SUM(order_traveler.price) as total_sales,
            COUNT(*) as total_orders"
        )
        ->groupBy(
            'month',
            'year',
            'products.product_name',
            'products.code_products',
            'products.source',
            'products.company'
        )
        ->orderBy('year', 'DESC')
        ->orderBy('month', 'DESC');

// Apply filters
if (!empty($source)) {
    $query->where('products.source', $source);
}
if (!empty($start_date) && !empty($end_date)) {
    $query->whereBetween('order_traveler.created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
}
if (!empty($search_term)) {
    $query->where(function ($q) use ($search_term) {
        $q->where('products.product_name', 'LIKE', "%{$search_term}%")
            ->orWhere('order.firstname', 'LIKE', "%{$search_term}%")
            ->orWhere('order.lastname', 'LIKE', "%{$search_term}%")
            ->orWhere('order.number_order_no_vat', 'LIKE', "%{$search_term}%")
            ->orWhere('order.number_order_vat', 'LIKE', "%{$search_term}%")
            ->orWhere('order.number_order', 'LIKE', "%{$search_term}%")
            ->orWhere('products.code_products', 'LIKE', "%{$search_term}%");
    });
}
        // ดึงข้อมูลทั้งหมดสำหรับส่งออก
        $data = $query->get();

        // ส่งออก Excel ด้วย PhpSpreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // เพิ่มหัวข้อตาม view
        $headers = [
            'เดือน', 'ปี', 'ประเภทสินค้า', 'บริษัท', 'รหัสสินค้า', 'ยอดขายรวม (บาท)', 'จำนวนคำสั่งซื้อ'
        ];
        
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }
        
        // เพิ่มข้อมูลตามโครงสร้าง view
        $row = 2;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $item->month ?? '');
            $sheet->setCellValue('B' . $row, $item->year ?? '');
            $sheet->setCellValue('C' . $row, $item->product_name ?? '');
            $sheet->setCellValue('D' . $row, $item->company ?? '-');
            $sheet->setCellValue('E' . $row, $item->code_products ?? '');
            $sheet->setCellValue('F' . $row, number_format($item->total_sales ?? 0, 2));
            $sheet->setCellValue('G' . $row, $item->total_orders ?? '');
            $row++;
        }
        
        // สร้างไฟล์ Excel
        $writer = new Xlsx($spreadsheet);
        $filename = 'sales_summary_report_by_product_type.xlsx';
        $filepath = storage_path('app/' . $filename);
        $writer->save($filepath);
        
        return response()->download($filepath, $filename)->deleteFileAfterSend();
    }

    public function sales_order_report_by_product_code_dashboard(Request $request)
    {
        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $source = $request->input('source');

        // ดึงแหล่งที่มาทั้งหมด
        $sources = DB::table('products')->distinct()->pluck('source');

        // สร้าง Query Builder
        $query = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw(
                'order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            COUNT(*) as order_count,
            order_traveler.created_at,
            order_traveler.price,
            order.number_order,
            order.code_user,
            order.firstname,
            order.lastname,
            products_plans.day as plan_day,
            products_plans.name as plan_name,
            products.code_products'
            )
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.created_at',
                'order_traveler.price',
                'order.number_order',
                'order.code_user',
                'order.firstname',
                'order.lastname',
                'products_plans.day',
                'products_plans.name',
                'products.code_products'
            )
            ->orderBy('order_traveler.created_at', 'DESC');

        // Apply filters
        if (!empty($source)) {
            $query->where('products.source', $source);
        }
        if (!empty($start_date) && !empty($end_date)) {
            $query->whereBetween('order_traveler.created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        }
        if (!empty($search_term)) {
            $query->where(function ($q) use ($search_term) {
                $q->where('products.product_name', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.firstname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.lastname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order_no_vat', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order_vat', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.code_user', 'LIKE', "%{$search_term}%")
                    ->orWhere('products.code_products', 'LIKE', "%{$search_term}%");
            });
        }

        // แบ่งหน้า
        $order_traveler = $query->paginate(20);

        // ส่งข้อมูลไปยัง View
        return view('excel.sales_order_report_by_product_code.dashboard', compact('order_traveler', 'sources'));
    }

    public function export_sales_order_report_by_product_code(Request $request)
    {
        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $source = $request->input('source');

        // สร้าง Query Builder
        $query = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw(
                'order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            COUNT(*) as order_count,
            order_traveler.created_at,
            order_traveler.price,
            order.number_order,
            order.code_user,
            order.firstname,
            order.lastname,
            products_plans.day as plan_day,
            products_plans.name as plan_name,
            products.code_products'
            )
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.created_at',
                'order_traveler.price',
                'order.number_order',
                'order.code_user',
                'order.firstname',
                'order.lastname',
                'products_plans.day',
                'products_plans.name',
                'products.code_products'
            )
            ->orderBy('order_traveler.created_at', 'DESC');

        // Apply filters
        if (!empty($source)) {
            $query->where('products.source', $source);
        }
        if (!empty($start_date) && !empty($end_date)) {
            $query->whereBetween('order_traveler.created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        }
        if (!empty($search_term)) {
            $query->where(function ($q) use ($search_term) {
                $q->where('products.product_name', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.firstname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.lastname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order_no_vat', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order_vat', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.code_user', 'LIKE', "%{$search_term}%")
                    ->orWhere('products.code_products', 'LIKE', "%{$search_term}%");
            });
        }

        // ดึงข้อมูลทั้งหมดสำหรับส่งออก
        $order_traveler = $query->get();

        // ส่งออก Excel
        return Excel::download(new class($order_traveler) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                return view('excel.sales_order_report_by_product_code.export', ['order_traveler' => $this->data]);
            }
        }, 'sales_order_report_by_product_code.xlsx');
    }


    public function sales_summary_report_by_payment_method_dashboard(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $source = $request->input('source'); // เพิ่มตัวแปร source จาก Request

        // สร้าง Query - ดึงข้อมูลจากตาราง order ที่ status = 4
        $query = Order::selectRaw("
            DATE(created_at) as commit_date,
            SUM(CASE
                WHEN channel_code = 'CC' THEN sum_price
                ELSE 0
            END) as credit_card,
            SUM(CASE
                WHEN channel_code = 'QR' THEN sum_price
                ELSE 0
            END) as qr_code,
            SUM(CASE
                WHEN channel_code = 'PPQR' THEN sum_price
                ELSE 0
            END) as ppqr_code,
            SUM(CASE
                WHEN channel_code = 'Cash' THEN sum_price
                ELSE 0
            END) as cash_payment,
            SUM(CASE
                WHEN channel_code = 'MobileBanking' THEN sum_price
                ELSE 0
            END) as mobile_banking,
            SUM(sum_price) as total
        ")
         ->where('status', 4)
         ->where('resp_code', '0000');

        // ฟิลเตอร์วันที่
        if (!empty($start_date) && !empty($end_date)) {
            $query->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        }

        // จัดกลุ่มและเรียงลำดับ
        $order = $query
            ->groupBy(DB::raw("DATE(created_at)"))
            ->orderBy(DB::raw("DATE(created_at)"), 'desc')
            ->paginate(20); // แบ่งหน้าข้อมูล 20 รายการต่อหน้า

        // ส่งข้อมูลไปที่ View
        return view('excel.sales_summary_report_by_payment_method.dashboard', compact('order', 'source'));
    }


    public function sales_summary_report_by_payment_method_export(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $source = $request->input('source');

        // สร้าง Query - ดึงข้อมูลจากตาราง order ที่ status = 4
        $query = Order::selectRaw("
        DATE(created_at) as commit_date,
        SUM(CASE
            WHEN channel_code = 'CC' THEN sum_price
            ELSE 0
        END) as credit_card,
        SUM(CASE
            WHEN channel_code = 'QR' THEN sum_price
            ELSE 0
        END) as qr_code,
        SUM(CASE
            WHEN channel_code = 'PPQR' THEN sum_price
            ELSE 0
        END) as ppqr_code,
        SUM(CASE
            WHEN channel_code = 'Cash' THEN sum_price
            ELSE 0
        END) as cash_payment,
        SUM(CASE
            WHEN channel_code = 'MobileBanking' THEN sum_price
            ELSE 0
        END) as mobile_banking,
        SUM(sum_price) as total
    ")
        ->where('status', 4)
        ->where('resp_code', '0000');

        // ฟิลเตอร์วันที่
        if (!empty($start_date) && !empty($end_date)) {
            $query->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        }

        // ฟิลเตอร์ source
        if (!empty($source)) {
            $query->where('products.source', $source);
        }

        // จัดกลุ่มและเรียงลำดับ
        $order = $query
            ->groupBy(DB::raw("DATE(created_at)"))
            ->orderBy(DB::raw("DATE(created_at)"), 'desc')
            ->get(); // ดึงข้อมูลทั้งหมด (ไม่ใช้ paginate)

        // ส่งออก Excel
        return \Maatwebsite\Excel\Facades\Excel::download(new class($order) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                return view('excel.sales_summary_report_by_payment_method.export', ['order' => $this->data]);
            }
        }, 'sales_summary_report_by_payment_method.xlsx');
    }


    public function sales_type_dashboard(Request $request)
    {
        $search_term = $request->input('search_term');
        $partner_name = $request->input('partner_name');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // ดึงข้อมูลจาก OrderTraveler
        $order_traveler = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->join('products_plans', 'products_plans.products_plans_id', '=', 'order_traveler.products_plans_id')
            ->join('products', 'products.products_id', '=', 'order_traveler.products_id')
            ->selectRaw("
        order_traveler.order_id,
        order_traveler.created_at,
        order.firstname,
        order.lastname,
        products_plans.products_id,
        products_plans.day as plan_day,
        products_plans.name as plan_name,
        products_plans.initial_price,
        products_plans.nta_plans_id,
        products_plans.linktivity_plans_id,
        products_plans.airalo_plans_id,
        products_plans.vacay_plans_id,
        products.code_products,
        products.product_type_id,
        CASE
            WHEN products_plans.nta_plans_id IS NOT NULL THEN order_traveler.nta_ticket_no
            WHEN products_plans.linktivity_plans_id IS NOT NULL THEN order_traveler.booking_id
            WHEN products_plans.airalo_plans_id IS NOT NULL OR products_plans.vacay_plans_id IS NOT NULL THEN order_traveler.jtr_order
            ELSE order_traveler.booking_id
        END as booking_id
    ")
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.created_at',
                'order_traveler.price',
                'order.number_order',
                'order.firstname',
                'order.lastname',
                'products_plans.products_id',
                'products_plans.price',
                'products_plans.day',
                'products_plans.name',
                'products_plans.initial_price',
                'products_plans.original_amount',
                'products_plans.nta_plans_id',
                'products_plans.linktivity_plans_id',
                'products_plans.airalo_plans_id',
                'products_plans.vacay_plans_id',
                'products.code_products',
                'products.product_type_id',
                'order_traveler.nta_ticket_no',
                'order_traveler.jtr_order',
                'order_traveler.booking_id'
            );
        // กรองข้อมูลตาม search_term
        if ($search_term != null) {
            $order_traveler = $order_traveler->where(function ($query) use ($search_term) {
                $query->where('list_products.code_products', 'like', '%' . $search_term . '%') // กรองจาก code_products
                    ->orWhere('products_plans.name', 'like', '%' . $search_term . '%')       // กรองจาก name_product
                    ->orWhere(DB::raw("CONCAT(order.firstname, ' ', order.lastname)"), 'like', '%' . $search_term . '%'); // กรองจากชื่อ-สกุล
            });
        }


        // กรองข้อมูลตาม partner_name
        if ($partner_name != null) {
            $order_traveler = $order_traveler->where(function ($query) use ($partner_name) {
                switch (strtolower($partner_name)) {
                    case 'nippon travel agency':
                        $query->whereNotNull('products_plans.nta_plans_id');
                        break;
                    case 'linktivity':
                        $query->whereNotNull('products_plans.linktivity_plans_id');
                        break;
                    case 'airalo':
                        $query->whereNotNull('products_plans.airalo_plans_id');
                        break;
                    case 'vacay':
                        $query->whereNotNull('products_plans.vacay_plans_id');
                        break;
                    default:
                        $query->whereNull('products_plans.nta_plans_id')
                            ->whereNull('products_plans.linktivity_plans_id')
                            ->whereNull('products_plans.airalo_plans_id')
                            ->whereNull('products_plans.vacay_plans_id');
                        break;
                }
            });
        }

        // กรองข้อมูลตามช่วงวันที่ (ทำงานได้กับทุกกรณี รวมถึงกรณีที่เลือก "All")
        if (!empty($start_date) && !empty($end_date)) {
            $order_traveler = $order_traveler->whereBetween(DB::raw('DATE(order_traveler.created_at)'), [$start_date, $end_date]);
        }

        // ใช้ paginate() เพื่อแบ่งหน้า
        $order_traveler = $order_traveler->orderby('order_traveler.created_at', 'DESC')->paginate(20);

        // ดึงข้อมูล Partner ทั้งหมดเพื่อแสดงใน Dropdown
        $partners = Partner::all();

        // เพิ่มชื่อ Partner
        foreach ($order_traveler as $traveler) {
            if ($traveler->nta_plans_id) {
                $traveler->partner_name = 'NIPPON TRAVEL AGENCY';
            } elseif ($traveler->linktivity_plans_id) {
                $traveler->partner_name = 'LINKTIVITY';
            } elseif ($traveler->airalo_plans_id) {
                $traveler->partner_name = 'AIRALO';
            } elseif ($traveler->vacay_plans_id) {
                $traveler->partner_name = 'Vacay';
            } else {
                $traveler->partner_name = 'JTRweb';
            }
        }

        // ส่งข้อมูลไปยัง View
        return view('excel.sales_type.dashboard', compact('order_traveler', 'partners', 'start_date', 'end_date'));
    }

    public function sales_type_export(Request $request)
    {
        $search_term = $request->input('search_term');
        $partner_name = $request->input('partner_name');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // ดึงข้อมูลจากฐานข้อมูลสำหรับการ Export
        $order_traveler = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->join('products_plans', 'products_plans.products_plans_id', '=', 'order_traveler.products_plans_id')
            ->join('products', 'products.products_id', '=', 'order_traveler.products_id')
            ->selectRaw("
        order_traveler.order_id,
        order_traveler.created_at,
        order.firstname,
        order.lastname,
        products_plans.products_id,
        products_plans.day as plan_day,
        products_plans.name as plan_name,
        products_plans.nta_plans_id,
        products_plans.linktivity_plans_id,
        products_plans.airalo_plans_id,
        products_plans.vacay_plans_id,
        products.code_products,
        products.product_type_id,
        CASE
            WHEN products_plans.nta_plans_id IS NOT NULL THEN 'NIPPON TRAVEL AGENCY'
            WHEN products_plans.linktivity_plans_id IS NOT NULL THEN 'LINKTIVITY'
            WHEN products_plans.airalo_plans_id IS NOT NULL THEN 'AIRALO'
            WHEN products_plans.vacay_plans_id IS NOT NULL THEN 'Vacay'
            ELSE 'JTRweb'
        END as partner_name,
        CASE
            WHEN products_plans.nta_plans_id IS NOT NULL THEN order_traveler.nta_ticket_no
            WHEN products_plans.linktivity_plans_id IS NOT NULL THEN order_traveler.booking_id
            WHEN products_plans.airalo_plans_id IS NOT NULL OR products_plans.vacay_plans_id IS NOT NULL THEN order_traveler.jtr_order
            ELSE order_traveler.booking_id
        END as booking_id
    ")
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.created_at',
                'order_traveler.price',
                'order.number_order',
                'order.firstname',
                'order.lastname',
                'products_plans.products_id',
                'products_plans.price',
                'products_plans.day',
                'products_plans.name',
                'products_plans.nta_plans_id',
                'products_plans.linktivity_plans_id',
                'products_plans.airalo_plans_id',
                'products_plans.vacay_plans_id',
                'products.code_products',
                'products.product_type_id',
                'order_traveler.nta_ticket_no',
                'order_traveler.jtr_order',
                'order_traveler.booking_id'
            );

        // กรองข้อมูลตาม search_term
        if ($search_term) {
            $order_traveler->where(function ($query) use ($search_term) {
                $query->where('list_products.code_products', 'like', '%' . $search_term . '%')
                    ->orWhere('products_plans.name', 'like', '%' . $search_term . '%')
                    ->orWhereRaw("CONCAT(order.firstname, ' ', order.lastname) like ?", ['%' . $search_term . '%']);
            });
        }

        $partners = Partner::all();

        // กรองข้อมูลตาม partner_name
        if ($partner_name) {
            $order_traveler->where(function ($query) use ($partner_name) {
                switch (strtolower($partner_name)) {
                    case 'nippon travel agency':
                        $query->whereNotNull('products_plans.nta_plans_id');
                        break;
                    case 'linktivity':
                        $query->whereNotNull('products_plans.linktivity_plans_id');
                        break;
                    case 'airalo':
                        $query->whereNotNull('products_plans.airalo_plans_id');
                        break;
                    case 'vacay':
                        $query->whereNotNull('products_plans.vacay_plans_id');
                        break;
                    default:
                        $query->whereNull('products_plans.nta_plans_id')
                            ->whereNull('products_plans.linktivity_plans_id')
                            ->whereNull('products_plans.airalo_plans_id')
                            ->whereNull('products_plans.vacay_plans_id');
                        break;
                }
            });
        }

        // กรองข้อมูลตามช่วงวันที่
        if ($start_date && $end_date) {
            $order_traveler->whereBetween('order_traveler.created_at', [$start_date, $end_date]);
        }

        // ดึงข้อมูลทั้งหมด
        $data = $order_traveler->orderBy('order_traveler.created_at', 'DESC')->get();

        // ส่งออก Excel
        return \Maatwebsite\Excel\Facades\Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                return view('excel.sales_type.export', ['order_traveler' => $this->data]);
            }
        }, 'report_ProductSystemJapXNooxs.xlsx');
    }
    public function mac5_purchase_order_dashboard(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // Query ดึงข้อมูลออเดอร์
        $order_query = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            // ->join('list_products', function ($join) {
            //     $join->on('order_traveler.products_id', '=', 'list_products.products_id')
            //         ->on('order_traveler.products_plans_id', '=', 'list_products.products_plans_id');
            // })
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw("
            order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            COUNT(*) as order_count,
            order_traveler.created_at,
            order_traveler.price,
            order.number_order,  
            order.number_order_vat,  
            order.number_order_no_vat,  
            order.code_user,
            order.coupons_id
        ")
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.price',
                'order_traveler.created_at',
                'order.number_order',
                'order.number_order_vat',
                'order.number_order_no_vat',
                'order.code_user',
                'order.coupons_id'
            )
            ->orderBy('order_traveler.created_at', 'DESC')

            ->when($start_date && $end_date, function ($query) use ($start_date, $end_date) {
                return $query->whereRaw("DATE(order_traveler.created_at) BETWEEN ? AND ?", [$start_date, $end_date]);
            })
            // ✅ ใช้ when() เพื่อกรองวันที่อย่างถูกต้อง


            ->orderByDesc('order_traveler.created_at')
            ->paginate(20); // ✅ แบ่งหน้า

        // Query ดึงข้อมูลสินค้าที่อยู่ในออเดอร์
        $product_data = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('list_products', function ($join) {
                $join->on('order_traveler.products_id', '=', 'list_products.products_id')
                    ->on('order_traveler.products_plans_id', '=', 'list_products.products_plans_id');
            })
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw("
            order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            order_traveler.created_at AS traveler_day,
            order_traveler.price,
            list_products.code_products,
            list_products.code_products_plans,
            products_plans.day AS plan_day,
            products_plans.name AS plan_name

        ")

            ->orderBy('order_traveler.created_at', 'DESC')
            ->get(); // ✅ ดึงข้อมูลเป็น

        $list_data = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw("
            order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            COUNT(*) as order_count,
            order_traveler.created_at AS list_traveler_day,
            order_traveler.price
        ")
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.price',
                'order_traveler.created_at'
            )
            ->orderBy('order_traveler.created_at', 'DESC')
            ->get(); // ✅ ดึงข้อมูลเป็น Collection

        return view('excel.mac5.mac5_purchase_order.dashboard', compact('order_query', 'product_data', 'list_data'));
    }

    public function Mac5_purchase_order_export(Request $request)
    {

        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');


        $export_data = [
            'order_query' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id') // ✅ JOIN ให้ถูกต้อง
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->select([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    \DB::raw("COUNT(*) as order_count"),
                    'order_traveler.created_at',
                    'order_traveler.price',
                    'order.number_order',
                    'order.number_order_vat',
                    'order.number_order_no_vat',  // ✅ คอลัมน์นี้จะถูกต้องเมื่อมี JOIN
                    'order.code_user',
                    'order.coupons_id'
                ])
                ->groupBy([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    'order_traveler.price',
                    'order_traveler.created_at',
                    'order.number_order',
                    'order.number_order_vat',
                    'order.number_order_no_vat',
                    'order.code_user',
                    'order.coupons_id'
                ])
                ->when($start_date && $end_date, function ($query) use ($start_date, $end_date) {
                    return $query->whereRaw("DATE(order_traveler.created_at) BETWEEN ? AND ?", [$start_date, $end_date]);
                })
                // ✅ ใช้ when() เพื่อกรองวันที่อย่างถูกต้อง
                ->orderByDesc('order_traveler.created_at')
                ->get(),

            'product_data' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id') // ✅ JOIN ให้ถูกต้อง
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('list_products', function ($join) {
                    $join->on('order_traveler.products_id', '=', 'list_products.products_id')
                        ->on('order_traveler.products_plans_id', '=', 'list_products.products_plans_id');
                })
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->select([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    'order_traveler.created_at AS traveler_day',
                    'order_traveler.price',
                    'list_products.code_products',
                    'list_products.code_products_plans',
                    'products_plans.day AS plan_day',
                    'products_plans.name AS plan_name'
                ])
                ->orderByDesc('order_traveler.created_at')
                ->get(),

            'list_data' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id') // ✅ JOIN ให้ถูกต้อง
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->select([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    \DB::raw("COUNT(*) as order_count"),
                    'order_traveler.created_at AS list_traveler_day',
                    'order_traveler.price'
                ])
                ->groupBy([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    'order_traveler.price',
                    'order_traveler.created_at'
                ])
                ->orderByDesc('order_traveler.created_at')
                ->get(),
        ];


        // ✅ ใช้ Excel::download() เพื่อสร้างไฟล์
        return \Maatwebsite\Excel\Facades\Excel::download(new class($export_data) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                return view('excel.mac5.mac5_purchase_order.export', $this->data);
            }
        }, 'report_Mac5_Purchase_Order.xlsx');
    }
    public function mac5_no_vat_dashboard(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // Query ดึงข้อมูลออเดอร์
        $order_query = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->whereNotNull('order.number_order_no_vat') // ✅ กรองเฉพาะที่มี number_order_vat
            ->where('order.number_order_no_vat', '!=', '') // ✅ กรองค่าที่ไม่ใช่ค่าว่าง
            ->selectRaw("
            order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            COUNT(*) as order_count,
            order_traveler.created_at,
            order_traveler.price,
            order.number_order_no_vat,
            order.code_user,
            order.status,
            order.coupons_id
        ")
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.price',
                'order_traveler.created_at',
                'order.number_order_no_vat',
                'order.status',
                'order.code_user',
                'order.coupons_id'
            )
            ->orderBy('order_traveler.created_at', 'DESC')

            ->when($start_date && $end_date, function ($query) use ($start_date, $end_date) {
                return $query->whereRaw("DATE(order_traveler.created_at) BETWEEN ? AND ?", [$start_date, $end_date]);
            })
            // ✅ ใช้ when() เพื่อกรองวันที่อย่างถูกต้อง


            ->orderByDesc('order_traveler.created_at')
            ->paginate(20); // ✅ แบ่งหน้า

        // Query ดึงข้อมูลสินค้าที่อยู่ในออเดอร์
        $product_data = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('list_products', function ($join) {
                $join->on('order_traveler.products_id', '=', 'list_products.products_id')
                    ->on('order_traveler.products_plans_id', '=', 'list_products.products_plans_id');
            })
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw("
        order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            order_traveler.created_at AS traveler_day,
            order_traveler.price,
            products.code_products,
            list_products.code_products_plans,
            products_plans.day AS plan_day,
            products_plans.name AS plan_name

        ")

            ->orderBy('order_traveler.created_at', 'DESC')
            ->get(); // ✅ ดึงข้อมูลเป็น

        $list_data = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw("
            order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            COUNT(*) as order_count,
            order_traveler.created_at AS list_traveler_day,
            order_traveler.price
        ")
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.price',
                'order_traveler.created_at'
            )
            ->orderBy('order_traveler.created_at', 'DESC')
            ->get(); // ✅ ดึงข้อมูลเป็น Collection

        return view('excel.mac5.mac5_sales_order.no_vat.dashboard', compact('order_query', 'product_data', 'list_data'));
    }

    public function Mac5_no_vat_export(Request $request)
    {

        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');


        $export_data = [
            'order_query' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id') // ✅ JOIN ให้ถูกต้อง
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->whereNotNull('order.number_order_no_vat') // ✅ กรองเฉพาะที่มี number_order_vat
                ->where('order.number_order_no_vat', '!=', '') // ✅ กรองค่าที่ไม่ใช่ค่าว่าง
                ->select([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    \DB::raw("COUNT(*) as order_count"),
                    'order_traveler.created_at',
                    'order_traveler.price',
                    'order.number_order_no_vat',  // ✅ คอลัมน์นี้จะถูกต้องเมื่อมี JOIN
                    'order.code_user',
                    'order.coupons_id'
                ])
                ->groupBy([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    'order_traveler.price',
                    'order_traveler.created_at',
                    'order.number_order_no_vat',
                    'order.code_user',
                    'order.coupons_id'
                ])
                ->when($start_date && $end_date, function ($query) use ($start_date, $end_date) {
                    return $query->whereRaw("DATE(order_traveler.created_at) BETWEEN ? AND ?", [$start_date, $end_date]);
                })
                // ✅ ใช้ when() เพื่อกรองวันที่อย่างถูกต้อง
                ->orderByDesc('order_traveler.created_at')
                ->get(),

            'product_data' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('list_products', function ($join) {
                    $join->on('order_traveler.products_id', '=', 'list_products.products_id')
                        ->on('order_traveler.products_plans_id', '=', 'list_products.products_plans_id');
                })
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->selectRaw("
        order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            order_traveler.created_at AS traveler_day,
            order_traveler.price,
            list_products.code_products,
            list_products.code_products_plans,
            products_plans.day AS plan_day,
            products_plans.name AS plan_name

        ")

                ->orderBy('order_traveler.created_at', 'DESC')
                ->get(),

            'list_data' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id') // ✅ JOIN ให้ถูกต้อง
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->select([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    \DB::raw("COUNT(*) as order_count"),
                    'order_traveler.created_at AS list_traveler_day',
                    'order_traveler.price'
                ])
                ->groupBy([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    'order_traveler.price',
                    'order_traveler.created_at'
                ])
                ->orderByDesc('order_traveler.created_at')
                ->get(),
        ];


        // ✅ ใช้ Excel::download() เพื่อสร้างไฟล์
        return \Maatwebsite\Excel\Facades\Excel::download(new class($export_data) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                return view('excel.mac5.mac5_sales_order.no_vat.export', $this->data);
            }
        }, 'report_Mac5_No_Vat.xlsx');
    }
    public function mac5_vat_dashboard(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // Query ดึงข้อมูลออเดอร์
        $order_query = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->whereNotNull('order.number_order_vat') // ✅ กรองเฉพาะที่มี number_order_vat
            ->where('order.number_order_vat', '!=', '') // ✅ กรองค่าที่ไม่ใช่ค่าว่าง
            ->selectRaw("
            order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            COUNT(*) as order_count,
            order_traveler.created_at,
            order_traveler.price,
            order.number_order_vat,
            order.code_user,
            order.coupons_id
        ")
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.price',
                'order_traveler.created_at',
                'order.number_order_vat',
                'order.code_user',
                'order.coupons_id'
            )
            ->orderBy('order_traveler.created_at', 'DESC')

            ->when($start_date && $end_date, function ($query) use ($start_date, $end_date) {
                return $query->whereRaw("DATE(order_traveler.created_at) BETWEEN ? AND ?", [$start_date, $end_date]);
            })
            // ✅ ใช้ when() เพื่อกรองวันที่อย่างถูกต้อง
            ->orderByDesc('order_traveler.created_at')
            ->paginate(20); // ✅ แบ่งหน้า

        // Query ดึงข้อมูลสินค้าที่อยู่ในออเดอร์
        $product_data = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('list_products', function ($join) {
                $join->on('order_traveler.products_id', '=', 'list_products.products_id')
                    ->on('order_traveler.products_plans_id', '=', 'list_products.products_plans_id');
            })
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw("
        order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            order_traveler.created_at AS traveler_day,
            order_traveler.price,
            list_products.code_products,
            list_products.code_products_plans,
            products_plans.day AS plan_day,
            products_plans.name AS plan_name

        ")

            ->orderBy('order_traveler.created_at', 'DESC')
            ->get(); // ✅ ดึงข้อมูลเป็น

        $list_data = OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->where('order.status', '=', 4)
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->selectRaw("
            order_traveler.order_id,
            order_traveler.order_product_id,
            order_traveler.products_id,
            order_traveler.products_plans_id,
            COUNT(*) as order_count,
            order_traveler.created_at AS list_traveler_day,
            order_traveler.price
        ")
            ->groupBy(
                'order_traveler.order_id',
                'order_traveler.order_product_id',
                'order_traveler.products_id',
                'order_traveler.products_plans_id',
                'order_traveler.price',
                'order_traveler.created_at'
            )
            ->orderBy('order_traveler.created_at', 'DESC')
            ->get(); // ✅ ดึงข้อมูลเป็น Collection

        return view('excel.mac5.mac5_sales_order.vat.dashboard', compact('order_query', 'product_data', 'list_data'));
    }

    public function Mac5_vat_export(Request $request)
    {

        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        $export_data = [
            'order_query' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id') // ✅ JOIN ให้ถูกต้อง
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->whereNotNull('order.number_order_vat') // ✅ กรองเฉพาะที่มี number_order_vat
                ->where('order.number_order_vat', '!=', '') // ✅ กรองค่าที่ไม่ใช่ค่าว่าง
                ->select([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    \DB::raw("COUNT(*) as order_count"),
                    'order_traveler.created_at',
                    'order_traveler.price',
                    'order.number_order_vat',  // ✅ คอลัมน์นี้จะถูกต้องเมื่อมี JOIN
                    'order.code_user',
                    'order.coupons_id'
                ])
                ->groupBy([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    'order_traveler.price',
                    'order_traveler.created_at',
                    'order.number_order_vat',
                    'order.code_user',
                    'order.coupons_id'
                ])
                ->when($start_date && $end_date, function ($query) use ($start_date, $end_date) {
                    return $query->whereRaw("DATE(order_traveler.created_at) BETWEEN ? AND ?", [$start_date, $end_date]);
                })
                // ✅ ใช้ when() เพื่อกรองวันที่อย่างถูกต้อง
                ->orderByDesc('order_traveler.created_at')
                ->get(),

            'product_data' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id') // ✅ JOIN ให้ถูกต้อง
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('list_products', function ($join) {
                    $join->on('order_traveler.products_id', '=', 'list_products.products_id')
                        ->on('order_traveler.products_plans_id', '=', 'list_products.products_plans_id');
                })
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->select([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    'order_traveler.created_at AS traveler_day',
                    'order_traveler.price',
                    'list_products.code_products',
                    'list_products.code_products_plans',
                    'products_plans.day AS plan_day',
                    'products_plans.name AS plan_name'
                ])
                ->orderByDesc('order_traveler.created_at')
                ->get(),

            'list_data' => OrderTraveler::join('order', 'order_traveler.order_id', '=', 'order.order_id') // ✅ JOIN ให้ถูกต้อง
                ->where('order.status', '=', 4)
                ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
                ->select([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    \DB::raw("COUNT(*) as order_count"),
                    'order_traveler.created_at AS list_traveler_day',
                    'order_traveler.price'
                ])
                ->groupBy([
                    'order_traveler.order_id',
                    'order_traveler.order_product_id',
                    'order_traveler.products_id',
                    'order_traveler.products_plans_id',
                    'order_traveler.price',
                    'order_traveler.created_at'
                ])
                ->orderByDesc('order_traveler.created_at')
                ->get(),
        ];


        // ✅ ใช้ Excel::download() เพื่อสร้างไฟล์
        return \Maatwebsite\Excel\Facades\Excel::download(new class($export_data) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                return view('excel.mac5.mac5_sales_order.vat.export', $this->data);
            }
        }, 'report_Mac5_vat.xlsx');
    }
    public function Debtor_Code_dashboard(Request $request)
    {
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

        $order = Order::where('status', 4)

                ->orderBy('created_at', 'desc') // ✅ เรียงจากใหม่ไปเก่า
                ->paginate(20);

            return view('excel.mac5.mac5_debtor_code.dashboard', compact('order'));
    }

    public function Debtor_Code_export(Request $request)
    {

        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');


        // Query ดึงข้อมูลออเดอร์
        $order = Order::where('status', 4)
        
            ->orderByDesc('created_at', ) // ✅ เรียงจากใหม่ไปเก่า
            ->get();



        // ✅ ใช้ Excel::download() เพื่อสร้างไฟล์
        return \Maatwebsite\Excel\Facades\Excel::download(new class($order) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                return view('excel.mac5.mac5_debtor_code.export', ['order' => $this->data]);
            }
        }, 'report_Mac5_Debtor_Code.xlsx');
    }



    public function coupons_dashboard(Request $request)
    {
        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // สร้าง Query Builder
        $orderQuery = Order::query()
            ->whereIn('status', [1, 4]) // ดึงเฉพาะ status ที่เป็น 1 หรือ 4
            ->whereNotNull('coupons_id')
            ->orderBy('created_at', 'DESC');


        // Apply filters
        if (!empty($start_date) && !empty($end_date)) {
            $orderQuery->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        }

        if (!empty($search_term)) {
            $orderQuery->where(function ($q) use ($search_term) {
                $q->orWhere('order.firstname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.lastname', 'LIKE', "%{$search_term}%")
                    ->orWhere('order.number_order', 'LIKE', "%{$search_term}%")
                    ->orWhereRaw("EXISTS (
                SELECT 1 FROM coupons 
                WHERE FIND_IN_SET(coupons.coupons_id, order.coupons_id) 
                AND coupons.coupon_name LIKE ?
            )", ["%{$search_term}%"]); // ค้นหาชื่อคูปอง
            });
        }

        // แบ่งหน้า
        $orders = $orderQuery->paginate(20);

        // ส่งข้อมูลไปยัง View
        return view('excel.coupons_report.dashboard', compact('orders', 'start_date', 'end_date'));
    }
    public function coupons_export(Request $request)
    {
        $search_term = $request->input('search_term');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // สร้าง Query Builder
        $orderQuery = Order::query()
            ->whereIn('status', [1, 4]) // ดึงเฉพาะ status ที่เป็น 1 หรือ 4
            ->whereNotNull('coupons_id')
            ->orderBy('created_at', 'DESC');

        // Apply filters
        if (!empty($start_date) && !empty($end_date)) {
            $orderQuery->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        }

        if (!empty($search_term)) {
            $orderQuery->where(function ($q) use ($search_term) {
                $q->orWhere('firstname', 'LIKE', "%{$search_term}%")
                    ->orWhere('lastname', 'LIKE', "%{$search_term}%")
                    ->orWhere('number_order', 'LIKE', "%{$search_term}%")
                    ->orWhereRaw("EXISTS (
                    SELECT 1 FROM coupons 
                    WHERE FIND_IN_SET(coupons.coupons_id, order.coupons_id) 
                    AND coupons.coupon_name LIKE ?
                )", ["%{$search_term}%"]);
            });
        }

        // ดึงข้อมูลทั้งหมดจาก Query
        $data = $orderQuery->get();

        // ส่งข้อมูลไปยัง Excel
        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromView {
            private $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function view(): \Illuminate\Contracts\View\View
            {
                // ส่งข้อมูลให้กับ view
                return view('excel.coupons_report.export', ['orders' => $this->data]);
            }
        }, 'report_coupon.xlsx');
    }
}
