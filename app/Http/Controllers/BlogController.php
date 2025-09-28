<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        return Blog::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'language' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'image_path' => 'nullable|string',
            // 'tags' => 'nullable|array',
            // 'tags.*' => 'string',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
            'content' => 'required|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
        ]);

        $blog = Blog::create($validated);

        return response()->json($blog, 201);
    }

    public function show($id)
    {
        return Blog::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'excerpt' => 'nullable|string',
            'author' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|max:255',
            'language' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'image_path' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
            'content' => 'sometimes|required|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
        ]);

        $blog->update($validated);

        return response()->json($blog);
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return response()->json(null, 204);
    }
}
