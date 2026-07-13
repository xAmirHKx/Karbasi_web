@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow-lg">

                <div class="card-header bg-primary text-white text-center">

                    <h4 class="mb-0">
                        ورود به حساب کاربری
                    </h4>

                </div>

                <div class="card-body">

                    @if(session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">

                        @csrf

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

                        <div class="form-check mb-3">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="remember">

                            <label class="form-check-label">

                                مرا به خاطر بسپار

                            </label>

                        </div>

                        <button class="btn btn-primary w-100">

                            ورود

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        <a href="{{ route('register') }}">

                            حساب کاربری ندارید؟ ثبت نام کنید

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection