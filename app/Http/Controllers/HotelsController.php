<?php

namespace App\Http\Controllers;
// Illuminate
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
// Excel
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
// Models
use App\Models\HoteOrder;
use App\Models\GlobalModel;

class HotelsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard_hotels(Request $request)
    {
        Log::info('Request Parameters', $request->all());
        $search = $request->search;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $latestIds = DB::table('hote_order')
            ->select(DB::raw('MAX(id) as id'))
            ->groupBy('order_id');
        $query1 = DB::table('hote_order as ho')
            ->joinSub($latestIds, 'latest', function ($join) {
            $join->on('ho.id', '=', 'latest.id');
            })
            ->join('order as o', 'ho.order_id', '=', 'o.order_id')
            ->join('users_hotel as uh', 'ho.hotel_id', '=', 'uh.hotel_id')
            ->join('order_traveler as ot', 'ho.order_id', '=', 'ot.order_id')
            ->select('ho.*','uh.hotel_name', 'ot.Installment_payment', 'o.status as order_status')
            ->where('ho.category', 'hotel')
            ->where('ho.status', 0)
            ->orderBy('ho.id', 'DESC');

        $results = $query1->get();
        $query = $query1;
        // ✅ เงื่อนไข filter วันที่
        if (!empty($start_date) && !empty($end_date)) {
            $query->whereBetween(DB::raw('DATE(ho.created_at)'), [$start_date, $end_date]);
        } elseif (!empty($start_date)) {
            $query->whereDate('ho.created_at', '=', $start_date);
        } elseif (!empty($end_date)) {
            $query->whereDate('ho.created_at', '=', $end_date);
        }
        // ✅ เงื่อนไขค้นหาข้อความ
        if (!empty($search)) {
            $query->where('o.number_order', 'like', '%' . $search . '%');
        }
        $data = $query->paginate(10);

        return view('hotel.dashboard_order', compact('search', 'data'));
    }

    public function cancel($id)
    {
        $order = HoteOrder::findOrFail($id);
        $order->status_confirm = 2; // หรือ 'ยกเลิก'
        $order->save();

        return response()->json(['success' => true]);
    }

    public function dashboard_hotels_order_room(Request $request, $order_id)
    {
        Log::info('order room request', [
            'order_id' => $order_id,
            'params' => $request->all(),
        ]);

        $query = DB::table('hote_order as ho')
            ->join('order as o', 'ho.order_id', '=', 'o.order_id')
            ->join('users_hotel as uh', 'ho.hotel_id', '=', 'uh.hotel_id')
            ->join('order_traveler as ot', 'ho.order_id', '=', 'ot.order_id')
            ->select('ho.*','uh.email as hotel_email', 'ot.Installment_payment', 'o.status as order_status')
            ->orderBy('ho.id', 'DESC');
        $query->where('ho.category', 'hotel')
            ->where('ho.status', 0)
            ->where('ho.order_id', $order_id);
        $data = $query->paginate(10);
        return view('hotel.dashboard_order_roomlist', compact('data'));
    }

    public function exportExcel(Request $request)
{
    $ids = explode(',', $request->ids);
    foreach ($ids as $id) {
        Log::info('ID: ' . $id);
    Log::info('Request exportExcel', $request->all());
    // ดึงข้อมูลตามเงื่อนไขที่ส่งมา
    $hotel_id = $id;
    $order = DB::table('hote_order as ho')
    ->where('ho.id', $hotel_id)
    ->select('ho.order_id')
    ->first();
    // Log::info('$order: ' . $order);
    if ($order) {
        $order_id = $order->order_id;
        // $query = DB::table('hote_order as ho')
        //     ->join('order as o', 'ho.order_id', '=', 'o.order_id')
        //     ->join('order_traveler as ot', 'ho.order_id', '=', 'ot.order_id')
        //     ->select('ho.*', 'ot.Installment_payment', 'o.status as order_status')
        //     ->orderBy('ho.id', 'DESC');
        // $query->where('ho.category', 'hotel')
        //     ->where('ho.status', 0)
        //     ->where('ho.order_id', $order_id);
        $query = DB::table('hote_order as ho')
            ->join('order as o', 'ho.order_id', '=', 'o.order_id')
            ->join('users_hotel as uh', 'ho.hotel_id', '=', 'uh.hotel_id')
            ->join('order_traveler as ot', 'ho.order_id', '=', 'ot.order_id')
            ->select(
                'ho.number_order',
                'uh.hotel_name',
                'ho.room_code',
                'ho.customer_name',
                'ho.room_name',
                'ho.category',
                'ho.email',
                'ho.phone_number',
                'ho.check_in',
                'ho.check_out',
                'ho.guests',
                'ho.price'
            )
            ->where('ho.category', 'hotel')
            ->where('ho.order_id', $order_id)
            ->orderBy('ho.id', 'DESC');

            $data = $query->get(); // หรือ paginate(10)
        } else {
            $data = collect(); // ถ้าไม่เจอข้อมูล
        }
    }

    // ส่งข้อมูลไปยัง export class (anonymous)
    return Excel::download(new class($data) implements FromCollection, WithHeadings {
        protected $orders;

        public function __construct($orders)
        {
            $this->orders = $orders;
        }

        public function collection()
        {
            return $this->orders;
        }

        public function headings(): array
        {
            return [
                'Number Order','Hotel Name', 'Room Code', 'Customer Name', 'Room Name',
                'Category', 'Email', 'Phone Number', 'Check In', 'Check Out','guests', 'Price'
            ];
        }
    }, 'hotel_orders_filtered.xlsx');
}

}
