@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold text-primary">
            درباره دانشنمد
        </h1>

        <p class="lead text-muted">
            سامانه آموزش آنلاین برنامه‌نویسی
        </p>

    </div>

    <div class="card shadow-sm">

        <div class="card-body p-5">

            <h4 class="mb-3">
                هدف پروژه
            </h4>

            <p>

                این سامانه با استفاده از Laravel طراحی شده است و امکان مدیریت
                دوره‌های آموزشی، جلسات، دسته‌بندی‌ها، کاربران و نظرات را فراهم می‌کند.

            </p>

            <hr>

            <h4 class="mb-3">
                امکانات سایت
            </h4>

            <ul>

                <li>ثبت نام و ورود کاربران</li>

                <li>مدیریت دوره‌ها</li>

                <li>مدیریت جلسات</li>

                <li>مدیریت دسته‌بندی‌ها</li>

                <li>ثبت و مدیریت نظرات</li>

                <li>خرید دوره</li>

                <li>نمایش دوره‌های خریداری شده</li>

                <li>جستجو و دسته‌بندی دوره‌ها</li>

            </ul>

        </div>

    </div>

</div>

@endsection