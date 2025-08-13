<?php

namespace App\Http\Controllers;

// Home page
use App\Models\BannerC2B;
use App\Models\DiscountCode;

use Illuminate\Http\Request;


class BannerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Operations
    public function add_banner_c2b(Request $request)
    {
        $insert = new BannerC2B();
        $insert->c2b_image = $request->c2b_image;
        $insert->c2b_image_mobile = $request->c2b_image_mobile;
        $insert->name = $request->name;
        $insert->save();

        return redirect()->back();
    }
    public function update_banner_c2b(Request $request)
    {
        // Directly get the input data without validation
        $id = $request->input('id');
        $c2b_image = $request->input('c2b_image');
        $c2b_image_mobile = $request->input('c2b_image_mobile');

        // Find the banner record by ID
        $banner = BannerC2B::find($id);

        // If banner not found, return an error response
        if (!$banner) {
            return response()->json(['message' => 'Banner not found'], 404);
        }
        $banner->c2b_image = $c2b_image;
        $banner->c2b_image_mobile = $c2b_image_mobile;
        $banner->save();
        return response()->json(['message' => 'Updated successfully']);
    }
    public function delete_banner_c2b($id)
    {
        $homepage_review = BannerC2B::find($id);
        $homepage_review->delete();

        return response()->json(['message' => 'Review deleted successfully!'], 200);
    }
    public function add_youtube_link_c2b(Request $request)
    {
        $insert = new BannerC2B();
        $insert->youtube_link = $request->youtube_link;
        $insert->name = $request->name;
        $insert->save();

        return redirect()->back();
    }
    public function update_youtube_link_c2b(Request $request)
    {
        // Directly get the input data without validation
        $id = $request->input('id');
        $youtube_link = $request->input('youtube_link');

        // Find the banner record by ID
        $banner = BannerC2B::find($id);

        // If banner not found, return an error response
        if (!$banner) {
            return response()->json(['message' => 'Banner not found'], 404);
        }
        $banner->youtube_link = $youtube_link;
        $banner->save();
        return response()->json(['message' => 'Updated successfully']);
    }
    public function add_youtube_embed_c2b(Request $request)
    {
        $insert = new BannerC2B();
        $insert->youtube_embed = $request->youtube_embed;
        $insert->name = $request->name;
        $insert->save();

        return redirect()->back();
    }
    public function update_youtube_embed_c2b(Request $request)
    {
        // Directly get the input data without validation
        $id = $request->input('id');
        $youtube_embed = $request->input('youtube_embed');

        // Find the banner record by ID
        $banner = BannerC2B::find($id);

        // If banner not found, return an error response
        if (!$banner) {
            return response()->json(['message' => 'Banner not found'], 404);
        }
        $banner->youtube_embed = $youtube_embed;
        $banner->save();
        return response()->json(['message' => 'Updated successfully']);
    }
    public function add_tiktok_id_c2b(Request $request)
    {
        $insert = new BannerC2B();
        $insert->tiktok_id = $request->tiktok_id;
        $insert->name = $request->name;
        $insert->save();

        return redirect()->back();
    }
    public function update_tiktok_id_c2b(Request $request)
    {
        // Directly get the input data without validation
        $id = $request->input('id');
        $tiktok_id = $request->input('tiktok_id');

        // Find the banner record by ID
        $banner = BannerC2B::find($id);

        // If banner not found, return an error response
        if (!$banner) {
            return response()->json(['message' => 'Banner not found'], 404);
        }
        $banner->tiktok_id = $tiktok_id;
        $banner->save();
        return response()->json(['message' => 'Updated successfully']);
    }
    public function add_item_c2b(Request $request)
    {
        $insert = new BannerC2B();
        $insert->item = $request->item;
        $insert->name = $request->name;
        $insert->save();

        return redirect()->back();
    }
    public function update_item_c2b(Request $request)
    {
        // Directly get the input data without validation
        $id = $request->input('id');
        $item = $request->input('item');


        
        // Find the banner record by ID
        $banner = BannerC2B::find($id);

        // If banner not found, return an error response
        if (!$banner) {
            return response()->json(['message' => 'Banner not found'. $id], 404);
        }
        $banner->item = $item;
        $banner->save();
        return response()->json(['message' => 'Updated successfully']);
    }

    //Main pages
    public function home_page_dashboard(Request $request)
    {
        return view('banner.homepage.dashboard');
    }
    public function travel_page_dashboard(Request $request)
    {
        return view('banner.travelpage.dashboard');
    }
    public function attraction_page_dashboard(Request $request)
    {
        return view('banner.attractionpage.dashboard');
    }
    public function promotion_page_dashboard(Request $request)
    {
        return view('banner.promotionpage.dashboard');
    }
    public function flashsale_page_dashboard(Request $request)
    {
        return view('banner.flashsalepage.dashboard');
    }
    public function coupon_page_dashboard(Request $request)
    {
        return view('banner.couponpage.dashboard');
    }
    public function onlinefair_page_dashboard(Request $request)
    {
        return view('banner.onlinefairpage.dashboard');
    }
    public function tripplanner_page_dashboard(Request $request)
    {
        return view('banner.tripplannerpage.dashboard');
    }

    //Sub pages
    public function home_page_dashboard_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'homepage-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.homepage.banner_1.dashboard', compact('banner_c2b'));
    }
    public function reorder_banner_by_id(Request $request)
    {
        foreach ($request->banners as $item) {
            BannerC2B::where('id', $item['current_id'])->update(['id' => $item['new_id']]);
        }
    
        $finalOrder = BannerC2B::orderBy('id')->get();
        $id = 1;
    
        foreach ($finalOrder as $banner) {
            BannerC2B::where('id', $banner->id)->update(['id' => $id]);
            $id++;
        }
    
        return response()->json(['success' => true]);
    }
    public function home_page_dashboard_banner_2(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'homepage-banner-2')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.homepage.banner_2.dashboard', compact('banner_c2b'));
    }
    public function home_page_dashboard_banner_promotions(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'homepage-banner-promotions')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.homepage.banner_promotions.dashboard', compact('banner_c2b'));
    }
    public function home_page_dashboard_banner_youtube_playlist(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'homepage-banner-youtube-playlist')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.homepage.banner_youtube_playlist.dashboard', compact('banner_c2b'));
    }

    public function home_page_dashboard_discounts(Request $request)
    {
        $banner_c2b = BannerC2B::where('banner_c2b.name', '=', 'homepage-banner-discounts')
            ->join("discount_codes", 'discount_codes.discount_code_id', '=', 'banner_c2b.item')
            ->select('banner_c2b.*','discount_codes.image','discount_codes.link','discount_codes.name as discount_code_name') // Alias the discount_codes.name column
            ->orderby('banner_c2b.id', 'ASC')
            ->get();

        $discount_codes = DiscountCode::all();

        return view('banner.homepage.discounts.dashboard', compact('banner_c2b', 'discount_codes'));
    }

    public function edit_home_page_dashboard_discounts($id)
    {
        $banner_c2b = BannerC2B::where('banner_c2b.id', '=', $id)
            ->join("discount_codes", 'discount_codes.discount_code_id', '=', 'banner_c2b.item')
            ->select('banner_c2b.*','discount_codes.image','discount_codes.link','discount_codes.name as discount_code_name') // Alias the discount_codes.name column
            ->orderby('banner_c2b.id', 'ASC')
            ->get();

        $discount_codes = DiscountCode::all();

        return view('banner.homepage.discounts.edit', compact('banner_c2b', 'discount_codes'));
    }

    public function travel_page_dashboard_train_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'travelpage-train-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.travelpage.train_banner_1.dashboard', compact('banner_c2b'));
    }
    public function travel_page_dashboard_ticket_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'travelpage-ticket-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.travelpage.ticket_banner_1.dashboard', compact('banner_c2b'));
    }
    public function travel_page_dashboard_ticket_banner_2(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'travelpage-ticket-banner-2')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.travelpage.ticket_banner_2.dashboard', compact('banner_c2b'));
    }
    public function travel_page_dashboard_banner_youtube_video(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'travelpage-banner-youtube-video')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.travelpage.banner_youtube_video.dashboard', compact('banner_c2b'));
    }
    public function travel_page_dashboard_train_usage_review_video(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'travelpage-train-usage-review-video')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.travelpage.train_usage_review_video.dashboard', compact('banner_c2b'));
    }
    public function attraction_page_dashboard_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'attractionpage-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.attractionpage.banner_1.dashboard', compact('banner_c2b'));
    }
    public function promotion_page_dashboard_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'promotionpage-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.promotionpage.banner_1.dashboard', compact('banner_c2b'));
    }
    public function promotion_page_dashboard_promotion(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'promotionpage-promotion')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.promotionpage.promotion.dashboard', compact('banner_c2b'));
    }
    public function flashsale_page_dashboard_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'flashsalepage-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.flashsalepage.banner_1.dashboard', compact('banner_c2b'));
    }
    public function coupon_page_dashboard_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'couponpage-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.couponpage.banner_1.dashboard', compact('banner_c2b'));
    }
    public function onlinefair_page_dashboard_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'onlinefairpage-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.onlinefairpage.banner_1.dashboard', compact('banner_c2b'));
    }
    public function tripplanner_page_dashboard_banner_1(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'tripplannerpage-banner-1')
            ->orderby('id', 'ASC')
            ->get();

        return view('banner.tripplannerpage.banner_1.dashboard', compact('banner_c2b'));
    }
    public function tripplanner_page_dashboard_banner_2(Request $request)
    {
        $banner_c2b = BannerC2B::where('name', '=', 'tripplannerpage-banner-2')
            ->orderby('created_at', 'DESC')
            ->get();

        return view('banner.tripplannerpage.banner_2.dashboard', compact('banner_c2b'));
    }
    

    // public function delete_home_banner_image($id)
    // {
    //     // Find the image by ID
    //     $image = BannerHomepage1::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

    // public function home_page_reviews(Request $request)
    // {
    //     // Fetch reviews with pagination
    //     $reviews = ProductReviews::join('users_applications', 'products_reviews.user_id', '=', 'users_applications.users_applications_id')
    //         ->leftJoin('homepage_products_reviews', 'products_reviews.products_reviews_id', '=', 'homepage_products_reviews.products_reviews_id')
    //         ->select('products_reviews.*', 'users_applications.*') // Select necessary columns
    //         ->whereNull('homepage_products_reviews.products_reviews_id')
    //         ->orderBy('products_reviews.created_at', 'DESC')
    //         ->paginate(10); // Use paginate here

    //     // Load related images and videos for each review
    //     foreach ($reviews as $review) {
    //         // Fetch images
    //         $review->images = ProductReviewsImages::where('products_reviews_id', $review->products_reviews_id)
    //             ->select('products_reviews_images.*')
    //             ->get();

    //         // If no images found, set an empty array
    //         if ($review->images->isEmpty()) {
    //             $review->images = [];
    //         }

    //         // Fetch videos
    //         $review->videos = ProductReviewsVideos::where('products_reviews_id', $review->products_reviews_id)
    //             ->select('products_reviews_videos.*')
    //             ->get();
    //     }

    //     $count = ProductReviews::leftJoin('homepage_products_reviews', 'products_reviews.products_reviews_id', '=', 'homepage_products_reviews.products_reviews_id')
    //         ->whereNull('homepage_products_reviews.products_reviews_id')
    //         ->count();

    //     // Pass reviews with images and videos to the view
    //     return view('banner.homepage.addReview', compact('reviews', 'count'));
    // }

    // public function add_home_page_reviews(Request $request)
    // {
    //     $save = new HomepageProductsReivews();
    //     $save->products_reviews_id = $request->products_reviews_id;
    //     $save->save();

    //     return response()->json([
    //         'message' => 'successfully',
    //     ]);
    // }

    // public function delete_home_page_reviews($id)
    // {
    //     // Find and delete the review
    //     $homepage_review = HomepageProductsReivews::find($id);
    //     $homepage_review->delete();

    //     return response()->json(['message' => 'Review deleted successfully!'], 200);
    // }


    // public function upload_home_page_videos_reviews(Request $request)
    // {
    //     // Save the tiktok_id to the database
    //     $save = new HomepageVideosReviews();
    //     $save->tiktok_id = $request->tiktok_id;
    //     $save->save();
    //     return response()->json(['message' => 'Upload videos successfully!'], 200);
    // }

    // public function delete_home_page_videos_reviews($id)
    // {
    //     // Find and delete the review video
    //     $video_review = HomepageVideosReviews::find($id);
    //     $video_review->delete();

    //     return response()->json(['message' => 'Review deleted successfully!'], 200);
    // }

    // public function update_home_page_videos_reviews(Request $request)
    // {
    //     $videoReview = HomepageVideosReviews::find(id: $request->homepage_videos_reviews_id);
    //     if (!$videoReview) {
    //         return response()->json(['message' => 'ไม่พบวิดีโอรีวิวที่ต้องการอัปเดต'], 404);
    //     }
    //     $videoReview->tiktok_id = $request->tiktok_id;
    //     $videoReview->save();

    //     return response()->json(['message' => 'อัปเดต TikTok URL ID สำเร็จ!'], 200);
    // }

    // public function upload_home_page_promotion_image(Request $request)
    // {
    //     $request->validate([
    //         'images.*' => 'required|mimes:webp',
    //         'link' => 'required|url' // Validate the link if it's required
    //     ], [
    //         'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น',
    //         'link.url' => 'กรุณาใส่ URL ที่ถูกต้อง'
    //     ]);

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $filename = time() . '_' . $file->getClientOriginalName();
    //             $imageDirectory = 'images/promotions/';

    //             $file->move(public_path($imageDirectory), $filename);
    //             $imagePath = $imageDirectory . $filename;

    //             // Insert the image path and link into the database
    //             $insert = new HomepagePromotions();
    //             $insert->image = $imagePath;
    //             $insert->link = $request->input('link'); // Save the link for each image
    //             $insert->save();
    //         }

    //         return redirect()->route('home_page_dashboard')->with('success', 'Images and link uploaded successfully.');
    //     }

    //     return redirect()->back()->withErrors('Please upload at least one image.');
    // }


    // public function delete_home_page_promotion_image($id)
    // {
    //     // Find the image by ID
    //     $image = HomepagePromotions::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

    // public function travel_page_dashboard(Request $request)
    // {
    //     $banner_image = TravelpageBannerImages::orderby('created_at', 'DESC')->get();
    //     $youtube_src_how_to_use = TravelpageHowToUse::orderby('created_at', 'DESC')->get();
    //     $videos_using_review = TravelpageUsingReviews::orderBy('created_at', 'DESC')->get();
    //     $banner_image_trainticket = TravelpageBannerImagesTrainticket::orderBy('created_at', 'DESC')->get();

    //     return view('banner.travelpage.dashboard', compact('banner_image', 'youtube_src_how_to_use', 'videos_using_review', 'banner_image_trainticket'));
    // }

    // public function upload_travel_page_banner_image(Request $request)
    // {
    //     $request->validate([
    //         'images.*' => 'required|mimes:webp'
    //     ], [
    //         'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น'
    //     ]);

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $filename = time() . '_' . $file->getClientOriginalName();
    //             $imageDirectory = 'images/banners/';

    //             $file->move(public_path($imageDirectory), $filename);
    //             $imagePath = $imageDirectory . $filename;

    //             // Insert the image path into the database
    //             $insert = new TravelpageBannerImages();
    //             $insert->image = $imagePath;
    //             $insert->save();
    //         }

    //         return redirect()->route('travel_page_dashboard')->with('success', 'Images uploaded successfully.');
    //     }


    //     return redirect()->back()->withErrors('Please upload at least one image.');
    // }

    // public function delete_travel_page_banner_image($id)
    // {
    //     // Find the image by ID
    //     $image = TravelpageBannerImages::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

    // public function add_travel_page_how_to_use(Request $request)
    // {
    //     // Save the youtube_src to the database
    //     $save = new TravelpageHowToUse();
    //     $save->youtube_src = $request->youtube_src;
    //     $save->save();
    //     return response()->json(['message' => 'Upload videos successfully!'], 200);
    // }

    // public function delete_travel_page_how_to_use($id)
    // {
    //     // Find and delete the review
    //     $TravelpageHowToUse = TravelpageHowToUse::find($id);
    //     $TravelpageHowToUse->delete();

    //     return response()->json(['message' => 'Youtube Src (<embed>) deleted successfully!'], 200);
    // }

    // public function upload_travel_page_video_using_reviews(Request $request)
    // {
    //     // Save the tiktok_id to the database
    //     $save = new TravelpageUsingReviews();
    //     $save->tiktok_id = $request->tiktok_id;
    //     $save->save();
    //     return response()->json(['message' => 'Upload videos successfully!'], 200);
    // }

    // public function update_travel_page_video_using_reviews(Request $request)
    // {
    //     $TravelpageUsingReviews = TravelpageUsingReviews::find(id: $request->travelpage_using_reviews_id);
    //     if (!$TravelpageUsingReviews) {
    //         return response()->json(['message' => 'ไม่พบวิดีโอรีวิวที่ต้องการอัปเดต'], 404);
    //     }
    //     $TravelpageUsingReviews->tiktok_id = $request->tiktok_id;
    //     $TravelpageUsingReviews->save();

    //     return response()->json(['message' => 'อัปเดต TikTok URL ID สำเร็จ!'], 200);
    // }

    // public function delete_travel_page_video_using_reviews($id)
    // {
    //     // Find and delete the review video
    //     $TravelpageUsingReviews = TravelpageUsingReviews::find($id);
    //     $TravelpageUsingReviews->delete();

    //     return response()->json(['message' => 'Review deleted successfully!'], 200);
    // }

    // public function upload_travel_page_banner_image_trainticket(Request $request)
    // {
    //     $request->validate([
    //         'images.*' => 'required|mimes:webp'
    //     ], [
    //         'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น'
    //     ]);

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $filename = time() . '_' . $file->getClientOriginalName();
    //             $imageDirectory = 'images/banners/';

    //             $file->move(public_path($imageDirectory), $filename);
    //             $imagePath = $imageDirectory . $filename;

    //             // Insert the image path into the database
    //             $insert = new TravelpageBannerImagesTrainticket();
    //             $insert->image = $imagePath;
    //             $insert->save();
    //         }

    //         return redirect()->route('travel_page_dashboard')->with('success', 'Images uploaded successfully.');
    //     }


    //     return redirect()->back()->withErrors('Please upload at least one image.');
    // }

    // public function delete_travel_page_banner_image_trainticket($id)
    // {
    //     // Find the image by ID
    //     $image = TravelpageBannerImagesTrainticket::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

    // public function attraction_page_dashboard(Request $request)
    // {
    //     $banner_image = AttractionpageBannerImages::orderby('created_at', 'DESC')->get();

    //     return view('banner.attractionpage.dashboard', compact('banner_image'));
    // }

    // public function upload_attraction_page_banner_image(Request $request)
    // {
    //     $request->validate([
    //         'images.*' => 'required|mimes:webp'
    //     ], [
    //         'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น'
    //     ]);

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $filename = time() . '_' . $file->getClientOriginalName();
    //             $imageDirectory = 'images/banners/';

    //             $file->move(public_path($imageDirectory), $filename);
    //             $imagePath = $imageDirectory . $filename;

    //             // Insert the image path into the database
    //             $insert = new AttractionpageBannerImages();
    //             $insert->image = $imagePath;
    //             $insert->save();
    //         }

    //         return redirect()->route('attraction_page_dashboard')->with('success', 'Images uploaded successfully.');
    //     }

    //     return redirect()->back()->withErrors('Please upload at least one image.');
    // }

    // public function delete_attraction_page_banner_image($id)
    // {
    //     // Find the image by ID
    //     $image = AttractionpageBannerImages::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

    // public function tripplanner_page_dashboard(Request $request)
    // {
    //     $banner_image1 = TripplannerpageBannerImages1::orderby('created_at', 'DESC')->get();
    //     $banner_image2 = TripplannerpageBannerImages2::orderby('created_at', 'DESC')->get();
    //     $banner_image3 = TripplannerpageBannerImages3::orderby('created_at', 'DESC')->get();
    //     return view('banner.tripplannerpage.dashboard', compact('banner_image1', 'banner_image2', 'banner_image3'));
    // }

    // public function upload_tripplanner_page_banner_image1(Request $request)
    // {
    //     $request->validate([
    //         'images.*' => 'required|mimes:webp'
    //     ], [
    //         'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น'
    //     ]);

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $filename = time() . '_' . $file->getClientOriginalName();
    //             $imageDirectory = 'images/banners/';

    //             $file->move(public_path($imageDirectory), $filename);
    //             $imagePath = $imageDirectory . $filename;

    //             // Insert the image path into the database
    //             $insert = new TripplannerpageBannerImages1();
    //             $insert->image = $imagePath;
    //             $insert->save();
    //         }

    //         return redirect()->route('tripplanner_page_dashboard')->with('success', 'Images uploaded successfully.');
    //     }

    //     return redirect()->back()->withErrors('Please upload at least one image.');
    // }

    // public function upload_tripplanner_page_banner_image2(Request $request)
    // {
    //     $request->validate([
    //         'images.*' => 'required|mimes:webp'
    //     ], [
    //         'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น'
    //     ]);

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $filename = time() . '_' . $file->getClientOriginalName();
    //             $imageDirectory = 'images/banners/';

    //             $file->move(public_path($imageDirectory), $filename);
    //             $imagePath = $imageDirectory . $filename;

    //             // Insert the image path into the database
    //             $insert = new TripplannerpageBannerImages2();
    //             $insert->image = $imagePath;
    //             $insert->save();
    //         }

    //         return redirect()->route('tripplanner_page_dashboard')->with('success', 'Images uploaded successfully.');
    //     }

    //     return redirect()->back()->withErrors('Please upload at least one image.');
    // }

    // public function upload_tripplanner_page_banner_image3(Request $request)
    // {
    //     $request->validate([
    //         'images.*' => 'required|mimes:webp'
    //     ], [
    //         'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น'
    //     ]);

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $filename = time() . '_' . $file->getClientOriginalName();
    //             $imageDirectory = 'images/banners/';

    //             $file->move(public_path($imageDirectory), $filename);
    //             $imagePath = $imageDirectory . $filename;

    //             // Insert the image path into the database
    //             $insert = new TripplannerpageBannerImages3();
    //             $insert->image = $imagePath;
    //             $insert->save();
    //         }

    //         return redirect()->route('tripplanner_page_dashboard')->with('success', 'Images uploaded successfully.');
    //     }

    //     return redirect()->back()->withErrors('Please upload at least one image.');
    // }

    // public function delete_tripplanner_page_banner_image1($id)
    // {
    //     // Find the image by ID
    //     $image = TripplannerpageBannerImages1::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

    // public function delete_tripplanner_page_banner_image2($id)
    // {
    //     // Find the image by ID
    //     $image = TripplannerpageBannerImages2::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

    // public function delete_tripplanner_page_banner_image3($id)
    // {
    //     // Find the image by ID
    //     $image = TripplannerpageBannerImages3::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

    // public function add_home_page_coupons(Request $request)
    // {
    //     // Validate that a coupon ID is provided
    //     $request->validate([
    //         'coupons_id' => 'required|integer'
    //     ]);

    //     // Insert the coupon ID into the database
    //     $insert = new HomepageCoupons();
    //     $insert->coupons_id = $request->coupons_id;
    //     $insert->save();

    //     // Return a success response for the frontend
    //     return response()->json(['success' => true, 'message' => 'Coupon added successfully']);
    // }

    // public function delete_home_page_coupons($id)
    // {
    //     $coupon = HomepageCoupons::find($id);

    //     // Check if the coupon exists
    //     if ($coupon) {
    //         $coupon->delete();
    //         return response()->json(['success' => true, 'message' => 'Delete coupon successfully.']);
    //     }

    //     // If the coupon does not exist, return an error response
    //     return response()->json(['success' => false, 'message' => 'Coupon not found.'], 404);
    // }

    // public function promotion_page_dashboard(Request $request)
    // {
    //     $promotions = PromotionpageBannerImages::orderby('created_at', 'DESC')->get();

    //     return view('banner.promotionpage.dashboard', compact('promotions'));
    // }

    // public function upload_promotion_page_banner_image(Request $request)
    // {
    //     // Validate the input
    //     $validator = \Validator::make($request->all(), [
    //         'images.*' => 'required|mimes:webp',
    //         'link' => 'required|url'
    //     ], [
    //         'images.*.mimes' => 'กรุณาอัพโหลดเฉพาะไฟล์ .webp เท่านั้น',
    //         'link.required' => 'กรุณากรอกลิงค์ URL',
    //         'link.url' => 'กรุณากรอกลิงค์ URL ที่ถูกต้อง'
    //     ]);

    //     // If validation fails, return error messages as JSON
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'errors' => $validator->errors()->all()
    //         ], 422);
    //     }

    //     // If images are uploaded, proceed to save them
    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $filename = time() . '_' . $file->getClientOriginalName();
    //             $imageDirectory = 'images/banners/';

    //             $file->move(public_path($imageDirectory), $filename);
    //             $imagePath = $imageDirectory . $filename;

    //             // Insert the image path and link into the database
    //             $insert = new PromotionpageBannerImages();
    //             $insert->image = $imagePath;
    //             $insert->link = $request->link; // Save the link for each image
    //             $insert->save();
    //         }

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Images uploaded successfully.'
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => false,
    //         'message' => 'Please upload at least one image.'
    //     ], 400);
    // }

    // public function delete_promotion_page_banner_image($id)
    // {
    //     // Find the image by ID
    //     $image = PromotionpageBannerImages::find($id);

    //     if ($image) {
    //         // Delete the image file from the public path
    //         $imagePath = public_path($image->image);
    //         if (File::exists($imagePath)) {
    //             File::delete($imagePath);
    //         }

    //         // Remove the image record from the database
    //         $image->delete();

    //         return response()->json(['message' => 'Image deleted successfully!'], 200);
    //     }

    //     return response()->json(['message' => 'Image not found!'], 404);
    // }

}