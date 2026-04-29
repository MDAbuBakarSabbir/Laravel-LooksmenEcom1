@extends('layouts.frontEnd.master')
@section('title')
    COMAPRE
@endsection
@section('content')
    <div class="text-center">
        <div class="row">
            <div class="col-lg-6 text-center text-lg-left">
                <h1 class="fw-600 h4">Compare</h1>
            </div>
            <div class="col-lg-6">
                <ul class="breadcrumb bg-transparent p-0 justify-content-center justify-content-lg-end">
                    <li class="breadcrumb-item opacity-50">
                        <a class="text-reset" href="index.html">Home</a>
                    </li>
                    <li class="text-white fw-600 breadcrumb-item">
                        <a class="text-reset" href="compare.html">"Compare"</a>
                    </li>
                </ul>
            </div>
        </div>
        </section>
        <section class="mb-4">
            <div class="container text-left">
                <div class="bg-white shadow-sm rounded">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                        <div class="fs-15 fw-600">Comparison</div>
                        <a href="compare.html" style="text-decoration: none;"
                            class="btn btn-soft-primary btn-sm fw-600">Reset
                            Compare List</a>
                    </div>
                    <div class="text-center p-4">
                        <p class="fs-17">Your comparison list is empty</p>
                    </div>
                </div>
            </div>
        </section>
    @endsection
