<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('products')->orderBy('name');

        $search = $request->string('q')->trim()->toString();
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $categories = $query->paginate(10)->withQueryString();

        return CategoryResource::collection($categories);
    }

    public function show(Category $category)
    {
        $category->loadCount('products');

        return new CategoryResource($category);
    }
}
