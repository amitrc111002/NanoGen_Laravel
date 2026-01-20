<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Exception;

class HomeController extends Controller
{
    private $messages = [
        "What sparks your curiosity today?",
        "What would you like to explore?",
        "Ready to generate something amazing?",
        "Tell me a topic, and I'll write the rest.",
        "What are we learning about today?",
        "Imagine something new. I'll write it.",
        "The world is full of stories. Let's tell one.",
        "What's on your mind today?"
    ];

    public function welcome()
    {
        return view('welcome', ['randomMessage' => Arr::random($this->messages)]);
    }

    public function index()
    {
        $defaultSuggestions = [
            "The Future of AI in Healthcare",
            "Sustainable Living Tips",
            "Top 10 Travel Destinations",
            "Quantum Computing Breakthroughs",
            "Space Exploration in 2026",
            "The Rise of Remote Work Culture",
            "Electric Vehicle Market Trends",
            "Blockchain Beyond Crypto",
            "Cybersecurity Best Practices",
            "The Impact of 5G on IoT"
        ];

        try {
            // Fetch top technology headlines from saurav.tech News API (fallback to US tech)
            $response = Http::timeout(5)->get('https://saurav.tech/NewsAPI/top-headlines/category/technology/us.json');
            
            if ($response->successful()) {
                $articles = $response->json()['articles'] ?? [];
                if (!empty($articles)) {
                    $suggestions = collect($articles)
                        ->pluck('title')
                        ->map(fn($title) => explode(' - ', $title)[0]) // Remove source name if present
                        ->unique()
                        ->filter()
                        ->shuffle()
                        ->take(3)
                        ->values()
                        ->toArray();
                    
                    if (count($suggestions) < 3) {
                        $suggestions = array_merge($suggestions, Arr::random($defaultSuggestions, 3 - count($suggestions)));
                    }
                } else {
                    $suggestions = Arr::random($defaultSuggestions, 3);
                }
            } else {
                $suggestions = Arr::random($defaultSuggestions, 3);
            }
        } catch (Exception $e) {
            $suggestions = Arr::random($defaultSuggestions, 3);
        }

        return view('dashboard', [
            'randomMessage' => Arr::random($this->messages),
            'randomSuggestions' => $suggestions,
            'pastPosts' => auth()->user()->posts()->latest()->take(10)->get()
        ]);
    }    
}
