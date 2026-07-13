<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>دانشنمد</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
    body {

        font-family: 'Vazirmatn', sans-serif;

        background: #f5f6fa;

    }

    .navbar {

        box-shadow: 0 2px 10px rgba(0, 0, 0, .08);

    }

    .card {

        border: none;

        border-radius: 15px;

    }

    .btn {

        border-radius: 10px;

    }

    footer {

        margin-top: 60px;

    }
    </style>

</head>

<body>

    @include('layouts.navigation')

    <main class="py-4">

        @yield('content')

    </main>

    <footer class="bg-dark text-white py-4">

        <div class="container">

            <div class="row">

                <div class="col-md-6">

                    <h5>دانشنمد</h5>

                    <p>

                        سامانه آموزش آنلاین برنامه نویسی

                    </p>

                </div>

                <div class="col-md-6 text-md-end">

                    © {{ date('Y') }}

                    تمامی حقوق محفوظ است.

                </div>

            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
