@php
    use App\Models\Product;
    use App\Models\ProductImage;
    use App\models\ProductAttributes;

@endphp

@extends('layouts.frontEnd.master')
@section('title')
    HOME
@endsection
@section('content')
    <div class="home-banner-area">
        <div class="row gutters-10 position-relative">

            <div class="col-lg-3 position-static d-none d-lg-block">
                <div class="aiz-category-menu bg-white rounded @if (Route::currentRouteName() == 'home') shadow-sm" @else shadow-lg" id="category-sidebar" @endif style="min-height:
                    450px">
                    <div class="p-3 bg-soft-primary d-none d-lg-block rounded-top all-category position-relative text-left">
                        <span class="fw-600 fs-16 mr-3">Categories</span>
                        <a href="{{ route('front.allCategory') }}" class="text-reset">
                            <span class="d-none d-lg-inline-block">All categories ></span>
                        </a>
                    </div>
                    <ul class="list-unstyled categories no-scrollbar py-2 mb-0 text-left">
                        @foreach ($categories as $category)
                            <li class="category-nav-element" data-id="{{ $category->id }}">
                                <a href="{{ route('catProductView', [$category->slug, $category->id]) }}"
                                    class="text-truncate text-reset py-2 px-3 d-block">
                                    <img class="cat-image lazyload mr-2 opacity-60"
                                        src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                        data-src="{{ asset('frontend') }}/uploads/jWfNXjIDci5blBvokxp9u0RS89WqXeoBNws92KlQ.svg"
                                        width="16" alt="{{ $category->name }}"
                                        onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                    <span class="cat-name">{{ $category->name }}</span>
                                </a>
                                <div class="sub-cat-menu c-scrollbar-light rounded shadow-lg p-4">

                                    <div class="row no-gutters">
                                        @if ($category->subcategories->count() > 0)
                                            @foreach ($category->subcategories as $subCat)
                                                <div class="col-lg-4 col-6">
                                                    <div class="p-2">
                                                        <h6 class="mb-3">
                                                            <a class="text-reset fw-600 fs-14"
                                                                href="{{ route('subCatProductView', [$subCat->slug, $subCat->id]) }}">
                                                                {{ $subCat->name }}
                                                            </a>
                                                        </h6>
                                                        <ul class="mb-3 list-unstyled pl-2">
                                                            @foreach ($subCat->childcategories as $childCat)
                                                                <li class="mb-2">
                                                                    <a class="text-reset opacity-60 hov-opacity-100"
                                                                        href="{{ route('childCatProductView', [$childCat->slug, $childCat->id]) }}">
                                                                        {{ $childCat->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="col-12 text-center text-muted">
                                                No Sub-categories found.
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>




            <div class=" col-lg-7 ">
                <div class="aiz-carousel dots-inside-bottom mobile-img-auto-height" data-arrows="true" data-dots="true"
                    data-autoplay="true" data-infinite="true">
                    @foreach ($sliders as $slider)
                        <div class="carousel-box">
                            <a href="{{ $slider->url ? $slider->url : 'javascript:void(0)' }}">
                                <img class="d-block mw-100 img-fit rounded shadow-sm overflow-hidden"
                                    src="{{asset('adminDash/uploads/slider&banner')}}/{{$slider->image}}"
                                    alt="LOOKSMEN promo" height="315"
                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder-rect.jpg';">
                            </a>
                        </div>
                    @endforeach

                </div>

                <div class="aiz-carousel gutters-10 half-outside-arrow" data-items="6" data-xl-items="6" data-lg-items="4"
                    data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true' data-autoplay="true"
                    data-infinite="true" data-speed="500">
                    @foreach ($categories as $category)
                        <div class="ca-item my-3">
                            <a href="{{ route('catProductView', [$category->slug, $category->id]) }}"
                                class="d-block rounded bg-white p-2 text-reset shadow-sm text-center hov-shadow-md mr-2">
                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                    data-src="{{ asset('adminDash/assets/img/category') }}/{{$category->banner}}"
                                    alt="{{ $category->name }}" class="lazyload img-fit mx-auto" height="78"
                                    onerror="this.onerror=null;this.src='{{ asset('frontend/assets/img/placeholder-rect.jpg') }}';">

                                <div class="text-truncate fs-12 fw-600 mt-2 opacity-70">
                                    {{ $category->name }}
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-2 order-3 mt-3 mt-lg-0">
                <div class="bg-white rounded shadow-sm">
                    <div class="bg-soft-primary rounded-top p-3 d-flex align-items-center justify-content-center">
                        <span class="fw-600 fs-16 mr-2 text-truncate">
                            Todays Deal
                        </span>
                        <span class="badge badge-primary badge-inline">Hot</span>
                    </div>

                    <div class="c-scrollbar-light overflow-auto h-lg-400px p-2 bg-primary rounded-bottom">
                        <div class="gutters-5 lg-no-gutters row row-cols-2 row-cols-lg-1">

                            @foreach ($todaysDeals as $todaysDeal)
                                <div class="col mb-2" title="{{ $todaysDeal->title }}">
                                    <a href="{{ route('ProductView', [$todaysDeal->slug, $todaysDeal->id]) }}"
                                        class="d-block p-2 text-reset bg-white h-100 rounded">
                                        <div class="row gutters-5 align-items-center">
                                            <div class="col-xxl">
                                                <div class="img">
                                                    <img class="lazyload img-fit h-140px h-lg-80px"
                                                        src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                        data-src="{{ $todaysDeal->firstImage ? asset('adminDash/uploads/products/' . $todaysDeal->firstImage->image) : asset('frontend/assets/img/placeholder.jpg') }}"
                                                        alt="{{ $todaysDeal->title }}"
                                                        onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                                </div>
                                            </div>
                                            <div class="col-xxl">
                                                <div class="fs-16">
                                                    <span
                                                        class="d-block text-primary fw-600">৳{{ $todaysDeal->new_price }}</span>
                                                    <del class="d-block opacity-70">৳{{ $todaysDeal->old_price }}</del>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>

    {{-- <div class="mb-5 mt-2">
        <div class="container">
            <div class="row gutters-10">
                <div class="col-xl col-md-3 col-sm-12">
                    <!--<div class="col-sm-12 col-md-4 col-lg-4">-->
                    <div class="mb-3 mb-lg-0">
                        <a href="" class="d-block text-reset">
                            <img src="https://www.store.looksmen.com/public/uploads/all/nrQdkljWGpUmNJW7q4pOt56592493rOzbdHTe8AT.jpg"
                                data-src="https://www.store.looksmen.com/public/uploads/all/nrQdkljWGpUmNJW7q4pOt56592493rOzbdHTe8AT.jpg"
                                alt="LOOKSMEN promo" class="img-fluid w-100 ls-is-cached lazyloaded">
                        </a>
                    </div>
                </div>
                <div class="col-xl col-md-3 col-sm-12">
                    <!--<div class="col-sm-12 col-md-4 col-lg-4">-->
                    <div class="mb-3 mb-lg-0">
                        <a href="" class="d-block text-reset">
                            <img src="https://www.store.looksmen.com/public/uploads/all/HwliQME2juoqeaYigL71C2O121jkXJIRjpCFgZLf.jpg"
                                data-src="https://www.store.looksmen.com/public/uploads/all/HwliQME2juoqeaYigL71C2O121jkXJIRjpCFgZLf.jpg"
                                alt="LOOKSMEN promo" class="img-fluid w-100 ls-is-cached lazyloaded">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <section class="mb-4">
        <div class="container">
            <div class="px-2 py-4 px-md-4 py-md-3 bg-white shadow-sm rounded">
                <div class="d-flex mb-3 align-items-baseline border-bottom">
                    <h3 class="h5 fw-700 mb-0">
                        <span class="border-bottom border-primary border-width-2 pb-3 d-inline-block">New Arrivals</span>
                    </h3>
                </div>
                <!--Previous Code Start -->

                <div class="aiz-carousel gutters-10 half-outside-arrow slick-initialized" data-items="6"
                    data-xl-items="5" data-lg-items="4" data-md-items="4" data-sm-items="2" data-xs-items="2"
                    data-autoplay="true" data-speed="500" data-arrows="true">
                    <div class="slick-list draggable">
                        <div class="slick-track"
                            style="opacity: 1; width: 2940px; transform: translate3d(0px, 0px, 0px);">
                            @foreach ($newArivals as $newArival)
                                <div class="slick-slide slick-current slick-active" data-slick-index="0"
                                    aria-hidden="false" style="width: 245px;">
                                    <div>
                                        <div class="carousel-box" style="width: 100%; display: inline-block;">
                                            <div
                                                class="aiz-card-box border border-light rounded hov-shadow-md mt-1 mb-2 has-transition bg-white">
                                                <span class="badge-custom">OFF<span
                                                        class="box ml-1 mr-0">&nbsp;{!! $newArival->discount_percentage !!}%</span></span>
                                                <div class="position-relative">
                                                    <a href="{{ route('ProductView', [$newArival->slug, $newArival->id]) }}"
                                                        class="d-block" tabindex="0">
                                                        <img class="img-fit mx-auto h-140px h-md-210px ls-is-cached lazyload"
                                                            src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                            data-src="{{ $newArival->firstImage ? asset('adminDash/uploads/products/' . $newArival->firstImage->image) : asset('frontend/assets/img/placeholder.jpg') }}"
                                                            alt="Lenovo HE05X Wireless Neckband Earphone"
                                                            onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                                    </a>
                                                    <div class="absolute-top-right aiz-p-hov-icon">
                                                        <a href="javascript:void(0)" onclick="addToWishList()"
                                                            data-toggle="tooltip" data-title="Add to wishlist"
                                                            data-placement="left" tabindex="0">
                                                            <i class="la la-heart-o"></i>
                                                        </a>
                                                        <a href="javascript:void(0)" onclick="addToCompare()"
                                                            data-toggle="tooltip" data-title="Add to compare"
                                                            data-placement="left" tabindex="0">
                                                            <i class="las la-sync"></i>
                                                        </a>

                                                    </div>
                                                </div>
                                                <div class="p-md-3 p-2 text-left">
                                                    <div class="fs-15">
                                                        <del
                                                            class="fw-600 opacity-50 mr-1">৳{{ $newArival->old_price }}</del>
                                                        <span
                                                            class="fw-700 text-primary">৳{{ $newArival->new_price }}</span>
                                                    </div>
                                                    <div class="rating rating-sm mt-1">
                                                        @php
                                                            $avg = $newArival->getAverageRating();
                                                            $fullStars = floor($avg);
                                                            $fraction = $avg - $fullStars;
                                                        @endphp
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $fullStars)
                                                                <i class="las la-star" style="color: #ffc107;"></i>
                                                            @elseif ($i == $fullStars + 1)
                                                                @if ($fraction >= 0.3 && $fraction <= 0.7)
                                                                    <i class="las la-star-half-alt"
                                                                        style="color: #ffc107;"></i>
                                                                @elseif ($fraction > 0.7)
                                                                    <i class="las la-star" style="color: #ffc107;"></i>
                                                                @else
                                                                    <i class="las la-star" style="color: #ced4da;"></i>
                                                                @endif
                                                            @else
                                                                <i class="las la-star" style="color: #ced4da;"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <h3 class="fw-600 fs-13 text-truncate-2 lh-1-4 mb-0 h-35px">
                                                        <a href="{{ route('ProductView', [$newArival->slug, $newArival->id]) }}"
                                                            class="d-block text-reset"
                                                            tabindex="0">{{ $newArival->title }}</a>
                                                    </h3>

                                                    {{-- <a href="javascript:void(0)" class="btn btn-primary mt-2"
                                                        style="width: 100%"
                                                        onclick="showAddToCartModal{{ $newArival->id }}"
                                                        data-toggle="tooltip" data-title="Add to cart"
                                                        data-placement="left" tabindex="0">Add to Cart</a> --}}

                                                    <a href="javascript:void(0)"
                                                        class="btn btn-primary add-to-cart-btn mt-2" style="width: 100%"
                                                        data-title="Add to cart" data-id="{{ $newArival->id }}"
                                                        data-type="product">
                                                        Add to Cart
                                                    </a>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <!--Previous Code Ends -->


            </div>
        </div>
    </section>


    <div id="section_home_categories">
        @foreach ($categoryProducts as $key => $categoryProduct)
            @if ($categoryProduct->products->count() > 0)
                <section class="mb-4">
                    <div class="container">
                        <div class="px-2 py-4 px-md-4 py-md-3 bg-white shadow-sm rounded">
                            <div class="d-flex mb-3 align-items-baseline border-bottom">
                                <h3 class="h5 fw-700 mb-0">
                                    <span
                                        class="border-bottom border-primary border-width-2 pb-3 d-inline-block">{{ $categoryProduct->name }}</span>
                                </h3>
                                <a href="{{ route('catProductView', [$categoryProduct->slug, $categoryProduct->id]) }}"
                                    class="ml-auto mr-0 btn btn-primary btn-sm shadow-md">View More</a>
                            </div>

                            <div class="row">

                                @foreach ($categoryProduct->products as $product)
                                    <div class="col-md-2 col-lg-2 col-6">
                                        <div
                                            class="aiz-card-box border border-light rounded hov-shadow-md mt-1 mb-2 has-transition bg-white">
                                            <span class="badge-custom">OFF<span
                                                    class="box ml-1 mr-0">&nbsp;{!! $product->discount_percentage !!}%</span></span>
                                            <div class="position-relative">
                                                <a href="{{ route('ProductView', [$product->slug, $product->id]) }}"
                                                    class="d-block">
                                                    <img class="img-fit mx-auto h-140px h-md-210px ls-is-cached lazyload"
                                                        src="{{ asset('frontend/assets/img/placeholder.jpg') }}"
                                                        data-src="{{ $product->firstImage ? asset('adminDash/uploads/products/' . $product->firstImage->image) : asset('frontend/assets/img/placeholder.jpg') }}"
                                                        alt="Exclusive Fu l  l Sleeve Check Formal and Casual Shirt for Men"
                                                        onerror="this.onerror=null;this.src='{{ asset('frontend/assets/img/placeholder.jpg') }}';"
                                                        alt="{{ $product->title }}">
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
                                                    <del class="fw-600 opacity-50 mr-1">৳{{ $product->old_price }}</del>
                                                    <span class="fw-700 text-primary">৳{{ $product->new_price }}</span>
                                                </div>
                                                <div class="rating rating-sm mt-1">
                                                    @php
                                                        $avg = $product->getAverageRating();
                                                        $fullStars = floor($avg);
                                                        $fraction = $avg - $fullStars;
                                                    @endphp
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $fullStars)
                                                            <i class="las la-star" style="color: #ffc107;"></i>
                                                        @elseif ($i == $fullStars + 1)
                                                            @if ($fraction >= 0.3 && $fraction <= 0.7)
                                                                <i class="las la-star-half-alt"
                                                                    style="color: #ffc107;"></i>
                                                            @elseif ($fraction > 0.7)
                                                                <i class="las la-star" style="color: #ffc107;"></i>
                                                            @else
                                                                <i class="las la-star" style="color: #ced4da;"></i>
                                                            @endif
                                                        @else
                                                            <i class="las la-star" style="color: #ced4da;"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <h3 class="fw-600 fs-13 text-truncate-2 lh-1-4 mb-0 h-35px">
                                                    <a href="{{ route('ProductView', [$product->slug, $product->id]) }}"
                                                        class="d-block text-reset">{{ $product->title }}</a>
                                                </h3>

                                                <a href="javascript:void(0)" class="btn btn-primary add-to-cart-btn mt-2"
                                                    style="width: 100%" data-title="Add to cart"
                                                    data-id="{{ $product->id }}" data-type="product">
                                                    Add to Cart
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" id="product_id" value="{{ $product->id }}">
                                @endforeach
                            </div>
                        </div>
                </section>
                @if (count($banners) > 0)
                    @php
                        $bannerIndex = $key % $banners->count();
                        $currentBanner = $banners[$bannerIndex];
                    @endphp

                    <section class="mb-4">
                        <div class="container">
                            <div class="banner-wrapper">
                                <a href="{{ $currentBanner->url ? $currentBanner->url : 'javascript:void(0)' }}" >
                                    <img style="height: 100px" src="{{ asset('adminDash/uploads/slider&banner/' . $currentBanner->image) }}"
                                        class="img-fluid w-100 rounded shadow-sm" alt="Banner"
                                        onerror="this.onerror=null;this.src='{{ asset('public/assets/img/placeholder.jpg') }}';">
                                </a>
                            </div>
                        </div>
                    </section>
                @endif
            @endif
        @endforeach

    </div>






    <section class="mb-4">
        <div class="container">
            <div class="row gutters-10">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex mb-3 align-items-baseline border-bottom">
                                <h3 class="h5 fw-700 mb-0">
                                    <span class="border-bottom border-primary border-width-2 pb-3 d-inline-block">Top
                                        10
                                        Categories</span>
                                </h3>
                                <a href="categories.html" class="ml-auto mr-0 btn btn-primary btn-sm shadow-md">View
                                    All
                                    Categories</a>
                            </div>

                            <div class="row gutters-5">
                                <div class="col-sm-6">
                                    <a href="category/womenclothing.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-3 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/Wqsoc7xawVjv3oUgSMWlhi8IvrFzRErT2clwzJac.png"
                                                    alt="Women&#039;s Clothing &amp; Fashion"
                                                    class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-7">
                                                <div class="text-truncat-2 pl-3 fs-14 fw-600 text-left">Women&#039;s
                                                    Clothing &amp; Fashion</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="category/menclothing.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-3 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/1zeM14zNX9RB2KcUKjhSIpOy9IfXcyknPsWrO5e0.png"
                                                    alt="Men&#039;s Clothing &amp; Fashion"
                                                    class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-7">
                                                <div class="text-truncat-2 pl-3 fs-14 fw-600 text-left">Men&#039;s
                                                    Clothing
                                                    &amp; Fashion</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="category/kidstoy.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-3 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/Pm4F1YvDhezPaxJIkeUUOYPoKWLlszqwmPed3qnL.png"
                                                    alt="Kids &amp; Toy" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-7">
                                                <div class="text-truncat-2 pl-3 fs-14 fw-600 text-left">Kids &amp; Toy
                                                </div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="category/sportsoutdoor.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-3 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/05wQu6T3pmD4XunDrCXQJTdbwizEjvwL3QamN1Pk.png"
                                                    alt="Sports &amp; Outdoor" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-7">
                                                <div class="text-truncat-2 pl-3 fs-14 fw-600 text-left">Sports &amp;
                                                    Outdoor</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="category/jewelleryandwatch.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-3 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/7vvFSEXAX1RASIslgLiZveLoB2zl9q9MYyTh6vd4.png"
                                                    alt="Jewelley &amp; Watch" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-7">
                                                <div class="text-truncat-2 pl-3 fs-14 fw-600 text-left">Jewelley &amp;
                                                    Watch</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="category/homedecoration.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-3 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/IRWf4O1mNSSLU9iw87FJctyLLeoShekA3mC4UKck.png"
                                                    alt="Home Decoration" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-7">
                                                <div class="text-truncat-2 pl-3 fs-14 fw-600 text-left">Home Decoration
                                                </div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3 align-items-baseline border-bottom">
                                <h3 class="h5 fw-700 mb-0">
                                    <span class="border-bottom border-primary border-width-2 pb-3 d-inline-block">Top 10
                                        Brands</span>
                                </h3>
                                <a href="brands.html" class="ml-auto mr-0 btn btn-primary btn-sm shadow-md">View All
                                    Brands</a>
                            </div>
                            <div class="row gutters-5">
                                <div class="col-sm-6">
                                    <a href="brand/Apple-Rpu7X.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-4 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/ubccXxytrayFiJvCo7hHUooPmw2HieetuPgoYk1P.png"
                                                    alt="Apple" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-6">
                                                <div class="text-truncate-2 pl-3 fs-14 fw-600 text-left">Apple</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="brand/Dove-5KnP4.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-4 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/wL6ekMxbUXqMu1JoVBKCxO09xJYfvfy8ADzwP0Mm.png"
                                                    alt="Dove" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-6">
                                                <div class="text-truncate-2 pl-3 fs-14 fw-600 text-left">Dove</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="brand/Addidas-A4poF.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-4 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/niviyf6aeUwyynNGOtOYR4DuuS6TWqhWkK2NbXHD.png"
                                                    alt="Addidas" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-6">
                                                <div class="text-truncate-2 pl-3 fs-14 fw-600 text-left">Addidas</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="brand/Gucci-FCyXE.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-4 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/cC2MKTWOYfcmOKdvj8wsGOB50LBPrP1MZkQOOU6k.png"
                                                    alt="Gucci" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-6">
                                                <div class="text-truncate-2 pl-3 fs-14 fw-600 text-left">Gucci</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="brand/Lifeboy-f28SD.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-4 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/FxChvGtIih1wX5GZoqE0xtEzBlSo7STHOVuxEgdr.png"
                                                    alt="Lifeboy" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-6">
                                                <div class="text-truncate-2 pl-3 fs-14 fw-600 text-left">Lifeboy</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-sm-6">
                                    <a href="brand/Huwaei-rvanQ.html"
                                        class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-4 text-center">
                                                <img src="{{ asset('frontend') }}/assets/img/placeholder.jpg"
                                                    data-src="{{ asset('frontend') }}/uploads/wYbxWXUtI9KpKo0GLNuB3BfsdMvQ3D1UbMvRiSRx.png"
                                                    alt="Huwaei" class="img-fluid img lazyload h-60px"
                                                    onerror="this.onerror=null;this.src='{{ asset('frontend') }}/assets/img/placeholder.jpg';">
                                            </div>
                                            <div class="col-6">
                                                <div class="text-truncate-2 pl-3 fs-14 fw-600 text-left">Huwaei</div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <i class="la la-angle-right text-primary"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        $('.aiz-carousel').slick({
            slidesToShow: 6,
            slidesToScroll: 1,
            autoplay: true, // এটি অটোমেটিক স্লাইড চালু করবে
            autoplaySpeed: 2000, // প্রতি ২ সেকেন্ড পরপর স্লাইড হবে (২০০০ মিলি-সেকেন্ড)
            infinite: true,
            arrows: true,
            dots: false,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 4,
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 2,
                    }
                }
            ]
        });
    </script>
@endsection
