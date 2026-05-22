<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    // public function mockInterview(Request $request)
    // {
    //     $resumeText = $request->resume_text;

    //     $response = Http::withHeaders([
    //         'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
    //         'Content-Type' => 'application/json',
    //     ])->post('https://api.openai.com/v1/chat/completions', [

    //         'model' => 'gpt-4o-mini',

    //         'messages' => [
    //             [
    //                 'role' => 'system',
    //                 'content' => 'You are an interviewer. Ask 5 simple job interview questions based on the resume.'
    //             ],
    //             [
    //                 'role' => 'user',
    //                 'content' => $resumeText
    //             ]
    //         ]
    //     ]);

    //     $questions = $response['choices'][0]['message']['content'] ?? 'No response';

    //     return view('mock', compact('questions'));
    // }
}