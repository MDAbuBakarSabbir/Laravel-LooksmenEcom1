@extends('layouts.frontEnd.master')
@section('hide_everything')
@endsection
@section('title')
    CHECKOUT
@endsection
@section('content')
    <section class="pt-5 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 mx-auto">
                    <div class="row aiz-steps arrow-divider">
                        <div class="col">
                            <div class="text-center text-primary">
                                <i class="la-3x mb-2 las la-shopping-cart"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block">1. My Cart</h3>
                            </div>
                        </div>
                        <div class="col active">
                            <div class="text-center">
                                <i class="la-3x mb-2 opacity-50 las la-map"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block opacity-50">2. Shipping info</h3>
                            </div>
                        </div>
                        <div class="col">
                            <div class="text-center">
                                <i class="la-3x mb-2 opacity-50 las la-credit-card"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block opacity-50">4. Payment</h3>
                            </div>
                        </div>
                        <div class="col">
                            <div class="text-center">
                                <i class="la-3x mb-2 opacity-50 las la-check-circle"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block opacity-50">5. Confirmation</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="row">
        <div class="col-lg">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('order.store') }}" method="post" id="checkoutForm">
                        @csrf
                        <div class="customer_details">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Your Name
                                    @auth
                                        <span>(Optional)</span>
                                    @else
                                        <span class="text-danger">*</span>
                                    @endauth
                                </label>
                                <input type="text" class="form-control" name="name" id="name" required
                                    placeholder="আপনার নাম" title="আপনার নাম">
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Your District
                                    @auth
                                        <span>(Optional)</span>
                                    @else
                                        <span class="text-danger">*</span>
                                    @endauth
                                </label>
                                <select class="form-control" class="dropdown-groups select2-hidden-accessible" required
                                    name="district_id" data-select2-id="1" tabindex="-1" aria-hidden="true"
                                    id="district_select">
                                    <option value="null" disabled selected>আপনার জেলা</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}" data-charge="{{ $district->delivery_charge }}">
                                            {{ $district->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select your district.</div>
                            </div>
                            @auth
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Your Address
                                        @auth
                                            <span>(Optional)</span>
                                        @else
                                            <span class="text-danger">*</span>
                                        @endauth
                                    </label>
                                    <textarea type="text" class="form-control" name="address" id="address" placeholder="আপনার সম্পূর্ণ ঠিকানা"
                                        title="আপনার সম্পূর্ণ ঠিকানা"></textarea>
                                    <div class="invalid-feedback">Please provide your detailed address.</div>
                                </div>
                                <div class="shadow-sm bg-white p-4 rounded mb-4">
                                    <div class="row gutters-5">
                                        @foreach ($addresses as $address)
                                            <div class="col-md-6 col-12 mb-3">
                                                <label class="aiz-megabox d-block bg-white mb-0">
                                                    <input type="radio" name="address_id" value="29" required="">
                                                    <span class="d-flex p-3 aiz-megabox-elem">
                                                        <span class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                        <span class="flex-grow-1 pl-3 text-left">
                                                            <div>
                                                                <span class="opacity-60">Name:</span>
                                                                <span class="fw-600 ml-2">{{ $address->name }}</span>
                                                            </div>
                                                            <div>
                                                                <span class="opacity-60">Address:</span>
                                                                <span class="fw-600 ml-2">
                                                                    {{ $address->address }},
                                                                    {{ $address->thana->name ?? 'N/A' }},
                                                                    {{ $address->district->name ?? 'N/A' }}
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="opacity-60">Phone:</span>
                                                                <span class="fw-600 ml-2">{{ $address->phone }}</span>
                                                            </div>
                                                        </span>
                                                    </span>
                                                </label>
                                                <div class="dropdown position-absolute right-0 top-0">
                                                    <button class="btn bg-gray px-2" type="button" data-toggle="dropdown">
                                                        <i class="la la-ellipsis-v"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right"
                                                        aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item" onclick="edit_address('29')">
                                                            Edit
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        <input type="hidden" name="checkout_type" value="logged">
                                        <div class="col-md-6 col-12 mx-auto mb-3">
                                            <div class="border p-3 rounded mb-3 c-pointer text-center bg-white h-100 d-flex flex-column justify-content-center"
                                                onclick="add_new_address()">
                                                <i class="las la-plus la-2x mb-3"></i>
                                                <div class="alpha-7">Add New Address</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Your Address<span class="text-danger">*</span></label>
                                    <textarea type="text" class="form-control" name="address" id="address" placeholder="আপনার সম্পূর্ণ ঠিকানা"
                                        title="আপনার সম্পূর্ণ ঠিকানা" required></textarea>
                                    <div class="invalid-feedback">Please provide your detailed address.</div>
                                </div>
                            @endauth
                                <div class="form-group">
                                <label for="exampleInputPassword1">Your Phone Number<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="phone" id="phone"
                                    placeholder="Ex:01XXXXXXXXX" title="আপনার মোবাইল নাম্বার"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');" id="phone" name="phone">
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                                <div id="scanLoading" class="mt-2 text-info d-none">
                                    <span class="spinner-border spinner-border-sm"></span>
                                    Checking courier records...
                                </div>
                                <div id="courierInfo" class="mt-2 d-none">
                                    <p>
                                        <strong class="text-info">Total Parcel: <span id="totalParcel"></span></strong> |
                                        {{-- <strong class="text-danger">Delivered: <span id="deliveredParcel"></span></strong> | --}}
                                        <strong class="text-danger">Cancelled: <span id="cancelledParcel"></span></strong> |
                                        <strong id="successRateText">Success Rate: <span id="successRate"></span>%</strong>
                                    </p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Note</label>
                                <textarea type="text" class="form-control" placeholder="অর্ডার নোট" title="অর্ডার নোট" name="note"></textarea>
                            </div>

                        </div>



                        <div class="d-flex justify-content-around mb-3">
                            <div class="form-check mr-2 h6">
                                <input class="form-check-input payment_method" type="radio" name="payment"
                                    id="cod" value="cod" checked>
                                <label class="form-check-label" for="flexRadioDefault1">Cash on Delivery </label>
                            </div>
                            @if ($featuresConfig['payment_api'] == '1')
                                <div class="form-check h6">
                                    <input class="form-check-input payment_method" type="radio" name="payment"
                                        id="prepaid" value="prepaid">
                                    <label class="form-check-label" for="flexRadioDefault2">Prepayment</label>
                                </div>
                            @endif
                        </div>
                        @auth
                            <div class="form-group">
                                <label for="coupons" class="fw-600">Coupons</label>
                                <div class="d-flex align-items-start"> {{-- align-items-start দিন যাতে মেসেজ নিচে জায়গা পায় --}}
                                    <div class="flex-grow-1">
                                        <input type="text" class="form-control" id="coupon_code"
                                            placeholder="Enter Your Coupon Code">
                                        <input type="hidden" name="coupon_code" id="applied_coupon_name">
                                        <div id="coupon_error_feedback" class="invalid-feedback"></div>
                                        <div id="coupon_success_feedback" class="valid-feedback text-success"></div>
                                    </div>
                                    <button type="button" onclick="applyCoupon()" class="btn btn-primary ml-2"
                                        id="coupon_apply_btn">
                                        <span id="btn_text">Apply</span>
                                        <span id="btn_spinner" class="spinner-border spinner-border-sm d-none"></span>
                                    </button>
                                </div>
                            </div>
                        @endauth


                        <hr>

                        <div class="card">
                            <div class="card-header text-center">
                                <h4>Order Summery</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive mb-3">
                                    <table class="table table-borderless">
                                        <thead class="thead-light">
                                            <tr>
                                                <th scope="col">Product</th>
                                                <th scope="col">Price</th>
                                                <th scope="col">Quantity</th>
                                                <th scope="col">Total</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $subtotal = 0; @endphp
                                            @foreach ($cart as $key => $rawItem)
                                                @php
                                                    $isDb = is_object($rawItem);
                                                    $id = $isDb ? $rawItem->cart_id : $key;
                                                    $name = $isDb
                                                        ? $rawItem->product->title ?? $rawItem->name
                                                        : $rawItem['name'];
                                                    $image = $isDb
                                                        ? $rawItem->product->thumbnail_img ?? $rawItem->image
                                                        : $rawItem['image'];
                                                    $price = $isDb
                                                        ? $rawItem->product->new_price ?? $rawItem->price
                                                        : $rawItem['price'];
                                                    $qty = $isDb ? $rawItem->quantity : $rawItem['quantity'];
                                                    $stock = $isDb
                                                        ? $rawItem->product->stock ?? 10
                                                        : $rawItem['stock'] ?? 10;
                                                    $code = $isDb
                                                        ? $rawItem->product->code ?? 'N/A'
                                                        : $rawItem['code'] ?? 'N/A';

                                                    $cleanPrice = (float) str_replace(',', '', $price);
                                                    $line_total = $cleanPrice * (int) $qty;
                                                    $subtotal += $line_total;
                                                @endphp

                                                <tr class="border-bottom cart-row-{{ $id }}">
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ asset($image) }}"
                                                                class="size-60px mr-2 rounded">
                                                            <div>
                                                                <span
                                                                    class="fs-14 fw-600 d-block">{{ $name }}</span>
                                                                <small class="text-info font-weight-bold">Code:
                                                                    {{ $code }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>৳ {{ $price }}</td>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-center">
                                                            <div class="input-group aiz-plus-minus" style="width: 100px;">
                                                                <div class="input-group-prepend">
                                                                    <button class="btn btn-outline-secondary btn-sm"
                                                                        type="button"
                                                                        onclick="changeQuantity('{{ $id }}', -1)">
                                                                        <i class="las la-minus"></i>
                                                                    </button>
                                                                </div>
                                                                <input type="text"
                                                                    class="form-control form-control-sm text-center cart-qty-{{ $id }}"
                                                                    data-max="{{ $stock }}"
                                                                    value="{{ $qty }}" readonly>
                                                                <div class="input-group-append">
                                                                    <button class="btn btn-outline-secondary btn-sm"
                                                                        type="button"
                                                                        onclick="changeQuantity('{{ $id }}', 1)">
                                                                        <i class="las la-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="fw-600 text-primary">৳<span
                                                            class="line-total-{{ $id }}">
                                                            {{ $line_total }}</span></td>
                                                    <td class="text-right">
                                                        <button onclick="removeguest('{{ $id }}')"
                                                            class="btn btn-soft-danger btn-circle btn-sm">
                                                            <i class="las la-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div>
                                <div id="order_summary mt-4">
                                    <div class="d-flex justify-content-between h6">
                                        <strong>Sub Total : </strong>
                                        <strong>৳<span class="all-subtotal" id="summary-subtotal">
                                                {{ $subtotal }}</span>Tk</strong>

                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between h6">
                                        <strong>Shipping Charge :</strong>
                                        <strong>৳<span id="charge_display">0</span> TK</strong>
                                    </div>
                                    <hr>
                                    {{-- @auth --}}
                                    <div class="d-flex justify-content-between h6">
                                        <strong>Discount Amount :</strong>
                                        <strong>৳<span id="discount_amount">0</span>TK</strong>
                                    </div>
                                    {{-- @endauth --}}
                                    <hr>
                                    <div class="d-flex justify-content-between h6">
                                        <strong>Grand Total :</strong>
                                        <strong>৳<span id="grand-total">{{ $subtotal }}</span>Tk</strong>
                                    </div>
                                    <input type="hidden" name="total_amount" id="hidden_total_amount"
                                        value="{{ $subtotal }}">
                                    <input type="hidden" name="delivery_charge" id="hidden_charge_display"
                                        value="">
                                    <input type="hidden" name="coupon_discount" id="hidden_coupon_discount"
                                        value="0">
                                    <input type="hidden" name="grand_total" id="hidden_grand_total"
                                        value="{{ $subtotal }}">

                                </div>
                            </div>
                        </div>


                        <div class="modal-footer align-item-end ">
                            <div class="form-buttons">
                                @php
                                    if (auth()->check()) {
                                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                                    } else {
                                        $cartCount = count(session('cart', []));
                                    }
                                @endphp
                                @if ($cartCount == 0)
                                    <a href="{{ url('/') }}" class="btn btn-light mr-3">Continue Shopping</a>
                                @else
                                    <a href="{{ url('/cart/view') }}" class="btn btn-light mr-3">View Cart</a>
                                    <button type="submit" id="confirm_order_btn"
                                        class="btn btn-primary procced-next-btn" disabled="disabled">Confirm
                                        Order</button>
                                    <button type="submit" id="proceed_payment_btn" style="display: none;"
                                        class="btn btn-primary procced-next-btn">Proceed to Payment</button>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-buttons {}

        @media(max-width: 576px) {
            .form-buttons {
                display: flex;
                justify-content: space-between;
            }

            .form-buttons .btn {
                height: 50px;
                width: 155px;
            }
        }

        /* Select2 hidden থাকলেও যাতে ব্রাউজার validation মেসেজ দেখাতে পারে */
        .select2-hidden-accessible {
            border: 0 !important;
            clip: rect(0 0 0 0) !important;
            height: 1px !important;
            margin: -1px !important;
            overflow: hidden !important;
            padding: 0 !important;
            position: absolute !important;
            width: 1px !important;
        }
    </style>


    <hr>

    @if ($featuresConfig['payment_api'] == '1')
        <div class="modal fade" id="paymentOptionModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm" role="document" style="max-width: 450px;">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-light">
                        <h6 class="modal-title fw-600">পেমেন্ট মাধ্যম নির্বাচন করুন</h6>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="text-center text-muted mb-4">অর্ডারটি কনফার্ম করতে অগ্রিম ডেলিভারি চার্জ পরিশোধ করুন।
                        </p>

                        <div class="row g-3">
                            <div class="col-lg-6 mb-3">
                                <div class="payment-card text-center p-3 border rounded cursor-pointer h-100 d-flex flex-column align-items-center justify-content-center"
                                    onclick="submitWithGateway('bkash')">
                                    <img src="https://www.logo.wine/a/logo/BKash/BKash-Logo.wine.svg" class="img-fluid"
                                        style="max-height: 100px;" alt="bKash">
                                    <span class="d-block mt-2 small fw-600">bKash</span>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <div class="payment-card text-center p-3 border rounded cursor-pointer h-100 d-flex flex-column align-items-center justify-content-center"
                                    onclick="submitWithGateway('ssl')">
                                    <img src="{{ asset('frontEnd/assets/img/OthersPayments.png') }}" class="img-fluid"
                                        style="max-height: 100px;" alt="SSLCommerz">
                                    <span class="d-block mt-2 small fw-600">Cards/Others</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            // ড্রপডাউন আইডি ঠিক আছে কি না নিশ্চিত করুন
            $(document).on('change', '#district_select', function() {

                // সিলেক্টেড অপশন থেকে ডেটা নেওয়া
                let selectedOption = $(this).find(':selected');
                let charge = selectedOption.data('charge');

                console.log("Selected Charge:", charge); // এটি চেক করার জন্য (ব্রাউজার কনসোলে দেখা যাবে)

                if (charge !== undefined && charge !== "") {
                    $('#charge_display').text(charge);
                    $('#hidden_charge_display').val(charge);
                } else {
                    $('#charge_display').text('0');
                }
            });
        });
    </script>

    <script>
        const $featuresConfig = @json($featuresConfig);
        $(document).on('change', 'input[name="payment"]', function() {
            updateOrderButtons();
        });
        let scanTimer = null;

        $('#phone').on('keyup', function() {
            let phone = $('#phone').val();
            let phoneRegex = /^(01)[3-9][0-9]{8}$/;
            let isPhoneValid = phoneRegex.test(phone);
            // let phone = $(this).val();

            if (phone.length !== 11 && !isPhoneValid) return;

            clearTimeout(scanTimer);

            scanTimer = setTimeout(() => {

                $('#scanLoading').removeClass('d-none');
                $('#courierInfo').addClass('d-none');

                $('input[name=payment]').prop('disabled', true);
                $('#confirm_order_btn, #proceed_payment_btn').addClass('disabled').attr('disabled', true);

                $.post("{{ route('check.fraud') }}", {
                    phone: phone,
                    _token: "{{ csrf_token() }}"
                }, function(res) {

                    $('#scanLoading').addClass('d-none');

                    if (!res.success) {
                        Toast.fire({
                            icon: 'error',
                            title: res.message
                        });
                        return;
                    }

                    $('#courierInfo').removeClass('d-none');

                    $('#totalParcel').text(res.data.total);
                    $('#deliveredParcel').text(res.data.delivered);
                    $('#cancelledParcel').text(res.data.cancelled);
                    $('#successRate').text(res.data.success_rate);

                    // Success rate color logic
                    if ($featuresConfig['payment_api'] == '1') {
                        if (res.data.total === 0) {
                            $('#successRateText').css('color', 'green');
                            $('#cod').prop('disabled', false).prop('checked', true);
                            $('#prepaid').prop('disabled', false);
                            $('#confirm_order_btn,#proceed_payment_btn').removeClass('disabled')
                                .removeAttr('disabled');
                            updateOrderButtons();
                        } else if (res.data.success_rate < res.min_rate) {
                            $('#successRateText').css('color', 'red');

                            $('#cod').prop('disabled', true);
                            $('#prepaid').prop('disabled', false).prop('checked', true);
                            $('#proceed_payment_btn').removeClass('disabled').removeAttr(
                                'disabled');
                            updateOrderButtons();

                            Swal.fire({
                                icon: 'warning',
                                title: 'Low Success Rate',
                                text: 'Cash on Delivery is disabled. Please use Prepayment.'
                            });
                        } else {
                            $('#successRateText').css('color', 'green');
                            $('#cod').prop('disabled', false).prop('checked', true);
                            $('#prepaid').prop('disabled', false);
                            $('#confirm_order_btn,#proceed_payment_btn').removeClass('disabled')
                                .removeAttr('disabled');
                            updateOrderButtons();
                        }

                        // Total parcel = 0 → COD allowed
                        if (res.data.total === 0) {
                            $('#cod').prop('disabled', false);
                        }
                    } else {
                        $('#confirm_order_btn').removeClass('disabled')
                            .removeAttr('disabled');
                        $('#cod').prop('disabled', false);
                        updateOrderButtons();

                    }

                }).fail(function() {
                    $('#scanLoading').addClass('d-none');
                    $('#cod').prop('disabled', false);
                    $('#prepaid').prop('disabled', false);
                    $('#confirm_order_btn, #proceed_payment_btn').removeClass('disabled')
                        .removeAttr('disabled');
                    Toast.fire({
                        icon: 'error',
                        title: 'Courier check failed.'
                    });
                });

            }, 400); // debounce for fast typing

        });

        // SweetAlert Toast
        const Toast = Swal.mixin({
            toast: true,
            position: 'top',
            showConfirmButton: false,
            timer: 3000,
        });

        function updateOrderButtons() {
            let selectedPayment = $('input[name="payment"]:checked').val();

            if (selectedPayment === 'cod') {
                $('#confirm_order_btn').show();
                $('#proceed_payment_btn').hide();
            } else if (selectedPayment === 'prepaid') {
                $('#confirm_order_btn').hide();
                $('#proceed_payment_btn').show();
            }
        }
    </script>

    <script>
        function applyCoupon() {
            // ১. সিলেক্টরগুলো ঠিক করা
            let codeInput = $('#coupon_code'); // ইনপুট এলিমেন্ট
            let code = codeInput.val().trim(); // ইনপুটের ভ্যালু
            let subtotal = $('.all-subtotal').first().text().replace(/[৳,]/g, '').trim();

            let errorFeedback = $('#coupon_error_feedback');
            let successFeedback = $('#coupon_success_feedback');
            let btn = $('#coupon_apply_btn');
            let btnText = $('#btn_text');
            let spinner = $('#btn_spinner');

            // আগের স্টেট রিসেট করা
            codeInput.removeClass('is-invalid is-valid');
            errorFeedback.hide().text('');
            successFeedback.hide().text('');

            if (code === "") {
                codeInput.addClass('is-invalid');
                errorFeedback.text('Please enter a coupon code!').removeAttr('style').show();
                return;
            }

            $.ajax({
                url: '{{ route('coupon.apply') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    code: code,
                    subtotal: subtotal
                },
                beforeSend: function() {
                    btn.prop('disabled', true);
                    btnText.text('Applying...');
                    spinner.removeClass('d-none');
                },
                success: function(response) {
                    if (response.status === 'success') {
                        codeInput.addClass('is-valid');
                        successFeedback.text(response.message).removeAttr('style').show();
                        $('#discount_amount').text(response.discount);
                        $('#hidden_coupon_discount').val(response.discount);
                        $('#applied_coupon_name').val(code);
                        calculateGrandTotal(subtotal);
                    } else {
                        // এখানে এরর মেসেজ দেখাবে
                        codeInput.addClass('is-invalid');
                        errorFeedback.text(response.message).removeAttr('style').show();
                        $('#discount_amount').text(0);
                        calculateGrandTotal(subtotal);
                    }
                },
                error: function() {
                    codeInput.addClass('is-invalid');
                    errorFeedback.text('Server error. Please try again!').removeAttr('style').show();
                },
                complete: function() {
                    btn.prop('disabled', false);
                    btnText.text('Apply');
                    spinner.addClass('d-none');
                }
            });
        }
    </script>
    <script>
        let incompleteTimer;

        // ইনপুট ফিল্ডগুলোতে টাইপ করলে বা মাউস সরালে অটো সেভ হবে
        $(document).on('keyup change blur', '#name, #phone, #address, #district_select', function() {
            clearTimeout(incompleteTimer);
            incompleteTimer = setTimeout(function() {
                saveIncompleteOrder();
            }, 2000); // ২ সেকেন্ড টাইপিং বিরতি পেলে সেভ হবে
        });

        function saveIncompleteOrder() {
            let name = $('#name').val();
            let phone = $('#phone').val();
            let address = $('#address').val();
            let district = $('#district_select option:selected').text().trim();

            // অন্তত নাম বা ফোন না থাকলে সেভ করার দরকার নেই
            if (name === "" && phone === "") return;
            if (phone.length < 11) return;

            let subtotal = $('#summary-subtotal').text().replace(/[৳,Tk ]/g, '').trim();
            let grand_total = $('#grand-total').text().replace(/[৳,Tk ]/g, '').trim();

            $.ajax({
                url: '{{ route('order.incomplete.store') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    name: name,
                    phone: phone,
                    address: address,
                    district: district,
                    subtotal: subtotal,
                    grand_total: grand_total
                },
                success: function(response) {
                    console.log("Incomplete order updated.");
                }
            });
        }
    </script>
    <script>
        $('form').on('submit', function() {
            $(this).find('button[type="submit"]').attr('disabled', 'disabled');
            $(this).find('#btn_text').text('Processing...');
            $(this).find('#btn_spinner').removeClass('d-none');
        });
    </script>
    <script>
        $(document).ready(function() {
            // ১. যখন 'Proceed to Payment' বাটনে ক্লিক হবে
            $('#proceed_payment_btn').on('click', function(e) {
                e.preventDefault(); // ফর্ম অটো সাবমিট বন্ধ করা

                // ফর্ম ভ্যালিডেশন চেক (যদি সব ডাটা ঠিক থাকে)
                let name = $('#name').val();
                let phone = $('#phone').val();
                let address = $('#address').val();
                let district = $('#district_select').val();

                if (!name || !phone || !address || district == "null") {
                    alert("অনুগ্রহ করে আপনার নাম, জেলা, ঠিকানা এবং মোবাইল নাম্বারটি দিন।");
                    return false;
                }

                // পেমেন্ট মডাল দেখানো
                $('#paymentOptionModal').modal('show');
            });
        });

        // ২. গেটওয়ে অনুযায়ী ফর্ম সাবমিট করার ফাংশন
        function submitWithGateway(gateway) {
            let form = $('#confirm_order_btn').closest('form'); // আপনার মেইন ফর্ম আইডি

            if (gateway === 'bkash') {
                form.attr('action', '{{ route('bkash.payment') }}');
            } else if (gateway === 'ssl') {
                form.attr('action', '{{ route('others.payment') }}'); // আপনার SSL রাউট
            }

            // পেমেন্ট গেটওয়েতে যাওয়ার আগে একটি লোডিং দেখানো ভালো
            Swal.fire({
                title: 'অপেক্ষা করুন...',
                text: 'আপনাকে পেমেন্ট গেটওয়েতে নিয়ে যাওয়া হচ্ছে।',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            form.submit();
        }
    </script>
    <script>
        $('#checkoutForm').on('submit', function(e) {
            let district = $('#district_select').val();

            if (!district || district === "null") {
                e.preventDefault(); // ফর্ম সাবমিট বন্ধ করবে

                Toast.fire({
                    icon: 'error',
                    title: 'দুঃখিত!',
                    text: 'দয়া করে আপনার জেলা নির্বাচন করুন।'
                });
                $('.select2-selection').css('border', '1px solid red');
            }
        });

        // জেলা সিলেক্ট করলে লাল বর্ডার চলে যাবে
        $('#district_select').on('change', function() {
            $('.select2-selection').css('border', '1px solid #ced4da');
        });
    </script>
    @if (session('error'))
        <script>
            Swal.fire({
                title: 'দুঃখিত!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonText: 'আবার চেষ্টা করুন',
                confirmButtonColor: '#d33'
            });
        </script>
    @endif
@endsection
