<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        Comment::create([
            'user_id' => auth()->id(),
            'course_id' => $request->course_id,
            'comment' => $request->comment,
        ]);

        return back();
    }
}