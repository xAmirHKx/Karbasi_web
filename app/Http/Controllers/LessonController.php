<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function store(Request $request)
    {
        Lesson::create($request->all());

        return back();
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return back();
    }
}