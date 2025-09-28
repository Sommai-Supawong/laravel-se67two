<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\News;
use App\Models\Career;
use App\Models\Teacher;
use App\Models\Lab;
use App\Models\Activity;
use App\Models\TeacherWork;
use App\Models\StudentWork;
use App\Models\Alumni;
use App\Models\Video;
use App\Models\Footer;
use App\Models\Slider;

class PublicController extends Controller
{
    public function index()
    {
		$program = Program::first();
		$updatedAt = $program?->updated_at;
		$news = News::latest('published_at')->get();
        
        // Fetch all new models for public view
        $careers = Career::orderBy('order')->get();
        $teachers = Teacher::where('is_active', true)->orderBy('order')->get();
        $labs = Lab::where('is_active', true)->orderBy('order')->get();
        $activities = Activity::where('is_active', true)->orderBy('activity_date', 'desc')->get();
        $teacherWorks = TeacherWork::where('is_active', true)->with('teacher')->orderBy('order')->get();
        $studentWorks = StudentWork::where('is_active', true)->orderBy('year', 'desc')->get();
        $alumni = Alumni::where('is_active', true)->orderBy('order')->get();
        $videos = Video::where('is_active', true)->orderBy('is_featured', 'desc')->orderBy('order')->get();
        
        // Get slider data
        $sliders = Slider::orderBy('order')->get();
        
        // Get footer data with caching
        $footer = Footer::getFirstWithCache();

		return view('index', compact(
            'program', 
            'updatedAt', 
            'news', 
            'careers', 
            'teachers', 
            'labs', 
            'activities', 
            'teacherWorks', 
            'studentWorks', 
            'alumni', 
            'videos',
            'sliders',
            'footer'
        ));
    }
}
