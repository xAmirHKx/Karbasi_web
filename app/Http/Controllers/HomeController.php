<?php

namespace App\Http\Controllers;

use App\Models\Course;

class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::where('is_published', true)
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('courses'));
    }
}