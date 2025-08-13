<?php

namespace App\Http\Controllers;

use App\Models\FormProduct;
use App\Models\Products;
use Illuminate\Http\Request;

class FormProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard_formproduct(){
        $formproduct = FormProduct::orderby('created_at', 'DESC')->paginate(10);

        return view('FormProduct.dashboard' , compact('formproduct'));
    }

    public function add_formproduct(Request $request){

        return view('FormProduct.add_formproduct' );
    }

    public function post_add_formproduct(Request $request){
        $name_formproduct = $request->name_formproduct;
        $type1 = $request->type1;
        $type2 = $request->type2;
        $type3 = $request->type3;
        $type4 = $request->type4;
        $type5 = $request->type5;
        $type6 = $request->type6;
        $type7 = $request->type7;
        $type8 = $request->type8;



        try {
            $insert = new FormProduct();
            $insert->name = $name_formproduct;
            $insert->type1 = $type1;
            $insert->type2 = $type2;
            $insert->type3 = $type3;
            $insert->type4 = $type4;
            $insert->type5 = $type5;
            $insert->type6 = $type6;
            $insert->type7 = $type7;
            $insert->type8 = $type8;
            $insert->save();

            return response()->json(['message' => 'Form submitted successfully']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }

    }

    public function edit_formproduct(Request $request,$id){
        $formproduct = FormProduct::find($id);

        return view('FormProduct.edit_formproduct' ,compact('formproduct'));

    }

    public function post_edit_formproduct(Request $request){
        $form_product_id = $request->form_product_id;
        $name_formproduct = $request->name_formproduct;
        $type1 = $request->type1;
        $type2 = $request->type2;
        $type3 = $request->type3;
        $type4 = $request->type4;
        $type5 = $request->type5;
        $type6 = $request->type6;
        $type7 = $request->type7;
        $type8 = $request->type8;



        try {
            $update = FormProduct::find($form_product_id);
            $update->name = $name_formproduct;
            $update->type1 = $type1;
            $update->type2 = $type2;
            $update->type3 = $type3;
            $update->type4 = $type4;
            $update->type5 = $type5;
            $update->type6 = $type6;
            $update->type7 = $type7;
            $update->type8 = $type8;
            $update->save();

            return response()->json(['message' => 'Form submitted successfully']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }

    }

    public function delete_formproduct($id){
        $FormProduct = FormProduct::find($id);
        $FormProduct->delete();
        
        return response()->json(['message' => __('Delete_successfully')], 200);
    }
    
    public function type_form_product(Request $request){
        $list = FormProduct::all();

        return view('FormProduct.type_form', compact('list'));

    }

    public function type_form_product_step2($id,Request $request){

        $check = Products::where("type_form_linktivity" , $id)->get();

        if ($check->isEmpty()) {
            return redirect()->route('type_form_product')->with('error', 'ไม่พบข้อมูล form product');
        }

        $list = Products::where("type_form_linktivity" , $id);
        $search = $request->search;

        if($search){
            $list = $list->where('product_name', 'like', '%' . $search . '%');
        }
        
        $list = $list->paginate(10);

        return view('FormProduct.type_form_step2', compact('list','id','search'));


    }
}
