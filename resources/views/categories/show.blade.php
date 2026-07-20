@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <h4 class="mb-0">

                        اطلاعات دسته‌بندی

                    </h4>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <h3 class="fw-bold">

                            {{ $category->name }}

                        </h3>

                    </div>

                    <div class="mb-4">

                        <span class="badge bg-primary fs-6">

                            تعداد دوره‌ها :

                            {{ $category->courses->count() }}

                        </span>

                    </div>

                    <hr>

                    <h5 class="mb-3">

                        دوره‌های این دسته‌بندی

                    </h5>

                    @forelse($category->courses as $course)

                        <div class="border rounded p-3 mb-2 d-flex justify-content-between align-items-center">

                            <div>

                                <strong>

                                    {{ $course->title }}

                                </strong>

                                <br>

                                <small class="text-muted">

                                    {{ $course->instructor }}

                                </small>

                            </div>

                            <a
                                href="{{ route('courses.show',$course) }}"
                                class="btn btn-outline-primary btn-sm">

                                مشاهده

                            </a>

                        </div>

                    @empty

                        <div class="alert alert-warning">

                            هیچ دوره‌ای برای این دسته‌بندی ثبت نشده است.

                        </div>

                    @endforelse

                    <div class="mt-4">

                        <a
                            href="{{ route('categories.index') }}"
                            class="btn btn-secondary">

                            بازگشت

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection