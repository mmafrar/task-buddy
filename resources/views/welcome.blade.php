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
        <nav class="navbar navbar-standard navbar-expand-lg fixed-top navbar-dark"
            data-navbar-darken-on-scroll="data-navbar-darken-on-scroll">

            <div class="container">
                <a class="navbar-brand" href="/">
                    <span class="text-white dark__text-white">TaskBuddy</span>
                </a>

                <button class="navbar-toggler collapsed"
                    type="button" data-bs-toggle="collapse" data-bs-target="#navbarStandard"
                    aria-controls="navbarStandard" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse scrollbar" id="navbarStandard">

                    @if (Route::has('login'))
                    <ul class="navbar-nav ms-auto">
                        @auth
                        <li class="nav-item">
                            <a class="nav-link text-white dark__text-white" id="navbarDropdownLogin"
                                href="{{ url('/dashboard') }}" role="button" style="font-size:20px;">Dashboard
                            </a>
                        </li>
                        @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link text-white dark__text-white"
                                id="navbarDropdownLogin" style="font-size:20px;">Login
                            </a>
                        </li>
                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a href="{{ route('register') }}"
                                class="nav-link text-white dark__text-white" style="font-size:20px;">Register
                            </a>
                        </li>
                        @endif
                        @endauth
                    </ul>
                    @endif

                </div>
            </div>
        </nav>

        <section class="py-0 overflow-hidden" id="banner" data-bs-theme="light">
            <div class="bg-holder overlay"
                style="background-image:url({{ Vite::asset('resources/images/bg-3.jpg') }});background-position: center bottom;">
            </div>
            <!--/.bg-holder-->
            <div class="container">
                <div class="row flex-center pt-8 pt-lg-10 pb-lg-9 pb-xl-0">
                    <div class="col-md-11 col-lg-8 col-xl-4 pb-7 pb-xl-9 text-center text-xl-start">
                        <h1 class="text-white fw-light">Bring 
                            <span class="typed-text fw-bold"
                                data-typed-text='["organization","efficiency","collaboration","success"]'></span>
                                <br />to your company
                        </h1>
                        <p class="lead text-white opacity-75">With TaskBuddy, you can streamline your project management
                            process, focusing on what matters most—delivering high-quality features and fixing critical bugs. Let
                            us handle the organization while you drive the success of your digital products</p>
                    </div>
                    <div class="col-xl-7 offset-xl-1 align-self-end mt-4 mt-xl-0"></div>
                </div>
            </div>
        </section>

        <section class="bg-light text-center">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <h1 class="fs-2 fs-sm-4 fs-md-5">Here's what's in it for you</h1>
                        <p class="lead">Things you will get right out of the box with Taskbuddy.</p>
                    </div>
                </div>

                <div class="row mt-6">
                    <div class="col-lg-4">
                        <div class="card card-span h-100">
                            <div class="card-body pt-6 pb-4">
                                <h5 class="mb-2">TaskBuddy - Your Project Management Partner</h5>
                                <p>Leverage TaskBuddy's powerful tools to manage your user stories and bugs efficiently.
                                    Our platform integrates seamlessly with your workflow, providing a centralized hub for tracking,
                                    prioritizing, and resolving issues. With TaskBuddy, stay organized and ensure every detail of your
                                    project is addressed, leading to successful and timely deliveries.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 mt-6 mt-lg-0">
                        <div class="card card-span h-100">
                            <div class="card-body pt-6 pb-4">
                                <h5 class="mb-2">Comprehensive Codebase Access</h5>
                                <p>TaskBuddy provides you with full access to all SCSS and JavaScript source code files,
                                    uncompressed and thoroughly documented. This empowers your development team to customize and
                                    extend functionalities, ensuring seamless integration and tailored solutions for managing
                                    user stories and bugs effectively.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-6 mt-lg-0">
                        <div class="card card-span h-100">
                            <div class="card-body pt-6 pb-4">
                                <h5 class="mb-2">Efficient Gulp-Based Workflow</h5>
                                <p>TaskBuddy streamlines your development process with an efficient Gulp-based workflow.
                                    Time-consuming tasks like compiling SCSS and transpiling JavaScript are fully automated, allowing
                                    your team to focus on managing user stories and resolving bugs swiftly and effectively. Enhance
                                    productivity and ensure a smooth development cycle with TaskBuddy's robust automation tools.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="bg-primary pt-8 pb-4" data-bs-theme="light">
            <div class="container">
                <div class="position-absolute btn-back-to-top bg-dark"><a class="text-600 text-light" href="#banner"
                        data-bs-offset-top="0"><span class="fas fa-chevron-up" data-fa-transform="rotate-45"></span></a>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <h5 class="text-uppercase text-white  mb-3">Our Mission</h5>
                        <p class=" text-light">TaskBuddy accelerates user story management and bug resolution by
                            empowering front-end developers to swiftly create customized interfaces. Back-end developers benefit
                            from comprehensive UI components that seamlessly integrate with various server-side systems like
                            Ruby on Rails, Laravel, Express, and more.</p>

                        <div class="icon-group mt-4">
                            <a class="icon-item bg-white text-facebook" href="#!">
                                <span class="fab fa-facebook-f"></span>
                            </a>
                            <a class="icon-item bg-white text-twitter" href="#!">
                                <span class="fab fa-twitter"></span>
                            </a>
                            <a class="icon-item bg-white text-google-plus" href="#!">
                                <span class="fab fa-google-plus-g"></span>
                            </a>
                            <a class="icon-item bg-white text-linkedin" href="#!">
                                <span class="fab fa-linkedin-in"></span>
                            </a>
                            <a class="icon-item bg-white" href="#!">
                                <span class="fab fa-medium-m"></span>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <h5 class="text-uppercase text-white mb-3">Our Vission</h5>
                        <p class="text-light">Our vision at TaskBuddy is to revolutionize the way teams manage user
                            stories and bugs. By providing an intuitive and integrated platform, we empower teams to collaborate
                            seamlessly, innovate fearlessly, and deliver exceptional digital experiences. Together, we aim to set
                            new standards in agile project management, ensuring every development journey is efficient, transparent, and
                            impactful.</p>

                    </div>

                    <div class="col-lg-4">
                        <h5 class="text-uppercase text-white mb-3">Our slogan</h5>
                        <p class="text-light">Unleash Your Team's Potential with TaskBuddy: Streamlined Management for Stories and Bugs.</p>
                    </div>

                    <div class="col ps-lg-6 ps-xl-8">
                        <div class="row mt-5 mt-lg-0">
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/anchor.min.js') }}"></script>
    <script src="{{ asset('js/echarts.min.js') }}"></script>
    <script src="{{ asset('js/all.min.js') }}"></script>
    <script src="{{ asset('js/lodash.min.js') }}"></script>
    <script src="{{ asset('js/list.min.js') }}"></script>
    <script src="{{ asset('js/theme.js') }}"></script>
    <script src="{{ asset('js/typed.js') }}"></script>

</body>

</html>
