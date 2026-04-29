@extends('layouts.adminLays.master')
@section('title')
    ADD PRODUCT
@endsection
@section('content')
    <style>
        input:disabled {
            opacity: 0.5;
            border: 2px dashed #c48080;
            background-color: #292929;
            cursor: not-allowed;
        }

        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        .image-upload-box {
            width: 120px;
            height: 120px;
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            position: relative;
            margin-right: 10px;
            margin-bottom: 5px;
            background: #f8fafc;
        }

        .image-upload-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }

        .delete-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            background: red;
            color: #fff;
            padding: 4px 7px;
            border-radius: 50%;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
    <div class="back mb-3">
        <a href="{{ url('/admin/products') }}">
            <img height="30px" src="{{ asset('adminDash/images/svg/backbutton.png') }}" alt="">
        </a>
    </div>
    <div class="row">
        <div class="col">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header">
                        <h4>ADD Product</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col">

                                <label class="form-label">Product Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" aria-describedby="emailHelp" name="title"
                                    title="Product Title">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Category<span
                                        class="text-danger">*</span></label>
                                <select class="dropdown-groups select2-hidden-accessible" id="category" name="category_id"
                                    data-select2-id="1" tabindex="-1" aria-hidden="true">
                                    <option selected disabled>Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Sub Category</label>
                                <select class="dropdown-groups select2-hidden-accessible" id="subcategory"
                                    name="subcategory_id" data-select2-id="2" tabindex="-1" aria-hidden="true">
                                    <option selected disabled>Select Sub Category</option>
                                </select>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Child Category</label>
                                <select class="dropdown-groups select2-hidden-accessible" id="childcategory"
                                    name="childcategory_id" data-select2-id="3" tabindex="-1" aria-hidden="true">
                                    <option selected disabled>Select Child Category</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Brand</label>
                                    <select class="dropdown-groups select2-hidden-accessible" data-select2-id="4"
                                        name="brand_id" tabindex="-1" aria-hidden="true">
                                        <option selected disabled>Select Brand</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Actual Price<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="old_price">
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Sale Price<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="new_price">
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Stock<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="stock">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Attribute</label>
                                    <select id="attribute" class="dropdown-groups select2-hidden-accessible"
                                        name="attribute_id" data-select2-id="5" tabindex="-1" aria-hidden="true">
                                        <option selected disabled>Select Attribute</option>
                                        @foreach ($attributes as $attribute)
                                            <option value="{{ $attribute->id }}">{{ $attribute->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Attribute Values<span
                                        class="text-danger">*</span></label>
                                <div class="">
                                    <select id="AttributeValue" class="js-example-theme-multiple" name="attributeValue[]"
                                        multiple="multiple">
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Color<span
                                        class="text-danger">*</span></label>
                                <div class="">
                                    <select class="js-example-theme-multiple" name="color[]" multiple="multiple">
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}">{{ $color->color_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Video (Optional)</label>
                                <input class="form-control" type="text" name="video" id=""
                                    placeholder="Video URL" title="Video URL">
                            </div>
                            <div class="col d-flex flex-column">
                                <label for="exampleInputCatrgory1" class="form-label">Advance (Optional)</label>
                                <label class="switch">
                                    <input value="0" class="product-status" type="checkbox" name="cod"
                                        id="codRequried" title="YES" onchange="toggleAdvanceAmount()">
                                    <span class="slider round" title="YES"></span>
                                </label>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Advance</label>
                                <input class="form-control" type="number" id="advance_amount" name="advance_amount"
                                    placeholder="Advance Amount" title="Advance Amount" disabled>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Product Images<span class="text-danger">*</span> (Max:
                                        10)</label>
                                    <div class="d-flex gap-2 flex-wrap" id="image-area">

                                        <!-- Image Select Template -->
                                        <div class="image-upload-box" onclick="openImagePicker()">
                                            <span style="font-size: 40px; color:#94a3b8;">+</span>
                                            <input type="file" name="images[]" id="image-input" multiple
                                                accept="image/*" style="display:none;">
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Product Description</h4>
                            </div>
                            <div class="card-body">
                                <textarea name="description" id="" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="submit" class="btn btn-primary">Cancel</button>
            </form>
        </div>
    </div>
@endsection
@section('script')
    <script>
        // SweetAlert Toast Mixin


        // --- সেশন ফ্ল্যাশ মেসেজ দেখানোর জন্য নতুন কোড ---

        // Success Message
        @if (Session::has('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ Session::get('success') }}'
            });
        @endif

        // Error Message
        @if (Session::has('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ Session::get('error') }}'
            });
        @endif

        // Validation Errors (if needed, although redirection often shows them on form)
        @if ($errors->any())
            Toast.fire({
                icon: 'error',
                title: 'Validation Failed: Please check the form fields.'
            });
        @endif

        // --------------------------------------------------

        $(document).ready(function() {
            // ... (আপনার বিদ্যমান AJAX এবং অন্যান্য স্ক্রিপ্ট) ...
        });

        // ... (toggleAdvanceAmount, image handling, etc. functions) ...
    </script>
    <script>
        $(document).ready(function() {

            $('#category').on('change', function() {
                var categoryID = $(this).val();

                $('#subcategory').html('<option selected disabled>Loading...</option>');
                $('#childcategory').html('<option selected disabled>Select Child Category</option>');

                if (categoryID) {

                    $.ajax({
                        url: '/admin/get-subcategories/' + categoryID, // আপনার তৈরি করা রুট
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#subcategory').html(
                                '<option selected disabled>Select Sub Category</option>');
                            // JSON ডেটা থেকে অপশনগুলো তৈরি করা
                            $.each(data, function(key, value) {
                                $('#subcategory').append('<option value="' + key +
                                    '">' + value + '</option>');
                            });
                            // Select2/অন্যান্য প্লাগইন ব্যবহার করলে আপডেট করতে পারেন
                            // $('#subcategory').trigger('change');
                        },
                        error: function(xhr, status, error) {
                            console.error("Error loading subcategories:", error);
                            $('#subcategory').html(
                                '<option selected disabled>Error loading</option>');
                        }
                    });
                } else {
                    $('#subcategory').html('<option selected disabled>Select Sub Category</option>');
                }
            });


            $('#subcategory').on('change', function() {
                var subcategoryID = $(this).val();
                // চাইল্ড ক্যাটাগরি ড্রপডাউন রিসেট করুন
                $('#childcategory').html('<option selected disabled>Loading...</option>');

                if (subcategoryID) {
                    // AJAX কল করে চাইল্ড ক্যাটাগরি লোড করা
                    $.ajax({
                        url: '/admin/get-childcategories/' + subcategoryID, // আপনার তৈরি করা রুট
                        type: "GET",
                        // data: {"_token": "{{ csrf_token() }}"},
                        // CSRF টোকেন
                        dataType: "json",
                        success: function(data) {
                            $('#childcategory').html(
                                '<option selected disabled>Select Child Category</option>');
                            // JSON ডেটা থেকে অপশনগুলো তৈরি করা
                            $.each(data, function(key, value) {
                                $('#childcategory').append('<option value="' + key +
                                    '">' + value + '</option>');
                            });
                            // Select2/অন্যান্য প্লাগইন ব্যবহার করলে আপডেট করতে পারেন
                            // $('#childcategory').trigger('change');
                        },
                        error: function(xhr, status, error) {
                            console.error("Error loading child categories:", error);
                            $('#childcategory').html(
                                '<option selected disabled>Error loading</option>');
                        }
                    });
                } else {
                    $('#childcategory').html('<option selected disabled>Select Child Category</option>');
                }
            });

            $('#attribute').on('change', function() {
                var attributeID = $(this).val();
                $('#AttributeValue').html('<option selected disabled>Loading...</option>');

                if (attributeID) {

                    $.ajax({
                        url: '/admin/get-attribute-values/' + attributeID,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#AttributeValue').html('');
                            $.each(data, function(key, value) {
                                $('#AttributeValue').append('<option value="' + key +
                                    '">' + value + '</option>');
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error("Error loading Attribute Value:", error);
                            $('#AttributeValue').html(
                                '<option selected disabled>Error loading</option>');
                        }
                    });
                } else {
                    $('#AttributeValue').html('<option selected disabled>Select Attribute Value</option>');
                }
            });
        });
    </script>

    <script>
        function toggleAdvanceAmount() {
            const checkbox = document.getElementById('codRequried');
            const advanceInput = document.getElementById('advance_amount');

            if (checkbox.checked) {
                advanceInput.disabled = false;
            } else {
                advanceInput.disabled = true;
            }
        }

        // পেজ লোড হওয়ার সময় প্রাথমিক অবস্থা সেট করার জন্য (ঐচ্ছিক)
        document.addEventListener('DOMContentLoaded', toggleAdvanceAmount);
    </script>
    <script>
        // SweetAlert Toast Mixin
        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: 'top-end',
        //     showConfirmButton: false,
        //     timer: 2000,
        //     timerProgressBar: true
        // });

        let selectedImages = [];
        const maxImages = 10;

        function openImagePicker() {
            document.getElementById('image-input').click();
        }

        document.getElementById('image-input').addEventListener('change', function(event) {

            const files = event.target.files;

            if ((selectedImages.length + files.length) > maxImages) {
                Toast.fire({
                    icon: 'warning',
                    title: 'You can upload maximum 10 images!'
                });
                return;
            }

            for (let file of files) {
                selectedImages.push(file);
                showPreview(file);
            }

            updateInputFiles();
        });

        function showPreview(file) {
            const reader = new FileReader();
            reader.onload = function(e) {

                let box = document.createElement('div');
                box.classList.add('image-upload-box');

                box.innerHTML = `
            <img src="${e.target.result}">
            <div class="delete-btn" onclick="removeImage(this)">x</div>
        `;

                document.getElementById('image-area').appendChild(box);
            };

            reader.readAsDataURL(file);
        }

        function removeImage(btn) {
            let box = btn.parentElement;
            let index = Array.from(box.parentElement.children).indexOf(box) - 1;

            selectedImages.splice(index, 1);
            box.remove();
            updateInputFiles();

            Toast.fire({
                icon: 'info',
                title: 'Image removed'
            });
        }

        function updateInputFiles() {
            const input = document.getElementById('image-input');
            const dt = new DataTransfer();

            selectedImages.forEach(img => dt.items.add(img));

            input.files = dt.files;
        }
    </script>
    <script>
        $(document).ready(function() {

            $(document).on('change', '#category', function() {
                let category_id = $(this).val();
                $.ajax({
                    url: "/get-subcategory/" + category_id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#subcategory').html(
                            '<option selected disabled>Select Sub Category</option>');
                        data.forEach(item => {
                            $('#subcategory').append(
                                `<option value="${item.id}">${item.name}</option>`);
                        });

                        $('#childcategory').html(
                            '<option selected disabled>Select Child Category</option>');
                    }
                });
            });

            $(document).on('change', '#subcategory', function() {
                let subcategory_id = $(this).val();
                $.ajax({
                    url: "/get-childcategory/" + subcategory_id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#childcategory').html(
                            '<option selected disabled>Select Child Category</option>');
                        data.forEach(item => {
                            $('#childcategory').append(
                                `<option value="${item.id}">${item.name}</option>`);
                        });
                    }
                });
            });

        });
    </script>

    <script>
        $('#attribute').change(function() {
            let id = $(this).val();
            $.get("/get-attribute-values/" + id, function(data) {
                $('#AttributeValue').html(data);
            });
        });
    </script>
@endsection
