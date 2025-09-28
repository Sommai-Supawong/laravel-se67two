<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumni = Alumni::orderBy('order')->get();
        return view('admin.alumni.index', compact('alumni'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.alumni.create');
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
            'company_th' => 'required|string|max:255',
            'company_en' => 'nullable|string|max:255',
            'role_th' => 'nullable|string',
            'role_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('alumni', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        Alumni::create($data);

        return redirect()->route('admin.alumni.index')
                         ->with('success', 'Alumni created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alumni $alumnus)
    {
        return view('admin.alumni.show', compact('alumnus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alumni $alumnus)
    {
        return view('admin.alumni.edit', compact('alumnus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alumni $alumnus)
    {
        $data = $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position_th' => 'required|string|max:255',
            'position_en' => 'nullable|string|max:255',
            'company_th' => 'required|string|max:255',
            'company_en' => 'nullable|string|max:255',
            'role_th' => 'nullable|string',
            'role_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($alumnus->image_path) {
                Storage::disk('public')->delete($alumnus->image_path);
            }
            $data['image_path'] = $request->file('image')->store('alumni', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        $alumnus->update($data);

        return redirect()->route('admin.alumni.index')
                         ->with('success', 'Alumni updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumni $alumnus)
    {
        // Delete image
        if ($alumnus->image_path) {
            Storage::disk('public')->delete($alumnus->image_path);
        }

        $alumnus->delete();

        return redirect()->route('admin.alumni.index')
                         ->with('success', 'Alumni deleted successfully.');
    }
}