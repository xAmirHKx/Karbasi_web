@extends('layouts.app')

@section('content')

    <div class="container py-4">

        @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger shadow-sm">
            {{ session('error') }}
        </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="fw-bold">

                مدیریت دوره‌ها

            </h2>

            <a href="{{ route('courses.create') }}" class="btn btn-success">

                افزودن دوره

            </a>

        </div>

        @if($courses->count())

        <div class="card shadow-sm border-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-primary">

                        <tr>

                            <th>#</th>

                            <th>عنوان</th>

                            <th>دسته بندی</th>

                            <th>مدرس</th>

                            <th>قیمت</th>

                            <th>جلسات</th>

                            <th class="text-center">عملیات</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($courses as $course)

                        <tr>

                            <td>

                                {{ $course->id }}

                            </td>

                            <td>

                                <strong>

                                    {{ $course->title }}

                                </strong>

                            </td>

                            <td>

                                {{ $course->category?->name ?? 'بدون دسته‌بندی' }}

                            </td>

                            <td>

                                {{ $course->instructor }}

                            </td>

                            <td>

                                @if($course->price==0)

                                <span class="badge bg-success">

                                    رایگان

                                </span>

                                @else

                                {{ number_format($course->price) }}
                                تومان

                                @endif

                            </td>

                            <td>

                                <span class="badge bg-primary">

                                    {{ $course->lessons()->count() }}

                                </span>

                            </td>

                            <td class="text-center">

                                <a href="{{ route('courses.show',$course) }}" class="btn btn-outline-primary btn-sm">

                                    نمایش

                                </a>

                                <a href="{{ route('courses.edit',$course) }}" class="btn btn-outline-warning btn-sm">

                                    ویرایش

                                </a>

                                <form action="{{ route('courses.destroy',$course) }}" method="POST" class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('از حذف دوره مطمئن هستید؟')"
                                        class="btn btn-outline-danger btn-sm">

                                        حذف

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $courses->links() }}
                </div>

            </div>

        </div>

        @else

        <div class="alert alert-warning text-center">

            هنوز هیچ دوره‌ای ثبت نشده است.

        </div>

        @endif

    </div>

@endsection