<!DOCTYPE html>
@php
    $settings = \App\Models\Setting::first();
@endphp
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>@yield('page_title', 'Admin Panel') | {{ $settings->site_name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ getPresignedUrl($settings->favicon) }}">
    <!-- Bootstrap select pluings -->
    <link href="{{ asset('adminT/assets/libs/bootstrap-select/bootstrap-select.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- c3 plugin css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('adminT/assets/libs/c3/c3.min.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}" />



    <!-- Sweet Alert-->
    <link href="{{ asset('adminT/assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Table datatable css -->
    <link href="{{ asset('adminT/assets/libs/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('adminT/assets/libs/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('adminT/assets/libs/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('adminT/assets/libs/datatables/fixedHeader.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('adminT/assets/libs/datatables/scroller.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('adminT/assets/libs/datatables/dataTables.colVis.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('adminT/assets/libs/datatables/fixedColumns.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- Responsive Table css -->
    <link href="{{ asset('adminT/assets/libs/rwd-table/rwd-table.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Bootstrap select pluings -->
    <link href="{{ asset('adminT/assets/libs/bootstrap-select/bootstrap-select.min.css') }}" rel="stylesheet"
        type="text/css" />


    <link href="{{ asset('adminT/assets/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('adminT/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Summernote css -->
    <link href="{{ asset('adminT/assets/libs/summernote/summernote-bs4.css') }}" rel="stylesheet" type="text/css" />
    <!-- Plugins css -->
    <link href="{{ asset('adminT/assets/libs/dropify/dropify.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('adminT/assets/libs/bootstrap-tagsinput/bootstrap-tagsinput.css') }}" rel="stylesheet" />
    <link href="{{ asset('adminT/assets/libs/switchery/switchery.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('adminT/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.css') }}" rel="stylesheet"
        type="text/css" />
    {{-- <link href="{{ asset('adminT/assets/libs/clockpicker/bootstrap-clockpicker.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('adminT/assets/libs/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet"
        type="text/css" /> --}}
    <link href="{{ asset('adminT/assets/libs/bootstrap-timepicker/bootstrap-timepicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('adminT/assets/libs/bootstrap-colorpicker/bootstrap-colorpicker.min.css') }}"
        rel="stylesheet">
    {{-- <link rel="stylesheet" href="{{ asset('adminT/assets/css/custom.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('ui/css/toastr.css') }}">

    <!-- Jquery Toast css -->
    <link href="{{ asset('adminT/assets/libs/jquery-toast/jquery.toast.min.css') }}" rel="stylesheet"
        type="text/css" />

    <!-- App css -->
    <link href="{{ asset('adminT/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css"
        id="bootstrap-stylesheet" />
    {{-- <link href="{{ asset('adminT/assets/css/bootstrap-dark.min.css') }}" rel="stylesheet" type="text/css"
     id="bootstrap-stylesheet" /> --}}
    <link href="{{ asset('adminT/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('adminT/assets/css/app.css') }}" rel="stylesheet" type="text/css" id="app-stylesheet" />
    {{-- <link href="{{ asset('adminT/assets/css/app-dark.min.css') }}" rel="stylesheet" type="text/css"
     id="app-stylesheet" /> --}}

    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>

    @yield('css_code')
    <style>
        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        .loader {
            position: fixed;
            z-index: 999;
            width: 100vw;
            height: 100vh;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .🤚 {
            --skin-color: #E4C560;
            --tap-speed: 0.6s;
            --tap-stagger: 0.1s;
            position: relative;
            width: 80px;
            height: 60px;
            margin-left: 80px;
        }

        .🤚:before {
            content: '';
            display: block;
            width: 180%;
            height: 75%;
            position: absolute;
            top: 70%;
            right: 20%;
            background-color: black;
            border-radius: 40px 10px;
            filter: blur(10px);
            opacity: 0.3;
        }

        .🌴 {
            display: block;
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            background-color: var(--skin-color);
            border-radius: 10px 40px;
        }

        .👍 {
            position: absolute;
            width: 120%;
            height: 38px;
            background-color: var(--skin-color);
            bottom: -18%;
            right: 1%;
            transform-origin: calc(100% - 20px) 20px;
            transform: rotate(-20deg);
            border-radius: 30px 20px 20px 10px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.1);
            border-left: 2px solid rgba(0, 0, 0, 0.1);
        }

        .👍:after {
            width: 20%;
            height: 60%;
            content: '';
            background-color: rgba(255, 255, 255, 0.3);
            position: absolute;
            bottom: -8%;
            left: 5px;
            border-radius: 60% 10% 10% 30%;
            border-right: 2px solid rgba(0, 0, 0, 0.05);
        }

        .👉 {
            position: absolute;
            width: 80%;
            height: 35px;
            background-color: var(--skin-color);
            bottom: 32%;
            right: 64%;
            transform-origin: 100% 20px;
            animation-duration: calc(var(--tap-speed) * 2);
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
            transform: rotate(10deg);
        }

        .👉:before {
            content: '';
            position: absolute;
            width: 140%;
            height: 30px;
            background-color: var(--skin-color);
            bottom: 8%;
            right: 65%;
            transform-origin: calc(100% - 20px) 20px;
            transform: rotate(-60deg);
            border-radius: 20px;
        }

        .👉:nth-child(1) {
            animation-delay: 0;
            filter: brightness(70%);
            animation-name: tap-upper-1;
        }

        .👉:nth-child(2) {
            animation-delay: var(--tap-stagger);
            filter: brightness(80%);
            animation-name: tap-upper-2;
        }

        .👉:nth-child(3) {
            animation-delay: calc(var(--tap-stagger) * 2);
            filter: brightness(90%);
            animation-name: tap-upper-3;
        }

        .👉:nth-child(4) {
            animation-delay: calc(var(--tap-stagger) * 3);
            filter: brightness(100%);
            animation-name: tap-upper-4;
        }

        @keyframes tap-upper-1 {

            0%,
            50%,
            100% {
                transform: rotate(10deg) scale(0.4);
            }

            40% {
                transform: rotate(50deg) scale(0.4);
            }
        }

        @keyframes tap-upper-2 {

            0%,
            50%,
            100% {
                transform: rotate(10deg) scale(0.6);
            }

            40% {
                transform: rotate(50deg) scale(0.6);
            }
        }

        @keyframes tap-upper-3 {

            0%,
            50%,
            100% {
                transform: rotate(10deg) scale(0.8);
            }

            40% {
                transform: rotate(50deg) scale(0.8);
            }
        }

        @keyframes tap-upper-4 {

            0%,
            50%,
            100% {
                transform: rotate(10deg) scale(1);
            }

            40% {
                transform: rotate(50deg) scale(1);
            }
        }

        .navbar-custom .app-search {
            max-width: 300px;
            width: 300px !important;
        }
    </style>
</head>

{{-- <body id="body-toggle" data-title="dark"> --}}

<body>
    {{-- <div class="loader">
        <div class="🤚">
            <div class="👉"></div>
            <div class="👉"></div>
            <div class="👉"></div>
            <div class="👉"></div>
            <div class="🌴"></div>
            <div class="👍"></div>
        </div>
    </div> --}}

    <!-- Begin page -->
    <div id="wrapper">


        <!-- Navigation Bar-->
        <!-- Topbar Start -->
        <div class="navbar-custom" style="background-color: #3B3E47;">
            <ul class="list-unstyled topnav-menu float-right mb-0">

                {{-- <li class="d-none d-sm-block dropdown notification-list">
                    <form class="app-search">
                        <div class="app-search-box">
                            <div class="input-group">
                                <input type="text" class="form-control quick_search" placeholder="Search...">
                                <div class="input-group-append">
                                    <button class="btn" type="button">
                                        <i class="fe-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="dropdown-menu search-dropdown" id="search_result">

                    </div>
                </li> --}}

                <li class="dropdown notification-list">
                    <!-- Mobile menu toggle-->
                    <a class="navbar-toggle nav-link">
                        <div class="lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </a>
                    <!-- End mobile menu toggle-->
                </li>
                {{-- <li class="dropdown notification-list">
                    <a title='dark mode / light mode' id="dark-toggle" href="javascript:void(0);"
                        class="nav-link waves-effect waves-light" data-title="dark"
                        data-bsstyle="{{ asset('adminT/assets/css/bootstrap-dark.min.css') }}"
                        data-appstyle="{{ asset('adminT/assets/css/app-dark.min.css') }}">
                        <i class="fe-moon noti-icon"></i>
                    </a>
                </li> --}}
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown"
                        href="javascript:void(0)" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{ asset('adminT/assets/images/users/avatar-1.jpg') }}" alt="user-image" class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                        <!-- item-->
                        <a href="{{ route('admin.profile.index') }}" class="dropdown-item notify-item">
                            <i class="fe-user"></i>
                            <span>Profile</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <!-- item-->
                        <a class="dropdown-item notify-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                           document.getElementById('logout-form').submit();">
                            <i class="fe-log-out"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </li>
            </ul>
            <!-- LOGO -->
            <div class="logo-box">
                <a href="{{ route('admin.dashboard') }}" class="logo text-center logo-light">
                    <span class="logo-lg">
                        <img src="{{ getPresignedUrl($settings->logo) }}" alt="" height="60"
                            width="130">
                        {{-- <span class="logo-lg-text-light">{{ $settings->site_name }}</span> --}}
                    </span>
                    <span class="logo-sm">
                        <img src="{{ getPresignedUrl($settings->favicon) }}" alt="" height="50"
                            width="50">
                        <span class="logo-sm-text-dark" style="display: none">{{ $settings->site_name }}</span>
                    </span>
                </a>
            </div>
            <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
                <li>
                    <button class="button-menu-mobile waves-effect waves-light">
                        <i class="fe-menu"></i>
                    </button>
                </li>
            </ul>
        </div>
        <!-- end Topbar -->

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
