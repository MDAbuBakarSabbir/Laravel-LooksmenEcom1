@extends('layouts.frontEnd.master')
@section('title')
    {{ strtoupper($category->name) }}
@endsection
@section('content')
    <section class="mb-4 pt-3">
        <div class="container sm-px-0">
            <form class="" id="search-form" action="#" method="GET">
                <div class="row">
                    <div class="col-xl-3">
                        <div class="aiz-filter-sidebar collapse-sidebar-wrap sidebar-xl sidebar-right z-1035">
                            <div class="overlay overlay-fixed dark c-pointer" data-toggle="class-toggle"
                                data-target=".aiz-filter-sidebar" data-same=".filter-sidebar-thumb"></div>
                            <div class="collapse-sidebar c-scrollbar-light text-left">
                                <div class="d-flex d-xl-none justify-content-between align-items-center pl-3 border-bottom">
                                    <h3 class="h6 mb-0 fw-600">Filters</h3>
                                    <button type="button" class="btn btn-sm p-2 filter-sidebar-thumb"
                                        data-toggle="class-toggle" data-target=".aiz-filter-sidebar">
                                        <i class="las la-times la-2x"></i>
                                    </button>
                                </div>
                                <div class="bg-white shadow-sm rounded mb-3">
                                    <div class="fs-15 fw-600 p-3 border-bottom">
                                        Categories
                                    </div>
                                    <div class="p-3">
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <a class="text-reset fs-14 fw-600" href="">
                                                    <i class="las la-angle-left"></i>
                                                    All categories
                                                </a>
                                            </li>
                                            <li class="mb-2">
                                                <a class="text-reset fs-14 fw-600"
                                                    href="{{ route('catProductView', [$category->slug, $category->id]) }}">
                                                    <i class="las la-angle-left"></i>
                                                    {{ $category->name }}
                                                </a>
                                            </li>
                                            @foreach ($category->subcategories as $subcat)
                                                <li class="ml-4 mb-2">
                                                    <a class="text-reset fs-14"
                                                        href="{{ route('subCatProductView', [$subcat->slug, $subcat->id]) }}">{{ $subcat->name }}</a>
                                                </li>
                                            @endforeach

                                        </ul>
                                    </div>
                                </div>
                                <div class="bg-white shadow-sm rounded mb-3">
                                    <div class="fs-15 fw-600 p-3 border-bottom">
                                        Price range
                                    </div>
                                    <div class="p-3">
                                        <div class="aiz-range-slider">
                                            <div id="input-slider-range" data-range-value-min=" 120.00 "
                                                data-range-value-max=" 15050.00 "></div>

                                            <div class="row mt-2">
                                                <div class="col-6">
                                                    <span class="range-slider-value value-low fs-14 fw-600 opacity-70"
                                                        data-range-value-low="450.00"
                                                        id="input-slider-range-value-low"></span>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <span class="range-slider-value value-high fs-14 fw-600 opacity-70"
                                                        data-range-value-high="15050.00"
                                                        id="input-slider-range-value-high"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9">
                        <ul class="breadcrumb bg-transparent p-0">
                            <li class="breadcrumb-item opacity-50">
                                <a class="text-reset" href="../index.html">Home</a>
                            </li>
                            <li class="breadcrumb-item opacity-50">
                                <a class="text-reset" href="">All categories</a>
                            </li>
                            <li class="text-dark fw-600 breadcrumb-item">
                                <a class="text-reset"
                                    href="{{ route('catProductView', [$category->slug, $category->id]) }}">{{ $category->name }}</a>
                            </li>
                        </ul>
                        <div class="text-left">
                            <div class="row gutters-5 flex-wrap align-items-center">
                                <div class="col-lg col-10">
                                    <h1 class="h6 fw-600 text-body">
                                        {{ $category->name }}
                                    </h1>
                                    <input type="hidden" name="keyword" value="">
                                </div>
                                <div class="col-2 col-lg-auto d-xl-none mb-lg-3 text-right">
                                    <button type="button" class="btn btn-icon p-0" data-toggle="class-toggle"
                                        data-target=".aiz-filter-sidebar">
                                        <i class="la la-filter la-2x"></i>
                                    </button>
                                </div>
                                <div class="col-6 col-lg-auto mb-3 w-lg-200px">
                                    <label class="mb-0 opacity-50">Brands</label>
                                    <select class="form-control form-control-sm aiz-selectpicker" data-live-search="true"
                                        name="brand" onchange="filter()">
                                        <option value="">All Brands</option>
                                        <option value="Apple-Rpu7X">Apple</option>
                                        <option value="Dove-5KnP4">Dove</option>
                                        <option value="Addidas-A4poF">Addidas</option>
                                        <option value="Gucci-FCyXE">Gucci</option>
                                        <option value="Lifeboy-f28SD">Lifeboy</option>
                                        <option value="Huwaei-rvanQ">Huwaei</option>
                                    </select>
                                </div>
                                <div class="col-6 col-lg-auto mb-3 w-lg-200px">
                                    <label class="mb-0 opacity-50">Sort by</label>
                                    <select class="form-control form-control-sm aiz-selectpicker" name="sort_by"
                                        onchange="filter()">
                                        <option value="newest">Newest</option>
                                        <option value="oldest">Oldest</option>
                                        <option value="price-asc">Price low to high</option>
                                        <option value="price-desc">Price high to low</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="min_price" value="">
                        <input type="hidden" name="max_price" value="">
                        <div class="row gutters-5 row-cols-xxl-4 row-cols-xl-3 row-cols-lg-4 row-cols-md-3 row-cols-2">

                            @forelse ($catProducts as $catProduct)
                                <div class="col">
                                    <div
                                        class="aiz-card-box border border-light rounded hov-shadow-md mt-1 mb-2 has-transition bg-white">
                                        <span class="badge-custom">OFF<span
                                                class="box ml-1 mr-0">&nbsp;{{ $catProduct->discount_percentage }}%</span></span>
                                        <div class="position-relative">
                                            <a href="{{ route('ProductView', [$catProduct->slug, $catProduct->id]) }}"
                                                class="d-block">
                                                <img class="img-fit lazyload mx-auto h-140px h-md-210px"
                                                    src="{{ asset('frontEnd') }}/assets/img/placeholder.jpg"
                                                    data-src="../public/uploads/all/jkbIklwMd5Xy97KTHBEJyevUIqDgEj8PX0GEaOIw.jpg"
                                                    alt="{{ $catProduct->title }}"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontEnd') }}/assets/img/placeholder.jpg';">
                                            </a>
                                            <div class="absolute-top-right aiz-p-hov-icon">
                                                <a href="javascript:void(0)" onclick="addToWishList(282)"
                                                    data-toggle="tooltip" data-title="Add to wishlist"
                                                    data-placement="left">
                                                    <i class="la la-heart-o"></i>
                                                </a>
                                                <a href="javascript:void(0)" onclick="addToCompare(282)"
                                                    data-toggle="tooltip" data-title="Add to compare"
                                                    data-placement="left">
                                                    <i class="las la-sync"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="p-md-3 p-2 text-left">
                                            <div class="fs-15">
                                                <del class="fw-600 opacity-50 mr-1">৳{{ $catProduct->old_price }}</del>
                                                <span class="fw-700 text-primary">৳{{ $catProduct->new_price }}</span>
                                            </div>
                                            <div class="rating rating-sm mt-1">
                                                <i class = 'las la-star'></i><i class = 'las la-star'></i><i
                                                    class = 'las la-star'></i><i class = 'las la-star'></i><i
                                                    class = 'las la-star'></i>
                                            </div>
                                            <h3 class="fw-600 fs-13 text-truncate-2 lh-1-4 mb-0 h-35px">
                                                <a href="" class="d-block text-reset">{{ $catProduct->title }}</a>
                                            </h3>

                                            <a href="javascript:void(0)" class="btn btn-primary add-to-cart-btn mt-2"
                                                style="width: 100%" data-title="Add to cart"
                                                data-id="{{ $catProduct->id }}" data-type="product">
                                                Add to Cart
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <h3>Empty</h3>
                            @endforelse


                        </div>
                        <div class="aiz-pagination aiz-pagination-center mt-4">
                            <nav>
                                <ul class="pagination">

                                    <li class="page-item">{{ $catProducts->links() }}</li>
                                </ul>
                            </nav>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>


    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title" id="myModalLabel">Confirmation</h4>
                </div>

                <div class="modal-body">
                    <p>Delete confirmation message</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a id="delete_link" class="btn btn-danger btn-ok">Delete</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addToCart">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-zoom product-modal" id="modal-size"
            role="document">
            <div class="modal-content position-relative">
                <div class="c-preloader text-center p-3">
                    <i class="las la-spinner la-spin la-3x"></i>
                </div>
                <button type="button" class="close absolute-top-right btn-icon close z-1" data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true" class="la-2x">&times;</span>
                </button>
                <div id="addToCart-modal-body">

                </div>
            </div>
        </div>
    </div>
@endsection
