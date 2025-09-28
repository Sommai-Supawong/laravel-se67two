<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::all();
        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required_without:image_url|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_url' => 'required_without:image|url',
            'url' => 'nullable|url|max:500',
            'order' => 'nullable|integer|min:0',
        ]);

        // Handle image upload or URL
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('sliders', 'public');
            $imageType = 'local';
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
            $imageType = 'url';
        } else {
            // This shouldn't happen if validation is working correctly
            return redirect()->back()->withErrors(['error' => 'Either an image file or an image URL must be provided.']);
        }

        Slider::create([
            'title' => $data['title'],
            'image_path' => $imagePath,
            'image_type' => $imageType,
            'url' => $data['url'] ?? null,
            'order' => $data['order'] ?? 0,
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Slider $slider)
    {
        return view('admin.sliders.show', compact('slider'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_url' => 'nullable|url',
            'url' => 'nullable|url|max:500',
            'order' => 'nullable|integer|min:0',
        ]);

        // Handle image upload or URL
        if ($request->hasFile('image')) {
            // Delete old image if it was a local file
            if ($slider->image_path && $slider->image_type === 'local') {
                Storage::disk('public')->delete($slider->image_path);
            }
            $imagePath = $request->file('image')->store('sliders', 'public');
            $imageType = 'local';
        } elseif ($request->filled('image_url')) {
            // Delete old image if it was a local file
            if ($slider->image_path && $slider->image_type === 'local') {
                Storage::disk('public')->delete($slider->image_path);
            }
            $imagePath = $request->input('image_url');
            $imageType = 'url';
        } else {
            // No new image provided, keep the old one
            $imagePath = $slider->image_path;
            $imageType = $slider->image_type;
        }

        $slider->update([
            'title' => $data['title'],
            'image_path' => $imagePath,
            'image_type' => $imageType,
            'url' => $data['url'] ?? null,
            'order' => $data['order'] ?? 0,
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        Storage::disk('public')->delete($slider->image_path);
        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully.');
    }
}
