@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-lg">

                <div class="card-header bg-success text-white text-center">

                    <h4 class="mb-0">
                        ثبت نام
                    </h4>

                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('register') }}">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                نام و نام خانوادگی

                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                ایمیل

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                رمز عبور

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                تکرار رمز عبور

                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                required>

                        </div>

                        <button class="btn btn-success w-100">

                            ثبت نام

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        <a href="{{ route('login') }}">

                            قبلاً ثبت نام کرده‌اید؟ ورود

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection 