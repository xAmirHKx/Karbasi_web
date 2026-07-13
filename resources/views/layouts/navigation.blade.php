Amirhossein, [7/13/2026 4:54 PM]
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            دانشنمد
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        صفحه اصلی
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">
                        درباره ما
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">
                        تماس با ما
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                        href="{{ route('courses.index') }}">
                        دوره‌ها
                    </a>
                </li>

                @auth

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                        href="{{ route('categories.index') }}">
                        دسته‌بندی‌ها
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}"
                        href="{{ route('lessons.index') }}">
                        جلسات
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('comments.*') ? 'active' : '' }}"
                        href="{{ route('comments.index') }}">
                        نظرات
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('my.courses') ? 'active' : '' }}"
                        href="{{ route('my.courses') }}">
                        دوره‌های من
                    </a>
                </li>

                @endauth

            </ul>

            <ul class="navbar-nav ms-auto">

                @auth

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        داشبورد
                    </a>
                </li>

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">

                        {{ Auth::user()->name }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                پروفایل
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>

                            <form action="{{ route('logout') }}" method="POST">

                                @csrf

                                <button type="submit" class="dropdown-item text-danger">

                                    خروج

                                </button>

                            </form>

                        </li>

                    </ul>

                </li>

                @else

                <li class="nav-item me-2">

                    Amirhossein, [7/13/2026 4:54 PM]
                    <a href="{{ route('login') }}" class="btn btn-light">

                        ورود

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('register') }}" class="btn btn-warning">

                        ثبت نام

                    </a>

                </li>

                @endauth

            </ul>
        </div>
    </div>
</nav>