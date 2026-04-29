@extends('layouts.frontEnd.master')
@section('title')
    CART
@endsection
@section('content')
    <section class="mb-4">
        <div class="container text-left">
            <div class="bg-white shadow-sm rounded">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <div class="fs-15 fw-600">Comparison</div>
                    <a href="compare.html" style="text-decoration: none;" class="btn btn-soft-primary btn-sm fw-600">Reset
                        Compare List</a>
                </div>
                <div class="text-center p-4">
                    <p class="fs-17">Your comparison list is empty</p>
                </div>
            </div>
        </div>
    </section>
    <form class="form-default" data-toggle="validator" action="https://www.store.looksmen.com/order" role="form"
        method="POST">
        <input type="hidden" name="_token" value="kbxvDqGfGdVazCkZ4DhRVh8xW2Ztv6FGgoKTFXGQ">
        <section class="mb-4" id="cart-summary">
            <div class="container">

                <div class="row">

                </div>

                <div class="row">
                    <div class="col-xl-8 mx-auto">
                        <div class="shadow-sm bg-white p-4 rounded">
                            <div class="text-center p-3">
                                <i class="las la-frown la-3x opacity-60 mb-3"></i>
                                <h3 class="h4 fw-700">Your Cart is empty</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

    </form>
@endsection
