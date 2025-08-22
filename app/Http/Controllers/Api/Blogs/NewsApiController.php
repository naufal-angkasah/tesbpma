<?php

//namespace App\Http\Controllers\Api\Admin\Blogs\News;
namespace App\Http\Controllers\Api\Blogs;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blogs\NewsStoreRequest;
use App\Http\Requests\Blogs\NewsUpdateRequest;
use App\Http\Resources\Blogs\NewsResource;
use App\Models\Blogs\Categories;
use App\Models\Blogs\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class NewsApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // request page, limit and offset for pagination
        return [];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response([
            'lists' => [
                'categories' => $this->getCategories(),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewsStoreRequest $request)
    {
        $validatedData = $request->validated();

        $news = [];

        // Handle featured image upload
        // if ($request->hasFile('file_upload')) {
        //     $news->addMedia($request->file('file_upload'))
        //         ->usingFileName(Str::uuid()->toString() . '.' . $request->file('file_upload')->getClientOriginalExtension())
        //         ->toMediaCollection('default_image');
        // }

        return new NewsResource($news);
    }


    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        return response([
            'data' => new NewsResource($news->load('category')->append('default_image','tags_explode')),
            'lists' => [
                'categories' => $this->getCategories(),
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NewsUpdateRequest $request, News $news)
    {
        //do something
    }

    public function updateStatus(Request $request, News $news)
    {
        // do something

        return response()->json([
            'message' => 'Status blog berhasil diperbarui',
            'data' => []
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        // Delete all associated media
        $news->clearMediaCollection();

        // Delete the merchant
        $news->delete();

        // Return a success response
        return response()->json(['message' => 'News and its media deleted successfully.']);
    }

    private function getCategories()
    {
        return Categories::select('name', 'id')->where('is_active', 1)->get();
    }
}
