@extends('layouts.app')

@section('content')

<div class="container py-5">

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <div class="row">

        <div class="col-lg-8">

            <div class="card shadow-sm mb-4">

                @if($course->thumbnail)

                <img src="{{ asset($course->thumbnail) }}" class="card-img-top" style="height:420px;object-fit:cover;">

                @endif

                <div class="card-body">

                    <h2 class="fw-bold mb-3">

                        {{ $course->title }}

                    </h2>

                    <div class="row mb-4">

                        <div class="col-md-6">

                            <strong>مدرس :</strong>

                            {{ $course->instructor }}

                        </div>

                        <div class="col-md-6">

                            <strong>دسته بندی :</strong>

                            {{ $course->category?->name ?? 'بدون دسته‌بندی' }}

                        </div>

                    </div>

                    <div class="row mb-4">

                        <div class="col-md-6">

                            <strong>مدت دوره :</strong>

                            {{ $course->duration }}

                            دقیقه

                        </div>

                        <div class="col-md-6">

                            <strong>سطح :</strong>

                            {{ $course->level }}

                        </div>

                    </div>

                    <h3 class="text-success mb-4">

                        {{ number_format($course->price) }}

                        تومان

                    </h3>

                    <hr>

                    <h5 class="fw-bold">

                        توضیحات دوره

                    </h5>

                    <p class="text-muted mt-3">

                        {{ $course->description }}

                    </p>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">

                    اطلاعات دوره

                </div>

                <div class="card-body">

                    <p>

                        تعداد جلسات

                        <span class="badge bg-primary float-start">

                            {{ $course->lessons->count() }}

                        </span>

                    </p>

                    <hr>

                    <p>

                        تعداد نظرات

                        <span class="badge bg-dark float-start">

                            {{ $course->comments->count() }}

                        </span>

                    </p>

                    <hr>

                    @php

                    $owned = auth()->check() &&

                    \App\Models\OrderItem::where('course_id',$course->id)

                    ->whereHas('order',function($q){

                    $q->where('user_id',auth()->id())

                    ->where('status','paid');

                    })

                    ->exists();

                    @endphp

                    @if(auth()->check())

                    @if($owned)

                    <button class="btn btn-success w-100 mb-3" disabled>

                        ✔ قبلاً خریداری شده

                    </button>

                    @else

                    <form action="{{ route('courses.buy',$course) }}" method="POST">

                        @csrf

                        <button class="btn btn-primary w-100 mb-3">

                            خرید دوره

                        </button>

                    </form>

                    @endif

                    @else

                    <a href="{{ route('login') }}" class="btn btn-warning w-100 mb-3">

                        ورود برای خرید

                    </a>

                    @endif

                </div>

            </div>

            <div class="card shadow-sm mt-4">

                <div class="card-header">

                    جلسات دوره

                </div>

                <div class="list-group list-group-flush">

                    @forelse($course->lessons as $lesson)

                    <div class="list-group-item d-flex justify-content-between">

                        <span>

                            {{ $lesson->title }}

                        </span>

                        <span class="badge bg-secondary">

                            {{ $lesson->duration }} دقیقه

                        </span>

                    </div>

                    @empty

                    <div class="list-group-item text-center text-muted">

                        جلسه‌ای ثبت نشده است.

                    </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

    <div class="card shadow-sm mt-5">

        <div class="card-header">

            نظرات کاربران

        </div>

        <div class="card-body">

            @forelse($course->comments->where('is_approved',1) as $comment)

            <div class="border rounded p-3 mb-3">

                <h6 class="fw-bold">

                    {{ $comment->user?->name ?? 'کاربر' }}

                </h6>

                <p class="mb-0">

                    {{ $comment->comment }}

                </p>

            </div>

            @empty

            <div class="alert alert-light text-center">

                هنوز نظری برای این دوره ثبت نشده است.

            </div>

            @endforelse

        </div>

    </div>

</div>

@endsection