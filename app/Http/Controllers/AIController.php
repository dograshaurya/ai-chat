<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenAIService;

class AIController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function chat(Request $request, OpenAIService $openAI)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        try {
            $reply = $openAI->ask($request->message);

            return response()->json([
                'success' => true,
                'reply' => $reply
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}