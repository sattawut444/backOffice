<?php

namespace App\Http\Controllers;

use App\Models\MainCategories;
use App\Models\Products;
use App\Models\ProductsMainCategories;
use App\Models\MainSubCategories0;
use Illuminate\Http\Request;

class MainCategoriesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function maincategories_dashboard(){
        $count = MainCategories::count();
        $maincategories = MainCategories::orderby('created_at', 'DESC')->paginate(10);
        $maincategories0 = MainSubCategories0::orderby('created_at','DESC')->get();
        return view('setting.maincaregories.dashboard' ,compact('count','maincategories', 'maincategories0'));
    }

    public function maincategories_add(){
        return view('setting.maincaregories.add');
    }

    public function post_maincategories_add(Request $request){
        $name_maincategories = $request->name_maincategories;
        $discount = $request->discount;

        $save = new MainCategories();
        $save->name = $name_maincategories;
        $save->discount = $discount;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function maincategories_edit($id, Request $request ){
        $maincategories = MainCategories::find($id);
        $productsMainCategories = ProductsMainCategories::where('main_categories_id', $id)->pluck('products_id')->toArray();
        $products = Products::whereIn('products_id', $productsMainCategories)->get();
        // dd($products);

        return view('setting.maincaregories.edit', compact('maincategories','products'));
    }

    public function post_maincategories_edit(Request $request){
        $main_categories_id = $request->main_categories_id;
        $name_maincategories = $request->name_maincategories;
        $discount = $request->discount;

        $productslist = json_decode($request->productslist, true);


        $save = MainCategories::find($main_categories_id);
        $save->name = $name_maincategories;
        $save->discount = $discount;
        $save->save();

        foreach ($productslist as $product) {
            $productMainCategory = ProductsMainCategories::where('products_id', $product['products_id'])
                                                        ->where('main_categories_id', $main_categories_id)
                                                        ->first();
            
            if ($productMainCategory) {
                $productMainCategory->discount = $product['discount'];
                $productMainCategory->save();
            }
        }

        return response()->json(['message' => 'successfully']);
    }

    public function delete_maincategories($id, Request $request){
        $main_categories = MainCategories::find($id);
        $main_categories->delete();
        
        return response()->json(['message' => __('Delete_successfully')], 200);
    }

}
