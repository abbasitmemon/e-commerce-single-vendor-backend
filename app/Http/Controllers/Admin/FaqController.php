<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Faq\AddFaqRequest;
use App\Http\Requests\Faq\UpdateFaqRequest;
use App\Http\Resources\DefaultResource;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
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
    public function store(AddFaqRequest $request)
    {
        $faq = $this->faqService->store($request);
        return $this->response->success(
            new FaqResource($faq)
        );
    }

    public function index()
    {
        $faqs = $this->faqService->index();
        return $this->response->success(
            FaqResource::collection($faqs)
        );
    }
    
    public function update(UpdateFaqRequest $request, Faq $faq)
    {
        $faq = $this->faqService->update($request, $faq);
        return $this->response->success(
            new FaqResource($faq)
        );
    }

    public function show(Faq $faq)
    {
        return $this->response->success(
            new FaqResource($faq)
        );
    }
}
