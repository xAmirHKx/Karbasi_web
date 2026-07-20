@extends('layouts.app')

@section('content')

    <div class="container py-4">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow-sm border-0">

                    <div class="card-header">

                        <h4 class="mb-0">

                            اطلاعات جلسه

                        </h4>

                    </div>

                    <div class="card-body">

                        <h3 class="fw-bold mb-4">

                            {{ $lesson->title }}

                        </h3>

                        <table class="table">

                            <tr>

                                <th width="180">

                                    دوره

                                </th>

                                <td>

                                    {{ $lesson->course->title }}

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    ترتیب جلسه

                                </th>

                                <td>

                                    <span class="badge bg-primary">

                                        {{ $lesson->order }}

                                    </span>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    مدت

                                </th>

                                <td>

                                    {{ $lesson->duration }} دقیقه

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    لینک ویدیو

                                </th>

                                <td>

                                    @if($lesson->video_url)

                                    <a href="{{ $lesson->video_url }}" target="_blank"
                                        class="btn btn-outline-success btn-sm">

                                        مشاهده ویدیو

                                    </a>

                                    @else

                                    <span class="text-danger">

                                        ثبت نشده

                                    </span>

                                    @endif

                                </td>

                            </tr>

                        </table>

                        <div class="mt-4">

                            <a href="{{ route('lessons.edit',$lesson) }}" class="btn btn-warning">

                                ویرایش

                            </a>

                            <a href="{{ route('lessons.index') }}" class="btn btn-secondary">

                                بازگشت

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection