<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Resources\FaqResource;
use App\Services\FaqService;
use Illuminate\Http\Request;

class FaqController extends MainApiController
{
    protected $faqService;
    public function __construct(FaqService $faqService)
    {
        $this->faqService = $faqService;
        parent::__construct();
    }
    public function index()
    {
        $faqs = $this->faqService->index();
        return $this->response->success(
            new FaqResource($faqs)
        );
    }
}
