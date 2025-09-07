<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\Product\ProductWithRatingResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ImageResource;
use App\Models\Image;
use App\Models\Product;
use App\Services\ProductService;
use App\Services\StoreService;
use Illuminate\Http\Request;

class ProductController extends MainApiController
{
    protected $productService;
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
        parent::__construct();
    }
    public function store(CreateProductRequest $request)
    {
        $product = $this->productService->store($request);
        return $this->response->success(
            new ProductResource($product)
        );
    }

    public function index()
    {
        $products = $this->productService->index();
        return $this->response->success(
            ProductWithRatingResource::collection($products)
        );
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product = $this->productService->update($request, $product);
        return $this->response->success(
            new ProductResource($product)
        );
    }

    public function deleteProductImage(Image $image)
    {
        $images = $this->productService->deleteProductImage($image);
        return $this->response->success(
            ImageResource::collection($images)
        );
    }

    public function show(Product $product)
    {
        return $this->response->success(
            new ProductResource($product)
        );
    }

    public function status(Product $product)
    {
        $data = $this->productService->productStatus($product);
        return $this->response->success(
            new ProductResource($data)
        );
    }
}
