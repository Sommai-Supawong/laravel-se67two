<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\News;

class PublicController extends Controller
{
    public function index()
    {
		$program = Program::first();
		$updatedAt = $program?->updated_at;
		$news = News::latest('published_at')->get();

		return view('index', compact('program', 'updatedAt', 'news'));
        //return view('index');
    }
}
