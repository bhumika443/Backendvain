<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function index()
    {
        return Blog::where('status','approved')->with('author')->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string',
            'content'=>'required|string',
            'img'=>'nullable|string'
        ]);

        $blog = Blog::create([
            'title'=>$data['title'],
            'content'=>$data['content'],
            'img'=>$data['img'] ?? null,
            'date'=>now(),
            'author_id'=>Auth::id(),
            'status'=>'pending'
        ]);

        return response()->json($blog);
    }
}