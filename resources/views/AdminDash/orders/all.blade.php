@extends('layouts.AdminLays.master')
@section('title')
    ALL ORDERS
@endsection

@section('content')
    <style>
        #actionButtonsContainer {
            display: none;
            position: absolute;

            z-index: 10;
            background-color: white;
            border: 1px solid #ccc;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 5px;
            border-radius: 4px;
            min-width: 150px;
        }

        .action-btn {
            width: 100%;
            text-align: left;
            margin-bottom: 2px;
        }

        .actionButtonsContainerClass {

            display: none;
            position: absolute;

            z-index: 10;
            background-color: white;

            border: 1px solid #ccc;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 5px;
            border-radius: 4px;
            min-width: 150px;
        }
    </style>
    @include('adminDash.orders.extends.status')
    @include('adminDash.orders.extends.sort')
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col"><input type="checkbox" id="orderCheckAll"></th>
                            <th scope="col">Customer</th>
                            <th scope="col">Product</th>
                            <th scope="col">Invoice ID</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Status</th>
                            <th scope="col">Comment</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody class="oldData">
                        @include('AdminDash.orders.extends.order_rows', ['orders' => $countorders])
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

