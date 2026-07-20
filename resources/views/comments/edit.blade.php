@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <h4 class="mb-0">
                        ویرایش نظر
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

                    <form action="{{ route('comments.update',$comment) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">
                                دوره
                            </label>

                            <select name="course_id" class="form-select">

                                @foreach($courses as $course)

                                    <option value="{{ $course->id }}"
                                        {{ $comment->course_id == $course->id ? 'selected' : '' }}>

                                        {{ $course->title }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                متن نظر
                            </label>

                            <textarea
                                name="comment"
                                rows="5"
                                class="form-control">{{ old('comment',$comment->comment) }}</textarea>

                        </div>

                        <div class="form-check mb-4">

                            <input
                                type="checkbox"
                                class="form-check-input"
                                id="approved"
                                name="is_approved"
                                {{ $comment->is_approved ? 'checked' : '' }}>

                            <label
                                class="form-check-label"
                                for="approved">

                                تایید شود

                            </label>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <button class="btn btn-success w-100">

                                    ذخیره تغییرات

                                </button>

                            </div>

                            <div class="col-md-6">

                                <a href="{{ route('comments.index') }}"
                                   class="btn btn-secondary w-100">

                                    انصراف

                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection