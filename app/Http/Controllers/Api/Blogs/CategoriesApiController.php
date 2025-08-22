<?php

namespace App\Http\Controllers\Api\Blogs;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blogs\CategoryStoreRequest;
use App\Http\Requests\Blogs\CategoryUpdateRequest;
use App\Http\Resources\Blogs\CategoriesResource;
use App\Models\Blogs\Categories;
use App\Models\Blogs\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CategoriesApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // request page, limit and offset for pagination
        $page = $request->has('page') ? $request->get('page') : 1;
        $limit = $request->has('limitPage') ? $request->get('limitPage') : 10;

        $tahun =  $request->has('filter.tahun') ? $request->filter['tahun'] : null;

        $keyword =  $request->has('filter.search') ? $request->filter['search'] : null;
        $status =  $request->has('filter.status') ? $request->filter['status'] : null;
        $statusValue =  $request->has('filter.statusValue') ? $request->filter['statusValue'] : null;

        $orderColumn = $request->order_column ?? 'order_category';
        $orderDirection = $request->order_direction ?? 'asc';

        if (! in_array($orderColumn, ['id', 'name', 'created_at'])) {
            $orderColumn = 'created_at';
        }
        if (! in_array($orderDirection, ['asc', 'desc'])) {
            $orderDirection = 'asc';
        }

        $blogsCategories = Categories::orderBy($orderColumn, $orderDirection);

        if($tahun)
            $blogsCategories->whereYear('created_at', $tahun);

        if($status && $statusValue !== null)
            $blogsCategories->where('is_active', $statusValue);

        if($keyword)
            $blogsCategories->where(function ($query) use ($keyword) {
                $query->where('name', 'like', '%'.$keyword.'%')
                    ->orWhere('description', 'like', '%'.$keyword.'%');
            });

        return CategoriesResource::collection($blogsCategories->paginate($limit));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response([
            'lists' => [],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryStoreRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $data['is_active'] ?? false;

        $blogsCategories = Categories::create($data);

        if ($blogsCategories)
        {
            // Handle featured image upload
            if ($request->hasFile('file_upload')) {
                $blogsCategories->addMedia($request->file('file_upload'))
                    ->usingFileName(Str::uuid()->toString() . '.' . $request->file('file_upload')->getClientOriginalExtension())
                    ->toMediaCollection('default_image');
            }
        }

        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => new CategoriesResource($blogsCategories)
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Categories $category)
    {
        return new CategoriesResource($category);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categories $category)
    {
        return response([
            'data' => $category->append('default_image'),
            'lists' => [],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryUpdateRequest $request, Categories $category)
    {
        $data = $request->validated();
        $data['is_active'] = $data['is_active'] ?? false;

        DB::transaction(function () use ($data, $category, $request) {

            $blogsCategories = $category->update($data);

            if ($blogsCategories)
            {
                // Handle default image reupload
                if ($request->hasFile('file_reupload')) {
                    $category->clearMediaCollection('default_image');
                    $category->addMedia($request->file('file_reupload'))
                        ->usingFileName(Str::uuid()->toString() . '.' . $request->file('file_reupload')->getClientOriginalExtension())
                        ->toMediaCollection('default_image');
                }
            }
        });

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'data' => new CategoriesResource($category->fresh())
        ]);
    }

    public function updateStatus(Request $request, Categories $category)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $category->update(['is_active' => $request->is_active]);

        return response()->json([
            'message' => 'Status kategori berhasil diperbarui',
            'data' => new CategoriesResource($category)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categories $category)
    {
        $limit = 1;
        // 1. Check if the category is used by any merchant
        $blogsNewsCount = News::where('category_id', $category->id)->limit($limit)->count();

        if (($blogsNewsCount > 0)) {
            return response()->json([
                'message' => 'Kategori ini tidak dapat dihapus karena sedang digunakan oleh blogs lain.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            // 2. Delete associated media
            if ($category->hasMedia('default_image')) {
                $category->clearMediaCollection('default_image');
            }
            // Delete the category
            $category->delete();

            DB::commit();

            return response()->json([
                'message' => 'Kategori berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi kesalahan saat menghapus kategori.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
