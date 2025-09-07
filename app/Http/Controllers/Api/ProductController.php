<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\Product\ProductWithRatingResource;
use App\Http\Resources\ProductWithRatingResource as ProductWithRatingResourceWithDetails;
use App\Http\Resources\ProductResource;
use App\Models\Image;
use App\Models\Product;
use App\Models\SubCategory;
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
            ProductWithRatingResourceWithDetails::collection($products)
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
        $message = $this->productService->deleteProductImage($image);
        return $this->response->successMessage(
            $message
        );
    }

    public function view(Product $product)
    {
        $similarProducts = $this->productService->similarProducts($product);
        $data = [
            'product' => new ProductWithRatingResourceWithDetails($product),
            'similar_products' => ProductResource::collection($similarProducts),
        ];
        return $this->response->success(
            $data
        );
    }

    public function productBySubCategoryId(SubCategory $subCategory)
    {
        $products = $this->productService->productBySubCategoryId($subCategory->id);
        return $this->response->success(
            ProductWithRatingResourceWithDetails::collection($products)
        );
    }
}
