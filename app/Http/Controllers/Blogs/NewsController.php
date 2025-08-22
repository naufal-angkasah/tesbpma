<?php

namespace App\Http\Controllers\Blogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    /**
     * Show the blogs page.
     */
    public function index(Request $request): Response
    {
        // Here you can fetch blogs from the database or any other source
        // For now, we will just return a static response

        return Inertia::render('blogs/news/Index', [
            'blogs' => [], // Replace with actual blogs data
        ]);
    }
}
