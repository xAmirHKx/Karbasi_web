<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['category','lessons','comments'])
            ->latest()
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'slug' => 'required|unique:courses',
            'short_description' => 'nullable',
            'description' => 'required',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'instructor' => 'required',
            'duration' => 'required|numeric',
            'level' => 'required',
        ]);

        Course::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $request->slug,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'thumbnail' => null,
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'instructor' => $request->instructor,
            'duration' => $request->duration,
            'level' => $request->level,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('courses.index');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $categories = Category::all();

        return view('courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'slug' => 'required|unique:courses,slug,' . $course->id,
            'description' => 'required',
            'price' => 'required|numeric',
            'instructor' => 'required',
            'duration' => 'required',
            'level' => 'required',
        ]);

        $course->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $request->slug,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'instructor' => $request->instructor,
            'duration' => $request->duration,
            'level' => $request->level,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('courses.index');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index');
    }
}