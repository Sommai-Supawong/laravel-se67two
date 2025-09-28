<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::orderBy('order')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position_th' => 'required|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'bio_th' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle image upload or URL
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('teachers', 'public');
            $data['image_type'] = 'local';
        } elseif ($request->filled('image_url')) {
            $data['image_path'] = $request->input('image_url');
            $data['image_type'] = 'url';
        }

        $data['is_active'] = $request->has('is_active');

        Teacher::create($data);

        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Teacher created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position_th' => 'required|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'bio_th' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle image upload or URL
        if ($request->hasFile('image')) {
            // Delete old image if it was a local file
            if ($teacher->image_path && $teacher->image_type === 'local') {
                Storage::disk('public')->delete($teacher->image_path);
            }
            $data['image_path'] = $request->file('image')->store('teachers', 'public');
            $data['image_type'] = 'local';
        } elseif ($request->filled('image_url')) {
            // Delete old image if it was a local file
            if ($teacher->image_path && $teacher->image_type === 'local') {
                Storage::disk('public')->delete($teacher->image_path);
            }
            $data['image_path'] = $request->input('image_url');
            $data['image_type'] = 'url';
        } elseif ($request->has('remove_image') && $request->boolean('remove_image')) {
            // Delete old image if it was a local file
            if ($teacher->image_path && $teacher->image_type === 'local') {
                Storage::disk('public')->delete($teacher->image_path);
            }
            $data['image_path'] = null;
            $data['image_type'] = 'local'; // default value, but image_path is null
        }

        $data['is_active'] = $request->has('is_active');

        $teacher->update($data);

        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Teacher updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        // Delete image
        if ($teacher->image_path) {
            Storage::disk('public')->delete($teacher->image_path);
        }

        $teacher->delete();

        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Teacher deleted successfully.');
    }
}