<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function show(Post $post)
    {
        // Ensure user owns the post
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        return view('post', [
            'topic' => $post->topic,
            'content' => $post->content,
            'post_id' => $post->id, // Pass ID to distinguish from new posts
        ]);
    }

    public function download(Post $post)
    {
        // Ensure user owns the post
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('post_pdf', [
            'topic' => $post->topic,
            'content' => $post->content
        ])->setPaper('a4', 'portrait')
          ->setOptions([
              'isRemoteEnabled' => true,
              'isHtml5ParserEnabled' => true,
          ]);

        return $pdf->download(Str::slug($post->topic) . '.pdf');
    }

    public function destroy(Post $post)
    {
        // Ensure user owns the post
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $post->delete();

        return back()->with('success', 'Post deleted successfully.');
    }
}
