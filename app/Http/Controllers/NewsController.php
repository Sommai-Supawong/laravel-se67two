<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_url' => 'nullable|url',
            'link' => 'nullable|url',
            'published_at' => 'required|date',
        ]);

        // Handle image upload or URL
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('news', 'public');
            $data['image_type'] = 'local';
        } elseif ($request->filled('image_url')) {
            $data['image_path'] = $request->input('image_url');
            $data['image_type'] = 'url';
        }

        News::create($data);

        return redirect()->route('admin.news.index')
                         ->with('success', 'News created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        // Not implemented for this use case
        return redirect()->route('news.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_url' => 'nullable|url',
            'link' => 'nullable|url',
            'published_at' => 'required|date',
        ]);

        // Handle image upload or URL
        if ($request->hasFile('image')) {
            // Delete old image if it was a local file
            if ($news->image_path && $news->image_type === 'local') {
                Storage::disk('public')->delete($news->image_path);
            }
            $data['image_path'] = $request->file('image')->store('news', 'public');
            $data['image_type'] = 'local';
        } elseif ($request->filled('image_url')) {
            // Delete old image if it was a local file
            if ($news->image_path && $news->image_type === 'local') {
                Storage::disk('public')->delete($news->image_path);
            }
            $data['image_path'] = $request->input('image_url');
            $data['image_type'] = 'url';
        } elseif ($request->has('remove_image') && $request->boolean('remove_image')) {
            // Delete old image if it was a local file
            if ($news->image_path && $news->image_type === 'local') {
                Storage::disk('public')->delete($news->image_path);
            }
            $data['image_path'] = null;
            $data['image_type'] = 'local'; // default value, but image_path is null
        }

        $news->update($data);

        return redirect()->route('admin.news.index')
                         ->with('success', 'News updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        // Delete image
        if ($news->image_path) {
            Storage::disk('public')->delete($news->image_path);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
                         ->with('success', 'News deleted successfully.');
    }
}