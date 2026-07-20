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

                مدیریت دسته‌بندی‌ها

            </h2>

            <a href="{{ route('categories.create') }}" class="btn btn-success">

                افزودن دسته‌بندی

            </a>

        </div>

        <div class="card shadow-sm border-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-primary">

                        <tr>

                            <th>#</th>

                            <th>نام دسته‌بندی</th>

                            <th>تعداد دوره‌ها</th>

                            <th width="220">عملیات</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                        <tr>

                            <td>

                                {{ $category->id }}

                            </td>

                            <td>

                                <strong>

                                    {{ $category->name }}

                                </strong>

                            </td>

                            <td>

                                <span class="badge bg-primary">

                                    {{ $category->courses_count }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('categories.show',$category) }}"
                                    class="btn btn-outline-primary btn-sm">

                                    مشاهده

                                </a>

                                <a href="{{ route('categories.edit',$category) }}"
                                    class="btn btn-outline-warning btn-sm">

                                    ویرایش

                                </a>

                                <form action="{{ route('categories.destroy',$category) }}" method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('حذف شود؟')" class="btn btn-outline-danger btn-sm">

                                        حذف

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="4" class="text-center py-4">

                                هنوز دسته‌بندی ثبت نشده است.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $categories->links() }}
                </div>

            </div>

        </div>

    </div>

@endsection