<?php

namespace App\Http\Controllers;

use App\Models\AttributeTrip;
use App\Models\CityTrip;
use App\Models\Country;
use App\Models\HotelTrip;
use App\Models\ListProducts;
use App\Models\ModelTripPlanner;
use App\Models\ModelTripPlannerList;
use App\Models\ModelTripPlannerProduct;
use App\Models\NearbyPlacesOfHotel;
use App\Models\Products;
use App\Models\Products_Plans;
use App\Models\ProvinceTrip;
use App\Models\RegionTrip;
use App\Models\Tags;
use App\Models\TagsHotelTrip;
use App\Models\TagsTourismTrip;
use App\Models\TourismTrip;
use App\Models\TourismTripProduct;
use App\Models\TrainStationTrip;
use App\Models\ModelTripPlannerProductOther;
use App\Models\ModelTripPlannerPopularProduct;

use App\Models\TravelType;
use App\Models\TransportTrip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TripPlannerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function province_trip_dashboard(Request $request)
    {
        $search_province = $request->search_province;

        $query = ProvinceTrip::join('country', 'country.country_id', '=', 'province_trip.country_id')
            ->select('province_trip.*', 'country.country_name')
            ->orderBy('province_trip.created_at', 'DESC');

        // Search by province name
        if (!empty($search_province)) {
            $query->where('province_trip.province_trip_name', 'like', '%' . $search_province . '%');
        }

        $province_trip = $query->paginate(10)->appends(['search_province' => $search_province]);
        $count = $province_trip->total();

        return view('trip_planner.provincetrip.dashboard', compact('count', 'province_trip', 'search_province'));
    }

    public function province_trip_add(Request $request)
    {
        $country = Country::where('country_id', 113)->get();
        return view('trip_planner.provincetrip.add', compact('country'));
    }

    public function province_trip_edit($id, Request $request)
    {
        $country = Country::where('country_id', 113)->get();
        $province_trip = ProvinceTrip::find($id);

        return view('trip_planner.provincetrip.edit', compact('country', 'province_trip'));
    }

    public function post_province_trip_add(Request $request)
    {

        // Validate the request
        $validatedData = $request->validate([
            'country_id' => 'required|exists:country,country_id',
            'province_trip_name' => 'required|string|max:255',
            'province_trip_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp', // Adjust mime types and max size as needed
        ]);

        try {
            $imagePath = null;
            // Handle the file upload
            if ($request->hasFile('province_trip_image')) {
                $image = $request->file('province_trip_image');

                // Generate a hexadecimal name for the file
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $imageNameHex = bin2hex($originalName) . '.' . $image->getClientOriginalExtension();

                // Generate directory structure
                $directoryStructure = $this->mod_dri(time()); // Using current timestamp for uniqueness
                $imageDirectory = public_path('images/province_trips/' . $directoryStructure);

                // Create the directory if it doesn't exist
                if (!is_dir($imageDirectory)) {
                    mkdir($imageDirectory, 0777, true);
                }

                // Move the image to the generated directory
                $image->move($imageDirectory, $imageNameHex);
                $imagePath = 'images/province_trips/' . $directoryStructure . '/' . $imageNameHex;
            }

            // Create a new ProvinceTrip instance and save it to the database
            $insert = new ProvinceTrip();
            $insert->country_id = $request->country_id;
            $insert->province_trip_name = $request->province_trip_name;
            $insert->image_path = $imagePath; // Save the image path
            $insert->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function update_province_trip(Request $request)
    {
        $province_trip_id = $request->province_trip_id;
        $country_id = $request->country_id;
        $province_trip_name = $request->province_trip_name;

        try {
            $update = ProvinceTrip::find($province_trip_id);

            if (!$update) {
                return response()->json(['message' => 'Province trip not found'], 404);
            }

            $update->country_id = $country_id;
            $update->province_trip_name = $province_trip_name;

            // Handle the image upload if a new image is provided
            if ($request->hasFile('province_trip_image')) {
                // Delete the old image if it exists
                if ($update->image_path && file_exists(public_path($update->image_path))) {
                    unlink(public_path($update->image_path));
                }

                $image = $request->file('province_trip_image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/province_trips'), $imageName);
                $imagePath = 'images/province_trips/' . $imageName;

                $update->image_path = $imagePath; // Save the new image path
            }

            $update->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }


    public function deleteprovince_trip($id, Request $request)
    {
        try {
            $province_trip = ProvinceTrip::find($id);

            if (!$province_trip) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $province_trip->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function mod_dri($num_id)
    {
        $sub1 = $num_id % 16;
        $sub1_hex = sprintf("%02s", dechex($sub1));
        $sub2 = $num_id % 4096;
        $sub2_hex = sprintf("%03s", dechex($sub2));
        $sub3_hex = sprintf("%06s", dechex($num_id));
        $structure = strtoupper($sub1_hex) . "/" . strtoupper($sub2_hex) . "/" . strtoupper($sub3_hex);
        return $structure;
    }

    public function tourism_trip_dashboard(Request $request)
    {
        $search = $request->search;
        $province_search = $request->province_search;
        $city_search = $request->city_search;
        $type_search = $request->type_search;

        $query = TourismTrip::query()
            ->leftJoin('city_trip', 'tourism_trip.city_trip_id', '=', 'city_trip.city_trip_id')
            ->leftJoin('province_trip', 'city_trip.province_trip_id', '=', 'province_trip.province_trip_id')
            ->select(
                'tourism_trip.*',
                'city_trip.name as city_name',
                'province_trip.province_trip_name as province_name'
            );

        // Search by tourism name
        if (!empty($search)) {
            $query->where('tourism_trip.tourism_name', 'like', '%' . $search . '%');
        }

        // Search by province name
        if (!empty($province_search)) {
            $query->where('province_trip.province_trip_name', 'like', '%' . $province_search . '%');
        }

        // Search by city name
        if (!empty($city_search)) {
            $query->where('city_trip.name', 'like', '%' . $city_search . '%');
        }

        // Search by type
        if (!empty($type_search)) {
            $query->where('tourism_trip.type', '=', $type_search);
        }

        $tourism_trip = $query->paginate(10)->appends([
            'search' => $search,
            'province_search' => $province_search,
            'city_search' => $city_search,
            'type_search' => $type_search
        ]);

        $count = $tourism_trip->total();

        return view('trip_planner.tourismtrip.dashboard', compact('count', 'tourism_trip', 'search', 'province_search', 'city_search', 'type_search'));
    }


    public function tourism_trip_add(Request $request)
    {
        $city_trip = CityTrip::all();
        $attribute = AttributeTrip::all();

        $products_list = ListProducts::where('products_plans_id', 0)->get();


        return view('trip_planner.tourismtrip.add', compact('city_trip', 'attribute', 'products_list'));
    }

    public function tourism_trip_edit($id)
    {
        $city_trip = CityTrip::all();
        $tourism_trip = TourismTrip::findOrFail($id);
        $products_list = ListProducts::where('products_plans_id', 0)->get();


        $tags_tourism_trip = DB::table('tags_tourism_trip')
            ->join('tags', 'tags.tags_id', '=', 'tags_tourism_trip.tags_id')
            ->where('tags_tourism_trip.tourism_trip_id', $tourism_trip->tourism_trip_id)
            ->pluck('tags.name');

        $tourism_trip_product_data = TourismTripProduct::where('tourism_trip_id', $id)->get();

        // ดึงข้อมูล list_products_id ที่ไม่เป็น null
        $tourism_trip_product = $tourism_trip_product_data
            ->whereNotNull('list_products_id')
            ->pluck('list_products_id')
            ->all();

        // ดึงข้อมูล list_travel_products_id ที่ไม่เป็น null
        $tourism_trip_travel_product = $tourism_trip_product_data
            ->whereNotNull('list_travel_products_id')
            ->pluck('list_travel_products_id')
            ->all();

        return view('trip_planner.tourismtrip.edit', compact('city_trip', 'tourism_trip', 'tags_tourism_trip', 'tourism_trip_product', 'tourism_trip_travel_product', 'products_list'));
    }

    public function post_tourism_trip_add(Request $request)
    {
        $validatedData = $request->validate([
            'city_trip_id' => 'required',
            'tourism_name' => 'required|string|max:255|unique:tourism_trip,tourism_name',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            // Use array to validate multiple files - only WebP allowed
            'tourism_trips_image_1280.*' => 'nullable|image|mimes:webp|max:2048', // For multiple images
            'tourism_trips_image_450.*' => 'nullable|image|mimes:webp|max:2048', // For multiple images
            'tags' => 'nullable|string', // Tags will be sent as a JSON string
            'detail' => 'nullable|string',
            'category' => 'required|in:station,place,restaurant',

        ]);

        try {
            // Insert tourism trip data
            $insert = new TourismTrip();
            $insert->city_trip_id = $request->city_trip_id;
            $insert->tourism_name = $request->tourism_name;
            $insert->tourism_detail = $request->tourism_detail;
            $insert->latitude = $request->latitude;
            $insert->longitude = $request->longitude;
            $insert->minPrice = $request->minPrice;
            $insert->maxPrice = $request->maxPrice;
            $insert->detail = $request->detail;
            $insert->type = $request->category;
            $insert->no_train_passing = $request->no_train_passing;
            $insert->save();

            // Handle tags
            if ($request->tags) {
                $tags = json_decode($request->tags, true);
                foreach ($tags as $tag) {
                    // Check if tag exists or create it
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    $tagsTourism = new TagsTourismTrip();
                    $tagsTourism->tourism_trip_id = $insert->tourism_trip_id;
                    $tagsTourism->tags_id = $existingTag->tags_id;
                    $tagsTourism->save();
                }
            }
            // ดึงข้อมูลจากฟอร์ม (จะได้ค่าจาก input('products') และ input('travel_products') มา)
$products = json_decode($request->input('products')); // ค่าจาก input('products')
$travelProducts = json_decode($request->input('travel_products')); // ค่าจาก input('travel_products')

// ตรวจสอบว่า $products และ $travelProducts มีค่า
if ($products || $travelProducts) {
    // ตรวจสอบว่า จำนวนของทั้งสองอาเรย์เท่ากันหรือไม่
    $maxCount = max(count($products ?: []), count($travelProducts ?: []));

    for ($i = 0; $i < $maxCount; $i++) {
        // ดึงค่าจาก products และ travelProducts ตามลำดับ
        $productId = isset($products[$i]) ? $products[$i] : null;
        $travelProductId = isset($travelProducts[$i]) ? $travelProducts[$i] : null;

        // บันทึกเฉพาะเมื่อมีข้อมูลอย่างน้อยหนึ่งค่า
        if ($productId || $travelProductId) {
            $tripProduct = new TourismTripProduct();
            $tripProduct->tourism_trip_id = $insert->tourism_trip_id;
            $tripProduct->list_products_id = $productId;
            $tripProduct->list_travel_products_id = $travelProductId;
            $tripProduct->save();
        }
    }
}


            // Handle image uploads for both images
        $image1280Paths = [];
        $image450Paths = [];

        // Handle the 1280x480 images
        if ($request->hasFile('tourism_trips_image_1280')) {
            $images1280 = $request->file('tourism_trips_image_1280');
            foreach ($images1280 as $image1280) {
                $image1280Name = $this->getHexFileName($image1280);
                $directoryStructure1280 = $this->mod_dri($insert->tourism_trip_id);
                $path = 'tourism_trips/' . $directoryStructure1280 . '/tourism_trips_image_1280/' . $image1280Name;

                // Store using Laravel Storage
                Storage::disk('public')->put($path, file_get_contents($image1280));
                $image1280Paths[] = 'storage/' . $path;
            }
        }

        // Handle the 450x450 images
        if ($request->hasFile('tourism_trips_image_450')) {
            $images450 = $request->file('tourism_trips_image_450');
            foreach ($images450 as $image450) {
                $image450Name = $this->getHexFileName($image450);
                $directoryStructure450 = $this->mod_dri($insert->tourism_trip_id);
                $path = 'tourism_trips/' . $directoryStructure450 . '/tourism_trips_image_450/' . $image450Name;

                // Store using Laravel Storage
                Storage::disk('public')->put($path, file_get_contents($image450));
                $image450Paths[] = 'storage/' . $path;
            }
        }

        // Update paths for both image arrays
        $insert->image_path = json_encode($image1280Paths);  // Store all 1280 images in JSON format
        $insert->image_path_450 = json_encode($image450Paths); // Store all 450 images in JSON format
        $insert->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    // Helper function to get hex name for images
    protected function getHexFileName($image)
    {
        $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
        return bin2hex($originalName) . '.' . $image->getClientOriginalExtension();
    }

    public function update_tourism_trip(Request $request)
    {
        $validatedData = $request->validate([
            'city_trip_id' => 'required',
            // 'tourism_name' => 'required|string|max:255|unique:tourism_trip,tourism_name,' . $request->tourism_trip_id . ',tourism_trip_id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'category' => 'required|in:station,place,restaurant',
            'tourism_trips_image_1280' => 'nullable|image|mimes:webp|max:2048', // Only WebP allowed
            'tourism_trips_image_450' => 'nullable|image|mimes:webp|max:2048', // Only WebP allowed
            'tags' => 'nullable|string', // Tags are sent as JSON string
            'detail' => 'nullable|string'
        ]);

        try {
            $tourism_trip_id = $request->tourism_trip_id;
            $update = TourismTrip::find($tourism_trip_id);

            $update->city_trip_id = $request->city_trip_id;
            $update->tourism_name = $request->tourism_name;
            $update->tourism_detail = $request->tourism_detail;
            $update->latitude = $request->latitude;
            $update->longitude = $request->longitude;
            $update->minPrice = $request->minPrice;
            $update->maxPrice = $request->maxPrice;
            $update->detail = $request->detail;
            $update->type = $request->category;
            $update->no_train_passing = $request->no_train_passing;

            // Handle 1280x480 image upload
            if ($request->hasFile('tourism_trips_image_1280')) {
                // Delete the old image if it exists
                if ($update->image_path && Storage::disk('public')->exists(str_replace('storage/', '', $update->image_path))) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $update->image_path));
                }

                $image1280 = $request->file('tourism_trips_image_1280');
                $image1280NameHex = bin2hex(pathinfo($image1280->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $image1280->getClientOriginalExtension();
                $directoryStructure1280 = $this->mod_dri($tourism_trip_id);
                $path = 'tourism_trips/' . $directoryStructure1280 . '/tourism_trips_image_1280/' . $image1280NameHex;

                // Store using Laravel Storage
                Storage::disk('public')->put($path, file_get_contents($image1280));
                $image1280Path = 'storage/' . $path;

                $update->image_path = $image1280Path;
            }

            // Handle 450x450 image upload
            if ($request->hasFile('tourism_trips_image_450')) {
                // Delete the old image if it exists
                if ($update->image_path_450 && Storage::disk('public')->exists(str_replace('storage/', '', $update->image_path_450))) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $update->image_path_450));
                }

                $image450 = $request->file('tourism_trips_image_450');
                $image450NameHex = bin2hex(pathinfo($image450->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $image450->getClientOriginalExtension();
                $directoryStructure450 = $this->mod_dri($tourism_trip_id);
                $path = 'tourism_trips/' . $directoryStructure450 . '/tourism_trips_image_450/' . $image450NameHex;

                // Store using Laravel Storage
                Storage::disk('public')->put($path, file_get_contents($image450));
                $image450Path = 'storage/' . $path;

                $update->image_path_450 = $image450Path;
            }

            $update->save();

            // Handle tags
            if ($request->tags) {
                $tags = json_decode($request->tags, true);

                // Delete old tags
                TagsTourismTrip::where('tourism_trip_id', $tourism_trip_id)->delete();

                // Insert new tags
                foreach ($tags as $tagName) {
                    $tag = Tags::firstOrCreate(['name' => $tagName]);

                    TagsTourismTrip::create([
                        'tourism_trip_id' => $tourism_trip_id,
                        'tags_id' => $tag->tags_id,
                    ]);
                }
            }

            // Handle products - Update existing records instead of delete and recreate
            if ($request->products || $request->travel_products) {
                $products = json_decode($request->products, true) ?: [];
                $travelProducts = json_decode($request->travel_products, true) ?: [];

                // ตรวจสอบว่า $products และ $travelProducts มีค่า
                if (!empty($products) || !empty($travelProducts)) {
                    // ลบข้อมูลเดิมทั้งหมดก่อน
                    TourismTripProduct::where('tourism_trip_id', $tourism_trip_id)->delete();

                    // ตรวจสอบว่า จำนวนของทั้งสองอาเรย์เท่ากันหรือไม่
                    $maxCount = max(count($products), count($travelProducts));

                    for ($i = 0; $i < $maxCount; $i++) {
                        // ดึงค่าจาก products และ travelProducts ตามลำดับ
                        $productId = isset($products[$i]) ? $products[$i] : null;
                        $travelProductId = isset($travelProducts[$i]) ? $travelProducts[$i] : null;

                        // บันทึกเฉพาะเมื่อมีข้อมูลอย่างน้อยหนึ่งค่า
                        if ($productId || $travelProductId) {
                            $tripProduct = new TourismTripProduct();
                            $tripProduct->tourism_trip_id = $tourism_trip_id;
                            $tripProduct->list_products_id = $productId;
                            $tripProduct->list_travel_products_id = $travelProductId;
                            $tripProduct->save();
                        }
                    }
                } else {
                    // ถ้าไม่มีข้อมูลใหม่ ให้ลบข้อมูลเดิมทั้งหมด
                    TourismTripProduct::where('tourism_trip_id', $tourism_trip_id)->delete();
                }
            }

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }




    public function deletetourism_trip($id, Request $request)
    {
        try {
            $tourism_trips = TourismTrip::find($id);

            if (!$tourism_trips) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $tourism_trips->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function city_trip_dashboard(Request $request)
    {
        $search_name = $request->search_name;
        $search_province = $request->search_province;

        $query = CityTrip::join('province_trip', 'province_trip.province_trip_id', '=', 'city_trip.province_trip_id')
            ->select('city_trip.*', 'province_trip.province_trip_name')
            ->orderBy('city_trip.created_at', 'DESC');

        // Search by city name
        if (!empty($search_name)) {
            $query->where('city_trip.name', 'like', '%' . $search_name . '%');
        }

        // Search by province name
        if (!empty($search_province)) {
            $query->where('province_trip.province_trip_name', 'like', '%' . $search_province . '%');
        }

        $city_trip = $query->paginate(10)->appends([
            'search_name' => $search_name,
            'search_province' => $search_province
        ]);

        $count = $city_trip->total();

        return view("trip_planner.city_trip.dashboard", compact('count', 'city_trip', 'search_name', 'search_province'));
    }

    public function city_trip_add(Request $request)
    {
        $province_trip = ProvinceTrip::all();
        return view("trip_planner.city_trip.add", compact("province_trip"));
    }

    public function post_city_trip_add(Request $request)
    {
        $validatedData = $request->validate([
            'province_trip_id' => 'required',
            'city_trip_name' => 'required|string|max:255|unique:city_trip,name', // Ensure unique city_trip_name
        ]);

        try {
            $insert = new CityTrip();
            $insert->province_trip_id = $request->province_trip_id;
            $insert->name = $request->city_trip_name;
            $insert->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function city_trip_edit($id, Request $request)
    {
        $province_trip = ProvinceTrip::all();
        $city_trip = CityTrip::find($id);

        return view("trip_planner.city_trip.edit", compact("province_trip", 'city_trip'));
    }

    public function update_post_city_trip(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'province_trip_id' => 'required', // Ensure province_trip_id exists
            'city_trip_name' => 'required|string|max:255|unique:city_trip,name,' . $request->city_trip_id . ',city_trip_id',
        ]);

        try {
            // Find the existing CityTrip by ID
            $cityTrip = CityTrip::find($request->city_trip_id);
            // Update the record with the new data
            $cityTrip->province_trip_id = $request->province_trip_id;
            $cityTrip->name = $request->city_trip_name;
            // Save the updated record
            $cityTrip->save();

            // Return a success response
            return response()->json(['message' => 'successfully updated']);
        } catch (\Exception $e) {
            // Return an error response with the exception message
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function deletecity_trip($id, Request $request)
    {
        try {
            $city_trip = CityTrip::find($id);

            if (!$city_trip) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $city_trip->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }


    public function attribute_trip_dashboard(Request $request)
    {
        $count = AttributeTrip::count();

        $attribute_trip = AttributeTrip::orderby('created_at', 'DESC')->paginate(10);

        return view("trip_planner.attribute_trip.dashboard", compact('count', 'attribute_trip'));
    }

    public function attribute_trip(Request $request)
    {
        $data = [];
        $status = $request->status;

        if (empty($status)) {
            return redirect()->route('attribute_trip_dashboard');
        }

        if ($status == "add") {
            $data = array(
                'attribute_trip_id' => '',
                'name' => '',
                'status' => $request->status,
                'route' => 'post_attribute_trip_add'
            );
        }

        if ($status == "edit") {
            $attribute = AttributeTrip::find($request->attribute_trip_id);
            $data = array(
                'attribute_trip_id' => $request->attribute_trip_id,
                'name' => $attribute->name,
                'status' => $request->status,
                'route' => 'post_attribute_trip_edit'
            );
        }

        return view('trip_planner.attribute_trip.attribute_trip', compact('data'));
    }

    public function post_attribute_trip_add(Request $request)
    {
        $validatedData = $request->validate([
            'attribute_trip_name' => 'required|string|max:255|unique:attribute_trip,name',
        ]);

        try {
            $insert = new AttributeTrip();
            $insert->name = $request->attribute_trip_name;
            $insert->save();

            // Return a success response
            return response()->json(['message' => 'Attribute added successfully']);
        } catch (\Exception $e) {
            // Return an error response with the exception message
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function post_attribute_trip_edit(Request $request)
    {
        $validatedData = $request->validate([
            'attribute_trip_id' => 'required', // Ensure province_trip_id exists
            'attribute_trip_name' => 'required|string|max:255|unique:attribute_trip,name,' . $request->attribute_trip_id . ',attribute_trip_id',
        ]);

        try {
            $update = AttributeTrip::find($request->attribute_trip_id);
            $update->name = $request->attribute_trip_name;
            $update->save();

            // Return a success response
            return response()->json(['message' => 'successfully updated']);
        } catch (\Exception $e) {
            // Return an error response with the exception message
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }


    public function deleteattribute_trip($id, Request $request)
    {
        try {
            $attribute = AttributeTrip::find($id);

            if (!$attribute) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $attribute->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function hotel_trip_dashboard(Request $request)
    {
        $count = HotelTrip::count();
        $hotel_trip = HotelTrip::join('city_trip', 'city_trip.city_trip_id', '=', 'hotel_trip.city_trip_id')
            ->select('hotel_trip.*', 'city_trip.name');

        $hotel_trip = $hotel_trip->paginate(10);

        return view('trip_planner.hotel_trip.dashbord', compact('count', 'hotel_trip'));
    }

    public function hotel_trip_add(Request $request)
    {
        $city_trip = CityTrip::all();
        $tourism_trip = TourismTrip::all();

        return view('trip_planner.hotel_trip.add', compact('city_trip', 'tourism_trip'));
    }

    public function hotel_trip_edit($id, Request $request)
    {
        $city_trip = CityTrip::all();
        $tourism_trip = TourismTrip::all();
        $hotel_trip = HotelTrip::find($id);

        $nearby_places_of_hotel = NearbyPlacesOfHotel::where('hotel_trip_id', $id)->get();
        $nearby_places_of_hotel = $nearby_places_of_hotel->pluck('tourism_trip_id')->all();

        $tags_hotel_trip = DB::table('tags_hotel_trip')
            ->join('tags', 'tags.tags_id', '=', 'tags_hotel_trip.tags_id')
            ->where('tags_hotel_trip.hotel_trip_id', $hotel_trip->hotel_trip_id)
            ->pluck('tags.name');

        return view('trip_planner.hotel_trip.edit', compact('city_trip', 'tourism_trip', 'hotel_trip', 'tags_hotel_trip', 'nearby_places_of_hotel'));
    }

    public function post_hotel_trip_add(Request $request)
    {
        $validatedData = $request->validate([
            'city_trip_id' => 'required|integer',
            'hotel_name' => 'required|string|max:255',
            'latitude' => 'required|numeric|regex:/^\d+(\.\d{1,7})?$/', // Ensure up to 7 decimal places
            'longitude' => 'required|numeric|regex:/^\d+(\.\d{1,7})?$/', // Ensure up to 7 decimal places
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'required|date_format:H:i',
            'price_min' => 'required|numeric|min:0',
            'price_max' => 'required|numeric|min:0|gte:price_min',
            'hotel_trip_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Validate image file
        ]);

        try {


            $insert = new HotelTrip();
            $insert->city_trip_id = $request->city_trip_id;
            $insert->hotel_name = $request->hotel_name;
            $insert->latitude = $request->latitude;
            $insert->longitude = $request->longitude;
            $insert->check_in_time = $request->check_in_time;
            $insert->check_out_time = $request->check_out_time;
            $insert->price_start = $request->price_min;
            $insert->price_end = $request->price_max;
            $insert->cancellation_policy = $request->cancellation_policy;
            $insert->detail = $request->detail;
            $insert->save();

            if ($request->tags) {
                $tags = json_decode($request->tags, true);

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    $tags_hotel = new TagsHotelTrip();
                    $tags_hotel->hotel_trip_id = $insert->hotel_trip_id;
                    $tags_hotel->tags_id = $existingTag->tags_id;
                    $tags_hotel->save();
                }
            }

            if ($request->tourism_trip) {
                $tourism_trip = json_decode($request->tourism_trip, true);

                foreach ($tourism_trip as $item) {
                    $nearby_places_of_hotel = new NearbyPlacesOfHotel();
                    $nearby_places_of_hotel->hotel_trip_id = $insert->hotel_trip_id;
                    $nearby_places_of_hotel->tourism_trip_id = $item;
                    $nearby_places_of_hotel->save();
                }
            }

            $imagePath = null;
            if ($request->hasFile('hotel_trip_image')) {
                $image = $request->file('hotel_trip_image');
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $imageNameHex = bin2hex($originalName) . '.' . $image->getClientOriginalExtension();
                $directoryStructure = $this->mod_dri($insert->hotel_trip_id);
                $imageDirectory = public_path('images/hotel_trips/' . $directoryStructure);

                if (!is_dir($imageDirectory)) {
                    mkdir($imageDirectory, 0777, true);
                }

                $image->move($imageDirectory, $imageNameHex);
                $imagePath = 'images/hotel_trips/' . $directoryStructure . '/' . $imageNameHex;
            }

            $insert->image_path = $imagePath;
            $insert->save();



            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function update_hotel_trip(Request $request)
    {
        $validatedData = $request->validate([
            'city_trip_id' => 'required|integer',
            'hotel_name' => 'required|string|max:255',
            'latitude' => 'required|numeric|regex:/^\d+(\.\d{1,7})?$/', // Ensure up to 7 decimal places
            'longitude' => 'required|numeric|regex:/^\d+(\.\d{1,7})?$/', // Ensure up to 7 decimal places
            'price_min' => 'required|numeric|min:0',
            'price_max' => 'required|numeric|min:0|gte:price_min',
            'hotel_trip_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Validate image file
        ]);

        try {

            $hotel_trip_id = $request->hotel_trip_id;

            $update = HotelTrip::find($hotel_trip_id);
            $update->city_trip_id = $request->city_trip_id;
            $update->hotel_name = $request->hotel_name;
            $update->latitude = $request->latitude;
            $update->longitude = $request->longitude;
            $update->check_in_time = $request->check_in_time;
            $update->check_out_time = $request->check_out_time;
            $update->price_start = $request->price_min;
            $update->price_end = $request->price_max;
            $update->cancellation_policy = $request->cancellation_policy;
            $update->detail = $request->detail;
            $update->save();

            if ($request->tags) {
                $tags = json_decode($request->tags, true);

                TagsHotelTrip::where('hotel_trip_id', $hotel_trip_id)->delete();

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    $tags_hotel = new TagsHotelTrip();
                    $tags_hotel->hotel_trip_id = $hotel_trip_id;
                    $tags_hotel->tags_id = $existingTag->tags_id;
                    $tags_hotel->save();
                }
            }

            if ($request->tourism_trip) {
                $tourism_trip = json_decode($request->tourism_trip, true);

                NearbyPlacesOfHotel::where('hotel_trip_id', $hotel_trip_id)->delete();

                foreach ($tourism_trip as $item) {
                    $nearby_places_of_hotel = new NearbyPlacesOfHotel();
                    $nearby_places_of_hotel->hotel_trip_id = $hotel_trip_id;
                    $nearby_places_of_hotel->tourism_trip_id = $item;
                    $nearby_places_of_hotel->save();
                }
            }

            $imagePath = null;
            if ($request->hasFile('hotel_trip_image')) {
                // Delete the old image if it exists
                if ($update->image_path && file_exists(public_path($update->image_path))) {
                    unlink(public_path($update->image_path));
                }

                $image = $request->file('hotel_trip_image');
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $imageNameHex = bin2hex($originalName) . '.' . $image->getClientOriginalExtension();
                $directoryStructure = $this->mod_dri($request->hotel_trip_id);
                $imageDirectory = public_path('images/hotel_trips/' . $directoryStructure);

                if (!is_dir($imageDirectory)) {
                    mkdir($imageDirectory, 0777, true);
                }

                $image->move($imageDirectory, $imageNameHex);
                $imagePath = 'images/hotel_trips/' . $directoryStructure . '/' . $imageNameHex;

                $update->image_path = $imagePath; // Save the new image path
                $update->save();
            }





            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function deletehotel_trip($id, Request $request)
    {
        try {
            $hotel_trip = HotelTrip::find($id);

            if (!$hotel_trip) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $hotel_trip->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function travel_type_dashboard(Request $request)
    {
        $count = TravelType::count();

        $travel_type = TravelType::query();

        $travel_type = $travel_type->paginate(10);


        return view('trip_planner.travel_type.dashboard', compact('count', 'travel_type'));
    }

    public function travel_type_add(Request $request)
    {
        return view('trip_planner.travel_type.add');
    }

    public function post_travel_type_add(Request $request)
    {
        $validatedData = $request->validate([
            'travel_type_name' => 'required|string|max:255|unique:travel_type,name',
        ]);

        try {
            $insert = new TravelType();
            $insert->name = $request->travel_type_name;
            $insert->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function travel_type_edit($id, Request $request)
    {
        $travel_type = TravelType::find($id);
        return view('trip_planner.travel_type.edit', compact('travel_type'));
    }

    public function post_travel_type_edit(Request $request)
    {
        try {
            $update = TravelType::find($request->travel_type_id);
            $update->name = $request->travel_type_name;
            $update->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function train_station_trip_dashboard(Request $request)
    {
        $count = TrainStationTrip::count();

        $train_station_trip = TrainStationTrip::join('travel_type', 'travel_type.travel_type_id', '=', 'train_station_trip.travel_type_id')
            ->join('city_trip', 'city_trip.city_trip_id', '=', 'train_station_trip.city_trip_id')
            ->select('train_station_trip.*', 'travel_type.name as travel_type_name', 'city_trip.name as city_trip_name');

        // Paginate the results
        $train_station_trip = $train_station_trip->paginate(10);

        return view('trip_planner.travel_station.dashboard', compact('count', 'train_station_trip'));
    }

    public function train_station_trip_add(Request $request)
    {
        $travel_type = TravelType::all();
        $city_trip = CityTrip::all();

        return view('trip_planner.travel_station.add', compact('travel_type', 'city_trip'));
    }

    public function post_train_station_trip_add(Request $request)
    {
        $validatedData = $request->validate([
            'train_station_trip_name' => 'required|string|max:255|unique:train_station_trip,name',
        ]);

        try {
            $insert = new TrainStationTrip();
            $insert->travel_type_id = $request->travel_type_id;
            $insert->city_trip_id = $request->city_trip_id;
            $insert->name = $request->train_station_trip_name;
            $insert->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function train_station_trip_edit($id, Request $request)
    {
        $travel_type = TravelType::all();
        $city_trip = CityTrip::all();
        $train_station_trip = TrainStationTrip::find($id);

        return view('trip_planner.travel_station.edit', compact('travel_type', 'city_trip', 'train_station_trip'));
    }

    public function post_train_station_trip_edit(Request $request)
    {
        $validatedData = $request->validate([
            'train_station_trip_name' => 'required|string|max:255|unique:train_station_trip,name,' . $request->train_station_trip_id . ',train_station_trip_id',
        ]);

        try {
            $update = TrainStationTrip::find($request->train_station_trip_id);
            $update->travel_type_id = $request->travel_type_id;
            $update->city_trip_id = $request->city_trip_id;
            $update->name = $request->train_station_trip_name;
            $update->latitude = $request->latitude;
            $update->longitude = $request->longitude;

            $update->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function deletetrain_station_trip($id)
    {
        try {
            $train_station_trip = TrainStationTrip::find($id);

            if (!$train_station_trip) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $train_station_trip->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }
    public function transport_trip_dashboard(Request $request)
    {
        $count = TransportTrip::count();

        $transport_trip = TransportTrip::query();

        $transport_trip = $transport_trip->paginate(10);


        return view('trip_planner.transport_trip.dashboard', compact('count', 'transport_trip'));
    }
    public function transport_trip_add(Request $request)
    {
        return view('trip_planner.transport_trip.add');
    }

    public function post_transport_trip_add(Request $request)
    {
        $validatedData = $request->validate([
            'transport_trip_name' => 'required|string|max:255|unique:transport_trip,name',
        ]);

        try {
            $insert = new TransportTrip();
            $insert->name = $request->transport_trip_name;
            $insert->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }
    public function transport_trip_edit($id, Request $request)
    {
        $transport_trip = TransportTrip::find($id);
        return view('trip_planner.transport_trip.edit', compact('transport_trip'));
    }

    public function post_transport_trip_edit(Request $request)
    {
        try {
            $update = TransportTrip::find($request->transport_trip_id);
            $update->name = $request->transport_trip_name;
            $update->save();

            return response()->json(['message' => 'successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }
    public function deletetransport_trip($id)
    {
        try {
            $transport_trip = TransportTrip::find($id);

            if (!$transport_trip) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $transport_trip->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function trip_planner_model_dashboard(Request $request)
    {
        $count = ModelTripPlanner::count();
        $modeltripplanner = ModelTripPlanner::join('province_trip', 'province_trip.province_trip_id', '=', 'model_trip_planner.province_trip_id');
        $modeltripplanner = $modeltripplanner->paginate(10);

        // dd($modeltripplanner);
        return view('trip_planner.trip_planner_model.dashbord', compact('count', 'modeltripplanner'));
    }

    public function trip_planner_model_add(Request $request)
    {
        $province_trip = ProvinceTrip::orderBy('province_trip_name', 'asc')->get();
        ;
        $hotel_trip = HotelTrip::all();
        $tourism_trip = TourismTrip::orderBy('tourism_name', 'asc')->get();
        $product_trip = Products::whereNotIn('source', ['airalo', 'vacay'])->where('status', 1)->orderBy('product_name', 'asc')->get();
        $transport_trip = TransportTrip::orderBy('name', 'asc')->get();
        $product_trip_other = Products::whereIn('source', ['airalo', 'vacay'])->where('status', 1)->orderBy('product_name', 'asc')->get();

        // dd($product);
        return view('trip_planner.trip_planner_model.add', compact('province_trip', 'hotel_trip', 'tourism_trip', 'product_trip', 'transport_trip', 'product_trip_other'));
    }

    public function post_trip_planner_model_add(Request $request)
    {
        $request->validate([
            'province_trip_id' => 'required|integer',
            // 'number_count' => 'required|integer',
            'number_day' => 'required|integer|max:60',
            'budget' => 'required|integer',
        ]);

        try {
            // Create the TripPlanner model
            $tripPlanner = new ModelTripPlanner();
            $tripPlanner->province_trip_id = $request->input('province_trip_id');
            // $tripPlanner->number_count = $request->input('number_count');
            $tripPlanner->number_day = $request->input('number_day');
            $tripPlanner->budget = $request->input('budget');
            $tripPlanner->number_child = $request->input('number_child');
            $tripPlanner->number_adult = $request->input('number_adult');
            $tripPlanner->save();

            $trips = json_decode($request->input('trips'), true);
            if (!empty($trips)) {
                foreach ($trips as $trip) {
                    if (!empty($trip['hotels'])) {
                        foreach ($trip['hotels'] as $hotel) {
                            $tripDetail = new ModelTripPlannerList();
                            $tripDetail->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                            $tripDetail->day = $trip['day'];
                            $tripDetail->hotel_trip_id = $hotel['hotelId']; // Assuming this is the ID from the hotels table
                            $tripDetail->hotel_start_time = $hotel['startTime'];
                            $tripDetail->hotel_end_time = $hotel['endTime'];
                            $tripDetail->save();
                        }
                    }

                    if (!empty($trip['places'])) {
                        foreach ($trip['places'] as $place) {
                            $tripDetail = new ModelTripPlannerList();
                            $tripDetail->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                            $tripDetail->day = $trip['day'];
                            $tripDetail->tourism_trip_id = $place['placeId']; // Assuming this is the ID from the places table
                            $tripDetail->tourism_trip_start_time = $place['startTime'];
                            $tripDetail->tourism_trip_end_time = $place['endTime'];
                            $tripDetail->save();
                        }
                    }

                    if (!empty($trip['transports'])) {
                        foreach ($trip['transports'] as $transport) {
                            $tripDetail = new ModelTripPlannerList();
                            $tripDetail->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                            $tripDetail->day = $trip['day'];
                            $tripDetail->transport_trip_id = $transport['transportId']; // Assuming this is the ID from the transports table
                            $tripDetail->transport_trip_start_time = $transport['startTime'];
                            $tripDetail->transport_trip_end_time = $transport['endTime'];
                            $tripDetail->save();
                        }
                    }
                }
            }


            if ($request->has('recommendedProducts')) {
                $recommendedProducts = json_decode($request->input('recommendedProducts'), true); // ใช้ recommendedProducts
                foreach ($recommendedProducts as $product) {
                    $productPlan = new ModelTripPlannerPopularProduct();
                    $productPlan->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                    $productPlan->products_id = $product['productId'];
                    $productPlan->products_plans_id = $product['planId'];
                    $productPlan->save();
                }
            }


            if ($request->has('products')) {
                $products = json_decode($request->input('products'), true);
                foreach ($products as $product) {
                    $productPlan = new ModelTripPlannerProduct();
                    $productPlan->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                    $productPlan->products_id = $product['productId'];
                    $productPlan->products_plans_id = $product['planId'];
                    $productPlan->save();
                }
            }

            // if ($request->input('product_trip_other_id')) {
            //     $product_trip_other = new ModelTripPlannerProductOther();
            //     $product_trip_other->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
            //     $product_trip_other->products_id = $request->input('product_trip_other_id');
            //     $product_trip_other->products_plans_id = $request->input('product_trip_other_plan_id');
            //     $product_trip_other->save();

            // }

            return response()->json(['message' => 'Trip Planner Model created successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while creating the Trip Planner Model.'], 500);
        }
    }

    public function deletetrip_planner_model($id)
    {
        try {
            $modeltripplanner = ModelTripPlanner::find($id);
            if (!$modeltripplanner) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $modeltripplanner->delete();
            $model_trip_planner_list = ModelTripPlannerList::where('model_trip_planner_id', $id)->delete();
            $model_trip_planner_product = ModelTripPlannerProduct::where('model_trip_planner_id', $id)->delete();
            $model_trip_planner_product_other = ModelTripPlannerProductOther::where('model_trip_planner_id', $id)->delete();


            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function trip_planner_model_edit($id)
    {
        $modeltripplanner = ModelTripPlanner::find($id);
        $model_trip_planner_list = ModelTripPlannerList::where('model_trip_planner_id', $id)->get();
        $model_trip_planner_product = ModelTripPlannerProduct::where('model_trip_planner_id', $id)->get();
        $model_trip_planner_popular_product = ModelTripPlannerPopularProduct::where('model_trip_planner_id', $id)->get();


        // dd($products_other_id);

        // Fetch related data for dropdowns
        $province_trip = ProvinceTrip::orderBy('province_trip_name', 'asc')->get();
        ;
        $hotel_trip = HotelTrip::all();
        $tourism_trip = TourismTrip::orderBy('tourism_name', 'asc')->get();
        $product_trip = Products::whereNotIn('source', ['airalo', 'vacay'])->where('status', 1)->orderBy('product_name', 'asc')->get();
        $transport_trip = TransportTrip::orderBy('name', 'asc')->get();
        $product_plans = Products_Plans::all();
        $product_trip_other = Products::whereIn('source', ['airalo', 'vacay'])->where('status', 1)->orderBy('product_name', 'asc')->get();


        $days = [];
        if (!$model_trip_planner_list->isEmpty()) {
            foreach ($model_trip_planner_list as $trip) {
                // Check and add type based on the trip id
                if (isset($trip->hotel_trip_id) && !is_null($trip->hotel_trip_id)) {
                    $trip->type = "โรงเเรม";
                } elseif (isset($trip->tourism_trip_id) && !is_null($trip->tourism_trip_id)) {
                    $trip->type = "สถานที่";
                } elseif (isset($trip->transport_trip_id) && !is_null($trip->transport_trip_id)) {
                    $trip->type = "การเดินทาง";
                }

                // จัดเก็บข้อมูลของแต่ละ trip ลงในอาร์เรย์ตามวัน
                $days[$trip->day][] = $trip;
            }

            // Debugging output to check the contents of $days, grouped by day with types
            // dd($days);
        }
        // dd($model_trip_planner_product);

        return view('trip_planner.trip_planner_model.edit', compact(
            'modeltripplanner',
            'model_trip_planner_list',
            'model_trip_planner_popular_product',
            'model_trip_planner_product',
            'province_trip',
            'hotel_trip',
            'tourism_trip',
            'transport_trip',
            'product_trip',
            'product_plans',
            'days',
        ));
    }

    public function post_trip_planner_model_edit(Request $request)
    {
        $request->validate([
            'province_trip_id' => 'required|integer',
            'number_day' => 'required|integer|max:60',
            'budget' => 'required|integer',
        ]);

        try {
            // Update Trip Planner Model
            $tripPlanner = ModelTripPlanner::find($request->model_trip_planner_id);
            $tripPlanner->province_trip_id = $request->input('province_trip_id');
            $tripPlanner->number_day = $request->input('number_day');
            $tripPlanner->budget = $request->input('budget');
            $tripPlanner->number_child = $request->input('number_child');
            $tripPlanner->number_adult = $request->input('number_adult');
            $tripPlanner->save();

            // Handle trips
            $trips = json_decode($request->input('trips'), true);
            ModelTripPlannerList::where('model_trip_planner_id', $request->model_trip_planner_id)->delete();
            if (!empty($trips)) {
                foreach ($trips as $trip) {
                    if (!empty($trip['hotels'])) {
                        foreach ($trip['hotels'] as $hotel) {
                            $tripDetail = new ModelTripPlannerList();
                            $tripDetail->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                            $tripDetail->day = $trip['day'];
                            $tripDetail->hotel_trip_id = $hotel['hotelId'];
                            $tripDetail->hotel_start_time = $hotel['startTime'];
                            $tripDetail->hotel_end_time = $hotel['endTime'];
                            $tripDetail->save();
                        }
                    }

                    if (!empty($trip['places'])) {
                        foreach ($trip['places'] as $place) {
                            $tripDetail = new ModelTripPlannerList();
                            $tripDetail->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                            $tripDetail->day = $trip['day'];
                            $tripDetail->tourism_trip_id = $place['placeId'];
                            $tripDetail->tourism_trip_start_time = $place['startTime'];
                            $tripDetail->tourism_trip_end_time = $place['endTime'];
                            $tripDetail->save();
                        }
                    }

                    if (!empty($trip['transports'])) {
                        foreach ($trip['transports'] as $transport) {
                            $tripDetail = new ModelTripPlannerList();
                            $tripDetail->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                            $tripDetail->day = $trip['day'];
                            $tripDetail->transport_trip_id = $transport['transportId'];
                            $tripDetail->transport_trip_start_time = $transport['startTime'];
                            $tripDetail->transport_trip_end_time = $transport['endTime'];
                            $tripDetail->save();
                        }
                    }
                }
            }

            // Handle popular products
            ModelTripPlannerPopularProduct::where('model_trip_planner_id', $request->model_trip_planner_id)->delete();

            if ($request->has('recommendedProducts')) {
                $recommendedProducts = json_decode($request->input('recommendedProducts'), true);
                if (is_array($recommendedProducts)) {
                    foreach ($recommendedProducts as $recommendedProduct) {
                        $popularProductPlan = new ModelTripPlannerPopularProduct();
                        $popularProductPlan->model_trip_planner_id = $request->model_trip_planner_id;
                        $popularProductPlan->products_id = $recommendedProduct['productId'];
                        $popularProductPlan->products_plans_id = $recommendedProduct['planId'];
                        $popularProductPlan->save();
                    }
                }
            }

            // Handle regular products
            ModelTripPlannerProduct::where('model_trip_planner_id', $request->model_trip_planner_id)->delete();
            if ($request->has('products')) {
                $products = json_decode($request->input('products'), true);
                foreach ($products as $product) {
                    $productPlan = new ModelTripPlannerProduct();
                    $productPlan->model_trip_planner_id = $tripPlanner->model_trip_planner_id;
                    $productPlan->products_id = $product['productId'];
                    $productPlan->products_plans_id = $product['planId'];
                    $productPlan->save();
                }
            }

            return response()->json(['message' => 'Trip Planner Model updated successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while updating the Trip Planner Model.'], 500);
        }
    }


    public function region_trip_dashboard(Request $request)
    {
        $count = RegionTrip::count();
        $region_trip = RegionTrip::join('country', 'country.country_id', '=', 'region_trip.country_id')->select('region_trip.*', 'country.country_name');
        $region_trip = $region_trip->orderby('created_at', 'DESC')->paginate(10);

        return view('trip_planner.region_trip.dashborad', compact('count', 'region_trip'));
    }


    public function trip_planner_model_esim_dashboard(Request $request)
    {
        // Use paginate() instead of all() to enable pagination
        $tripPlannerData = ModelTripPlannerProductOther::join("products", "products.products_id", "=", "model_trip_planner_product_other.products_id")
            ->join("products_plans", "products_plans.products_plans_id", "=", "model_trip_planner_product_other.products_plans_id")
            ->select(
                'model_trip_planner_product_other.*',
                'products.product_name as product_name',
                'products_plans.name as plan_name',
                'products_plans.day as plan_day'
            )
            ->whereNull('model_trip_planner_product_other.deleted_at')
            ->orderBy('day', 'ASC')
            ->paginate(10); // 10 items per page

        // Pass data to the view
        return view('trip_planner.esim.dashboard', [
            'tripPlannerData' => $tripPlannerData,
        ]);
    }

    public function trip_planner_model_esim_add()
    {
        // Filter products where source is "airalo" or "vacay"
        $products = Products::where('source', 'vacay')
            ->where([
                ['status', '=', 1],
                ['status_confirm', '=', 1]
            ])
            ->get();

        // Get all products_id from the filtered products
        $productIds = $products->pluck('products_id');

        // Filter product plans where products_id matches the filtered products
        $productPlans = Products_Plans::whereIn('products_id', $productIds)->get();

        return view('trip_planner.esim.add', compact('products', 'productPlans'));
    }

    public function trip_planner_store_esim(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'day' => 'required|integer|min:1',
            'products_id' => 'required|exists:products,products_id',
            'products_plans_id' => 'required|exists:products_plans,products_plans_id',
        ]);

        try {
            // Create a new eSIM record
            $esim = new ModelTripPlannerProductOther();
            $esim->day = $request->input('day');
            $esim->products_id = $request->input('products_id');
            $esim->products_plans_id = $request->input('products_plans_id');
            $esim->save();

            // Redirect with success message
            return redirect()->route('trip_planner_model_esim_dashboard')->with('success', 'eSIM added successfully.');
        } catch (\Exception $e) {
            // Redirect with error message
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function trip_planner_model_esim_edit($id)
    {
        // Find the eSIM entry by ID
        $esim = ModelTripPlannerProductOther::findOrFail($id);

        // Fetch all products where the source is "airalo" or "vacay"
        $products = Products::whereIn('source', ['vacay'])
            ->where([
                ['status', '=', 1],
                ['status_confirm', '=', 1]
            ])
            ->get();

        // Fetch all product plans related to these products
        $productPlans = Products_Plans::whereIn('products_id', $products->pluck('products_id'))->get();

        return view('trip_planner.esim.edit', compact('esim', 'products', 'productPlans'));
    }

    public function trip_planner_model_esim_update(Request $request, $id)
    {
        $request->validate([
            'day' => 'required|integer|min:1',
            'products_id' => 'required|exists:products,products_id',
            'products_plans_id' => 'required|exists:products_plans,products_plans_id',
        ]);

        try {
            // Find the eSIM entry by ID
            $esim = ModelTripPlannerProductOther::findOrFail($id);

            // Update the eSIM entry
            $esim->day = $request->input('day');
            $esim->products_id = $request->input('products_id');
            $esim->products_plans_id = $request->input('products_plans_id');
            $esim->save();

            return redirect()->route('trip_planner_model_esim_dashboard')->with('success', 'eSIM updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the eSIM: ' . $e->getMessage());
        }
    }

    public function trip_planner_model_esim_delete($id)
    {
        try {
            // Find the record
            $esim = ModelTripPlannerProductOther::findOrFail($id);

            // Soft delete by updating the deleted_at column
            $esim->deleted_at = now();
            $esim->save();

            return response()->json(['message' => 'eSIM deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while deleting the eSIM.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

}
