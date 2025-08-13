<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\MainCategories;
use App\Models\MainSubCategories0;
use App\Models\MainSubCategories1;
use App\Models\MainSubCategories2;
use App\Models\MainSubCategories3;
use App\Models\MainSubCategories4;
use App\Models\MainSubCategories5;
use App\Models\ProvinceTrip;
use App\Models\TourismTrip;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function post_mainsubcategories_dashboard0_add(Request $request){
        $save = new MainSubCategories0();
        $save->name = $request->name;
        $save->main_categories_id = $request->main_categories_id;
        $save->save();

        return response()->json([
            'message' => 'successfully',
            'data'=> $save
        ]);
    }

    public function post_mainsubcategories_dashboard0_delete($id, Request $request){
        $main_categories = MainSubCategories0::find($id);
        $main_categories->delete();

        return response()->json(['message' => 'Subcategory deleted successfully'], 200);
    }

    public function post_mainsubcategories_dashboard0_edit(Request $request)
    {
        // Try to find the record with the given ID
        $save = MainSubCategories0::find($request->main_sub_categories0_id);

        // Check if the record was found
        if ($save === null) {
            return response()->json(['message' => 'Subcategory not found'], 404);
        }

        // Update the name if the record exists
        $save->name = $request->name;
        $save->save();

        return response()->json(['message' => 'Successfully updated']);
    }

    




    public function mainsubcategories_dashboard1()
    {
        $count = MainSubCategories1::count();
        $mainsubcategories = MainSubCategories1::orderby('created_at', 'DESC')->paginate(10);
        return view('setting.mainsubcaregories1.dashboard', compact('count', 'mainsubcategories'));
    }

    public function mainsubcategories_dashboard1_add()
    {
        $main_categories = MainCategories::all();

        return view('setting.mainsubcaregories1.add', compact('main_categories'));
    }

    public function post_mainsubcategories_dashboard1_add(Request $request)
    {
        $name_maincategories = $request->name_maincategories;

        $save = new MainSubCategories1();
        $save->name = $name_maincategories;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function mainsubcategories_dashboard1_edit($id, Request $request)
    {
        $mainsubcategories = MainSubCategories1::find($id);
        $main_categories = MainCategories::all();

        return view('setting.mainsubcaregories1.edit', compact('mainsubcategories', 'main_categories'));
    }

    public function post_mainsubcategories_dashboard1_edit(Request $request)
    {
        $main_categories_id = $request->main_categories_id;
        $name_maincategories = $request->name_maincategories;


        $save = MainSubCategories1::find($main_categories_id);
        $save->name = $name_maincategories;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function delete_mainsubcategories_dashboard1($id, Request $request)
    {
        $main_categories = MainSubCategories1::find($id);
        $main_categories->delete();

        return response()->json(['message' => __('Delete_successfully')], 200);
    }

    public function mainsubcategories_dashboard2()
    {
        $count = MainSubCategories2::count();
        $mainsubcategories = MainSubCategories2::orderby('created_at', 'DESC')->paginate(10);
        return view('setting.mainsubcaregories2.dashboard', compact('count', 'mainsubcategories'));
    }

    public function mainsubcategories_dashboard2_add()
    {
        $main_categories1 = MainSubCategories1::all();

        return view('setting.mainsubcaregories2.add', compact('main_categories1'));
    }

    public function post_mainsubcategories_dashboard2_add(Request $request)
    {
        $name_maincategories = $request->name_maincategories;
        $main_categories1 = $request->main_categories1;



        $save = new MainSubCategories2();
        $save->main_sub_categories1_id = $main_categories1;
        $save->name = $name_maincategories;

        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function mainsubcategories_dashboard2_edit($id, Request $request)
    {
        $mainsubcategories = MainSubCategories2::find($id);
        $main_categories1 = MainSubCategories1::all();


        return view('setting.mainsubcaregories2.edit', compact('mainsubcategories', 'main_categories1'));
    }

    public function post_mainsubcategories_dashboard2_edit(Request $request)
    {
        $main_categories_id = $request->main_categories_id;
        $name_maincategories = $request->name_maincategories;
        $main_categories1 = $request->main_categories1;


        $save = MainSubCategories2::find($main_categories_id);
        $save->main_sub_categories1_id = $main_categories1;
        $save->name = $name_maincategories;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function delete_mainsubcategories_dashboard2($id, Request $request)
    {
        $main_categories = MainSubCategories2::find($id);
        $main_categories->delete();

        return response()->json(['message' => __('Delete_successfully')], 200);
    }

    public function mainsubcategories_dashboard3()
    {
        $count = MainSubCategories3::count();
        $mainsubcategories = MainSubCategories3::orderby('created_at', 'DESC')->paginate(10);
        return view('setting.mainsubcaregories3.dashboard', compact('count', 'mainsubcategories'));
    }

    public function mainsubcategories_dashboard3_add()
    {
        $main_categories1 = MainSubCategories1::all();

        return view('setting.mainsubcaregories3.add', compact('main_categories1'));
    }

    public function post_mainsubcategories_dashboard3_add(Request $request)
    {
        $name_maincategories = $request->name_maincategories;
        $main_categories1 = $request->main_categories1;


        $save = new MainSubCategories3();
        $save->name = $name_maincategories;
        $save->main_sub_categories1_id = $main_categories1;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function mainsubcategories_dashboard3_edit($id, Request $request)
    {
        $mainsubcategories = MainSubCategories3::find($id);
        $main_categories1 = MainSubCategories1::all();

        return view('setting.mainsubcaregories3.edit', compact('mainsubcategories', 'main_categories1'));
    }

    public function post_mainsubcategories_dashboard3_edit(Request $request)
    {
        $main_categories_id = $request->main_categories_id;
        $name_maincategories = $request->name_maincategories;
        $main_categories1 = $request->main_categories1;


        $save = MainSubCategories3::find($main_categories_id);
        $save->name = $name_maincategories;
        $save->main_sub_categories1_id = $main_categories1;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function delete_mainsubcategories_dashboard3($id, Request $request)
    {
        $main_categories = MainSubCategories3::find($id);
        $main_categories->delete();

        return response()->json(['message' => __('Delete_successfully')], 200);
    }

    public function mainsubcategories_dashboard4()
    {
        $count = MainSubCategories4::count();
        $mainsubcategories = MainSubCategories4::orderby('created_at', 'DESC')->paginate(10);
        return view('setting.mainsubcaregories4.dashboard', compact('count', 'mainsubcategories'));
    }

    public function mainsubcategories_dashboard4_add()
    {
        $main_categories1 = MainSubCategories1::all();
        return view('setting.mainsubcaregories4.add', compact('main_categories1'));
    }

    public function post_mainsubcategories_dashboard4_add(Request $request)
    {
        $name_maincategories = $request->name_maincategories;
        $main_categories1 = $request->main_categories1;

        $save = new MainSubCategories4();
        $save->name = $name_maincategories;
        $save->main_sub_categories1_id = $main_categories1;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function mainsubcategories_dashboard4_edit($id, Request $request)
    {
        $mainsubcategories = MainSubCategories4::find($id);
        $main_categories1 = MainSubCategories1::all();
        return view('setting.mainsubcaregories4.edit', compact('mainsubcategories', 'main_categories1'));
    }

    public function post_mainsubcategories_dashboard4_edit(Request $request)
    {
        $main_categories_id = $request->main_categories_id;
        $name_maincategories = $request->name_maincategories;
        $main_categories1 = $request->main_categories1;


        $save = MainSubCategories4::find($main_categories_id);
        $save->name = $name_maincategories;
        $save->main_sub_categories1_id = $main_categories1;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function delete_mainsubcategories_dashboard4($id, Request $request)
    {
        $main_categories = MainSubCategories4::find($id);
        $main_categories->delete();

        return response()->json(['message' => __('Delete_successfully')], 200);
    }

    public function country_dashboard(Request $request)
    {
        // นับจำนวนประเทศที่มี country_id เท่ากับ 113
        $count = Country::where('country_id', 113)->count();

        // ค้นหาประเทศที่มี country_id = 113, จัดเรียงตาม created_at, และแบ่งหน้า
        $country = Country::where('country_id', 113)
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        return view('setting.country.dashboard', compact('count', 'country'));
    }

    public function country_add(Request $request)
    {
        $country = Country::where('country_id', 113)->get();
        return view('setting.country.add', compact('country'));
    }

    public function country_edit($id, Request $request)
    {
        $countrys = Country::where('country_id', 113)->get();
        $country = Country::find($id);
        // dd($country);

        return view('setting.country.edit', compact('country', 'countrys'));
    }

    public function post_country_add(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'country_id' => 'required|exists:country,country_id',
            'country_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp', // Adjust mime types and max size as needed
            'country_image450' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp', // Adjust mime types and max size as needed
        ]);

        try {
            $imagePath1280 = null;
            $imagePath450 = null;

            // Handle the 1280x480 image upload
            if ($request->hasFile('country_image')) {
                $image = $request->file('country_image');

                // Generate a hexadecimal name for the file
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $imageNameHex = bin2hex($originalName) . '.' . $image->getClientOriginalExtension();

                // Generate directory structure
                $directoryStructure = $this->mod_dri(time()); // Using current timestamp for uniqueness
                $imageDirectory = public_path('images/country/' . $directoryStructure);

                // Create the directory if it doesn't exist
                if (!is_dir($imageDirectory)) {
                    mkdir($imageDirectory, 0777, true);
                }

                // Move the image to the generated directory
                $image->move($imageDirectory, $imageNameHex);
                $imagePath1280 = 'images/country/' . $directoryStructure . '/' . $imageNameHex;
            }

            // Handle the 450x450 image upload
            if ($request->hasFile('country_image450')) {
                $image450 = $request->file('country_image450');

                // Generate a hexadecimal name for the file
                $originalName450 = pathinfo($image450->getClientOriginalName(), PATHINFO_FILENAME);
                $imageNameHex450 = bin2hex($originalName450) . '.' . $image450->getClientOriginalExtension();

                // Use the same directory structure for the second image
                if (!is_dir($imageDirectory)) {
                    mkdir($imageDirectory, 0777, true);
                }

                // Move the image to the generated directory
                $image450->move($imageDirectory, $imageNameHex450);
                $imagePath450 = 'images/country/image450/' . $directoryStructure . '/' . $imageNameHex450;
            }

            // Update or create the record in the Country model
            Country::updateOrCreate(
                ['country_id' => $request->country_id], // Condition to check if the country_id already exists
                [
                    'country_image' => $imagePath1280,  // Data to update for 1280x480 image
                    'country_image450' => $imagePath450 // Data to update for 450x450 image
                ]
            );

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }


    public function update_country(Request $request)
    {
        $country_id = $request->country_id;

        try {
            $update = Country::find($country_id);

            if (!$update) {
                return response()->json(['message' => 'Country not found'], 404);
            }

            $update->country_id = $country_id;

            // Handle the 1280x480 image upload if a new image is provided
            if ($request->hasFile('country_image')) {
                // Delete the old image if it exists
                if ($update->country_image && file_exists(public_path($update->country_image))) {
                    unlink(public_path($update->country_image));
                }

                $image = $request->file('country_image');
                $imageName = time() . '_1280x480.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/country'), $imageName);
                $country_image = 'images/country/' . $imageName;

                $update->country_image = $country_image; // Save the new 1280x480 image path
            }

            // Handle the 450x450 image upload if a new image is provided
            if ($request->hasFile('country_image450')) {
                // Delete the old image if it exists
                if ($update->country_image450 && file_exists(public_path($update->country_image450))) {
                    unlink(public_path($update->country_image450));
                }

                $image450 = $request->file('country_image450');
                $imageName450 = time() . '_450x450.' . $image450->getClientOriginalExtension();
                $image450->move(public_path('images/country'), $imageName450);
                $country_image450 = 'images/country/' . $imageName450;

                $update->country_image450 = $country_image450; // Save the new 450x450 image path
            }

            $update->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function mainsubcategories_dashboard5()
    {
        $count = MainSubCategories5::count();
        $mainsubcategories = MainSubCategories5::orderby('created_at', 'DESC')->paginate(10);
        return view('setting.mainsubcaregories5.dashboard', compact('count', 'mainsubcategories'));
    }

    public function mainsubcategories_dashboard5_add()
    {
        $main_categories1 = MainSubCategories1::all();
        return view('setting.mainsubcaregories5.add', compact('main_categories1'));
    }

    public function post_mainsubcategories_dashboard5_add(Request $request)
    {
        $name_maincategories = $request->name_maincategories;
        $main_categories1 = $request->main_categories1;

        $save = new MainSubCategories5();
        $save->name = $name_maincategories;
        $save->main_sub_categories1_id = $main_categories1;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function mainsubcategories_dashboard5_edit($id, Request $request)
    {
        $mainsubcategories = MainSubCategories5::find($id);
        $main_categories1 = MainSubCategories1::all();
        return view('setting.mainsubcaregories5.edit', compact('mainsubcategories', 'main_categories1'));
    }

    public function post_mainsubcategories_dashboard5_edit(Request $request)
    {
        $main_categories_id = $request->main_categories_id;
        $name_maincategories = $request->name_maincategories;
        $main_categories1 = $request->main_categories1;


        $save = MainSubCategories5::find($main_categories_id);
        $save->name = $name_maincategories;
        $save->main_sub_categories1_id = $main_categories1;
        $save->save();

        return response()->json(['message' => 'successfully']);
    }

    public function delete_mainsubcategories_dashboard5($id, Request $request)
    {
        $main_categories = MainSubCategories5::find($id);
        $main_categories->delete();

        return response()->json(['message' => __('Delete_successfully')], 200);
    }


    public  function mod_dri($num_id)
    {
        $sub1 = $num_id % 16;
        $sub1_hex = sprintf("%02s", dechex($sub1));
        $sub2 = $num_id % 4096;
        $sub2_hex = sprintf("%03s", dechex($sub2));
        $sub3_hex = sprintf("%06s", dechex($num_id));
        $structure = strtoupper($sub1_hex) . "/" . strtoupper($sub2_hex) . "/" . strtoupper($sub3_hex);
        return $structure;
    }
}
