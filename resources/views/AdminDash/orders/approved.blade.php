@extends('layouts.adminLays.master')
@section('title')
    APPROVED ORDERS
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            @include('adminDash.orders.extends.status')
        </div>
    </div>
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
                        @forelse ($orders as $order)
                            <tr>
                                <td scope="row"><input type="checkbox" class="order-check"></td>
                                <td class="text-dark font-weight-bold">{{ $order->name }} <br>
                                    {{ $order->phone }}<br>
                                    {{ $order->address }}<br>
                                </td>
                                <td class="text-dark font-weight-bold">
                                    <img style="height: 100px; width: 100px" src="{{ asset('favicon.png') }}"
                                        alt=""><br>
                                    Drop Shouder T-Shirt <br>
                                    Size: XL Colour: White
                                </td>
                                <td class="text-dark font-weight-bold">LM-{{ $order->id }}</td>
                                <td class="text-dark font-weight-bold">
                                    Total: {{ $order->total_amount }} BDT <br>
                                    Paid: {{ $order->paid_amount }} BDT <br>
                                    Due: {{ $order->grand_total }} BDT <br>
                                </td>
                                <td class="text-dark font-weight-bold">
                                    Status: <span class="text-danger">New Order</span><br>
                                    Created at: {{ $order->created_at }} <br>
                                    Created by: {{ $order->created_by }} <br>
                                </td>
                                <td class="text-dark font-weight-bold">
                                    {{ $order->comments }}
                                </td>
                                <td class="text-dark font-weight-bold">
                                    <a href="{{ route('admin.order-show', $order->id) }}"><i class="fa-solid fa-eye"></i></a>
                                    <a href="{{ route('admin.order-edit', $order->id) }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="{{ route('admin.order-destroy', $order->id) }}"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-danger">No Order found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tbody class="searchData" id="searchContent"></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('script')

<script>
    // Master Checkbox
    $(document).on('change', '#orderCheckAll', function () {
        $('.order-check').prop('checked', $(this).prop('checked'));
    });

    // Individual Checkbox
    $(document).on('change', '.order-check', function () {
        if ($('.order-check:checked').length === $('.order-check').length) {
            $('#orderCheckAll').prop('checked', true);
        } else {
            $('#orderCheckAll').prop('checked', false);
        }
    });
</script>


@endsection
