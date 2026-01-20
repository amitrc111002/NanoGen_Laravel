<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Exception;

class ContentController extends Controller
{
    public function generate(Request $request)
    {
        $request->validate([
            'topic' => 'required|string|max:255',
            'uploaded_file' => 'nullable|file|max:20480', // 20MB limit
        ]);

        $topic = $request->input('topic');
        $uploadedFile = $request->file('uploaded_file');

        try {
            $geminiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . env('GEMINI_API_KEY');

            $systemInstruction = "You are a world-class investigative journalist and authoritative subject matter expert. 
            Your goal is to write a deeply detailed, realistic, and engaging article.
            
            Strict Guidelines:
            1. Output ONLY clean HTML code. 
            2. Start with a creative and catchy <h1> title. Do NOT simply repeat the user's prompt as the title.
            3. Use <h2> for major sections and <h3> for detailed sub-sections.
            4. Use <p> for body text with professional, varied sentence structures.
            5. Use <ul> or <ol> for lists and <hr> for section transitions.
            6. IMAGE PLACEHOLDERS: Insert image placeholders exactly like this: [IMAGE: a descriptive search term for a relevant photograph]. 
               Place as many as needed to make the article visually rich (aim for 3-5 images for a standard article).
            7. Do not mention your AI nature, 'Nano Banana', or use Markdown.
            8. Ensure the tone is sophisticated yet authoritative.
            9. STRUCTURAL INTEGRITY: You MUST provide a proper, professional concluding section.
            10. COMPLETION: You must aim for a concise length of 500-700 words. This ensures the entire article, including the conclusion and all closing HTML tags, is fully generated without hitting limits. Prioritize density and quality over length.";

            $parts = [['text' => "Write a comprehensive, high-quality article about: " . $topic]];

            if ($uploadedFile) {
                $base64Data = base64_encode(file_get_contents($uploadedFile->getRealPath()));
                $mimeType = $uploadedFile->getMimeType();
                $parts[] = [
                    'inline_data' => [
                        'mime_type' => $mimeType,
                        'data' => $base64Data
                    ]
                ];
                
                // Adjust instruction if a file is present
                $parts[0]['text'] = "Analyze the provided file and write a comprehensive, high-quality article about it, focusing on: " . $topic;
            }

            $response = Http::post($geminiUrl, [
                'system_instruction' => [
                    'parts' => [['text' => $systemInstruction]]
                ],
                'contents' => [
                    ['parts' => $parts]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'max_output_tokens' => 4096,
                ]
            ]);

            $content = '';
            if ($response->successful()) {
                $data = $response->json();
                $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
            }

            if (empty($content) || !str_contains($content, '<')) {
                $content = "<h2>Technical Difficulty</h2><p>We encountered an issue generating that specific topic. Please try a different approach.</p>";
            }

            // Extract image placeholders
            preg_match_all('/\[IMAGE: (.*?)\]/', $content, $matches);
            $queries = array_unique($matches[1] ?? []);
            
            if (empty($queries)) {
                $queries[] = $topic;
            }

            // Fetch images in parallel from Unsplash
            $imageResponses = Http::pool(fn ($pool) => 
                collect($queries)->map(fn ($query) => 
                    $pool->as($query)->get('https://api.unsplash.com/photos/random', [
                        'query' => $query,
                        'client_id' => env('UNSPLASH_ACCESS_KEY'),
                        'orientation' => 'landscape',
                        'content_filter' => 'high'
                    ])
                )
            );

            // Process and replace image placeholders
            $idx = 0;
            foreach ($queries as $query) {
                $res = $imageResponses[$query] ?? null;
                if (!$res || !$res->successful()) continue;
                
                $imgData = $res->json();
                $url = $imgData['urls']['regular'] ?? 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&q=80&w=800';
                $photographer = $imgData['user']['name'] ?? 'Unsplash';
                
                $placeholder = "[IMAGE: $query]";
                $floatClass = ($idx % 2 === 0) ? 'md:float-right md:ml-6' : 'md:float-left md:mr-6';
                
                $imageHtml = "
                <figure class=\"my-8 $floatClass w-full md:w-1/2 lg:w-2/5 border border-gray-700 rounded-xl overflow-hidden shadow-xl bg-gray-800 animate-fade-in\">
                    <img src=\"$url\" alt=\"$query\" class=\"w-full h-auto object-cover\">
                    <figcaption class=\"p-3 text-xs text-gray-400 italic text-center border-t border-gray-700\">
                        $query — Photo by $photographer
                    </figcaption>
                </figure>";

                if (str_contains($content, $placeholder)) {
                    $content = str_replace($placeholder, $imageHtml, $content);
                    $idx++;
                }
            }
            
            // Fallback for first image
            if ($idx === 0 && !empty($queries)) {
                $query = $queries[0];
                $res = $imageResponses[$query] ?? null;
                if ($res && $res->successful()) {
                    $imgData = $res->json();
                    $url = $imgData['urls']['regular'] ?? 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&q=80&w=800';
                    $photographer = $imgData['user']['name'] ?? 'Unsplash';
                    $imageHtml = "<figure class=\"mb-8 border border-gray-700 rounded-xl overflow-hidden shadow-xl bg-gray-800 animate-fade-in\"><img src=\"$url\" alt=\"$query\" class=\"w-full h-auto object-cover\"><figcaption class=\"p-3 text-xs text-gray-400 italic text-center border-t border-gray-700\">$query — Photo by $photographer</figcaption></figure>";
                    $content = $imageHtml . $content;
                }
            }

            // Save to database
            \App\Models\Post::create([
                'user_id' => auth()->id(),
                'topic' => $topic,
                'content' => $content,
            ]);

            return view('post', [
                'topic' => $topic,
                'content' => $content,
                'imageUrl' => null
            ]);

        } catch (Exception $e) {
            return back()->withErrors(['api_error' => 'System Error: ' . $e->getMessage()])->withInput();
        }
    }
}