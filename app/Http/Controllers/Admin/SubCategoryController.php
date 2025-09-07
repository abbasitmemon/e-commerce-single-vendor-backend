<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\SubCategory\AddSubCategoryRequest;
use App\Http\Requests\SubCategory\UpdateSubCategoryRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\SubCategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\SubCategory;
use App\Services\SubCategoryService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class SubCategoryController extends MainApiController
{
    protected $subCategoryService;
    protected $productService;
    public function __construct(SubCategoryService $subCategoryService,ProductService $productService)
    {
        $this->subCategoryService = $subCategoryService;
        $this->productService = $productService;
        parent::__construct();
    }

    public function index()
    {
        $storeCategories = $this->subCategoryService->index();
        return $this->response->success(
            SubCategoryResource::collection($storeCategories)
        );
    }

    public function store(AddSubCategoryRequest $request)
    {
        $subCategory = $this->subCategoryService->store($request);
        return $this->response->success(
            new SubCategoryResource($subCategory)
        );
    }

    public function update(UpdateSubCategoryRequest $request, $id)
    {
        $subCategory = $this->subCategoryService->update($request, $id);
        return $this->response->success(
            new SubCategoryResource($subCategory)
        );
    }

    public function show($id)
    {
        $subCategory = $this->subCategoryService->view($id);
        return $this->response->success(
            new SubCategoryResource($subCategory)
        );
    }

    public function status($id, SubCategoryService $subCategoryService)
    {        
        $data = $subCategoryService->subCategoryStatus($id);
        return $this->response->success(
            new SubCategoryResource($data)
        );
    }


    public function all($id)
    {
        $storeCategories = $this->subCategoryService->all($id);
        return $this->response->success(
            SubCategoryResource::collection($storeCategories)
        );
    }

    public function products($id)
    {
        $products = $this->productService->subCategoryProducts($id);
        return $this->response->success(
            ProductResource::collection($products)
        );
    }

}
