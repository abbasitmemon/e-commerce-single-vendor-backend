<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Category\AddCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ImageResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Models\Image;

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
        $storeCategories = $this->categoryService->index();
        return $this->response->success(
            CategoryResource::collection($storeCategories)
        );
    }

    public function store(AddCategoryRequest $request)
    {
        $category = $this->categoryService->store($request);
        return $this->response->success(
            new CategoryResource($category)
        );
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        $category = $this->categoryService->update($request, $id);
        return $this->response->success(
            new CategoryResource($category)
        );
    }

    public function show($id)
    {
        $category = $this->categoryService->view($id);
        return $this->response->success(
            new CategoryResource($category)
        );
    }

    public function status(Category $category, CategoryService $categoryService)
    {
        $data = $categoryService->categoryStatus($category->id);
        return $this->response->success(
            new CategoryResource($data)
        );
    }

    public function all()
    {
        $storeCategories = $this->categoryService->all();
        return $this->response->success(
            CategoryResource::collection($storeCategories)
        );
    }

    public function products(Category $category, ProductService $productService)
    {
        $products = $productService->categoryProducts($category->id);
        return $this->response->success(
            ProductResource::collection($products)
        );
    }


    public function deleteCategoryImage(Image $image)
    {
        $images = $this->categoryService->deleteCategoryImage($image);
        return $this->response->success(
            new DefaultResource(['message' => 'Image Deleted succussfully'])
        );
    }

}
