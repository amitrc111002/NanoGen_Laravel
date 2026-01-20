<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function download(Request $request)
    {
        $topic = $request->input('topic');
        $content = $request->input('content');

        $pdf = Pdf::loadView('post_pdf', [
            'topic' => $topic,
            'content' => $content
        ])->setPaper('a4', 'portrait')
          ->setOptions([
              'isRemoteEnabled' => true,
              'isHtml5ParserEnabled' => true,
          ]);

        return $pdf->download(\Illuminate\Support\Str::slug($topic) . '.pdf');
    }
}
