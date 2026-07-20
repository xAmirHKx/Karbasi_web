@extends('layouts.app')

@section('content')

<div class="container py-4">

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">

            مدیریت نظرات

        </h2>

        <a href="{{ route('comments.create') }}"
           class="btn btn-success">

            افزودن نظر

        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-primary">

                    <tr>

                        <th>#</th>

                        <th>کاربر</th>

                        <th>دوره</th>

                        <th>نظر</th>

                        <th>وضعیت</th>

                        <th width="240">

                            عملیات

                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($comments as $comment)

                    <tr>

                        <td>

                            {{ $comment->id }}

                        </td>

                        <td>

                            {{ $comment->user->name }}

                        </td>

                        <td>

                            {{ $comment->course->title }}

                        </td>

                        <td>

                            {{ Str::limit($comment->comment,40) }}

                        </td>

                        <td>

                            @if($comment->is_approved)

                                <span class="badge bg-success">

                                    تایید شده

                                </span>

                            @else

                                <span class="badge bg-warning text-dark">

                                    در انتظار

                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('comments.show',$comment) }}"
                               class="btn btn-outline-primary btn-sm">

                                مشاهده

                            </a>

                            <a href="{{ route('comments.edit',$comment) }}"
                               class="btn btn-outline-warning btn-sm">

                                ویرایش

                            </a>

                            <form
                                action="{{ route('comments.destroy',$comment) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('نظر حذف شود؟')"
                                    class="btn btn-outline-danger btn-sm">

                                    حذف

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-4">

                            هنوز نظری ثبت نشده است.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection