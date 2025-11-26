<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GeminiController extends Controller
{
    public function index()
    {
        return view('gemini');
    }

    public function ask(Request $request)
    {
        $prompt = $request->input('prompt');
        $apiKey = env('GEMINI_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=$apiKey", [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ]
        ]);

        $result = $response->json();
        $answer = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Tidak ada respons dari AI.';

        return view('gemini', compact('prompt', 'answer'));
    }
}