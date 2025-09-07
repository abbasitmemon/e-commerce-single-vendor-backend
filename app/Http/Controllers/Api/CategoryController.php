<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CategoryResourceWithSubCategory;
use App\Http\Resources\DefaultResource;
use App\Models\Category;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\SubCategoryService;
use Illuminate\Http\Request;

class CategoryController extends MainApiController
{
    protected $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
        parent::__construct();
    }

    public function index()
    {
        $categories = $this->categoryService->activeCategories();
        return $this->response->success(
            CategoryResourceWithSubCategory::collection($categories)
        );
    }

    public function subCategoriesByCategoryId(Category $category, SubCategoryService $subCategoryService, ProductService $productService,Request $request)
    {
        $categories = $subCategoryService->allSubCategories($category->id, $productService,$request);
        return $this->response->success(
            new DefaultResource($categories)
        );
    }

    public function store(AddCategoryRequest $request, CategoryService $categoryService)
    {
        $category = $categoryService->store($request);
        return $this->response->success(
            new CategoryResource($category)
        );
    }
}
