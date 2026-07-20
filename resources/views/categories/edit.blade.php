@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <h4 class="mb-0">

                        ویرایش دسته‌بندی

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

                    <form action="{{ route('categories.update',$category) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">

                            <label class="form-label">

                                نام دسته‌بندی

                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name',$category->name) }}"
                                class="form-control">

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <button class="btn btn-success w-100">

                                    ذخیره تغییرات

                                </button>

                            </div>

                            <div class="col-md-6">

                                <a href="{{ route('categories.index') }}"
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