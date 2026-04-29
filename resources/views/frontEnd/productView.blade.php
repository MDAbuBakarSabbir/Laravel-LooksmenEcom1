@php
    use App\Models\ProductImage;

    $productImages = ProductImage::where('product_id', $singleProduct->id)->get();
@endphp


@extends('layouts.frontEnd.master')

@section('title')
    {{ strtoupper($singleProduct->title) }}
@endsection

@section('content')
    <script>
        var AIZ = AIZ || {};
        AIZ.local = {
            nothing_selected: 'Nothing selected',
            nothing_found: 'Nothing found',
            choose_file: 'Choose File',
            file_selected: 'File selected',
            files_selected: 'Files selected',
            add_more_files: 'Add more files',
            adding_more_files: 'Adding more files',
            drop_files_here_paste_or: 'Drop files here, paste or',
            browse: 'Browse',
            upload_complete: 'Upload complete',
            upload_paused: 'Upload paused',
            resume_upload: 'Resume upload',
            pause_upload: 'Pause upload',
            retry_upload: 'Retry upload',
            cancel_upload: 'Cancel upload',
            uploading: 'Uploading',
            processing: 'Processing',
            complete: 'Complete',
            file: 'File',
            files: 'Files',
        }
    </script>

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            font-weight: 400;
        }

        :root {
            --primary: #044244;
            --hov-primary: #044244;
            --soft-primary: ;
        }

        #map {
            width: 100%;
            height: 250px;
        }

        #edit_map {
            width: 100%;
            height: 250px;
        }

        .pac-container {
            z-index: 100000;
        }

        img.mw-100.h-30px.h-md-40px {
            width: 100%;
        }

        .container,
        .container-lg,
        .container-md,
        .container-sm,
        .container-xl {
            max-width: 1280px !important;
        }
    </style>

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                '../../www.googletagmanager.com/gtm5445.html?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-N36FZRPR');
    </script>
    <!-- End Google Tag Manager -->

    <!-- aiz-main-wrapper -->
    <div class="aiz-main-wrapper d-flex flex-column">

        <section class="mb-4 pt-3">
            <div class="container">
                <div class="bg-white shadow-sm rounded p-3">
                    <div class="row">
                        <div class="col-xl-5 col-lg-6 mb-4">
                            <div class="sticky-top z-3 row gutters-10">
                                @if ($singleProduct->productImages->count() > 0)
                                    <div class="col order-1 order-md-2">
                                        <div class="aiz-carousel product-gallery" data-nav-for='.product-gallery-thumb'
                                            data-fade='true' data-auto-height='true'>

                                            @foreach ($singleProduct->productImages as $key => $productImage)
                                                <div class="carousel-box img-zoom rounded">
                                                    <img class="img-fluid lazyload"
                                                        src="{{ asset('adminDash/uploads/products') }}/{{ $productImage->image }}"
                                                        data-src="{{ asset('adminDash/uploads/products') }}/{{ $productImage->image }}"
                                                        onerror="this.onerror=null;this.src='{{ asset('frontEnd/assets/img/placeholder.jpg') }}';">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-auto w-md-80px order-2 order-md-1 mt-3 mt-md-0">
                                        <div class="aiz-carousel product-gallery-thumb" data-items='5'
                                            data-nav-for='.product-gallery' data-vertical='true' data-vertical-sm='false'
                                            data-focus-select='true' data-arrows='true'>

                                            @foreach ($singleProduct->productImages as $key => $productImage)
                                                <div class="carousel-box c-pointer border p-1 rounded">
                                                    <img class="lazyload mw-100 size-50px mx-auto"
                                                        src="{{ asset('adminDash/uploads/products') }}/{{ $productImage->image }}"
                                                        onerror="this.onerror=null;this.src='{{ asset('frontEnd/assets/img/placeholder.jpg') }}';">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="col-12">
                                        <div class="carousel-box img-zoom rounded">
                                            <img class="img-fluid" src="{{ asset('frontEnd/assets/img/placeholder.jpg') }}">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>



                        <div class="col-xl-7 col-lg-6">
                            <div class="text-left">
                                <h1 class="mb-2 fs-20 fw-600">{{ $singleProduct->title }}</h1>

                                <div class="row align-items-center">
                                    <div class="col-12">
                                        <span class="rating">
                                            @php
                                                // মডেল মেথড কল করা হলো
                                                $avg = $singleProduct->getAverageRating();
                                                $fullStars = floor($avg); // পূর্ণ সংখ্যা (যেমন ৪.৩ হলে ৪)
                                                $fraction = $avg - $fullStars;
                                            @endphp

                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $fullStars)
                                                    {{-- পূর্ণ হলুদ স্টার --}}
                                                    <i class="las la-star" style="color: #ffc107;"></i>
                                                @elseif ($i == $fullStars + 1)
                                                    @if ($fraction >= 0.3 && $fraction <= 0.7)
                                                        {{-- ০.৩ থেকে ০.৭ এর মধ্যে হলে অর্ধেক স্টার --}}
                                                        <i class="las la-star-half-alt" style="color: #ffc107;"></i>
                                                    @elseif ($fraction > 0.7)
                                                        {{-- ০.৭ এর বেশি হলে পূর্ণ স্টার --}}
                                                        <i class="las la-star" style="color: #ffc107;"></i>
                                                    @else
                                                        {{-- ০.৩ এর কম হলে খালি স্টার --}}
                                                        <i class="las la-star" style="color: #ced4da;"></i>
                                                    @endif
                                                @else
                                                    {{-- বাকি সব খালি স্টার --}}
                                                    <i class="las la-star" style="color: #ced4da;"></i>
                                                @endif
                                                {{-- <i class="las la-star" style="color: {{ $i <= $avg ? '#ffc107' : '#ced4da' }};"></i> --}}
                                            @endfor
                                            <span class="fs-12 opacity-60">({{ number_format($avg, 1) }})</span>
                                        </span>
                                        <span class="ml-1 opacity-50">({{ $singleProduct->reviews()->count() }}
                                            reviews)</span>
                                    </div>
                                </div>

                                <hr>
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <small class="mr-2 opacity-50">Sold by: </small><br>
                                        Inhouse product
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-sm btn-soft-primary" onclick="show_chat_modal()">Message
                                            Seller</button>
                                    </div>

                                </div>

                                <hr>
                                <div class="row no-gutters mt-3">
                                    <div class="col-sm-2">
                                        <div class="opacity-50 my-2">Regular Price:</div>
                                    </div>
                                    <div class="col-sm-10">
                                        <div class="fs-20 opacity-60">
                                            <del>
                                                ৳{{ $singleProduct->old_price }}
                                            </del>
                                            <span>/pcs</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row no-gutters my-2">
                                    <div class="col-sm-2">
                                        <div class="opacity-50">Discount Price:</div>
                                    </div>
                                    <div class="col-sm-10">
                                        <div class="">
                                            <strong class="h2 fw-600 text-primary">
                                                ৳{{ $singleProduct->new_price }}
                                            </strong>
                                            <span class="opacity-70">/pcs</span>
                                        </div>
                                    </div>
                                </div>


                                <hr>

                                <form id="option-choice-form">
                                    <input type="hidden" name="_token" value="kbxvDqGfGdVazCkZ4DhRVh8xW2Ztv6FGgoKTFXGQ">
                                    <input type="hidden" name="id" value="273">



                                    <!-- Quantity + Add to cart -->
                                    <div class="row no-gutters">
                                        <div class="col-sm-2">
                                            <div class="opacity-50 my-2">Quantity:</div>
                                        </div>
                                        <div class="col-sm-10">
                                            <div class="product-quantity d-flex align-items-center">
                                                <div class="row no-gutters align-items-center aiz-plus-minus mr-3"
                                                    style="width: 130px;">
                                                    <button class="btn col-auto btn-icon btn-sm btn-circle btn-light"
                                                        type="button" data-type="minus" data-field="quantity"
                                                        disabled="">
                                                        <i class="las la-minus"></i>
                                                    </button>
                                                    <input type="number" name="quantity"
                                                        class="col border-0 text-center flex-grow-1 fs-16 input-number"
                                                        placeholder="1" value="1" min="1" max="10"
                                                        lang="en">
                                                    <button class="btn  col-auto btn-icon btn-sm btn-circle btn-light"
                                                        type="button" data-type="plus" data-field="quantity">
                                                        <i class="las la-plus"></i>
                                                    </button>
                                                </div>
                                                <div class="avialable-amount opacity-60">(
                                                    @if ($singleProduct->stock != 0)
                                                        <span id="available-quantity">{{ $singleProduct->stock }}</span>
                                                        available
                                                    @else
                                                        <span class="text-danger">Stock Out</span>
                                                    @endif
                                                    )
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="row no-gutters pb-3 d-none" id="chosen_price_div">
                                        <div class="col-sm-2">
                                            <div class="opacity-50 my-2">Total Price:</div>
                                        </div>
                                        <div class="col-sm-10">
                                            <div class="product-price">
                                                <strong id="chosen_price" class="h4 fw-600 text-primary">

                                                </strong>
                                            </div>
                                        </div>
                                    </div>

                                </form>

                                <div class="mt-3">
                                    @if ($singleProduct->stock != 0)
                                        <a href="javascript:void(0)"
                                            class="btn btn-soft-primary mr-2 add-to-cart-btn fw-600"
                                            data-title="Add to cart" data-id="{{ $singleProduct->id }}"
                                            data-type="product">
                                            <i class="las la-shopping-bag"></i>
                                            <span class="d-block d-md-inline-block"> Add to cart</span>
                                        </a>
                                    @else
                                        <a href="javascript:void(0)" class="btn btn-soft-primary mr-2 add-to-cart fw-600"
                                            onclick="addToCart()">
                                            <i class="las la-shopping-bag"></i>
                                            <span class="d-block d-md-inline-block"> Add to Wishlist</span>
                                        </a>
                                    @endif

                                    @if ($singleProduct->stock != 0)
                                        <a href="javascript:void(0)" class="btn btn-primary buy-now-btn fw-600"
                                            data-title="Add to cart" data-id="{{ $singleProduct->id }}"
                                            data-type="product">
                                            <i class="la la-shopping-cart"></i>
                                            <span class="d-block d-md-inline-block"> Buy Now</span>
                                        </a>
                                    @else
                                        <button class="btn btn-secondary out-of-stock fw-600" disabled>
                                            <i class="la la-cart-arrow-down"></i> Out of Stock
                                        </button>
                                    @endif
                                </div>



                                <div class="d-table width-100 mt-3">
                                    <div class="d-table-cell">
                                        <!-- Add to wishlist button -->
                                        <div class="row">
                                            @if ($singleProduct->stock != 0)
                                                <button type="button" class="btn pl-3 btn-link fw-600 "
                                                    onclick="addToWishList(273)">
                                                    Add to wishlist
                                                </button>
                                            @endif
                                            <!-- Add to compare button -->
                                            <button type="button" class="btn btn-link btn-icon-left fw-600"
                                                onclick="addToCompare(273)">Add to compare</button>
                                            <p class="mt-3 fs-15 "><a href="tel:+4733378901">For Order : +01788246452</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>


                                <div class="row no-gutters mt-4">
                                    <div class="col-sm-2">
                                        <div class="opacity-50 my-2">Share:</div>
                                    </div>
                                    <div class="col-sm-10">
                                        <div class="aiz-share"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-4">
            <div class="container">
                <div class="row gutters-10">
                    <div class="col-xl-3 order-1 order-xl-0">
                        <div class="bg-white rounded shadow-sm mb-3">
                            <div class="p-3 border-bottom fs-16 fw-600">
                                Top Selling Products
                            </div>
                            <div class="p-3">
                                <ul class="list-group list-group-flush">
                                    @foreach ($topSellingProducts as $product)
                                        <li class="py-3 px-0 list-group-item border-light">
                                            <div class="row gutters-10 align-items-center">
                                                <div class="col-5">
                                                    <a href="{{ route('ProductView', [$product->slug, $product->id]) }}"
                                                        class="d-block text-reset">
                                                        <img class="img-fit lazyload h-xxl-110px h-xl-80px h-120px"
                                                            src="{{ asset('frontEnd') }}/assets/img/placeholder.jpg"
                                                            data-src="{{ $product->firstImage ? asset('adminDash/uploads/products/' . $product->firstImage->image) : asset('frontEnd/assets/img/placeholder.jpg') }}"
                                                            alt="{{ $product->title }}"
                                                            onerror="this.onerror=null;this.src='{{ asset('frontEnd') }}/assets/img/placeholder.jpg';">
                                                    </a>
                                                </div>
                                                <div class="col-7 text-left">
                                                    <h4 class="fs-13 text-truncate-2">
                                                        <a href="{{ route('ProductView', [$product->slug, $product->id]) }}"
                                                            class="d-block text-reset">{{ $product->title }}</a>
                                                    </h4>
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
                                                    <div class="mt-2">
                                                        <span
                                                            class="fs-17 fw-600 text-primary">৳{{ $product->new_price }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 order-0 order-xl-1">
                        <div class="bg-white mb-3 shadow-sm rounded">
                            <div class="nav border-bottom aiz-nav-tabs">
                                <a href="#tab_default_1" data-toggle="tab"
                                    class="p-3 fs-16 fw-600 text-reset active show">Description</a>
                                <a href="#tab_default_4" data-toggle="tab"
                                    class="p-3 fs-16 fw-600 text-reset">reviews</a>
                            </div>

                            <div class="tab-content pt-0">
                                <div class="tab-pane fade active show" id="tab_default_1">
                                    <div class="p-4">
                                        <div class="mw-100 overflow-hidden text-left aiz-editor-data">
                                            <h1 title="TINJI TJ-11 GAMING MOUSE(7 COLOUR RGB). (RUB)" class="product-name"
                                                style="margin: 15px 0px; font-weight: 600; line-height: 1; font-size: 28px; font-family: &quot;Open Sans&quot;, Arial, sans-serif; color: rgb(85, 85, 85);">
                                                {{ $singleProduct->title }}<br></h1>
                                            <ul
                                                style="margin-bottom: 10px; color: rgb(27, 27, 40); font-family: &quot;Public Sans&quot;, sans-serif; font-size: 13px;">
                                                {!! nl2br(e($singleProduct->description)) !!}


                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="tab_default_2">
                                    <div class="p-4">
                                        <div class="embed-responsive embed-responsive-16by9">
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab_default_3">
                                    <div class="p-4 text-center ">
                                        <a href="#" class="btn btn-primary">Download</a>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab_default_4">
                                    <div class="p-4">
                                        @if ($singleProduct->reviews->count() > 0)
                                            <ul class="list-group list-group-flush">
                                                @foreach ($singleProduct->reviews as $review)
                                                    <li class="list-group-item px-0 border-light">
                                                        <div class="d-flex align-items-start">
                                                            <img src="{{ $review->user && $review->user->image ? asset('uploads/users/' . $review->user->image) : asset('frontend/assets/img/placeholder.jpg') }}"
                                                                class="size-50px rounded-circle img-fit mr-3"
                                                                onerror="this.onerror=null;this.src='{{ asset('frontend/assets/img/placeholder.jpg') }}';">

                                                            <div class="flex-grow-1">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-center">
                                                                    <h6 class="fs-14 fw-600 mb-0">
                                                                        {{ $review->user ? $review->user->name : 'Guest User' }}
                                                                    </h6>

                                                                    <div class="rating rating-sm">
                                                                        @for ($i = 1; $i <= 5; $i++)
                                                                            <i
                                                                                class="las la-star {{ $i <= $review->review_star ? 'active text-warning' : 'text-grey' }}"></i>
                                                                        @endfor
                                                                    </div>
                                                                </div>

                                                                <small
                                                                    class="text-muted">{{ $review->created_at ? $review->created_at->format('d M, Y') : 'Date not available' }}</small>

                                                                <p class="fs-14 mt-2 mb-0">
                                                                    {{ $review->review_description }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="text-center fs-18 opacity-70">
                                                There have been no reviews for this product yet.
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="bg-white rounded shadow-sm">
                            <div class="border-bottom p-3">
                                <h3 class="fs-16 fw-600 mb-0">
                                    <span class="mr-4">Related products</span>
                                </h3>
                            </div>
                            <div class="p-3">
                                <div class="aiz-carousel gutters-5 half-outside-arrow" data-items="4" data-xl-items="3"
                                    data-lg-items="4" data-md-items="3" data-sm-items="2" data-xs-items="2"
                                    data-arrows='true' data-infinite='true'data-autoplay="true" data-infinite="true"
                                    data-speed="500">
                                    @foreach ($relProducts as $relProduct)
                                        <div class="carousel-box">
                                            <div
                                                class="aiz-card-box border border-light rounded hov-shadow-md my-2 has-transition">
                                                <div class="">
                                                    <a href="logitech-m185-wireless-mouse.html" class="d-block">
                                                        <img class="img-fit lazyload mx-auto h-140px h-md-210px"
                                                            src="{{ asset('frontEnd') }}/assets/img/placeholder.jpg"
                                                            data-src="{{ $relProduct->firstImage ? asset('adminDash/uploads/products/' . $relProduct->firstImage->image) : asset('frontend/assets/img/placeholder.jpg') }}"
                                                            alt="Logitech M185 Wireless Mouse"
                                                            onerror="this.onerror=null;this.src='{{ asset('frontEnd') }}/assets/img/placeholder.jpg';">
                                                    </a>
                                                </div>
                                                <div class="p-md-3 p-2 text-left">
                                                    <div class="fs-15">
                                                        <del
                                                            class="fw-600 opacity-50 mr-1">৳{{ $relProduct->old_price }}</del>
                                                        <span
                                                            class="fw-700 text-primary">৳{{ $relProduct->new_price }}</span>
                                                    </div>
                                                    <div class="rating rating-sm mt-1">
                                                        @php
                                                            $avg = $relProduct->getAverageRating();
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
                                                        <a href="logitech-m185-wireless-mouse.html"
                                                            class="d-block text-reset">{{ $relProduct->title }}</a>
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
