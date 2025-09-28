<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LabController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $labs = Lab::orderBy('order')->get();
        return view('admin.labs.index', compact('labs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.labs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'building_th' => 'required|string|max:255',
            'building_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle image upload or URL
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('labs', 'public');
            $data['image_type'] = 'local';
        } elseif ($request->filled('image_url')) {
            $data['image_path'] = $request->input('image_url');
            $data['image_type'] = 'url';
        }

        $data['is_active'] = $request->has('is_active');

        Lab::create($data);

        return redirect()->route('admin.labs.index')
                         ->with('success', 'Lab created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lab $lab)
    {
        return view('admin.labs.show', compact('lab'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lab $lab)
    {
        return view('admin.labs.edit', compact('lab'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lab $lab)
    {
        $data = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'building_th' => 'required|string|max:255',
            'building_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle image upload or URL
        if ($request->hasFile('image')) {
            // Delete old image if it was a local file
            if ($lab->image_path && $lab->image_type === 'local') {
                Storage::disk('public')->delete($lab->image_path);
            }
            $data['image_path'] = $request->file('image')->store('labs', 'public');
            $data['image_type'] = 'local';
        } elseif ($request->filled('image_url')) {
            // Delete old image if it was a local file
            if ($lab->image_path && $lab->image_type === 'local') {
                Storage::disk('public')->delete($lab->image_path);
            }
            $data['image_path'] = $request->input('image_url');
            $data['image_type'] = 'url';
        } elseif ($request->has('remove_image') && $request->boolean('remove_image')) {
            // Delete old image if it was a local file
            if ($lab->image_path && $lab->image_type === 'local') {
                Storage::disk('public')->delete($lab->image_path);
            }
            $data['image_path'] = null;
            $data['image_type'] = 'local'; // default value, but image_path is null
        }

        $data['is_active'] = $request->has('is_active');

        $lab->update($data);

        return redirect()->route('admin.labs.index')
                         ->with('success', 'Lab updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lab $lab)
    {
        // Delete image
        if ($lab->image_path) {
            Storage::disk('public')->delete($lab->image_path);
        }

        $lab->delete();

        return redirect()->route('admin.labs.index')
                         ->with('success', 'Lab deleted successfully.');
    }
}