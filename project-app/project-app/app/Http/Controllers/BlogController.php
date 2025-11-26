<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use GuzzleHttp\Psr7\Message;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs=Blog::latest()->with('category.category')->paginate(5);

        // dd($blogs); 
        
        return view('blogs.index', compact('blogs'));
    }
}