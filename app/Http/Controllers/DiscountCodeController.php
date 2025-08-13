<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\GlobalModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Log;

use App\Models\DiscountCode;

class DiscountCodeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function discount_code_dashboard(Request $request)
    {   
        $search = $request->search;
        $discountCodes = DiscountCode::query();
        if ($search != null) {
            $discountCodes = $discountCodes->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            });
        }
        $count = $discountCodes->count();
        $discountCodes = $discountCodes->paginate(10);

        return view('discount_code.dashboard', compact('discountCodes','count', 'search'));
    }

    public function store_discount_code(Request $request)
    {
        try {
            // Validate incoming data
            $validated = $request->validate([
                'name' => 'required|string',
                'image' => 'required|image|mimes:webp',
                'link' => 'required|string',
            ]);

            // Create the discount code
            $discountCode = new DiscountCode;
            $discountCode->name = $validated['name'];
            // $discountCode->image = $validated['image'] ? $request->file('image')->store('discount_images') : null;
            $discountCode->link = $validated['link'];
            $discountCode->save();

            if ($request->hasFile('image')) {
                $api = new ApiController();
                $result_encrype_folder_name = $api->mod_dri($discountCode->discount_code_id);

                $file = $request->file('image');
                $filename = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $imageDirectory = 'images/discount_codes/' . $result_encrype_folder_name . '/';
                if (!file_exists(public_path($imageDirectory))) {
                    mkdir(public_path($imageDirectory), 0777, true);
                }
                $file->move(public_path($imageDirectory), $filename);
                $imagePath = $imageDirectory . $filename;
                if ($discountCode->image && file_exists(public_path($discountCode->image))) {
                    unlink(public_path($discountCode->image)); // Delete old image
                }
                $discountCode->update([
                    'image' => $imagePath,
                ]);
            }

            return redirect()->route('discount_code_dashboard')->with('success', 'Discount code added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('discount_code_dashboard')->with('error', 'Error due to' . $e->getMessage());
        }
    }

    public function update_discount_code(Request $request)
    {
        try {
            // Validate incoming data
            $validated = $request->validate([
                'name' => 'required|string',
                'edit_image' => 'nullable|image|mimes:webp',
                'link' => 'required|string',
            ]);

            // Find the discount code to update
            $discountCode = DiscountCode::findOrFail($request->discount_code_id);
            $discountCode->name = $validated['name'];
            $discountCode->link = $validated['link'];

            // Update the image if a new one is uploaded
            if ($request->hasFile('edit_image')) {
                $api = new ApiController();
                $result_encrype_folder_name = $api->mod_dri($discountCode->discount_code_id);

                $file = $request->file('edit_image');
                $filename = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $imageDirectory = 'images/discount_codes/' . $result_encrype_folder_name . '/';
                if (!file_exists(public_path($imageDirectory))) {
                    mkdir(public_path($imageDirectory), 0777, true);
                }
                $file->move(public_path($imageDirectory), $filename);
                $imagePath = $imageDirectory . $filename;
                if ($discountCode->image && file_exists(public_path($discountCode->image))) {
                    unlink(public_path($discountCode->image)); // Delete old image
                }
                $discountCode->update([
                    'image' => $imagePath,
                ]);
            }

            $discountCode->save();

            return redirect()->route('discount_code_dashboard')->with('success', 'Discount code updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('discount_code_dashboard')->with('error', 'Error due to' . $e->getMessage());
        }
    }


    public function delete_discount_code($id)
    {
        $discountCode = DiscountCode::findOrFail($id);

        // Delete image if it exists
        if ($discountCode->image && file_exists(public_path($discountCode->image))) {
            unlink(public_path($discountCode->image));
        }

        $discountCode->delete();

        return redirect()->route('discount_code_dashboard')->with('success', 'Discount code deleted successfully!');
    }

}
