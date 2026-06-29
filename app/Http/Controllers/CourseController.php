<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')->paginate(10);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'slug' => 'required|unique:courses',
            'description' => 'required',
            'price' => 'required',
            'instructor' => 'required',
            'level' => 'required'
        ]);

        Course::create($data);

        return redirect()->route('courses.index');
    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $categories = Category::all();

        return view('courses.edit', compact(
            'course',
            'categories'
        ));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($request->all());

        return redirect()->route('courses.index');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return back();
    }
}