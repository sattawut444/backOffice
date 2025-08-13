<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;

class LogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard_price_product(Request $request){
        return view('log.product_price.step1');
    }

    public function dashboard_price_product_step2(Request $request){
        $year = $request->year;
        $month = $request->month;
        $start_day = $request->start_day;
        $end_day = $request->end_day;
        $search_name = $request->search_name;
        $search_price = $request->search_price;

        if (!is_numeric($year) || !is_numeric($month) || strlen($year) != 4 || (int)$month < 1 || (int)$month > 12) {
            // Handle invalid input appropriately
            abort(400, "Invalid input.");
        }

        $tableName = "log_price_" . $year . "_" . str_pad($month, 2, '0', STR_PAD_LEFT);

        try {
            $logs = DB::table($tableName)->join('products', 'products.products_id', '=', "{$tableName}.products_id")
                                        ->join('products_plans', 'products_plans.products_plans_id', '=', "{$tableName}.products_plans_id") // Removed the space after 'products_plans.products_plans_id'
                                        ->select("{$tableName}.*", 'products.product_name', 'products_plans.day', 'products_plans.name');

            if($start_day != null && $end_day != null){
                $startDate = sprintf('%s-%s-%s', $year, str_pad($month, 2, '0', STR_PAD_LEFT), str_pad($start_day, 2, '0', STR_PAD_LEFT));
                $endDate = sprintf('%s-%s-%s', $year, str_pad($month, 2, '0', STR_PAD_LEFT), str_pad($end_day, 2, '0', STR_PAD_LEFT));

                $logs = $logs->whereBetween($tableName . '.created_at', [$startDate, $endDate]);
            }

            if (!is_null($search_name)) {
                $logs = $logs->where(function($query) use ($search_name) {
                    $query->where('products.product_name', 'LIKE', '%' . $search_name . '%')
                          ->orWhere('products_plans.day', 'LIKE', '%' . $search_name . '%')
                          ->orWhere('products_plans.name', 'LIKE', '%' . $search_name . '%');
                });
            }

            if (!is_null($search_price)) {
                $logs = $logs->where(function($query) use ($search_price, $tableName) {
                    $query->where("{$tableName}.original_amount", 'LIKE', "%{$search_price}%")
                          ->orWhere("{$tableName}.initial_price", 'LIKE', "%{$search_price}%")
                          ->orWhere("{$tableName}.price", 'LIKE', "%{$search_price}%");
                });
            }
            
            

           

            $logs = $logs->orderBy($tableName . '.created_at', 'DESC')->paginate(10);
            // dd($logs);
            return view('log.product_price.step2', compact('logs','year','month','start_day','end_day','search_name','search_price'));

        } catch (\Exception $e) {
            // Handle exceptions, such as if the table doesn't exist
            return response()->json(['error' => 'Data not found or error in query'], 404);
        }


    }

    public function exportExcel(Request $request){
        $year = $request->year;
        $month = $request->month;
        $start_day = $request->start_day;
        $end_day = $request->end_day;
        $search_name = $request->search_name;
        $search_price = $request->search_price;

        if (!is_numeric($year) || !is_numeric($month) || strlen($year) != 4 || (int)$month < 1 || (int)$month > 12) {
            // Handle invalid input appropriately
            abort(400, "Invalid input.");
        }

        $tableName = "log_price_" . $year . "_" . str_pad($month, 2, '0', STR_PAD_LEFT);

        try {
            $logs = DB::table($tableName)->join('products', 'products.products_id', '=', "{$tableName}.products_id")
                                        ->join('products_plans', 'products_plans.products_plans_id', '=', "{$tableName}.products_plans_id")
                                        ->select(
                                            DB::raw("ROW_NUMBER() OVER (ORDER BY {$tableName}.id) AS sequence_number"), // Sequence number based on the original ID order
                                            'products.product_name', 
                                            DB::raw("CONCAT(products_plans.day, ' ', products_plans.name) AS product_plan"), 
                                            "{$tableName}.original_amount", 
                                            "{$tableName}.initial_price", 
                                            "{$tableName}.price", 
                                            DB::raw("DATE_FORMAT({$tableName}.created_at, '%d-%m-%Y') AS created_at")
                                        );

            if($start_day != null && $end_day != null){
                $startDate = sprintf('%s-%s-%s', $year, str_pad($month, 2, '0', STR_PAD_LEFT), str_pad($start_day, 2, '0', STR_PAD_LEFT));
                $endDate = sprintf('%s-%s-%s', $year, str_pad($month, 2, '0', STR_PAD_LEFT), str_pad($end_day, 2, '0', STR_PAD_LEFT));

                $logs = $logs->whereBetween($tableName . '.created_at', [$startDate, $endDate]);
            }

            if (!is_null($search_name)) {
                $logs = $logs->where(function($query) use ($search_name) {
                    $query->where('products.product_name', 'LIKE', '%' . $search_name . '%')
                          ->orWhere('products_plans.day', 'LIKE', '%' . $search_name . '%')
                          ->orWhere('products_plans.name', 'LIKE', '%' . $search_name . '%');
                });
            }

            if (!is_null($search_price)) {
                $logs = $logs->where(function($query) use ($search_price, $tableName) {
                    $query->where("{$tableName}.original_amount", 'LIKE', "%{$search_price}%")
                          ->orWhere("{$tableName}.initial_price", 'LIKE', "%{$search_price}%")
                          ->orWhere("{$tableName}.price", 'LIKE', "%{$search_price}%");
                });
            }

            $logs = $logs->get();
            return Excel::download(new ProductsExport($logs), 'products.xlsx');

        } catch (\Exception $e) {
            // Handle exceptions, such as if the table doesn't exist
            return response()->json(['error' => 'Data not found or error in query'], 404);
        }
    }
}
