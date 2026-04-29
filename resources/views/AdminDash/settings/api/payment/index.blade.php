@extends('layouts.AdminLays.master')
@section('title')
    PAYMENT API
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <img style="height: 70px" src="{{ asset('adminDash/assets/img/layouts/bkash.png') }}"
                        alt="SteadFast">
                    <label class="switch">
                        <input class="status-switch" type="checkbox" data-id="">
                        <span class="slider round" title="Click to change status">
                        </span>
                    </label>

                </div>
                <div class="card-body">
                    <form action="" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Api-Key</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Secret-Key</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Base Url (Optional)</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <img style="height: 60px" src="{{ asset('adminDash/assets/img/layouts/nagad.png') }}"
                        alt="SteadFast">
                    <label class="switch">
                        <input class="status-switch" type="checkbox" data-id="">
                        <span class="slider round" title="Click to change status">
                        </span>
                    </label>

                </div>
                <div class="card-body">
                    <form action="" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Api-Key</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Secret-Key</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Base Url (Optional)</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <img style="height: 80px" src="{{ asset('adminDash/assets/img/layouts/rocket.png') }}"
                        alt="SteadFast">
                    <label class="switch">
                        <input class="status-switch" type="checkbox" data-id="">
                        <span class="slider round" title="Click to change status">
                        </span>
                    </label>

                </div>
                <div class="card-body">
                    <form action="" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Api-Key</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Secret-Key</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Base Url (Optional)</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <img style="height: 40px" src="{{ asset('adminDash/assets/img/layouts/sslcommerz.png') }}"
                        alt="SteadFast">
                    <label class="switch">
                        <input class="status-switch" type="checkbox" data-id="">
                        <span class="slider round" title="Click to change status">
                        </span>
                    </label>

                </div>
                <div class="card-body">
                    <form action="" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Api-Key</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Secret-Key</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Base Url (Optional)</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
