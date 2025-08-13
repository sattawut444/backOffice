<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Pagination\LengthAwarePaginator;



class GalleryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $path = public_path('images/image_gallery');
        $files = File::allFiles($path);
        $images = [];
    
        // กรองไฟล์ตามเงื่อนไขที่กรอกเข้ามาในฟอร์มค้นหา
        foreach ($files as $file) {
            $fileName = $file->getFilename();
            $fileCreatedAt = $file->getMTime(); // เวลาที่ไฟล์ถูกสร้าง (timestamp)
    
            // ค้นหาตามชื่อรูปภาพ
            if ($request->has('search_name') && !empty($request->search_name)) {
                if (strpos(strtolower($fileName), strtolower($request->search_name)) === false) {
                    continue; // ข้ามไฟล์ถ้าไม่ตรงกับชื่อที่ค้นหา
                }
            }
    
            // ค้นหาตามวัน
            if ($request->has('search_date') && !empty($request->search_date)) {
                $searchDate = strtotime($request->search_date);
                if (date('Y-m-d', $fileCreatedAt) != date('Y-m-d', $searchDate)) {
                    continue; // ข้ามไฟล์ถ้าไม่ตรงกับวันที่
                }
            }
    
            // ค้นหาตามเดือน
            if ($request->has('search_month') && !empty($request->search_month)) {
                $searchMonth = strtotime($request->search_month);
                if (date('Y-m', $fileCreatedAt) != date('Y-m', $searchMonth)) {
                    continue; // ข้ามไฟล์ถ้าไม่ตรงกับเดือน
                }
            }
    
            // ค้นหาตามปี
            if ($request->has('search_year') && !empty($request->search_year)) {
                if (date('Y', $fileCreatedAt) != $request->search_year) {
                    continue; // ข้ามไฟล์ถ้าไม่ตรงกับปี
                }
            }
    
            // ถ้าไฟล์ผ่านทุกเงื่อนไขการค้นหา ให้นำไปเก็บใน array
            $images[] = asset('images/image_gallery/' . $fileName);
        }
    
        // Pagination settings
        $page = $request->input('page', 1);
        $perPage = 10;
        $offset = ($page * $perPage) - $perPage;
    
        // แปลง Array ของรูปภาพเป็น LengthAwarePaginator เพื่อรองรับ Pagination
        $paginatedImages = new LengthAwarePaginator(
            array_slice($images, $offset, $perPage, true),
            count($images),
            $perPage,
            $page,
            ['path' => $request->url()]
        );
    
        return view('gallery.index', compact('paginatedImages'));
    }
    // อัปโหลดรูปภาพ
    public function upload(Request $request)
    {
        $request->validate([
            'images.*' => 'required|mimes:webp'
        ], [
            'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/image_gallery'), $filename);
            }

            return redirect()->route('gallery.index')->with('success', 'Images uploaded successfully.');
        }

        return redirect()->back()->withErrors('Please upload at least one image.');
    }

    // ลบรูปภาพ
    public function delete($id)
    {
        $path = public_path('images/image_gallery/' . $id);

        if (File::exists($path)) {
            File::delete($path);
            return redirect()->route('gallery.index')->with('success', 'Image deleted successfully.');
        }

        return redirect()->route('gallery.index')->withErrors('Image not found.');
    }
}
