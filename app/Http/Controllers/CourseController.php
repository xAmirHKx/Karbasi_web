<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['category','lessons','comments'])
            ->orderBy('id','desc')
            ->paginate(10);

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
            'slug' => Str::slug($request->title),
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
        $course->load([
            'category',
            'lessons',
            'comments.user'
        ]);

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
            'description' => 'required',
            'price' => 'required|numeric',
            'instructor' => 'required',
            'duration' => 'required',
            'level' => 'required',
        ]);

        $course->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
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