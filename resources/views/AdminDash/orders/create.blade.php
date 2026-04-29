@extends('layouts.AdminLays.master')
@section('title')
    CREATE ORDER
@endsection
@section('content')
    <form action="" method="">
        @csrf
        <div class="row">
            <div class="col-lg-5 mb-3">
                <div class="card">
                    <div class="card-header">
                        Customer info
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Customer Name</label>
                                    <input type="text" class="form-control" id="exampleInputEmail1"
                                        aria-describedby="emailHelp" placeholder="Customer Name">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="exampleInputPassword1" class="form-label">Customer Number</label>
                                <input type="tel" class="form-control" id="exampleInputPassword1"
                                    placeholder="Customer Phone Number">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <div class="district">
                                    <label for="exampleInputPassword1" class="form-label">Customer District</label>
                                    <select class="dropdown-groups select2-hidden-accessible" id="district"
                                        name="district_id" data-select2-id="1" tabindex="-1" aria-hidden="true">
                                        <option selected disabled>Select District</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="uppazila">
                                    <label for="exampleInputPassword1" class="form-label">Customer Upazila</label>
                                    <select class="dropdown-groups select2-hidden-accessible" id="upazila"
                                        name="upazila_id" data-select2-id="2" tabindex="-1" aria-hidden="true">
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="exampleInputPassword1" class="form-label">Customer Address</label>
                                <textarea type="text" class="form-control" id="exampleInputPassword1" placeholder="Customer Address"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="exampleInputPassword1" class="form-label">Status</label>
                                <select class="dropdown-groups select2-hidden-accessible" data-select2-id="3" tabindex="-1"
                                    aria-hidden="true">
                                    <option selected>Select Status</option>
                                    <option value="1">One</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="exampleInputPassword1" class="form-label">Note</label>
                                <textarea class="form-control h-15" name="note" id="" placeholder="Comment"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header">
                        product info
                    </div>
                    <div class="card-body">
                        <label for="exampleInputPassword1" class="form-label">Search with Name or Code</label>
                        <input type="text" class="form-control mb-3" id="exampleInputEmail1" aria-describedby="emailHelp"
                            placeholder="Search Products">
                        <div class="row">
                            <div class="col">
                                <table class="table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th scope="col">SL</th>
                                            <th scope="col">Product</th>
                                            <th scope="col">Attribute</th>
                                            <th scope="col">Colour</th>
                                            <th scope="col">Quantity</th>
                                            <th scope="col">Price</th>
                                            <th scope="col">Total</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th scope="row">1</th>
                                            <td>
                                                <img style="height: 60px" src="{{ asset('favicon.png') }}"
                                                    alt=""><br>
                                                <span class="fw-bold">Title</span>
                                            </td>
                                            <td>
                                                <select class="form-select">
                                                    <option selected>Select Size</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select">
                                                    <option selected>Select Colour</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input class="w-50" type="number" name="quantity" id="">
                                            </td>
                                            <td class="fw-bold">
                                                500
                                            </td>
                                            <td>
                                                1000
                                            </td>
                                            <td>
                                                <form action="" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        style="border: none;background-color: white;"><i
                                                            class="fa-solid fa-trash fa-lg text-danger"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">2</th>
                                            <td>
                                                <img style="height: 60px" src="{{ asset('favicon.png') }}"
                                                    alt=""><br>
                                                Mark
                                            </td>
                                            <td>
                                                <select class="form-select" aria-label="Default select example">
                                                    <option selected>Select Size</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select" aria-label="Default select example">
                                                    <option selected>Select Colour</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input class="w-50" type="number" name="quantity" id="">
                                            </td>
                                            <td>
                                                500
                                            </td>
                                            <td>
                                                1000
                                            </td>
                                            <td>
                                                <form action="" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        style="border: none;background-color: white;"><i
                                                            class="fa-solid fa-trash fa-lg text-danger"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>Total</td>
                                            <td>2000</td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>Discount</td>
                                            <td><input type="tel" name="discount" id=""></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>Paid</td>
                                            <td><input type="tel" name="paid" id=""></td>
                                        </tr>
                                        <td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Paid By</td>
                                        <td>
                                            <select class="form-select" aria-label="Default select example">
                                                <option selected>Select Colour</option>
                                                <option value="1">Bkash</option>
                                                <option value="2">Nagad</option>
                                                <option value="3">Card</option>
                                            </select>
                                        </td>
                                        </td>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>Shipping Charge</td>
                                            <td><input type="tel" name="shipping_charge" id=""></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>Due Amount</td>
                                            <td><input type="number" name="due_amount" id="" disabled></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="submit" class="btn btn-danger">Cancel</button>
            </div>

        </div>
    </form>
@endsection
@section('script')
    <script>
        $(document).ready(function() {

            $('#district').on('change', function() {
                var districtID = $(this).val();

                $('#upazila').html('<option selected disabled>Loading...</option>');

                if (districtID) {

                    $.ajax({
                        url: '/admin/get-upazila/' + districtID,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#upazila').html(
                                '<option selected disabled>Select Upazila</option>');

                            $.each(data, function(key, value) {
                                $('#upazila').append('<option value="' + key +
                                    '">' + value + '</option>');
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error("Error loading subcategories:", error);
                            $('#upazila').html(
                                '<option selected disabled>Error loading</option>');
                        }
                    });
                } else {
                    $('#upazila').html('<option selected disabled>Select Upazila</option>');
                }
            });
        });
    </script>
@endsection
