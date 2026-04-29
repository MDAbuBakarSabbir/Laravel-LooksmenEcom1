@extends('layouts.frontEnd.master')
@section('title')
    LOGIN
@endsection
@section('content')
    <section class="gry-bg py-5">
        <div class="profile">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8 mx-auto">
                        <div class="card">
                            <div class="text-center pt-4">
                                <h1 class="h4 fw-600">
                                    Login to your account.
                                </h1>
                            </div>

                            <div class="px-4 py-3 py-lg-4">
                                <div class="">
                                    <form class="form-default" role="form" action="{{ route('login') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <input type="email" autofocus class="form-control" :value="old('email')"
                                                placeholder="Email" name="email" id="email" autocomplete="username"
                                                required>
                                        </div>

                                        <div class="form-group">
                                            <input type="password" autocomplete="current-password" class="form-control "
                                                placeholder="Password" name="password" id="password" required>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-6">
                                                <label class="aiz-checkbox">
                                                    <input type="checkbox" name="remember" id="remember_me">
                                                    <span class="opacity-60">Remember Me</span>
                                                    <span class="aiz-square-check"></span>
                                                </label>
                                            </div>
                                            @if (Route::has('password.request'))
                                                <div class="col-6 text-right">
                                                    <a href="{{ route('password.request') }}"
                                                        class="text-reset opacity-60 fs-14">Forgot password?</a>
                                                </div>
                                            @endif

                                        </div>

                                        <div class="mb-5">
                                            <button type="submit" class="btn btn-primary btn-block fw-600">Login</button>
                                        </div>
                                    </form>


                                </div>
                                <div class="text-center">
                                    <p class="text-muted mb-0">Dont have an account?</p>
                                    <a href="{{route('register')}}">Register Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
