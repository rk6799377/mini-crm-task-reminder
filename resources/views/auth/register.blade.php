<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
            <div class="row flex-grow">
                <div class="col-lg-4 mx-auto">

                    <div class="auth-form-light text-left p-5">

                        <div class="text-center mb-3">
                            <h2>REGISTER</h2>
                        </div>

                        <h4>Create your account</h4>
                        <h6 class="font-weight-light mb-3">Sign up to continue.</h6>

                        {{-- ERROR --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}" class="pt-3">
                            @csrf

                            {{-- NAME --}}
                            <div class="form-group">
                                <input type="text"
                                       name="name"
                                       value="{{ old('name') }}"
                                       class="form-control form-control-lg"
                                       placeholder="Name"
                                       required>
                            </div>

                            {{-- EMAIL --}}
                            <div class="form-group">
                                <input type="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       class="form-control form-control-lg"
                                       placeholder="Email"
                                       required>
                            </div>

                            {{-- PASSWORD --}}
                            <div class="form-group">
                                <input type="password"
                                       name="password"
                                       class="form-control form-control-lg"
                                       placeholder="Password"
                                       required>
                            </div>

                            {{-- CONFIRM PASSWORD --}}
                            <div class="form-group">
                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control form-control-lg"
                                       placeholder="Confirm Password"
                                       required>
                            </div>

                            {{-- SUBMIT --}}
                            <div class="mt-3 d-grid gap-2">
                                <button type="submit"
                                        class="btn btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
                                    REGISTER
                                </button>
                            </div>

                            {{-- LOGIN LINK --}}
                            <div class="text-center mt-4 font-weight-light">
                                Already have an account?
                                <a href="{{ route('login') }}" class="text-primary">Login</a>
                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/misc.js') }}"></script>
<script src="{{ asset('assets/js/settings.js') }}"></script>
<script src="{{ asset('assets/js/todolist.js') }}"></script>
</body>
</html>