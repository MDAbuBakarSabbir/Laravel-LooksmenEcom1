@extends('layouts.frontEnd.master')
@section('title')
    REGISTER
@endsection
@section('content')
    <section class="gry-bg py-4">
        <div class="profile">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8 mx-auto">
                        <div class="card">
                            <div class="text-center pt-4">
                                <h1 class="h4 fw-600">
                                    Create an account.
                                </h1>
                            </div>
                            <div class="px-4 py-3 py-lg-4">
                                <div class="">
                                    <form id="reg-form" class="form-default" role="form"
                                        action="{{ route('register') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="_token"
                                            value="kbxvDqGfGdVazCkZ4DhRVh8xW2Ztv6FGgoKTFXGQ">
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Full Name"
                                                name="name" :value="old('name')" required autofocus
                                                autocomplete="name">
                                        </div>

                                        <div class="form-group">
                                            <input type="email" class="form-control" placeholder="Email" name="email"
                                                :value="old('email')" required autocomplete="username">
                                        </div>

                                        <div class="form-group">
                                            <input type="password" class="form-control" placeholder="Password"
                                                name="password" required autocomplete="new-password">
                                        </div>

                                        <div class="form-group">
                                            <input type="password" class="form-control" placeholder="Confirm Password"
                                                name="password_confirmation" required autocomplete="new-password">
                                        </div>


                                        <div class="mb-3">
                                            <label class="aiz-checkbox">
                                                <input type="checkbox" name="checkbox_example_1" required="checkbox_example_1">
                                                <span class="opacity-60">I agree to The <a href="">terms & conditions</a> .</span>
                                                <span class="aiz-square-check"></span>
                                            </label>
                                        </div>

                                        <div class="mb-5">
                                            <button type="submit" class="btn btn-primary btn-block fw-600">Create
                                                Account</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="text-center">
                                    <p class="text-muted mb-0">Already have an account?</p>
                                    <a href="route('login')">Log In</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
