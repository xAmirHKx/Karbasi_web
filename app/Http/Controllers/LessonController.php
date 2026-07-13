<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with('course')->latest()->get();

        return view('lessons.index', compact('lessons'));
    }

    public function create()
    {
        $courses = Course::all();

        return view('lessons.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'title' => 'required',
            'video' => 'required',
            'duration' => 'required',
            'description' => 'nullable',
        ]);

        Lesson::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'video' => $request->video,
            'duration' => $request->duration,
            'description' => $request->description,
            'is_free' => $request->has('is_free'),
            'order' => $request->order,
        ]);

        return redirect()->route('lessons.index')
            ->with('success', 'جلسه با موفقیت ثبت شد.');
    }

    public function show(Lesson $lesson)
    {
        return view('lessons.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        $courses = Course::all();

        return view('lessons.edit', compact('lesson', 'courses'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $request->validate([
            'course_id' => 'required',
            'title' => 'required',
            'video' => 'required',
            'duration' => 'required',
        ]);

        $lesson->update([
    'course_id' => $request->course_id,
    'title' => $request->title,
    'video' => $request->video,
    'duration' => $request->duration,
    'description' => $request->description,
    'order' => $request->order,
    'is_free' => $request->has('is_free'),
]);

        return redirect()->route('lessons.index')
            ->with('success', 'جلسه ویرایش شد.');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('lessons.index')
            ->with('success', 'جلسه حذف شد.');
    }
}