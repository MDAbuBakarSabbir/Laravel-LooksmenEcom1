@extends('layouts.adminLays.master')
@section('title')
    COURIER API
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <img style="height: 30px" src="{{ asset('adminDash/assets/img/layouts/steadfastLogo.svg') }}"
                        alt="SteadFast">
                    <label class="switch">
                        <input class="status-switch" type="radio" data-name="steadfast"
                            data-url="/api/update-courier-status" name="courierSwitch"
                            {{ isset($courierStatusConfig['steadfast']) && $courierStatusConfig['steadfast']['status'] == '1' ? 'checked' : '' }}>
                        <span class="slider round" title="Click to Change Status"></span>
                    </label>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="settingsUpdateForm">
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
                    <img src="{{ asset('adminDash/assets/img/layouts/Pathao_Logo-.svg') }}" alt="Pathao">
                    <label class="switch">
                        <input class="status-switch" type="radio" data-name="pathao" data-url="/api/update-courier-status"
                            name="courierSwitch"
                            {{ isset($courierStatusConfig['pathao']) && $courierStatusConfig['pathao']['status'] == '1' ? 'checked' : '' }}>
                        <span class="slider round" title="Click to Change Status"></span>
                    </label>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Clint ID</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Clinet Secret</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" value="" name="">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="text" class="form-control" value="" name="">
                                </div>
                            </div>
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
                    <img style="height: 30px" src="{{ asset('adminDash/assets/img/layouts/Paperfly-Logo.svg') }}"
                        alt="Paperfly">
                    <label class="switch">
                        <input class="status-switch" type="radio" data-name="paperfly"
                            data-url="/api/update-courier-status" name="courierSwitch"
                            {{ isset($courierStatusConfig['paperfly']) && $courierStatusConfig['paperfly']['status'] == '1' ? 'checked' : '' }}>
                        <span class="slider round" title="Click to Change Status"></span>
                    </label>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Clint ID</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Clinet Secret</label>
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
                    <img style="height: 30px" src="{{ asset('adminDash/assets/img/layouts/cityfastlogo.png') }}"
                        alt="CityFast">
                    <label class="switch">
                        <input class="status-switch" type="radio" data-name="cityfast"
                            data-url="/api/update-courier-status" name="courierSwitch"
                            {{ isset($courierStatusConfig['cityfast']) && $courierStatusConfig['cityfast']['status'] == '1' ? 'checked' : '' }}>
                        <span class="slider round" title="Click to Change Status"></span>
                    </label>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Clint ID</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Clinet Secret</label>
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
                    <img style="height: 30px" src="{{ asset('adminDash/assets/img/layouts/redxlogo.png') }}"
                        alt="RedX Courier">
                    <label class="switch">
                        <input class="status-switch" type="radio" data-name="redx"
                            data-url="/api/update-courier-status" name="courierSwitch"
                            {{ isset($courierStatusConfig['redx']) && $courierStatusConfig['redx']['status'] == '1' ? 'checked' : '' }}>
                        <span class="slider round" title="Click to Change Status"></span>
                    </label>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Clint ID</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Clinet Secret</label>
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
                    <img style="height: 50px" src="{{ asset('adminDash/assets/img/layouts/ecourierlogo.png') }}"
                        alt="E-Courier">
                    <label class="switch">
                        <input class="status-switch" type="radio" data-name="ecourier"
                            data-url="/api/update-courier-status" name="courierSwitch"
                            {{ isset($courierStatusConfig['ecourier']) && $courierStatusConfig['ecourier']['status'] == '1' ? 'checked' : '' }}>
                        <span class="slider round" title="Click to Change Status"></span>
                    </label>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Clint ID</label>
                            <input type="text" class="form-control" value="" name="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Clinet Secret</label>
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
@section('script')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            const updateUrl = "{{ route('courier.update.status') }}";

            $('.status-switch').on('change', function() {
                if ($(this).is(':checked')) {
                    const selectedCourier = $(this).data('name');

                    $.ajax({
                        url: updateUrl,
                        method: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify({
                            courier_name: selectedCourier
                        }),

                        success: function(response) {

                            Toast.fire({
                                icon: 'success',
                                title: response
                                    .message
                            });
                            console.log('Status updated:', response.message);
                        },

                        error: function(xhr) {

                            const errorMessage = xhr.responseJSON ? xhr.responseJSON.message :
                                "স্ট্যাটাস পরিবর্তন ব্যর্থ হয়েছে!";
                            Toast.fire({
                                icon: 'error',
                                title: errorMessage
                            });
                            console.error('Update failed:', xhr.responseText);
                        }
                    });
                }
            });
        });
    </script>
@endsection
