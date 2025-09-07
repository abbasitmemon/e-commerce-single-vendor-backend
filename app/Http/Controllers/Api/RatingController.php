<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Rating\CreateRatingRequest;
use App\Http\Requests\Rating\UpdateRatingRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\Product\ProductKeyResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\RatingResource;
use App\Http\Resources\RatingWithProductResource;
use App\Models\Image;
use App\Models\Rating;
use App\Models\Store;
use App\Services\RatingService;

use Illuminate\Http\Request;

class RatingController extends MainApiController
{
    protected $ratingService;
    public function __construct(RatingService $ratingService)
    {
        $this->ratingService = $ratingService;
        parent::__construct();
    }
    public function store(CreateRatingRequest $request)
    {
        $storeRating = $this->ratingService->store($request);
        return $this->response->success(
            new RatingResource($storeRating)
        );
    }
    public function deleteRatingImage(Image $image)
    {
        $this->ratingService->deleteRatingImage($image);
        return $this->response->successMessage(
            "Image Deleted"
        );
    }

    public function update(UpdateRatingRequest $request, Rating $rating)
    {
        $storeRating = $this->ratingService->update($request, $rating);
        return $this->response->success(
            new RatingResource($storeRating)
        );
    }

    public function index()
    {
        // $storeRatings = $this->ratingService->index();
        // return $this->response->success(
        //     RatingResource::collection($storeRatings)
        // );
    }

    public function yetToReview()
    {
        $products = $this->ratingService->yetToReview();
        return $this->response->success(
            ProductKeyResource::collection($products)
        );
    }

    public function userRating()
    {
        $ratings = $this->ratingService->userRatings();
        return $this->response->success(
            RatingWithProductResource::collection($ratings)
        );
    }
}
