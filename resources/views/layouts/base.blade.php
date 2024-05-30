<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <script src="{{ asset('js/simplebar.min.js') }}"></script>
    <link href="{{ asset('css/simplebar.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/theme.min.css') }}" rel="stylesheet">
</head>

<body>
    <main class="main" id="top">
        <div class="container" data-layout="container">
            <nav class="navbar navbar-light navbar-glass navbar-top navbar-expand-lg">

                <button class="btn navbar-toggler-humburger-icon navbar-toggler me-1 me-sm-3" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarStandard" aria-controls="navbarStandard"
                    aria-expanded="false" aria-label="Toggle Navigation">
                    <span class="navbar-toggle-icon"><span class="toggle-line"></span></span>
                </button>

                <a class="navbar-brand me-1 me-sm-3" href="/dashboard">
                    <div class="d-flex align-items-center">
                        <img class="me-2" src="{{ Vite::asset('resources/images/taskbuddy3.png') }}" alt="" width="40" />
                        <span class="font-sans-serif">Task Buddy</span>
                    </div>
                </a>

                <div class="collapse navbar-collapse scrollbar" id="navbarStandard">
                    <ul class="navbar-nav" data-top-nav-dropdowns="data-top-nav-dropdowns">
                        <li class="nav-item">
                            <a class="nav-link text-primary fs-0" href="{{ route('stories.index') }}" id="dashboards">Story</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-primary fs-0" href="{{ route('bugs.index') }}" id="dashboards">Bug</a>
                        </li>
                    </ul>
                </div>

                <ul class="navbar-nav navbar-nav-icons ms-auto flex-row align-items-center">
                    <li class="nav-item">
                        <a class="nav-link text-primary fs-0" href="" id="dashboards">
                            {{ Auth::user()->name }}
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link pe-0 ps-2" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <div class="avatar avatar-xl"></div>
                        </a>
                    </li>

                    @guest
                    @if (Route::has('login'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                    </li>
                    @endif

                    @if (Route::has('register'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                    </li>
                    @endif

                    @else
                    <li class="nav-item">
                        <a class="nav-link text-primary fs-0" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> Logout </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                    @endguest

                </ul>
            </nav>

            <div class="content">
                <!--- Main content Start Here  -->
                <div class="col-lg-12 col-xxl-12 py-3 position-relative">
                    <img class="bg-auth-circle-shape" src="{{ Vite::asset('resources/images/bg-shape.png') }}" alt="" width="250">
                    <img class="bg-auth-circle-shape-2" src="{{ Vite::asset('resources/images/shape-1.png') }}" alt="" width="150">
                    @yield('content')
                </div>
                <!--- End Main content    -->
                <footer class="footer">
                    <div class="row g-0 justify-content-between fs--1 mt-4 mb-3">
                        <div class="col-12 col-sm-auto text-center">
                            <p class="mb-0 text-600">Task Buddy, your trustable tool for managing your important task
                                <span class="d-none d-sm-inline-block">| </span>
                                <br class="d-sm-none" /> 2024 &copy; <a href="">Task Buddy</a>
                            </p>
                        </div>
                    </div>
                </footer>
            </div>

        </div>
    </main>

    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/anchor.min.js') }}"></script>
    <script src="{{ asset('js/echarts.min.js') }}"></script>
    <script src="{{ asset('js/all.min.js') }}"></script>
    <script src="{{ asset('js/lodash.min.js') }}"></script>
    <script src="{{ asset('js/list.min.js') }}"></script>
    <script src="{{ asset('js/theme.js') }}"></script>

</body>

</html>
