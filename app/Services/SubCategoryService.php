<?php

namespace App\Services;

use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductWithRatingResource;
use App\Http\Resources\SubCategoryWithProducts;
use App\Models\SubCategory;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class SubCategoryService extends BaseService
{
    public function index()
    {

        $subCategories = SubCategory::when(request()->filled('status') && request('status') != 2, function ($q) {
            $q->whereStatus(request('status'));
        })
            ->when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('name', 'like', '%' . request("search") . '%');
                });
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->when(request()->filled('sort'), function ($q) {
                $q->where('status', '=', request('sort'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $subCategories;
    }

    public function store($request)
    {
        $subCategory = SubCategory::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'status' => $request->status,
        ]);
        return $subCategory;
    }


    public function update($request, $id)
    {
        $subCategory = SubCategory::where('id', $id)->first();
        $subCategory->name = $request->name;
        $subCategory->category_id = $request->category_id;
        $subCategory->status = $request->status;
        $subCategory->save();
        return $subCategory;
    }

    public function view($id)
    {
        $category = SubCategory::where('id', $id)->first();
        return $category;
    }

    public function subCategoryStatus($id)
    {
        $subCategory = SubCategory::where('id', $id)->first();
        $subCategory->status = ($subCategory->status == SubCategory::ACTIVE) ? SubCategory::INACTIVE : SubCategory::ACTIVE;
        $subCategory->save();
        return $subCategory;
    }

    public function all($id)
    {
        $subCategories = SubCategory::where(['category_id' => $id, 'status' => SubCategory::ACTIVE])->orderBy('id', 'desc')->get();
        return $subCategories;
    }

    public function allSubCategories($category_id, $productService, $request)
    {
        $home = array();
        $featuredProducts = $productService->featuredProducts($request);
        $featuredProducts = ProductWithRatingResource::collection($featuredProducts);
        $subCategories = $this->allSubCategoriesWithProducts($category_id);
        $subCategories = SubCategoryWithProducts::collection(resource: $subCategories);
        $home['featuredProducts'] = $featuredProducts;
        $home['subCategories'] = $subCategories;
        return $home;

    }

    // public function allSubCategoriesWithProducts($category_id)
    // {
    //     $subCategories = SubCategory::where('category_id', $category_id)->with([
    //         'products' => function ($query) {
    //             $query->take(3); // Limit to 3 products
    //         }
    //     ])->get();
    //     return $subCategories;
    // }
    public function allSubCategoriesWithProducts($category_id)
    {
        // Get the search keyword directly from the query parameters using request("search")
        $search = request("search", ''); // Default to an empty string if not provided

        // Fetch subcategories with products filtered by search
        $subCategories = SubCategory::where('category_id', $category_id)
            ->where(function ($query) use ($search) {
                // Optionally search for subcategories by name if search keyword is provided
                if ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                }
            })
            ->with([
                'products' => function ($query) use ($search) {
                    $query->take(3); // Limit to 3 products
        
                    // Apply search filter on product name or description
                    if ($search) {
                        $query->where('title', 'like', '%' . $search . '%')
                            ->orWhere('description', 'like', '%' . $search . '%');
                    }
                }
            ])
            ->get();

        return $subCategories;
    }
}
