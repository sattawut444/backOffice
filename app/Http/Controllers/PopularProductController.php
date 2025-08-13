<?php

namespace App\Http\Controllers;

use App\Models\PopularProduct;
use App\Models\Products;
use Illuminate\Http\Request;
use App\Models\TripPlanner;
use App\Models\GlobalModel;
use App\Models\PopularTrip;
use App\Models\PopularRecommendTrip;

class PopularProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function popular_products_dashboard(Request $request)
    {
        $popular_products = PopularProduct::join('products', 'popular_products.products_id', '=', 'products.products_id')->select('popular_products.*', 'products.*')->orderBy('popular_products.popular_product_id', 'desc')->paginate(10);
        $product = Products::where('status_popular', '!=', 1)->get();

        return view('popular_products.dashboard', compact('popular_products','product'));
    }

    public function deletepopular($id){
        $FormProduct = PopularProduct::find($id);
        $product = Products::find($FormProduct->products_id );
        $product->status_popular = 0;
        $product->save();

        $FormProduct->delete();

        return response()->json(['message' => __('Delete successfully')], 200);
    }

    public function post_popular_products_add(Request $request){
        $product_id = $request->product_name;

        $update = New PopularProduct();
        $update->products_id  = $product_id;
        $update->save();

        return response()->json(['message' => 'Form submitted successfully']);

    }

    public function popular_trip_dashboard(Request $request)
    {
        $GlobalModel = new GlobalModel();

        $list_month = $GlobalModel->list_month();
        $trip_planner = TripPlanner::all();
        $popular_trip = PopularTrip::join('trip_planner', 'trip_planner.trip_planner_id', '=' ,'popular_trip.trip_planner_id' )->orderBy('popular_trip.popular_trip_id', 'desc')->paginate(10);

        return view('popular_trip.dashboard', compact('trip_planner', 'list_month', 'popular_trip'));
    }

    public function popular_trip_add(Request $request)
    {
        $listmonth = $request->listmonth;
        $type_name = $request->type_name;
        $trip_planner_id = $request->trip_planner_id;

        $popular_trip = new PopularTrip();
        $popular_trip->month = $listmonth;
        $popular_trip->type_name = $type_name;
        $popular_trip->trip_planner_id = $trip_planner_id;
        $popular_trip->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function deletepopulartrip($id)
    {
        $popularTrip = PopularTrip::find($id);

        if (!$popularTrip) {
            return response()->json(['message' => 'แผนทริปยอดนิยม ไม่พบ!'], 404);
        }

        $popularTrip->delete();

        return response()->json(['message' => 'ลบแผนทริปยอดนิยม สำเร็จ!'], 200);
    }

    public function recommend_trip_dashboard(Request $request){
        $GlobalModel = new GlobalModel();

        $searchSectionTrip = $request->searchSectionTrip;
        $searchTrip = $request->searchTrip;


        $section_list = $GlobalModel->section_list();
        $trip_planner = TripPlanner::all();
        $popular_recommend = PopularRecommendTrip::join('trip_planner', 'trip_planner.trip_planner_id', '=' ,'popular_recommend_trip.trip_planner_id' );
        if (filled($searchSectionTrip)) {
            $popular_recommend = $popular_recommend->where('popular_recommend_trip.type_name', 'like', '%'.$searchSectionTrip.'%');
        }

        if (filled($searchTrip)) {
            $popular_recommend = $popular_recommend->where('trip_planner.trip_planner_id', $searchTrip);
        }

        $popular_recommend = $popular_recommend->orderBy('popular_recommend_trip.popular_recommend_trip_id', 'desc')->paginate(10);
        // dd($section_list);
        return view('popular_trip.recommend_dashboard' , compact('trip_planner', 'popular_recommend', 'section_list' , 'searchSectionTrip', 'searchTrip'));
    }

    public function recommend_trip_add(Request $request)
    {
        $section_name = $request->sectionlist;
        $trip_planner_id = $request->trip_planner_id;

        $popular_recommend = new PopularRecommendTrip();
        $popular_recommend->type_name = $section_name;
        $popular_recommend->trip_planner_id = $trip_planner_id;
        $popular_recommend->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function deleterecommendtrip($id)
    {
        $popularRecommendTrip = PopularRecommendTrip::find($id);

        if (!$popularRecommendTrip) {
            return response()->json(['message' => 'แผนทริปยอดนิยม ไม่พบ!'], 404);
        }

        $popularRecommendTrip->delete();

        return response()->json(['message' => 'ลบแผนทริปยอดนิยม สำเร็จ!'], 200);
    }


}
