@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <h4 class="mb-0">

                        افزودن جلسه

                    </h4>

                </div>

                <div class="card-body">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form action="{{ route('lessons.store') }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                دوره

                            </label>

                            <select name="course_id" class="form-select">

                                @foreach($courses as $course)

                                    <option value="{{ $course->id }}">

                                        {{ $course->title }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                عنوان جلسه

                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                class="form-control">

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    ترتیب جلسه

                                </label>

                                <input
                                    type="number"
                                    name="order"
                                    value="{{ old('order') }}"
                                    class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    مدت (دقیقه)

                                </label>

                                <input
                                    type="number"
                                    name="duration"
                                    value="{{ old('duration') }}"
                                    class="form-control">

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                لینک ویدیو

                            </label>

                            <input
                                type="text"
                                name="video_url"
                                value="{{ old('video_url') }}"
                                class="form-control">

                        </div>

                        <div class="d-grid">

                            <button class="btn btn-success">

                                ثبت جلسه

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection