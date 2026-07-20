@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <h4 class="mb-0">

                        افزودن نظر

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

                    <form action="{{ route('comments.store') }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                انتخاب دوره

                            </label>

                            <select
                                name="course_id"
                                class="form-select">

                                @foreach($courses as $course)

                                    <option value="{{ $course->id }}">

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
                                class="form-control"
                                placeholder="نظر خود را بنویسید...">{{ old('comment') }}</textarea>

                        </div>

                        <div class="form-check mb-4">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="is_approved"
                                id="approved">

                            <label
                                class="form-check-label"
                                for="approved">

                                تایید شود

                            </label>

                        </div>

                        <div class="d-grid">

                            <button
                                class="btn btn-success">

                                ثبت نظر

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection