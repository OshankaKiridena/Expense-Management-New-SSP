<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index()
    {
        $query = Category::with('expenses');
        
        if (request()->has('all') || request()->query('paginate') === 'false') {
            return CategoryResource::collection($query->get());
        }

        return CategoryResource::collection($query->paginate(15));
    }

    public function store(StoreCategoryRequest $request)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $category = Category::create($request->validated());
        $category->load('expenses');

        Cache::forget('total_categories');
        Cache::forget('categories_all');
        Cache::forget('categories_all_flat');

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Category $category)
    {
        $category->load('expenses');
        return new CategoryResource($category);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $category->update($request->validated());
        $category->load('expenses');

        Cache::forget('categories_all');
        Cache::forget('categories_all_flat');

        return new CategoryResource($category);
    }

    public function destroy(Category $category)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $category->delete();

        Cache::forget('total_categories');
        Cache::forget('categories_all');
        Cache::forget('categories_all_flat');
        Cache::forget('total_expenses'); // deleting a category might delete/change expenses

        return response()->noContent();
    }
}
