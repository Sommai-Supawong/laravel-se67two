<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentWork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentWorkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $works = StudentWork::orderBy('year', 'desc')->get();
        return view('admin.student_works.index', compact('works'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.student_works.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'student_names' => 'required|string|max:255',
            'presented_at' => 'nullable|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('student_works', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        StudentWork::create($data);

        return redirect()->route('admin.student_works.index')
                         ->with('success', 'Student work created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentWork $studentWork)
    {
        return view('admin.student_works.show', compact('studentWork'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentWork $studentWork)
    {
        return view('admin.student_works.edit', compact('studentWork'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudentWork $studentWork)
    {
        $data = $request->validate([
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'student_names' => 'required|string|max:255',
            'presented_at' => 'nullable|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($studentWork->image_path) {
                Storage::disk('public')->delete($studentWork->image_path);
            }
            $data['image_path'] = $request->file('image')->store('student_works', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        $studentWork->update($data);

        return redirect()->route('admin.student_works.index')
                         ->with('success', 'Student work updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentWork $studentWork)
    {
        // Delete image
        if ($studentWork->image_path) {
            Storage::disk('public')->delete($studentWork->image_path);
        }

        $studentWork->delete();

        return redirect()->route('admin.student_works.index')
                         ->with('success', 'Student work deleted successfully.');
    }
}