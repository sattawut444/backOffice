<?php

namespace App\Http\Controllers;

use App\Models\GroupProduct;
use Illuminate\Http\Request;

class GroupProductionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboardGroupProduct(Request $request){
        $group_product = GroupProduct::paginate(10);

        return view('GroupProduct.dashboard', compact('group_product'));
    }

    public function addGroupProduct(){
        return view('GroupProduct.addgroupproduct');
    }

    public function post_addGroupProduct(Request $request){
        try {
            $namegroupproduct = $request->namegroupproduct;
            $discount = $request->discount;

            $groupinsert = New GroupProduct();
            $groupinsert->name = $namegroupproduct;
            $groupinsert->discount = $discount;
            $groupinsert->save();

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }

    public function editGroupProduct($id, Request $request){
        $group_product = GroupProduct::find($id);

        // dd($group_product);
        return view('GroupProduct.editgroupproduct' , compact('group_product'));
    }

    public function post_editGroupProduct(Request $request){
        try {
            $group_product_id = $request->group_product_id;
            $namegroupproduct = $request->namegroupproduct;
            $discount = $request->discount;

            $groupinsert = GroupProduct::find($group_product_id);
            $groupinsert->group_product_id = $group_product_id;
            $groupinsert->name = $namegroupproduct;
            $groupinsert->discount = $discount;
            $groupinsert->save();

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
}
