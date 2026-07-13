@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">
                        تماس با ما
                    </h3>

                </div>

                <div class="card-body">

                    <p class="lead">

                        در صورت داشتن هرگونه سؤال یا پیشنهاد، از راه‌های زیر با ما در ارتباط باشید.

                    </p>

                    <hr>

                    <div class="row">

                        <div class="col-md-6">

                            <h5>📧 ایمیل</h5>

                            <p>info@daneshnamad.ir</p>

                        </div>

                        <div class="col-md-6">

                            <h5>📱 تلفن</h5>

                            <p>09123456789</p>

                        </div>

                    </div>

                    <hr>

                    <form>

                        <div class="mb-3">

                            <label class="form-label">

                                نام

                            </label>

                            <input type="text" class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                ایمیل

                            </label>

                            <input type="email" class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                پیام

                            </label>

                            <textarea rows="5" class="form-control"></textarea>

                        </div>

                        <button class="btn btn-primary">

                            ارسال پیام

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection