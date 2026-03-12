<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        return response()->json(Faq::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'keywords' => 'nullable|string',
        ]);

        $faq = Faq::create($data);

        return response()->json($faq, 201);
    }

    /**
     * Update a FAQ by id.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'keywords' => 'nullable|string',
        ]);

        $faq = Faq::findOrFail($id);
        $faq->update($data);

        return response()->json($faq);
    }

    /**
     * Delete a FAQ by id.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return response()->json(null, 204);
    }
}
