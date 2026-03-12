<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;

class AIController extends Controller
{
    /**
     * Handle an AI query from the kiosk frontend.
     * POST /api/ask-ai
     * Input: { question: string }
     * Logic:
     *  - search `faqs` for a matching question
     *  - if a match found return FAQ answer
     *  - otherwise call external AI via callAI() placeholder
     */
    public function query(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string',
        ]);

        $question = $data['question'];

        // Simple search: find first FAQ where question or keywords contains the query (case-insensitive)
        $faq = Faq::where('question', 'like', "%{$question}%")
            ->orWhere('keywords', 'like', "%{$question}%")
            ->first();

        if ($faq) {
            return response()->json(['answer' => $faq->answer]);
        }

        // No FAQ match — call external AI (placeholder)
        $aiAnswer = $this->callAI($question);

        return response()->json(['answer' => $aiAnswer]);
    }

    /**
     * Placeholder for external AI call.
     * Replace implementation with integration to OpenAI, local model, or other service.
     */
    protected function callAI(string $question): string
    {
        // Example context to send to AI service
        $context = "You are a university kiosk assistant that answers student questions.";

        // TODO: implement actual API call. For now, return a placeholder response.
        return "[AI placeholder answer for: ]" . $question;
    }
}
