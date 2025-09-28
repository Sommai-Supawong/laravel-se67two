<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeacherWork;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherWorkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $works = TeacherWork::with('teacher')->orderBy('order')->get();
        return view('admin.teacher_works.index', compact('works'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = Teacher::orderBy('order')->get();
        return view('admin.teacher_works.create', compact('teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
            'work_date' => 'nullable|date',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('teacher_works', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        TeacherWork::create($data);

        return redirect()->route('admin.teacher_works.index')
                         ->with('success', 'Teacher work created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TeacherWork $teacherWork)
    {
        return view('admin.teacher_works.show', compact('teacherWork'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeacherWork $teacherWork)
    {
        $teachers = Teacher::orderBy('order')->get();
        return view('admin.teacher_works.edit', compact('teacherWork', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TeacherWork $teacherWork)
    {
        $data = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
            'work_date' => 'nullable|date',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($teacherWork->image_path) {
                Storage::disk('public')->delete($teacherWork->image_path);
            }
            $data['image_path'] = $request->file('image')->store('teacher_works', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        $teacherWork->update($data);

        return redirect()->route('admin.teacher_works.index')
                         ->with('success', 'Teacher work updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeacherWork $teacherWork)
    {
        // Delete image
        if ($teacherWork->image_path) {
            Storage::disk('public')->delete($teacherWork->image_path);
        }

        $teacherWork->delete();

        return redirect()->route('admin.teacher_works.index')
                         ->with('success', 'Teacher work deleted successfully.');
    }
}