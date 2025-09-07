<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Store;
use App\Models\Category;
use App\Models\User;
use App\Services\Common\BaseService;
use HelperConstants;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class ProductService extends BaseService
{

    public function index()
    {
        $products = Product::with(['ratings'])
            ->when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('title', 'like', '%' . request("search") . '%');
                });
            })
            ->when(request()->filled('status'), function ($q) {
                $q->where(function ($q) {
                    $q->where('status', (request("status") == 0 ? PRODUCT::INACTIVE : PRODUCT::ACTIVE));
                });
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $products;
    }

    public function productBySubCategoryId($subCategoryId)
    {
        $products = Product::with(['ratings'])
            ->where('sub_category_id', $subCategoryId)
            ->when(request()->filled('sort_by'), function ($q) {
                $sortBy = request('sort_by'); // Sorting field received from request
                switch ($sortBy) {
                    case 'title':
                        $q->orderBy('title', 'asc');
                        break;
                    case 'price':
                        $q->orderByRaw('amount - discounted_amount desc');
                        break;
                    case 'discounted_amount':
                        $q->orderBy('discounted_amount', 'desc');
                        break;
                    default:
                        $q->orderByDesc('id'); // Default sorting by product ID
                }
            })
            ->when(request()->filled('search'), function ($q) {
                $searchTerm = request('search');
                $q->where('title', 'like', "%{$searchTerm}%"); // Search filter for title
            })
            ->when(request()->filled('from') && request()->filled('to'), function ($q) {
                $from = request('from');
                $to = request('to');
                $q->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to); // Date range filter
            })
            ->orderByDesc('id') // Ensure ordering by ID by default if not sorting explicitly
            ->paginate($this->pagination); // Pagination for the results

        return $products;

    }



    public function show($id)
    {
        $product = Product::where('id', $id)->first();
        return $product;
    }

    // public function featuredProducts()
    // {
    //     $products = Product::where('is_featured', 1)->where('status', Product::ACTIVE)->take(3)->get();
    //     return $products;
    // }
    public function featuredProducts($request)
    {
        // Get the search keyword from the request, defaulting to an empty string if not provided
        $search = $request->input('search', '');

        // Build the query to fetch the featured products, optionally filtered by search term
        $products = Product::where('is_featured', 1)
            ->where('status', Product::ACTIVE)
            ->where(function ($query) use ($search) {
                // Only add search conditions if there's a search term
                if ($search) {
                    $query->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                }
            })
            ->take(3)
            ->get();

        return $products;
    }


    public function similarProducts($product)
    {
        $products = Product::where('id', '!=', $product->id)->where('sub_category_id', $product->sub_category_id)->where('status', Product::ACTIVE)->take(3)->get();
        return $products;
    }

    public function deleteProductImage($image)
    {
        deleteImage($image);
        // $product = Product::where('id', $image->imageable_id)->with('images')->first();
        return "Image Deleted";
    }

    public function store($request)
    {
        DB::beginTransaction();
        $product = new Product();
        $product->title = $request->title;
        $product->amount = $request->amount;
        $product->discounted_amount = $request->discounted_amount;
        $product->quantity = $request->quantity;
        $product->description = $request->description;
        $product->sku = $request->sku;
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->save();

        if ($request->hasFile('images')) {
            storeArrayOfImage($request, "images", Product::IMAGES_DIRECTORY, $product);
        }
        $product = Product::find($product->id);
        if ($request->has('image')) {
            $saveFile = saveFile($request->image, HelperConstants::PRODUCT_IMAGE_DIRECTORY, HelperConstants::UPLOAD_DISK);
            $product->image = $saveFile['fileName'];
        }
        $product->save();
        DB::commit();
        return $product;
    }

    public function update($request, $product)
    {
        DB::beginTransaction();
        $product->title = $request->title;
        $product->amount = $request->amount;
        $product->discounted_amount = $request->discounted_amount;
        $product->quantity = $request->quantity;
        $product->description = $request->description;
        $product->sku = $request->sku;
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->save();
        if ($request->hasFile('images')) {
            storeArrayOfImage($request, "images", Product::IMAGES_DIRECTORY, $product);
        }
        $product = Product::find($product->id);
        if ($request->hasFile('image')) {
            $saveFile = saveFile($request->image, HelperConstants::PRODUCT_IMAGE_DIRECTORY, HelperConstants::UPLOAD_DISK);
            $product->image = $saveFile['fileName'];
        }
        $product->save();

        DB::commit();
        return $product;
    }

    public function productStatus($product)
    {
        $product->status = ($product->status == Product::ACTIVE) ? Product::INACTIVE : Product::ACTIVE;
        $product->save();
        return $product;
    }

    public function ChangeStatus($id, $status)
    {
        $store = Store::find($id);
        $store->status = $status;
        $store->save();
        return $store;
    }

    public function categoryProducts($category_id)
    {
        $products = Product::where('category_id', $category_id)
            ->when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('title', 'like', '%' . request('search') . '%');
                });
            })
            ->when(request()->filled('status'), function ($q) {
                $q->where(function ($q) {
                    $q->where('status', (request("status") == 0 ? PRODUCT::INACTIVE : PRODUCT::ACTIVE));
                });
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);

        return $products;
    }

    public function subCategoryProducts($subCategoryId)
    {
        $products = Product::where('sub_category_id', $subCategoryId)
            ->when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('title', 'like', '%' . request('search') . '%');
                });
            })
            ->when(request()->filled('status'), function ($q) {
                $q->where(function ($q) {
                    $q->where('status', (request("status") == 0 ? PRODUCT::INACTIVE : PRODUCT::ACTIVE));
                });
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);

        return $products;
    }

}
