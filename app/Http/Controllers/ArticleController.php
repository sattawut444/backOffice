<?php

namespace App\Http\Controllers;
use App\Models\ArticleWebsiteIndexSection;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;

use App\Models\User;
use App\Models\Article;
use App\Models\ArticleContent;
use App\Models\ArticleLink;
use App\Models\ArticleTag;
use App\Models\ArticleEditLogs;
use App\Models\GlobalModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Log;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function article_dashboard(Request $request)
    {
        $search = $request->search;
        $articles = Article::query();
        if ($search != null) {
            $articles = $articles->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%');
            });
        }
        $count = $articles->count();
        $articles = $articles->paginate(10);

        foreach ($articles as $item) {
            $item->user = User::where("id", "=", $item->created_by)->first();
            $item->edit_logs = ArticleEditLogs::join("users", "article_edit_logs.updated_by", "=", "users.id")
                ->where("article_id", "=", $item->article_id)
                ->orderByDesc("article_edit_logs.created_at")
                ->get(["article_edit_logs.*", "users.firstname", "users.lastname"]);
        }

        
        $NOOXS_CLIENT_URL = env('NOOXS_CLIENT_URL');
        $GlobalModel = new GlobalModel();

        return view('article.dashboard', compact('articles', 'count', 'search','NOOXS_CLIENT_URL','GlobalModel'));
    }

    public function add_article(Request $request)
    {
        $articles = Article::where("status", 1)->get();
        return view('article.add', compact('articles'));
    }

    public function store_article(Request $request)
    {
        Log::info("Check Request Data test:", $request->all());

        // Validate Input
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'detail' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:webp', // ✅ Restrict to WebP format
            'source_url' => 'nullable|url',
            'contents' => 'nullable|array',
            'contents.*.name' => 'required|string',
            'contents.*.detail' => 'required|string',
            'related_articles' => 'nullable|string',
            'recommended_articles' => 'nullable|string',
            'tags' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {

            $HomeController = new HomeController();
            $auth = $HomeController->get_auth();
            $user_id = $auth->id;

            // ส่งคำขอ HTTP เพื่อสร้าง slug
            $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                'product_name' => $request->title
            ]);
            $slug = null;
            if ($response->successful()) {
                $responseData = $response->json();
                if (isset($responseData['product_params'])) {
                    $slug = $responseData['product_params'];
                } else {
                    return response()->json(['message' => 'Slug key not found in API response'], 500);
                }
            } else {
                return response()->json(['message' => 'Failed to generate slug', 'error' => $response->body()], 500);
            }

            // Create Article
            $article = Article::create([
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                'detail' => $request->detail,
                'source_url' => $request->source_url,
                'created_by' => $user_id
            ]);

            // Handle Image Upload
            if ($request->hasFile('cover_image')) {
                $api = new ApiController();
                $result_encrype_folder_name = $api->mod_dri($article->article_id);

                $file = $request->file('cover_image');
                $filename = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $imageDirectory = 'images/articles/' . $result_encrype_folder_name . '/';
                if (!file_exists(public_path($imageDirectory))) {
                    mkdir(public_path($imageDirectory), 0777, true);
                }
                $file->move(public_path($imageDirectory), $filename);
                $imagePath = $imageDirectory . $filename;
                if ($article->cover_image && file_exists(public_path($article->cover_image))) {
                    unlink(public_path($article->cover_image)); // Delete old image
                }
                $article->update([
                    'cover_image' => $imagePath,
                ]);
            }

            // Insert Article Contents
            if (!empty($request->content_titles)) {
                foreach ($request->content_titles as $index => $content_title) {
                    ArticleContent::create([
                        'article_id' => $article->article_id,
                        'name' => $content_title,
                        'detail' => $request->content_details[$index],
                    ]);
                }
            }

            // Insert Related & Recommended Articles
            $this->saveArticleLinks($article->article_id, $request->related_articles, 'related');
            $this->saveArticleLinks($article->article_id, $request->recommended_articles, 'recommended');

            // Insert Tags
            if (!empty($request->tags)) {
                foreach ($request->tags as $tag) {
                    ArticleTag::create([
                        'article_id' => $article->article_id,
                        'tag' => $tag,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Article created successfully',
                'article' => $article,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Save Article Links (Related & Recommended)
     */
    private function saveArticleLinks($articleId, $linkedArticles, $type)
    {
        if (is_string($linkedArticles)) {
            $linkedArticles = json_decode($linkedArticles, true);
        }
        if (!empty($linkedArticles) && is_array($linkedArticles)) {
            $linkedArticlesJson = json_encode($linkedArticles);

            ArticleLink::create([
                'article_id' => $articleId,
                'related_article_ids' => $linkedArticlesJson,
                'type' => $type,
            ]);
        }
    }

    public function update_article_status(Request $request)
    {
        try {

            $validated = $request->validate([
                'id' => 'required|exists:articles,article_id', // Check if article exists
                'status' => 'required|in:0,1', // Validate status (0 or 1)
            ]);
            $article = Article::find($request->id);
            $article->status = $request->status;
            $article->save();

            return response()->json(['success' => true, 'message' => 'Change status successfully']);
        } catch (\Exception $e) {

            Log::error('Failed to update article status: ' . $e->getMessage());
            return response()->json(['error' => true, 'message' => 'Failed to update status']);
        }
    }

    public function edit_article($id)
    {
        $my_article = Article::where('article_id', $id)->firstOrFail();
        $articleContent = ArticleContent::where('article_id', $id)->get();
        $recommendedArticle = ArticleLink::where('article_id', $id)
            ->where('type', 'recommended')
            ->first();
        $relatedArticle = ArticleLink::where('article_id', $id)
            ->where('type', 'related')
            ->first();
        $articleTag = ArticleTag::where('article_id', $id)->get();
        $articles = Article::where('status', 1)
            ->where('article_id', '!=', $id)
            ->get();
        $GlobalModel = new GlobalModel();

        return view('article.edit', compact(
            'my_article',
            'articleContent',
            'recommendedArticle',
            'relatedArticle',
            'articleTag',
            'articles',
            'GlobalModel',
        ));
    }

    public function update_article(Request $request, $id)
    {
        try {
            // Log Incoming Request
            Log::info("Check Edit Data test:", ['data' => $request->all()]);
            Log::info("Check Edit id:", ['id' => $id]);


            // Find Article by ID
            $article = Article::findOrFail($id);

             // ส่งคำขอ HTTP เพื่อสร้าง slug
             $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                'product_name' => $request->input('title')
            ]);
            $slug = null;
            if ($response->successful()) {
                $responseData = $response->json();
                if (isset($responseData['product_params'])) {
                    $slug = $responseData['product_params'];
                } else {
                    return response()->json(['message' => 'Slug key not found in API response'], 500);
                }
            } else {
                return response()->json(['message' => 'Failed to generate slug', 'error' => $response->body()], 500);
            }

            // Update article details
            $article->title = $request->input('title');
            $article->description = $request->input('description');
            $article->detail = $request->input('detail');
            $article->slug = $slug;

            // Handle Image Upload (if new image exists)
            if ($request->hasFile('cover_image')) {
                // Delete Old Image
                if ($article->cover_image && file_exists(public_path($article->cover_image))) {
                    unlink(public_path($article->cover_image)); // Delete old image
                }

                // Store New Image
                $api = new ApiController();
                $result_encrype_folder_name = $api->mod_dri($article->article_id);
                $file = $request->file('cover_image');
                $filename = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $imageDirectory = 'images/articles/' . $result_encrype_folder_name . '/';
                if (!file_exists(public_path($imageDirectory))) {
                    mkdir(public_path($imageDirectory), 0777, true);
                }
                $file->move(public_path($imageDirectory), $filename);
                $imagePath = $imageDirectory . $filename;
                $article->cover_image = $imagePath;
            }

            // Save Article
            $article->save();

            // Handle Recommended Articles
            $recommendedArticles = json_decode($request->input('recommended_articles'), true);
            if (is_array($recommendedArticles)) {
                ArticleLink::where('article_id', $id)->where('type', 'recommended')->delete(); // Clear old links
                ArticleLink::create([
                    'article_id' => $id,
                    'related_article_ids' => json_encode([$recommendedArticles]), // Store as JSON array
                    'type' => 'recommended'
                ]);
            }

            // Handle Related Articles
            $relatedArticles = json_decode($request->input('related_articles'), true);
            if (is_array($relatedArticles)) {
                ArticleLink::where('article_id', $id)->where('type', 'related')->delete(); // Clear old links
                ArticleLink::create([
                    'article_id' => $id,
                    'related_article_ids' => json_encode([$relatedArticles]), // Store as JSON array
                    'type' => 'related'
                ]);
            }

            // Handle Tags
            ArticleTag::where('article_id', $id)->delete(); // Remove old tags
            $tags = $request->input('tags', []);
            foreach ($tags as $tag) {
                ArticleTag::create([
                    'article_id' => $id,
                    'tag' => $tag
                ]);
            }

            // Handle Content Sections
            ArticleContent::where('article_id', $id)->delete(); // Remove old content
            $contentTitles = $request->input('content_titles', []);
            $contentDetails = $request->input('content_details', []);

            if (count($contentTitles) === count($contentDetails)) {
                for ($i = 0; $i < count($contentTitles); $i++) {
                    ArticleContent::create([
                        'article_id' => $id,
                        'name' => $contentTitles[$i],
                        'detail' => $contentDetails[$i]
                    ]);
                }
            }

            // Log before calling get_auth()
            Log::info("Attempting to fetch user authentication from HomeController");
            //  Stamp the one who edit as log 
            $HomeController = new HomeController();
            $auth = $HomeController->get_auth();
            $user_id = $auth->id;
            // Log the edit action
            ArticleEditLogs::create([
                'article_id' => $id,
                'updated_by' => $user_id,
                'created_at' => now()
            ]);

            // Success Response
            return response()->json(['success' => true, 'message' => 'Article updated successfully!']);

        } catch (\Exception $e) {
            Log::error('Failed to update article data: ' . $e->getMessage());
            return response()->json(['error' => true, 'message' => 'Failed to update article']);
        }
    }

    public function delete_article(Request $request)
    {
        try {
            // Start database transaction
            DB::beginTransaction();

            $article = Article::where('article_id', $request->id)->first();
            $imagePath = public_path($article->cover_image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
                Log::info('Deleted cover image:', ['path' => $imagePath]);
            } else {
                Log::warning('Image not found:', ['path' => $imagePath]);
            }
            Article::where('article_id', $request->id)->delete();
            ArticleContent::where('article_id', $request->id)->delete();
            ArticleLink::where('article_id', $request->id)->delete();
            ArticleTag::where('article_id', $request->id)->delete();
            ArticleEditLogs::where('article_id', $request->id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Article deleted successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            // Log the error
            Log::error('Error deleting Article', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete Article.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function article_website_template(Request $request)
    {
        $articles = Article::where("status", 1)->get();
        foreach ($articles as $item) {
            $item->tags = ArticleTag::where("article_id", "=", $item->article_id)->get();
        }
        $article_tags = ArticleTag::select('tag')->distinct()->get()->pluck('tag');
        $articleWebsiteIndexSection = ArticleWebsiteIndexSection::get();
        $highestSection = ArticleWebsiteIndexSection::max('section_no') ?? 1;  // Default to 1 if no sections exist
        return view('article.website_template', compact('articles', 'article_tags', 'articleWebsiteIndexSection', 'highestSection'));
    }

    public function store_article_website_index_section(Request $request)
    {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'sections' => 'required|array|min:3', // At least 3 sections (หัวข้อที่ 1, 2, 3+)
            'sections.*.section_no' => 'required|integer',
            'sections.*.tag' => 'required|string',
            'sections.*.articles' => 'required|array|min:1', // Must contain at least 1 article
            'sections.*.articles.*' => 'required|integer', // Ensure each article ID is an integer
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        // Fetch existing sections from the database
        $existingSections = ArticleWebsiteIndexSection::all();

        // Determine the section numbers present in the request
        $requestedSectionNos = collect($request->sections)->pluck('section_no')->toArray();

        // Delete sections that are no longer present in the request
        foreach ($existingSections as $existingSection) {
            if (!in_array($existingSection->section_no, $requestedSectionNos)) {
                $existingSection->delete();
            }
        }

        $updatedSections = [];

        // Loop through the incoming sections
        foreach ($request->sections as $section) {
            // Check if the section already exists
            $existingSection = ArticleWebsiteIndexSection::where('section_no', $section['section_no'])->first();

            if ($existingSection) {
                // If the section exists, update it
                $existingSection->update([
                    'tag' => $section['tag'],
                    'articles' => json_encode($section['articles']), // Store articles as JSON
                ]);
                $updatedSections[] = $existingSection;
            } else {
                // If the section doesn't exist, create a new one
                $newSection = ArticleWebsiteIndexSection::create([
                    'section_no' => $section['section_no'],
                    'tag' => $section['tag'],
                    'articles' => json_encode($section['articles']), // Store articles as JSON
                ]);
                $updatedSections[] = $newSection;
            }
        }

        return response()->json([
            'message' => 'Article sections saved successfully!',
            'sections' => $updatedSections, // Return updated sections for confirmation
        ], 201);
    }

}
