@php
    use App\Models\Address;
    use App\Models\District;

    $addresses = Address::where('user_id', Auth::user()->id)
        ->with('district')
        ->get();
    $districts = District::where('status', 1)->with('thanas')->get();
@endphp

@extends('layouts.frontEnd.master')

@section('title')
    ACCOUNT
@endsection

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="d-flex align-items-start">

                @include('frontEnd.dashboard.partials.usersideNav')

                <div class="aiz-user-panel">
                    <div class="aiz-titlebar mt-2 mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h1 class="h3">Dashboard</h1>
                            </div>
                        </div>
                    </div>
                    <div class="row gutters-10">
                        <div class="col-md-4">
                            <div class="bg-grad-1 text-white rounded-lg mb-4 overflow-hidden">
                                <div class="px-3 pt-3">
                                    <div class="h3 fw-700">{{ \App\Models\Cart::where('user_id', auth()->id())->count() }}
                                        Product</div>
                                    <div class="opacity-50">in your cart</div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                                    <path fill="rgba(255,255,255,0.3)" fill-opacity="1"
                                        d="M0,192L30,208C60,224,120,256,180,245.3C240,235,300,181,360,144C420,107,480,85,540,96C600,107,660,149,720,154.7C780,160,840,128,900,117.3C960,107,1020,117,1080,112C1140,107,1200,85,1260,74.7C1320,64,1380,64,1410,64L1440,64L1440,320L1410,320C1380,320,1320,320,1260,320C1200,320,1140,320,1080,320C1020,320,960,320,900,320C840,320,780,320,720,320C660,320,600,320,540,320C480,320,420,320,360,320C300,320,240,320,180,320C120,320,60,320,30,320L0,320Z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-grad-2 text-white rounded-lg mb-4 overflow-hidden">
                                <div class="px-3 pt-3">
                                    <div class="h3 fw-700">1 Products</div>
                                    <div class="opacity-50">in your wishlist</div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                                    <path fill="rgba(255,255,255,0.3)" fill-opacity="1"
                                        d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-grad-3 text-white rounded-lg mb-4 overflow-hidden">
                                <div class="px-3 pt-3">
                                    <div class="h3 fw-700">
                                        {{ \App\Models\Orders::where('user_id', auth()->id())->count() }} Products</div>
                                    <div class="opacity-50">you ordered</div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                                    <path fill="rgba(255,255,255,0.3)" fill-opacity="1"
                                        d="M0,192L26.7,192C53.3,192,107,192,160,202.7C213.3,213,267,235,320,218.7C373.3,203,427,149,480,117.3C533.3,85,587,75,640,90.7C693.3,107,747,149,800,149.3C853.3,149,907,107,960,112C1013.3,117,1067,171,1120,202.7C1173.3,235,1227,245,1280,213.3C1333.3,181,1387,107,1413,69.3L1440,32L1440,320L1413.3,320C1386.7,320,1333,320,1280,320C1226.7,320,1173,320,1120,320C1066.7,320,1013,320,960,320C906.7,320,853,320,800,320C746.7,320,693,320,640,320C586.7,320,533,320,480,320C426.7,320,373,320,320,320C266.7,320,213,320,160,320C106.7,320,53,320,27,320L0,320Z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="row gutters-10">
                        <div class="col-lg">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Default Shipping Address</h6>
                                </div>
                                <div class="card-body">
                                    <div class="shadow-sm bg-white p-4 rounded mb-4">
                                        <div class="row gutters-5">
                                            @foreach ($addresses as $address)
                                                <div class="col-md-6 col-12 mb-3 address-card"
                                                    id="address-card-{{ $address->id }}">
                                                    <label class="aiz-megabox d-block bg-white mb-0">
                                                        <input type="radio" name="address_id"
                                                            value="{{ $address->id }}" class="address-radio"
                                                            {{ $address->set_default == 1 ? 'checked' : '' }}>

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

                                                                <div
                                                                    class="position-absolute right-0 bottom-0 pr-2 pb-3 default-badge-container {{ $address->set_default == 1 ? '' : 'd-none' }}">
                                                                    <span
                                                                        class="badge badge-inline badge-primary">Default</span>
                                                                </div>
                                                            </span>
                                                        </span>
                                                    </label>

                                                    <div class="dropdown position-absolute right-0 top-0">
                                                        <button class="btn bg-gray px-2" type="button"
                                                            data-toggle="dropdown">
                                                            <i class="la la-ellipsis-v"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <a href="javascript:void(0)" class="dropdown-item"
                                                                onclick="set_default({{ $address->id }})">
                                                                Mark as Default
                                                            </a>
                                                            <a href="javascript:void(0)" class="dropdown-item"
                                                                onclick="editAddress({{ $address->id }})">
                                                                Edit
                                                            </a>
                                                            <a href="javascript:void(0)" class="dropdown-item"
                                                                onclick="delete_address({{ $address->id }})">
                                                                Delete
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <input type="hidden" name="checkout_type" value="logged">
                                            <div class="col-md-6 col-12 mx-auto mb-3">
                                                <a href="javascript:void(0)" onclick="addAddress()">
                                                    <div
                                                        class="border p-3 rounded mb-3 c-pointer text-center bg-white h-100 d-flex flex-column justify-content-center">
                                                        <i class="las la-plus la-2x mb-3"></i>
                                                        <div class="alpha-7">Add New Address</div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="addressModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_title">Add New Address</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="address_form" method="POST" action="">
                        @csrf
                        <div id="method_field"></div>
                        <div class="row">
                            <div class="col-md-2"><label>Receiver Name</label></div>
                            <div class="col-md-10">
                                <input id="address_value" class="form-control mb-3" name="receiver_name">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2"><label>Phone</label></div>
                            <div class="col-md-10">
                                <input type="text" id="phone_value" class="form-control mb-3" name="phone"
                                    required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2"><label>Address</label></div>
                            <div class="col-md-10">
                                <textarea id="address_value" class="form-control mb-3" name="address" required></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2"><label>District</label></div>
                            <div class="col-md-10">
                                <select class="form-control mb-3 select2" name="district_id" id="district_id" required>
                                    <option value="">Select District</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2"><label>Thana</label></div>
                            <div class="col-md-10">
                                <select class="form-control mb-3 select2" name="thana_id" id="thana_id" required>
                                    <option value="">Select District First</option>
                                </select>
                            </div>
                        </div>



                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-light mr-3" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {

            // ডিস্ট্রিক্ট পরিবর্তনের লজিক
            $(document).on('change', '#district_id', function() {
                let district_id = $(this).val();
                let thanaSelect = $('#thana_id');

                if (district_id) {
                    $.ajax({
                        url: "{{ url('/get-thanas') }}/" + district_id,
                        type: "GET",
                        success: function(data) {
                            thanaSelect.empty().append(
                                '<option value="">Select Thana</option>');
                            $.each(data, function(key, value) {
                                thanaSelect.append('<option value="' + value.id + '">' +
                                    value.name + '</option>');
                            });
                            // থানা লোড হওয়ার পর Select2 রিফ্রেশ করা
                            thanaSelect.trigger('change');
                        }
                    });
                }
            });
        });
    </script>
    <script>
        // ১. নতুন অ্যাড্রেস যোগ করার জন্য ফর্ম রিসেট
        function addAddress() {
            $('#modal_title').text('Add New Address');
            $('#address_form').attr('action', "{{ route('addresses.store') }}"); // আপনার স্টোর রাউট
            $('#method_field').html(''); // মেথড ফিল্ড খালি

            // ফর্ম ইনপুট ক্লিয়ার
            $('#address_value').val('');
            $('#phone_value').val('');
            $('#state_id').val('').selectpicker('refresh');

            $('#addressModal').modal('show');
        }

        // ২. এডিট করার জন্য ডাটা নিয়ে আসা
        function editAddress(id) {
            $('#modal_title').text('Edit Address');

            // এডিট রাউট সেট করা (যেমন: /addresses/update/id)
            let url = "{{ url('addresses/update') }}/" + id;
            $('#address_form').attr('action', url);

            // যদি আপনার রাউট PUT/PATCH মেথড চায়
            $('#method_field').html('<input type="hidden" name="_method" value="POST">');

            // AJAX দিয়ে ওই আইডির ডাটা আনা
            $.get("{{ url('addresses/edit') }}/" + id, function(data) {
                $('#address_value').val(data.address);
                $('#phone_value').val(data.phone);
                $('#state_id').val(data.state_id).selectpicker('refresh');

                $('#addressModal').modal('show');
            });
        }

        function set_default(id) {
            $.post('{{ route('addresses.default') }}', {
                _token: '{{ csrf_token() }}',
                id: id
            }, function(data) {
                if (data.status === 'success') {
                    // ১. সব কার্ড থেকে ডিফল্ট ব্যাজ হাইড করা এবং রেডিও আনচেক করা
                    $('.default-badge-container').addClass('d-none');
                    $('.address-radio').prop('checked', false);

                    // ২. বর্তমানে যেটিকে ক্লিক করা হয়েছে সেটির ব্যাজ দেখানো এবং রেডিও চেক করা
                    let selectedCard = $('#address-card-' + id);
                    selectedCard.find('.default-badge-container').removeClass('d-none');
                    selectedCard.find('.address-radio').prop('checked', true);

                    // ৩. একটি সুন্দর নোটিফিকেশন
                    if (typeof AIZ !== 'undefined') {
                        AIZ.plugins.notify('success', data.message);
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                }
            }).fail(function() {
                alert('Something went wrong!');
            });
        }

        function delete_address(id) {
            Swal.fire({
                title: 'আপনি কি নিশ্চিত?',
                text: "এই ঠিকানাটি চিরতরে মুছে ফেলা হবে!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'হ্যাঁ, মুছে ফেলুন!',
                cancelButtonText: 'বাতিল'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('/addresses/destroy') }}/" + id, // আপনার ডিলিট রাউট
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                // ভিউ থেকে সাথে সাথে কার্ডটি সরিয়ে ফেলা (Fade Out Effect)
                                $('#address-card-' + id).fadeOut(500, function() {
                                    $(this).remove();
                                });

                                AIZ.plugins.notify('success', response.message);
                            }
                        },
                        error: function() {
                            AIZ.plugins.notify('danger', 'কিছু একটা ভুল হয়েছে!');
                        }
                    });
                }
            })
        }
    </script>
@endsection
