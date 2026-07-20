@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <h4 class="mb-0">
                        جزئیات نظر
                    </h4>

                </div>

                <div class="card-body">

                    <table class="table">

                        <tr>
                            <th width="180">
                                نویسنده
                            </th>
                            <td>
                                {{ $comment->user->name }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                دوره
                            </th>
                            <td>
                                {{ $comment->course->title }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                وضعیت
                            </th>
                            <td>

                                @if($comment->is_approved)

                                    <span class="badge bg-success">
                                        تایید شده
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">
                                        در انتظار تایید
                                    </span>

                                @endif

                            </td>
                        </tr>

                        <tr>
                            <th>
                                متن نظر
                            </th>
                            <td>

                                <div class="border rounded p-3 bg-light">

                                    {{ $comment->comment }}

                                </div>

                            </td>
                        </tr>

                        <tr>
                            <th>
                                تاریخ ثبت
                            </th>
                            <td>

                                {{ $comment->created_at->format('Y/m/d H:i') }}

                            </td>
                        </tr>

                    </table>

                    <div class="mt-4">

                        <a href="{{ route('comments.edit',$comment) }}"
                           class="btn btn-warning">

                            ویرایش

                        </a>

                        <a href="{{ route('comments.index') }}"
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