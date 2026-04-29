@php
    use App\Models\ProductImage;
@endphp
@extends('layouts.adminLays.master')
@section('title')
    PRODUCTS
@endsection
@section('content')
    <style>
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .5);
        }

        .modal-dialog {
            margin: 10% auto;
            max-width: 400px;
        }
    </style>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <span>All Products</span>
                    <a href="{{ route('product.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus mr-2"></i>Add
                        Product</a>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="Search w-45">
                            <input class="form-control" type="search" name="search" id="searchProduct"
                                placeholder="Search With Product Code">
                        </div>
                        <div class="w-45">
                            <select class="custom-select">
                                <option disabled selected>Select Status</option>
                                <option value="1">Published</option>
                                <option value="2">UnPublished</option>
                            </select>
                        </div>
                    </div>
                    <div class=" row d-flex justify-content-between mb-3">
                        <div class="ml-3 w-30">
                            <select class="dropdown-groups select2-hidden-accessible" id="sortCategory" name="category_id"
                                data-select2-id="1" tabindex="-1" aria-hidden="true">
                                <option selected>Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="1">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-30">
                            <select class="dropdown-groups select2-hidden-accessible" id="sortSubCategory"
                                name="subcategory_id" data-select2-id="2" tabindex="-1" aria-hidden="true">
                                <option selected>Select Sub Category</option>
                            </select>
                        </div>
                        <div class="mr-3 w-30">
                            <select class="dropdown-groups select2-hidden-accessible" id="sortChildCategory"
                                name="childcategory_id" data-select2-id="3" tabindex="-1" aria-hidden="true">
                                <option selected>Select Child Category</option>
                            </select>
                        </div>
                    </div>






                    <div class="table-responsive">
                        <table class="table">
                            <thead class="thead-primary">
                                <tr>
                                    <th scope="col"><input type="checkbox" id="productCheckAll"></th>
                                    <th scope="col">Basic Info</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Sales Info</th>
                                    <th scope="col">Stock</th>
                                    <th scope="col">Todays Deal</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" class="product-check">
                                            </div>
                                        </td>
                                        <td><span>{{ $product->title }}</span><br>
                                            Code: LM-{{ $product->code }}
                                        </td>
                                        @php
                                            $productImage = ProductImage::where('product_id', $product->id)->first();
                                        @endphp
                                        <td>
                                            @if (!$productImage)
                                                <img src="{{ asset('adminDash/images/product') }}/demo.jpg" alt="">
                                            @else
                                                <img src="{{ asset('adminDash/images/product') }}/{{ $productImage->image }}"style="height: 100px; width: 100px;"
                                                    alt="">
                                            @endif
                                        </td>
                                        <td>
                                            Sale: 0 pcs <br>
                                            Price: {{ $product->new_price }} BDT <br>
                                            Rating: 5.00
                                        </td>
                                        <td> {{ $product->stock }} PCS</td>
                                        <td>
                                            <label class="switch">
                                                <input class="todaysdeal-status" type="checkbox"
                                                    data-id="{{ $product->id }}"
                                                    {{ $product->todays_deal == '1' ? 'checked' : '' }}>
                                                <span class="slider round"
                                                    title="{{ $product->todays_deal == '1' ? 'Click for Deactive' : 'Click for Active' }}">
                                                </span>
                                            </label>
                                        </td>
                                        <td>
                                            <label class="switch">
                                                <input class="product-status" type="checkbox" data-id="{{ $product->id }}"
                                                    {{ $product->status == '1' ? 'checked' : '' }}>
                                                <span class="slider round"
                                                    title="{{ $product->status == '1' ? 'Click for Deactive' : 'Click for Active' }}">
                                                </span>
                                            </label>
                                        </td>

                                        <td>
                                            <a title="View"
                                                href="{{ route('product.view', $product->id) }}"class="text-info mr-2"><i
                                                    class="fa-solid fa-eye fa-lg"></i></a>
                                            <a title="Edit"
                                                href="{{ route('product.edit', $product->id) }}"class="text-primary mr-2"><i
                                                    class="fa-solid fa-pen-to-square fa-lg"></i></a>
                                            <a title="Copy" href="javascript:void(0)"
                                                onclick="openCopyModal({{ $product->id }})" class="text-warning mr-2"><i
                                                    class="fa-solid fa-copy fa-lg"></i></a>
                                            <div id="copyModal" class="modal" style="display:none;">
                                                <div class="modal-dialog">
                                                    <div class="modal-content p-4">

                                                        <h5>How many copies?</h5>

                                                        <input type="number" id="copy_number" class="form-control mt-2"
                                                            min="1" required>

                                                        <input type="hidden" id="copy_product_id">

                                                        <div class="mt-3 text-right">
                                                            <button class="btn btn-secondary"
                                                                onclick="closeCopyModal()">Cancel</button>
                                                            <button class="btn btn-primary"
                                                                onclick="submitCopy()">Copy</button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <a title="Delete" onclick="deleteProduct({{ $product->id }})" href="javascript:void(0)"
                                                class="text-danger mr-2"><i class="fa-solid fa-trash fa-lg"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-danger">No Product found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <form id="Productdelete" method="POST">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {

            // --- ক্যাটাগরি পরিবর্তনের ইভেন্ট হ্যান্ডলার ---
            $('#sortCategory').on('change', function() {
                var categoryID = $(this).val();
                // সাব-ক্যাটাগরি ও চাইল্ড ক্যাটাগরি ড্রপডাউন রিসেট করুন
                $('#sortSubCategory').html('<option selected disabled>Loading...</option>');
                $('#sortChildCategory').html('<option selected disabled>Select Child Category</option>');

                if (categoryID) {
                    // AJAX কল করে সাব-ক্যাটাগরি লোড করা
                    $.ajax({
                        url: '/admin/get-subcategories/' + categoryID, // আপনার তৈরি করা রুট
                        type: "GET",
                        // data: {"_token": "{{ csrf_token() }}"},
                        // CSRF টোকেন
                        dataType: "json",
                        success: function(data) {
                            $('#sortSubCategory').html(
                                '<option selected disabled>Select Sub Category</option>');
                            // JSON ডেটা থেকে অপশনগুলো তৈরি করা
                            $.each(data, function(key, value) {
                                $('#sortSubCategory').append('<option value="' + key +
                                    '">' + value + '</option>');
                            });
                            // Select2/অন্যান্য প্লাগইন ব্যবহার করলে আপডেট করতে পারেন
                            // $('#sortSubCategory').trigger('change');
                        },
                        error: function(xhr, status, error) {
                            console.error("Error loading subcategories:", error);
                            $('#sortSubCategory').html(
                                '<option selected disabled>Error loading</option>');
                        }
                    });
                } else {
                    $('#sortSubCategory').html('<option selected disabled>Select Sub Category</option>');
                }
            });


            // --- সাব-ক্যাটাগরি পরিবর্তনের ইভেন্ট হ্যান্ডলার ---
            $('#sortSubCategory').on('change', function() {
                var subcategoryID = $(this).val();
                // চাইল্ড ক্যাটাগরি ড্রপডাউন রিসেট করুন
                $('#sortChildCategory').html('<option selected disabled>Loading...</option>');

                if (subcategoryID) {
                    // AJAX কল করে চাইল্ড ক্যাটাগরি লোড করা
                    $.ajax({
                        url: '/admin/get-childcategories/' + subcategoryID, // আপনার তৈরি করা রুট
                        type: "GET",
                        // data: {"_token": "{{ csrf_token() }}"},
                        // CSRF টোকেন
                        dataType: "json",
                        success: function(data) {
                            $('#sortChildCategory').html(
                                '<option selected disabled>Select Child Category</option>');
                            // JSON ডেটা থেকে অপশনগুলো তৈরি করা
                            $.each(data, function(key, value) {
                                $('#sortChildCategory').append('<option value="' + key +
                                    '">' + value + '</option>');
                            });
                            // Select2/অন্যান্য প্লাগইন ব্যবহার করলে আপডেট করতে পারেন
                            // $('#sortChildCategory').trigger('change');
                        },
                        error: function(xhr, status, error) {
                            console.error("Error loading child categories:", error);
                            $('#sortChildCategory').html(
                                '<option selected disabled>Error loading</option>');
                        }
                    });
                } else {
                    $('#sortChildCategory').html(
                        '<option selected disabled>Select Child Category</option>');
                }
            });

        });
    </script>



    <script>
        function openCopyModal(id) {
            document.getElementById('copy_product_id').value = id;
            document.getElementById('copyModal').style.display = 'block';
        }

        function closeCopyModal() {
            document.getElementById('copyModal').style.display = 'none';
        }

        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: 'top-end',
        //     timer: 2000,
        //     showConfirmButton: false,
        // });


        // Submit AJAX Copy Request
        function submitCopy() {
            let number = document.getElementById('copy_number').value;
            let product_id = document.getElementById('copy_product_id').value;

            if (!number || number < 1) {
                Toast.fire({
                    icon: 'error',
                    title: 'Enter valid number'
                });
                return;
            }

            $.ajax({
                url: "{{ route('product.copy') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    product_id: product_id,
                    copies: number
                },
                success: function(res) {
                    closeCopyModal();
                    Toast.fire({
                        icon: 'success',
                        title: res.message
                    });
                    setTimeout(() => location.reload(), 800);
                },
                error: function(xhr) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Copy failed!'
                    });
                }
            });
        }
    </script>



    <script>
        // Master Checkbox
        $(document).on('change', '#productCheckAll', function() {
            $('.product-check').prop('checked', $(this).prop('checked'));
        });

        // Individual Checkbox
        $(document).on('change', '.product-check', function() {
            if ($('.product-check:checked').length === $('.product-check').length) {
                $('#productCheckAll').prop('checked', true);
            } else {
                $('#productCheckAll').prop('checked', false);
            }
        });
    </script>

    <script>
        document.querySelectorAll('.todaysdeal-status').forEach(function(btn) {
            btn.addEventListener('change', function() {
                let id = this.getAttribute('data-id');
                let status = this.checked ? 1 : 0;

                fetch("{{ route('product.todays_deal_status') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            id: id,
                            status: status
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Toast.fire({
                                icon: 'success',
                                title: status == 1 ? 'Todays Deal Status Activated' :
                                    'Todays Deal Status Deactivated'
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Something went wrong'
                            });
                        }
                    })
                    .catch(err => {
                        Toast.fire({
                            icon: 'error',
                            title: 'Server Error'
                        });
                    });
            });
        });
    </script>


    <script>
        document.querySelectorAll('.product-status').forEach(function(btn) {
            btn.addEventListener('change', function() {
                let id = this.getAttribute('data-id');
                let status = this.checked ? 1 : 0;

                fetch("{{ route('product.status') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            id: id,
                            status: status
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Toast.fire({
                                icon: 'success',
                                title: status == 1 ? 'Published Successfully' :
                                    'UnPublished Successfully'
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Something went wrong'
                            });
                        }
                    })
                    .catch(err => {
                        Toast.fire({
                            icon: 'error',
                            title: 'Server Error'
                        });
                    });
            });
        });
    </script>


    <script>
        function deleteProduct(id) {

            Swal.fire({
                title: "Are you sure?",
                text: "This will delete product + images + attributes + colors!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, Delete",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {

                    let form = document.getElementById('Productdelete');
                    form.action = "/admin/products/destroy/" + id; // route URL
                    form.submit();

                }
            });
        }
    </script>
@endsection
