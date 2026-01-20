<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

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
        return view('dashboard', ['randomMessage' => Arr::random($this->messages)]);
    }    
}
