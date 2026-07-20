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

            مدیریت جلسات

        </h2>

        <a href="{{ route('lessons.create') }}"
           class="btn btn-success">

            افزودن جلسه

        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-primary">

                    <tr>

                        <th>#</th>
                        <th>عنوان جلسه</th>
                        <th>دوره</th>
                        <th>ترتیب</th>
                        <th>مدت</th>
                        <th width="230">عملیات</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($lessons as $lesson)

                    <tr>

                        <td>

                            {{ $lesson->id }}

                        </td>

                        <td>

                            <strong>

                                {{ $lesson->title }}

                            </strong>

                        </td>

                        <td>

                            {{ $lesson->course->title }}

                        </td>

                        <td>

                            <span class="badge bg-primary">

                                {{ $lesson->order }}

                            </span>

                        </td>

                        <td>

                            {{ $lesson->duration }} دقیقه

                        </td>

                        <td>

                            <a href="{{ route('lessons.show',$lesson) }}"
                               class="btn btn-outline-primary btn-sm">

                                مشاهده

                            </a>

                            <a href="{{ route('lessons.edit',$lesson) }}"
                               class="btn btn-outline-warning btn-sm">

                                ویرایش

                            </a>

                            <form
                                action="{{ route('lessons.destroy',$lesson) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('جلسه حذف شود؟')"
                                    class="btn btn-outline-danger btn-sm">

                                    حذف

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-4">

                            هنوز جلسه‌ای ثبت نشده است.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection