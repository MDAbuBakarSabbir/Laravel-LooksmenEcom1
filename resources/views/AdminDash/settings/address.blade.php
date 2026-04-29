@php
    use App\Models\District;
    $allDistricts = District::where('status','1')->get();
@endphp
@extends('layouts.adminLays.master')
@section('title')
    ADDRESS
@endsection
@section('content')
<style>
        /* --- Modal Background --- */
        .modal {
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;

            /* Animation setup */
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        /* Show modal smoothly */
        .modal.show {
            opacity: 1;
            visibility: visible;
        }

        /* --- Modal Content Box --- */
        .modal-content {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            width: 600px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            transform: translateY(-30px);
            transition: transform 0.3s ease;
        }

        /* Slide in effect */
        .modal.show .modal-content {
            transform: translateY(0);
        }

        /* --- Input Styles --- */
        .modal-content input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }
        .modal-content textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        /* --- Buttons --- */
        .modal-content button {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .submit-btn {
            background: #16a34a;
            color: white;
        }

        .submit-btn:hover {
            background: #15803d;
        }

        .cancel-btn {
            background: #dc2626;
            color: white;
            margin-left: 10px;
        }

        .cancel-btn:hover {
            background: #b91c1c;
        }
</style>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h3>District</h3>
                    <div class="form-group mr-3">
                            <input type="text" class="form-control input-focus" placeholder="Search District">
                        </div>
                    <button id="addCity" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</button>
                </div>
                <div class="card-body">
                    <div id="districtTable" class="s">
                        @include('adminDash.settings.address.district')
                    </div>
                </div>
            </div>

            <div id="CityModal" class="modal">
                <div class="modal-content">
                    <h3 style="margin-bottom:15px;">Add City</h3>
                    <form action="{{ route('district.store') }}" method="POST">
                        @csrf
                        <label>City Name</label>
                        <input type="text" name="city_name" placeholder="Enter City Name" required>

                        <label>Delivery Charge</label>
                        <input type="number" name="delivery_charge" placeholder="Enter Delivery Charge" required>

                        <button type="submit" class="submit-btn">Submit</button>
                        <button type="button" class="cancel-btn" id="cancelBtn">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h3>Thana</h3>
                    <div class="form-group mr-3">
                            <input type="text" class="form-control input-focus" placeholder="Search Thana">
                        </div>
                    <button id="addSubCity" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</button>
                </div>
                <div class="card-body">
                    <div id="thanaTable" class="s">
                        @include('adminDash.settings.address.thana')
                    </div>
                </div>
            </div>
            <div id="SubCityModel" class="modal">
                <div class="modal-content">
                    <h3 style="margin-bottom:15px;">Add Thana</h3>
                    <form action="{{ route('thana.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="exampleInputCatrgory1" class="form-label">District</label>
                            <select id="attribute" class="dropdown-groups select2-hidden-accessible" data-select2-id="5"
                                tabindex="-1" aria-hidden="true">
                                <optgroup label="Attribute" data-select2-id="1226">
                                    @foreach ($allDistricts as $allDistrict)
                                        <option selected disabled>Select District</option>
                                        <option value="{{ $allDistrict->id }}">{{ $allDistrict->name }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                        <label>Thana Name</label>
                        <input type="text" name="city_name" placeholder="Enter Sub City Name" required>
                        <button type="submit" class="submit-btn">Submit</button>
                        <button type="button" class="cancel-btn" id="cancelsubcity">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>














    <script>
        // --------- CITY MODAL ----------
        const cityModal = document.getElementById('CityModal');
        const addCityBtn = document.getElementById('addCity');
        const cancelCityBtn = document.getElementById('cancelBtn');

        addCityBtn.onclick = function() {
            cityModal.classList.add('show');
        }

        cancelCityBtn.onclick = function() {
            cityModal.classList.remove('show');
        }

        window.addEventListener('click', function(event) {
            if (event.target === cityModal) {
                cityModal.classList.remove('show');
            }
        });
    </script>

    <script>
        // --------- SUB CITY MODAL ----------
        const subCityModal = document.getElementById('SubCityModel');
        const addSubCityBtn = document.getElementById('addSubCity');
        const cancelSubCityBtn = document.getElementById('cancelsubcity');

        addSubCityBtn.onclick = function() {
            subCityModal.classList.add('show');
        }

        cancelSubCityBtn.onclick = function() {
            subCityModal.classList.remove('show');
        }

        window.addEventListener('click', function(event) {
            if (event.target === subCityModal) {
                subCityModal.classList.remove('show');
            }
        });
    </script>
    <script>
        $(document).on('click', '#districtTable .pagination a', function(e) {
            e.preventDefault();
            let url = $(this).attr('href') + '&ajax_type=district';

            $.ajax({
                url,
                success: function(res) {
                    $('#districtTable').html(res);
                }
            });
        });

        $(document).on('click', '#thanaTable .pagination a', function(e) {
            e.preventDefault();
            let url = $(this).attr('href') + '&ajax_type=thana';

            $.ajax({
                url,
                success: function(res) {
                    $('#thanaTable').html(res);
                }
            });
        });
    </script>


@endsection
