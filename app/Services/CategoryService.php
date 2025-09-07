<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class CategoryService extends BaseService
{
    public function index()
    {

        $storeCategories = Category::with('image')
            ->when(request()->filled('status') && request('status') != 2, function ($q) {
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
        return $storeCategories;
    }


    public function activeCategories()
    {
        $categories = Category::with('image', 'subCategories')->where('status', 1)->orderBy('id', 'desc');
        $categories = $categories->paginate($this->pagination);
        return $categories;
    }



    public function show($id)
    {
        $user = User::where('id', $id)->first();
        return $user;
    }


    public function store($request)
    {
        $Category = Category::create([
            'name' => $request->name,
            'status' => $request->status
        ]);
        if ($request->hasFile('image')) {
            storeImage($request, 'image', Category::IMAGES_DIRECTORY, $Category);
        }
        return $Category;
    }


    public function update($request, $id)
    {
        $category = Category::find($id);
        $category->name = $request->name;
        // $category->status = $request->status;
        if ($request->has('image')) {
            storeImage($request, 'image', Category::IMAGES_DIRECTORY, $category);
        }
        $category->save();
        return $category;
    }

    public function view($id)
    {
        $category = Category::where('id', $id)->first();
        return $category;
    }

    public function categoryStatus($id)
    {
        $category = Category::find($id);
        $category->status = ($category->status == 1) ? 0 : 1;
        $category->save();
        return $category;
    }

    public function all()
    {
        $allCategories = Category::with('image')
            ->where('status', 1)
            ->get();
        return $allCategories;
    }

    // public function allWithProducts()
    // {
    //     $allCategories = Category::with([
    //         'image',
    //         'products' => function ($query) {
    //             $query->take(3); // Limit to 3 products
    //         }
    //     ])->get();
    //     return $allCategories;
    // }
    public function allWithProducts($request)
    {
        // Get the search keyword from the request, defaulting to an empty string if not provided
        $search = $request->input('search', '');

        $allCategories = Category::with([
            'image',
            'products' => function ($query) use ($search) {
                // Limit to 3 products per category
                // $query->take(3);
    
                // Add search filter for product name and description
                if ($search) {
                    $query->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                }
            }
        ])
            // Filter categories by name if a search keyword is provided
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->get();

        return $allCategories;
    }



    public function deleteCategoryImage($image)
    {
        deleteImage($image);
    }
}
