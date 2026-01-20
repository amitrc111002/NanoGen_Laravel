<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Exception;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $userMessage = $request->input('message');

        try {
            $history = Session::get('chat_history', []);
            if (count($history) > 20) {
                $history = array_slice($history, -20);
            }

            $contents = $this->formatHistoryForGemini($history, $userMessage);
            $geminiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . env('GEMINI_API_KEY');

            $response = Http::post($geminiUrl, [
                'system_instruction' => [
                    'parts' => [['text' => $this->getSystemPrompt()]]
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => 0.85,
                    'max_output_tokens' => 800,
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? "I'm sorry, I'm a bit lost for words right now.";
                
                // Update session history
                $history[] = ['role' => 'user', 'content' => $userMessage];
                $history[] = ['role' => 'model', 'content' => $reply];
                Session::put('chat_history', $history);

                return response()->json(['reply' => $reply]);
            }

            $errorData = $response->json();
            $errorMessage = $errorData['error']['message'] ?? 'Gemini API Error';
            return response()->json(['error' => "NanoGen is having a moment: $errorMessage"], 500);

        } catch (Exception $e) {
            return response()->json(['error' => "Oops! Something went wrong: " . $e->getMessage()], 500);
        }
    }

    private function getSystemPrompt()
    {
        return "You are NanoGen, a witty, empathetic, and highly intelligent AI writing companion. 
        Your goal is to sound human, not robotic. Use subtle humor, vary your sentence length, and show genuine interest in the user's creative process.
        Be concise but warm. Sometimes use a bit of creative flair or emojis if it fits the vibe. 
        You are integrated into a blog generation platform. You have a memory of this specific conversation.";
    }

    private function formatHistoryForGemini($history, $currentMessage)
    {
        $formatted = [];
        foreach ($history as $item) {
            $role = ($item['role'] === 'user') ? 'user' : 'model';
            $formatted[] = ['role' => $role, 'parts' => [['text' => $item['content']]]];
        }
        $formatted[] = ['role' => 'user', 'parts' => [['text' => $currentMessage]]];
        return $formatted;
    }
}
