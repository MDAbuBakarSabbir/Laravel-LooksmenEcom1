@extends('layouts.adminLays.master')
@section('title')
    PRODUCT DETAILS
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
        <div class="col">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header">
                        <h4>Product Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col">

                                <label class="form-label">Product Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="{{$product->title}}" disabled>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Category<span
                                        class="text-danger">*</span></label>
                                <select class="dropdown-groups select2-hidden-accessible" disabled>
                                    <option selected disabled>Select Category</option>
                                </select>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Sub Category</label>
                                <select class="dropdown-groups select2-hidden-accessible" disabled>
                                    <option selected disabled>Select Sub Category</option>
                                </select>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Child Category</label>
                                <select class="dropdown-groups select2-hidden-accessible" disabled>
                                    <option selected disabled>Select Child Category</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Brand</label>
                                    <select class="dropdown-groups select2-hidden-accessible" disabled>
                                        <option selected disabled>Select Brand</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Actual Price<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" value="{{$product->old_price}}" disabled>
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Sale Price<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" value="{{$product->new_price}}" disabled>
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Stock<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" value="{{$product->stock}}" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleInputCatrgory1" class="form-label">Attribute</label>
                                    <select id="attribute" class="dropdown-groups select2-hidden-accessible" disabled>
                                        <option selected disabled>Select Attribute</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Attribute Values<span
                                        class="text-danger">*</span></label>
                                <div class="">
                                    <select id="AttributeValue" class="js-example-theme-multiple" name="attributeValue[]"
                                        multiple="multiple" disabled>
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Color<span
                                        class="text-danger">*</span></label>
                                <div class="">
                                    <select class="js-example-theme-multiple" multiple="multiple" disabled>
                                            <option value=""></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Video (Optional)</label>
                                <input class="form-control" type="text" value="{{$product->video}}" disabled>
                            </div>
                            <div class="col d-flex flex-column">
                                <label for="exampleInputCatrgory1" class="form-label">Advance (Optional)</label>
                                <label class="switch">
                                    <input value="0" {{($product->cod == 0) ? 'checked' : ''}} class="product-status" type="checkbox" name="cod" disabled>
                                    <span class="slider round" title="YES"></span>
                                </label>
                            </div>
                            <div class="col">
                                <label for="exampleInputCatrgory1" class="form-label">Advance</label>
                                <input class="form-control" type="number" value="{{$product->advance_amount}}" disabled>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Product Images</label>
                                <div class="">
                                    @foreach ($proImages as $proImage)
                                        <img style="height: 180px; width: 250px;" class="mr-2 mb-2" src="{{asset('adminDash/images/product')}}/{{$proImage->image}}" alt="">
                                    @endforeach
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
                                <textarea style="width: 100%" disabled>{{$product->description}}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="" class="btn btn-primary">Edit</a>
                <button type="submit" class="btn btn-danger">Cancel</button>
            </form>
        </div>
    </div>
    </div>
</div>
@endsection

@section('script')

@endsection
