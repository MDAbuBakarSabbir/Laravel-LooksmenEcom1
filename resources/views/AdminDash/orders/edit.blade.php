@extends('layouts.adminLays.master')
@section('title')
    EDIT ORDER
@endsection
@section('content')
    <form action="{{ route('admin.order-update') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-5">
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
                                        aria-describedby="emailHelp" placeholder="Customer Name"
                                        value="{{ $order->name }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="exampleInputPassword1" class="form-label">Customer Number</label>
                                <input type="tel" class="form-control" id="exampleInputPassword1"
                                    placeholder="Customer Phone Number" value="{{ $order->phone }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <div class="district">
                                    <label class="form-label">Customer District</label>
                                    <select id="SelectDistrict" class="dropdown-groups select2-hidden-accessible"
                                        name="district_id" data-select2-id="1" tabindex="-1" aria-hidden="true">
                                        <option value="" selected disabled>Select District</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="uppazila">
                                    <label for="exampleInputPassword1" class="form-label">Customer Upazila</label>
                                    <select id="SelectUpazila" class="dropdown-groups select2-hidden-accessible"
                                        name="upazila_id" data-select2-id="2" tabindex="-1" aria-hidden="true">
                                        <option value="" disabled selected>Select Upazila</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="exampleInputPassword1" class="form-label">Customer Address</label>
                                <input type="text" class="form-control" id="exampleInputPassword1"
                                    placeholder="Customer Address" value="{{ $order->address }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="exampleInputPassword1" class="form-label">Status</label>
                                <select class="form-control" aria-label="Default select example">
                                    <option selected>Select Status</option>
                                    @if ($order->delivery_status == 'new')
                                        <option value="approved">Approved</option>
                                        <option value="pending">Pending</option>
                                        <option value="cancel">Cancel</option>
                                    @elseif ($order->delivery_status == 'pending')
                                        <option value="new">New</option>
                                        <option value="approved">Approved</option>
                                        <option value="cancel">Cancel</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label for="exampleInputPassword1" class="form-label">Note/Comments</label>
                                <textarea class="form-control h-15" name="note" id="" placeholder="Comment">{{ $order->comments }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header">
                        Product information
                    </div>
                    <div class="card-body">
                        <label for="exampleInputPassword1" class="form-label">Search with Name or Code</label>
                        <input type="search" id="productSearch" class="form-control mb-3" placeholder="Search Products">
                        <div id="searchResults" class="list-group" style="position: absolute; z-index: 1000; width: 90%;">
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <table class="table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th scope="col">SL</th>
                                            <th scope="col">Product</th>
                                            <th scope="col">Size</th>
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
                                                <span class="fw-bold">Product Title</span>
                                            </td>
                                            <td>
                                                <select class="form-control">
                                                    <option selected>Size</option>
                                                    <option value="1">L</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control">
                                                    <option selected>Colour</option>
                                                    <option value="1">Red</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input class="w-50" type="number" name="quantity" id=""
                                                    value="1"> {{-- Product Quantity --}}
                                            </td>
                                            <td class="fw-bold">
                                                500 {{-- Product Price --}}
                                            </td>
                                            <td>
                                                1000 {{-- Total Price --}}
                                            </td>
                                            <td>
                                                <button type="button" class="btn-remove-row"
                                                    style="border: none; background-color: transparent;">
                                                    <i class="fa-solid fa-trash fa-lg text-danger"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>Total</td>
                                            <td>1000</td>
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
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>Select Method</option>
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
            <div class="col-lg">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="submit" class="btn btn-danger">Cancel</button>
            </div>

        </div>
    </form>
@endsection
@section('script')

<script>
$(document).ready(function() {
    // SelectDistrict আইডি ধরে কাজ শুরু
    $('#SelectDistrict').on('change', function() {
        var districtId = $(this).val();
        var upazilaSelect = $('#SelectUpazila');

        if(districtId) {
            $.ajax({
                url: "{{ url('/get-upazilas') }}/" + districtId,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    upazilaSelect.empty(); // আগের ডাটা মুছে ফেলা
                    upazilaSelect.append('<option value="" disabled selected>Select Upazila</option>');

                    $.each(data, function(key, value) {
                        upazilaSelect.append('<option value="'+ value.id +'">'+ value.name +'</option>');
                    });

                    // Select2 রিফ্রেশ করার জন্য এটি জরুরি
                    upazilaSelect.trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error("Error: " + error);
                }
            });
        }
    });
});
</script>

    {{-- <script>
        $(document).ready(function() {
            // ১. প্রোডাক্ট সার্চ এবং প্রিভিউ দেখানো
            $('#productsearch').on('keyup', function() {
                let query = $(this).val();
                if (query.length > 1) {
                    $.ajax({
                        url: "{{ route('admin.product-search') }}",
                        type: "GET",
                        data: {
                            term: query
                        },
                        success: function(res) {
                            let html = '<ul class="list-group shadow-sm">';
                            if (res.length > 0) {
                                res.forEach(function(product) {
                                    html += `<li class="list-group-item list-group-item-action add-product"
                                        data-id="${product.id}"
                                        data-name="${product.title}"
                                        data-price="${product.price}"
                                        style="cursor:pointer">
                                        <strong>${product.title}</strong> - Code: ${product.code} - Price: ${product.price}
                                    </li>`;
                                });
                            } else {
                                html +=
                                    '<li class="list-group-item text-danger">No product found!</li>';
                            }
                            html += '</ul>';
                            $('#search-results').html(html).show();
                        }
                    });
                } else {
                    $('#search-results').hide();
                }
            });

            // ২. প্রিভিউতে ক্লিক করলে টেবিল এ অ্যাড করা
            $(document).on('click', '.add-product', function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let price = $(this).data('price');

                let newRow = `
            <tr>
                <th scope="row">#</th>
                <td>
                    <span class="fw-bold">${name}</span>
                    <input type="hidden" name="product_ids[]" value="${id}">
                </td>
                <td>
                    <select class="form-control" name="sizes[]">
                        <option value="L">L</option>
                        <option value="M">M</option>
                    </select>
                </td>
                <td>
                    <select class="form-control" name="colors[]">
                        <option value="Red">Red</option>
                    </select>
                </td>
                <td>
                    <input class="w-50 quantity-input" type="number" name="quantities[]" value="1" min="1">
                </td>
                <td class="product-price">${price}</td>
                <td class="row-total">${price}</td>
                <td>
                    <button type="button" class="btn-remove-row" style="border: none; background-color: transparent;">
                        <i class="fa-solid fa-trash fa-lg text-danger"></i>
                    </button>
                </td>
            </tr>`;

                $('table tbody').append(newRow); // টেবিলের নিচে যুক্ত হবে
                $('#search-results').hide();
                $('#product-search').val(''); // সার্চ বক্স ক্লিয়ার করা
            });

            // ৩. টেবিল থেকে রো রিমুভ করা (ডাটাবেসে ইফেক্ট পড়বে না)
            $(document).on('click', '.btn-remove-row', function() {
                if (confirm('Are you sure you want to remove this product?')) {
                    $(this).closest('tr').remove();
                }
            });
        });
    </script> --}}
@endsection
