@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="fw-bold mb-4">

        داشبورد مدیریت

    </h2>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">

            <div class="card shadow-sm text-center">

                <div class="card-body">

                    <h1 class="text-primary">

                        {{ \App\Models\Course::count() }}

                    </h1>

                    <h5>

                        دوره‌ها

                    </h5>

                    <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-sm mt-3">

                        مدیریت

                    </a>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow-sm text-center">

                <div class="card-body">

                    <h1 class="text-success">

                        {{ \App\Models\Category::count() }}

                    </h1>

                    <h5>

                        دسته‌بندی‌ها

                    </h5>

                    <a href="{{ route('categories.index') }}" class="btn btn-outline-success btn-sm mt-3">

                        مدیریت

                    </a>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow-sm text-center">

                <div class="card-body">

                    <h1 class="text-warning">

                        {{ \App\Models\Lesson::count() }}

                    </h1>

                    <h5>

                        جلسات

                    </h5>

                    <a href="{{ route('lessons.index') }}" class="btn btn-outline-warning btn-sm mt-3">

                        مدیریت

                    </a>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card shadow-sm text-center">

                <div class="card-body">

                    <h1 class="text-danger">

                        {{ \App\Models\Comment::count() }}

                    </h1>

                    <h5>

                        نظرات

                    </h5>

                    <a href="{{ route('comments.index') }}" class="btn btn-outline-danger btn-sm mt-3">

                        مدیریت

                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-5">

        <div class="col-lg-6">

            <div class="card shadow-sm">

                <div class="card-header">

                    آخرین دوره‌ها

                </div>

                <div class="list-group list-group-flush">

                    @foreach(\App\Models\Course::latest()->take(5)->get() as $course)

                    <div class="list-group-item">

                        {{ $course->title }}

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card shadow-sm">

                <div class="card-header">

                    آخرین نظرات

                </div>

                <div class="list-group list-group-flush">

                    @foreach(\App\Models\Comment::latest()->take(5)->get() as $comment)

                    <div class="list-group-item">

                        {{ $comment->user->name }}

                        -

                        {{ Str::limit($comment->comment,40) }}

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

    <div class="card shadow-sm mt-5">

        <div class="card-header">

            خوش آمدید

        </div>

        <div class="card-body">

            <h5>

                {{ Auth::user()->name }}

            </h5>

            <p class="text-muted">

                از طریق منوی بالا می‌توانید دوره‌ها، دسته‌بندی‌ها، جلسات و نظرات را مدیریت کنید.

            </p>

        </div>

    </div>

</div>

@endsection