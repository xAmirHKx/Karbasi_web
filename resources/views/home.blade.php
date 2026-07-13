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

    <!-- Hero -->

    <div class="bg-primary text-white rounded-4 p-5 mb-5 shadow">

        <div class="row align-items-center">

            <div class="col-lg-7">

                <h1 class="display-5 fw-bold">

                    سامانه آموزش آنلاین دانشنمد

                </h1>

                <p class="lead mt-3">

                    یادگیری برنامه نویسی، طراحی وب، شبکه و امنیت با بهترین
                    دوره‌های آموزشی.

                </p>

                <a href="{{ route('courses.index') }}" class="btn btn-light btn-lg mt-3">

                    مشاهده همه دوره‌ها

                </a>

            </div>

            <div class="col-lg-5 text-center">

                <img src="{{ asset('images/hero.png') }}" class="img-fluid" style="max-height:260px"
                    onerror="this.style.display='none'">

            </div>

        </div>

    </div>

    <!-- Statistics -->

    <div class="row g-4 mb-5">

        <div class="col-md-3">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <h2 class="text-primary">

                        {{ $courses->total() }}

                    </h2>

                    <p class="mb-0">

                        دوره آموزشی

                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <h2 class="text-success">

                        {{ $categories->count() }}

                    </h2>

                    <p class="mb-0">

                        دسته بندی

                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <h2 class="text-danger">

                        {{ \App\Models\User::count() }}

                    </h2>

                    <p class="mb-0">

                        کاربر

                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <h2 class="text-warning">

                        {{ \App\Models\Comment::count() }}

                    </h2>

                    <p class="mb-0">

                        نظر ثبت شده

                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Search -->

    <div class="card shadow-sm mb-5">

        <div class="card-body">

            <form method="GET" action="{{ route('home') }}">

                <div class="row g-3">

                    <div class="col-md-5">

                        <input type="text" name="search" class="form-control" placeholder="جستجوی دوره..."
                            value="{{ request('search') }}">

                    </div>

                    <div class="col-md-4">

                        <select name="category" class="form-select">

                            <option value="">همه دسته بندی ها</option>

                            @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3">

                        <button class="btn btn-primary w-100">

                            جستجو

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <div class="row g-4">

        @forelse($courses as $course)

        <div class="col-lg-4 col-md-6">

            <div class="card h-100 shadow-sm border-0">

                @if($course->thumbnail)

                <img src="{{ asset($course->thumbnail) }}" class="card-img-top" style="height:220px;object-fit:cover;">

                @else

                <img src="{{ asset('images/no-image.png') }}" class="card-img-top"
                    style="height:220px;object-fit:cover;">

                @endif

                <div class="card-body d-flex flex-column">

                    <h5 class="fw-bold">

                        {{ $course->title }}

                    </h5>

                    <p class="small text-secondary mb-2">

                        مدرس:
                        <strong>{{ $course->instructor }}</strong>

                    </p>

                    <p class="small text-muted">

                        دسته بندی:
                        {{ $course->category->name }}

                    </p>

                    <p class="text-muted small">

                        {{ Str::limit($course->short_description,90) }}

                    </p>

                    <div class="mt-auto">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <span class="badge bg-primary">

                                {{ $course->lessons->count() }}
                                جلسه

                            </span>

                            @if($course->price == 0)

                            <span class="badge bg-success">

                                رایگان

                            </span>

                            @else

                            <span class="fw-bold text-success">

                                {{ number_format($course->price) }}
                                تومان

                            </span>

                            @endif

                        </div>

                        <a href="{{ route('courses.show',$course) }}" class="btn btn-outline-primary w-100">

                            مشاهده دوره

                        </a>

                    </div>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-warning text-center">

                هنوز هیچ دوره‌ای ثبت نشده است.

            </div>

        </div>

        @endforelse

    </div>

    <div class="mt-5 d-flex justify-content-center">

        {{ $courses->links() }}

    </div>

</div>

@endsection