<?php

namespace App\Services;

use App\Http\Resources\CategoryWithProducts;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductWithRatingResource;
use App\Http\Resources\SubCategoryResource;
use App\Http\Resources\SubCategoryResourceWithoutCategory;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class HomeService extends BaseService
{
    public function index($productService, $categoryService, $request)
    {
        $home = array();
        $featuredProducts = $productService->featuredProducts($request);
        $featuredProducts = ProductWithRatingResource::collection($featuredProducts);
        $categories = $categoryService->allWithProducts($request);
        $categories = CategoryWithProducts::collection($categories);
        $home['featuredProducts'] = $featuredProducts;
        $home['categories'] = $categories;
        return $home;
    }

    public function show($id)
    {
        $faq = Faq::where('id', $id)->first();
        return $faq;
    }

    public function store($request)
    {
        $faq = Faq::create([
            'question' => $request->question,
            'answer' => $request->answer,
        ]);
        return $faq;
    }
}
