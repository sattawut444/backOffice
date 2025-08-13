<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductCoverImg;
use App\Models\ProductPlansImg;

class ImageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * ลบรูปภาพ Cover
     */
    public function deleteCoverImage(Request $request)
    {
        try {
            $request->validate([
                'image_id' => 'required|integer'
            ]);

            $imageId = $request->image_id;
            $image = ProductCoverImg::where('product_cover_img_id', $imageId)->first();

            if (!$image) {
                return response()->json([
                    'message' => 'ไม่พบรูปภาพที่ต้องการลบ'
                ], 404);
            }

            // ลบไฟล์จาก storage
            $imagePath = str_replace('/storage/', '', $image->url_img);
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            // ลบข้อมูลจากฐานข้อมูล
            $image->delete();

            return response()->json([
                'message' => 'ลบรูปภาพสำเร็จ',
                'product_cover_img_id' => $imageId
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาดในการลบรูปภาพ',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ลบรูปภาพ Plans
     */
    public function deletePlanImage(Request $request)
    {
        try {
            $request->validate([
                'image_id' => 'required|integer'
            ]);

            $imageId = $request->image_id;
            $image = ProductPlansImg::where('products_plans_img_id', $imageId)->first();

            if (!$image) {
                return response()->json([
                    'message' => 'ไม่พบรูปภาพที่ต้องการลบ'
                ], 404);
            }

            // ลบไฟล์จาก storage
            $imagePath = str_replace('/storage/', '', $image->url_img);
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            // ลบข้อมูลจากฐานข้อมูล
            $image->delete();

            return response()->json([
                'message' => 'ลบรูปภาพสำเร็จ',
                'image_id' => $imageId
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาดในการลบรูปภาพ',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
