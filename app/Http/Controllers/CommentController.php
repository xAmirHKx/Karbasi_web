<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Course;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['user', 'course'])->latest()->get();

        return view('comments.index', compact('comments'));
    }

    public function create()
    {
        $courses = Course::all();

        return view('comments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'comment' => 'required',
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'course_id' => $request->course_id,
            'comment' => $request->comment,
            'is_approved' => $request->has('is_approved'),
        ]);

        return redirect()->route('comments.index')
            ->with('success', 'نظر ثبت شد.');
    }

    public function show(Comment $comment)
    {
        return view('comments.show', compact('comment'));
    }

    public function edit(Comment $comment)
    {
        $courses = Course::all();

        return view('comments.edit', compact('comment', 'courses'));
    }

    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'course_id' => 'required',
            'comment' => 'required',
        ]);

        $comment->update([
            'course_id' => $request->course_id,
            'comment' => $request->comment,
            'is_approved' => $request->has('is_approved'),
        ]);

        return redirect()->route('comments.index')
            ->with('success', 'نظر ویرایش شد.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()->route('comments.index')
            ->with('success', 'نظر حذف شد.');
    }
}