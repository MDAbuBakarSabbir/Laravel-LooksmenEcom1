@extends('layouts.adminLays.master')
@section('title')
    EDIT PRODUCT
@endsection
@section('content')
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
