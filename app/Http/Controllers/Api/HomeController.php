<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Resources\DefaultResource;
use App\Services\CategoryService;
use App\Services\HomeService;
use App\Services\ProductService;
use App\Services\SubCategoryService;
use Illuminate\Http\Request;

class HomeController extends MainApiController
{
    protected $homeService;
    public function __construct(HomeService $homeService)
    {
        $this->homeService = $homeService;
        parent::__construct();
    }
    public function index(ProductService $productService, CategoryService $categoryService, Request $request)
    {
        $home = $this->homeService->index($productService, $categoryService, $request);
        return $this->response->success(
            new DefaultResource($home)
        );
    }
}
