<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Faq;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class FaqService extends BaseService
{
    public function index()
    {
        $faqs = Faq::orderBy('id', 'desc')->paginate($this->pagination);
        return $faqs;
    }

    public function show($id)
    {
        $faq = Faq::where('id', $id)->first();
        return $faq;
    }

     public function store($request)
    {
        $faq = new Faq();
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->save();
        return $faq;
    }

    public function update($request, $faq)
    {
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->save();
        return $faq;
    }
}
