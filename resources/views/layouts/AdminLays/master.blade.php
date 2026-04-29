 @php
     use App\Models\GeneralWebSettings;
     use App\Models\FeatureActivation;
     use App\Models\Orders;
     use App\Services\SteadfastService;
     use Illuminate\Support\Facades\Log;

     $webinfo = GeneralWebSettings::first();
     $webConfig = GeneralWebSettings::first()->pluck('value', 'name', 'status')->toArray();
     $features = FeatureActivation::all();
     $featuresConfig = $features->pluck('status', 'name')->toArray();
     $allorder = Orders::where('delivery_status', 'pending');
     $orders = $allorder->paginate(5);
     $orderpopup = Orders::where('courier_updated_by', auth()->id())
         ->where('delivery_status', 'in_courier')
         ->where('courier_popup_shown', 0)
         ->latest()
         ->first();

     $steadfastService = new SteadfastService();

     // Steadfast থেকে ব্যালেন্স আনা হচ্ছে
     $balanceResponse = $steadfastService->getCurrentBalance();

     $currentBalance = 0;
     $balanceStatus = 'error';

     // API রেসপন্স যাচাই করা হচ্ছে
     if (isset($balanceResponse['status']) && $balanceResponse['status'] == 200) {
         $currentBalance = $balanceResponse['current_balance'];
         $balanceStatus = 'success';
     } else {
         // যদি API কল ব্যর্থ হয়
         Log::error('Steadfast Balance Check Failed: ' . json_encode($balanceResponse));
     }
 @endphp

 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="utf-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width,initial-scale=1">
     <meta name="csrf-token" content="{{ csrf_token() }}">

     <title>{{ $webConfig['web_name'] }} | @yield('title') </title>
     <!-- Favicon icon -->
     <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('adminDash/assets/img/layouts/'.$webConfig['web_favicon']) }}">
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     {{-- <link rel="stylesheet" href="{{ asset('adminDash') }}/assets/vendor/owl-carousel/css/owl.carousel.min.css"> --}}
     {{-- <link rel="stylesheet" href="{{ asset('adminDash') }}/assets/vendor/owl-carousel/css/owl.theme.default.min.css"> --}}
     <link href="{{ asset('adminDash') }}/assets/vendor/jqvmap/css/jqvmap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="{{ asset('adminDash') }}/assets/vendor/select2/css/select2.min.css">


     <link href="{{ asset('adminDash') }}/assets/vendor/summernote/summernote.css" rel="stylesheet">
     {{-- <link href="{{ asset('adminDash') }}/assets/css/lib/helper.css" rel="stylesheet"> --}}

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
         integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
         crossorigin="anonymous" referrerpolicy="no-referrer" />
     <link href="{{ asset('adminDash') }}/assets/css/style.css" rel="stylesheet">

     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


     <audio id="orderAlertSound" preload="auto">
         <source src="{{ asset('adminDash/assets/sound/notification.mp3') }}" type="audio/mpeg">
     </audio>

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
             width: 400px;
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
 </head>

 <body>

     <!--*******************
        Preloader start
    ********************-->
     <div id="preloader">
         <div class="sk-three-bounce">
             <div class="sk-child sk-bounce1"></div>
             <div class="sk-child sk-bounce2"></div>
             <div class="sk-child sk-bounce3"></div>
         </div>
     </div>
     <!--*******************
        Preloader end
    ********************-->


     <div id="main-wrapper">
         <div class="nav-header">
             <a href="{{ route('admin.dashboard') }}" class="brand-logo">
                 <img class="logo-abbr" src="{{ asset('adminDash/assets/img/layouts/Logo.png') }}" alt="">
                 <img class="logo-compact" src="{{ asset('adminDash/assets/img/layouts/Logo.png') }}" alt="">
                 <img class="brand-title" src="{{ asset('adminDash/assets/img/layouts/Logo.png') }}" alt="">
             </a>
             <div class="nav-control">
                 <div class="hamburger">
                     <span class="line"></span><span class="line"></span><span class="line"></span>
                 </div>
             </div>
         </div>

         <div class="header">
             <div class="header-content">
                 <nav class="navbar navbar-expand">

                     <div class="d-flex align-items-center">
                         <a id="clear-cache-btn" class="btn btn-success btn-sm d-flex align-items-center"
                             href="javascript:void(0)" data-url="{{ route('clear.cache') }}">
                             <i class="las la-hdd fs-20"></i>
                             <span class="fw-500 ml-1 mr-0 d-none d-md-block">Clear Cache</span>
                         </a>
                     </div>

                     <div class="collapse navbar-collapse justify-content-between">
                         <div class="search_bar dropdown">
                             <span class="search_icon p-3 c-pointer" data-toggle="dropdown">
                                 <i class="mdi mdi-magnify"></i>
                             </span>
                             <div class="dropdown-menu p-0 m-0">
                                 <form>
                                     <input class="form-control" type="search" placeholder="Search"
                                         aria-label="Search">
                                 </form>
                             </div>
                         </div>

                         <ul class="navbar-nav header-right">

                             @if ($featuresConfig['courier_api'] == '1')

                                 <div class="container d-flex justify-content-center align-items-center">
                                     <div class="balance-box" id="balanceBox">
                                         <div class="content-wrapper d-flex align-items-center">


                                             <div class="icon-text-container d-flex align-items-center">
                                                 <div class="check-balance-text">
                                                     Balance
                                                 </div>
                                             </div>
                                             @if ($balanceStatus == 'success')
                                                 <div class="bdt-text ms-auto">
                                                     {{ number_format($currentBalance) }} Tk
                                                 </div>
                                             @else
                                                 <p class="text-danger">Balance check failed. Please check logs.</p>
                                             @endif
                                         </div>
                                     </div>
                                 </div>
                             @endif


                             <li class="nav-item dropdown notification_dropdown">
                                 <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                     <i class="fa-solid fa-bell fa-xl"></i>
                                     @if ($allorder->count() > 0)
                                         <div class="pulse-css"></div>
                                     @endif
                                 </a>
                                 <div class="dropdown-menu dropdown-menu-right">
                                     <ul class="list-unstyled">
                                         <li class="media dropdown-item">
                                             <div class="media-body">
                                                 @foreach ($orders as $order)
                                                     <a href="{{ url('/admin/orders/details', $order->id) }}" mb-2>
                                                         <p><strong>{{ $order->name }}</strong> </p>
                                                         <span
                                                             class="notify-time">{{ $order->created_at->format('h:i A, d M y') }}</span>
                                                     </a>
                                                 @endforeach
                                             </div>
                                         </li>
                                     </ul>
                                     <a class="all-notification" href="{{ route('order-new') }}">See all new Orders
                                         <i class="ti-arrow-right"></i></a>
                                 </div>
                             </li>
                             <li class="nav-item dropdown header-profile">
                                 <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                     <i class="fa-solid fa-circle-user fa-xl"></i>
                                 </a>
                                 <div class="dropdown-menu dropdown-menu-right">
                                     <a href="" class="dropdown-item">
                                         <i class="icon-user"></i>
                                         <span class="ml-2">Profile </span>
                                     </a>
                                     <a href="" class="dropdown-item">
                                         <i class="icon-envelope-open"></i>
                                         <span class="ml-2">Inbox </span>
                                     </a>
                                     <form action="{{ route('admin.logout') }}" method="POST">
                                         @csrf
                                         <button href="{{ asset('adminDash') }}/assets/page-login.html"
                                             class="dropdown-item">
                                             <i class="icon-key"></i>
                                             <span class="ml-2">Logout </span>
                                         </button>
                                     </form>
                                 </div>
                             </li>
                         </ul>
                     </div>
                 </nav>
             </div>
         </div>


         <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

         <!--**********************************
            Sidebar start
        ***********************************-->
         <div class="quixnav">
             <div class="quixnav-scroll">
                 <ul class="metismenu" id="menu">
                     <li class="nav-label first">Main Menu</li>
                     <li>
                         <a href="{{ route('admin.dashboard') }}" aria-expanded="false"><i
                                 class="icon icon-app-store"></i><span class="nav-text">Dashboard</span></a>
                     </li>

                     <li class="nav-label">Operations</li>

                     <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                 class="fa-solid fa-boxes-stacked mr-2"></i><span class="nav-text">Order
                                 Manage</span></a>
                         <ul aria-expanded="false">
                             <li><a href="{{ route('order-index') }}">All Orders</a></li>
                             <li><a href="{{ route('incomplete.index') }}">Incomplete Orders</a></li>
                             <li><a href="{{ route('admin.order-create') }}">POS</a></li>

                             {{-- <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">Email</a>
                                <ul aria-expanded="false">
                                    <li><a href="{{ asset('adminDash') }}/assets/email-compose.html">Compose</a></li>
                                    <li><a href="{{ asset('adminDash') }}/assets/email-inbox.html">Inbox</a></li>
                                    <li><a href="{{ asset('adminDash') }}/assets/email-read.html">Read</a></li>
                                </ul>
                            </li> --}}
                         </ul>
                     </li>
                     <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                 class="fa-regular fa-boxes-packing mr-2"></i><span class="nav-text">Product
                                 Manage</span></a>

                         <ul aria-expanded="false">
                             <li><a href="{{ route('product.index') }}">All Products</a></li>
                             <li><a href="{{ route('product.bulk') }}">Bulk Import</a></li>
                             <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">Category</a>
                                 <ul aria-expanded="false">
                                     <li><a href="{{ route('category.index') }}">Main Category</a></li>
                                     <li><a href="{{ route('sub-category.index') }}"> Sub Category</a></li>
                                     <li><a href="{{ route('child-category.index') }}"> Child Category</a></li>
                                 </ul>
                             </li>
                             <li><a href="{{ route('attribute.index') }}">Attribute</a></li>
                             <li><a href="{{ route('color.index') }}">Color</a></li>
                             <li><a href="{{ route('reviews.index') }}">Reviews</a></li>
                         </ul>
                     </li>
                     <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                 class="fa-solid fa-sliders mr-2"></i><span class="nav-text">Slider & Banner
                                 Manage</span></a>
                         <ul aria-expanded="false">
                             <li><a href="{{ route('slider.index') }}">Slider</a></li>
                             <li><a href="{{ route('banner.index') }}">Banner</a></li>
                         </ul>
                     </li>
                     @if ($featuresConfig['coupon'] == '1')
                         <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                     class="fa-solid fa-hand-holding-dollar mr-2"></i><span class="nav-text">Promotion
                                     &
                                     Coupons</span></a>
                             <ul aria-expanded="false">
                                 <li><a href="{{ route('coupons') }}">Coupons</a></li>
                             </ul>
                         </li>
                     @endif
                     <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                 class="icon icon-chart-bar-33"></i><span class="nav-text">Reports</span></a>
                         <ul aria-expanded="false">
                             <li><a href="{{ route('report.order') }}">Order Reports</a></li>
                             <li><a href="{{ route('report.Product') }}">Product Reports</a></li>
                             <li><a href="{{ route('report.WebOrder') }}">Web Order Reports</a></li>
                             <li><a href="{{ route('report.MetaAds') }}">Meta Ads Reports</a></li>
                             <li><a href="{{ route('report.Profit&sales') }}">Profit & sales Reports</a></li>
                             <li><a href="{{ route('report.Employee') }}">Employee Reports</a></li>
                             <li><a href="{{ route('report.MyLimits') }}">My Limits Reports</a></li>
                         </ul>
                     </li>
                     <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                 class="fa-solid fa-user-tie mr-2"></i><span class="nav-text">Customer</span></a>
                         <ul aria-expanded="false">
                             <li><a href="{{ route('nonRegCustomer') }}">Non-Registered Customer</a></li>
                             <li><a href="{{ route('regCustomer') }}">Registered Customer</a></li>
                             <li><a href="{{ route('customerBlock') }}">Customer Block</a></li>
                             <li><a href="{{ route('customeripBlock') }}">Customer Ip Block</a></li>
                         </ul>
                     </li>

                     @if ($featuresConfig['affiliate'] == '1')
                         <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                     class="fa-solid fa-handshake mr-2"></i><span class="nav-text">Affiliate
                                     Manage</span></a>
                             <ul aria-expanded="false">
                                 <li><a href="{{ route('affiliate.configs') }}">Affiliate Configurations</a></li>
                                 <li><a href="{{ route('affiliate.users') }}">Affiliate Users</a></li>
                                 <li><a href="{{ route('refferals.users') }}">Referral Users</a></li>
                                 <li><a href="{{ route('affiliate.withdraw_requests') }}">Affiliate Withdraw
                                         Requests</a>
                                 </li>
                                 <li><a href="{{ route('affiliate.logs') }}">Affiliate Logs</a></li>
                             </ul>
                         </li>
                     @endif
                     <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                 class="fa-solid fa-users mr-3"></i><span class="nav-text">Admin/Employee
                                 Manage</span></a>
                         <ul aria-expanded="false">
                             <li><a href="{{ route('admin.index') }}">Employee List</a></li>
                             <li><a href="{{ route('admin.role') }}">Employee Role</a></li>
                         </ul>
                     </li>
                     <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                 class="icon icon-single-copy-06"></i><span class="nav-text">Pages</span></a>
                         <ul aria-expanded="false">
                             <li><a href="{{ route('pages.index') }}">All Pages</a></li>
                         </ul>
                     </li>
                     <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                 class="fa-solid fa-gear mr-2"></i><span class="nav-text">Website Setup &
                                 Config</span></a>
                         <ul aria-expanded="false">
                             <li><a href="{{ route('websettings.index') }}">General Settings</a></li>
                             <li><a href="{{ route('feature.index') }}">Feature Activation</a></li>
                             <li><a href="{{ route('address.index') }}">Address</a></li>
                             <li><a href="{{ route('social.index') }}">Social Links</a></li>
                             @if ($featuresConfig['email_verification'] == '1' || $featuresConfig['sms_verification'] == '1')
                                 <li><a href="{{ route('smtp.index') }}">SMTP</a></li>
                             @endif
                             @if ($featuresConfig['email_verification'] == '1' || $featuresConfig['sms_verification'] == '1')
                                 <li><a href="{{ route('smtp.index') }}">Mail Settings</a></li>
                             @endif
                             @if ($featuresConfig['sms_verification'] == '1')
                                 <li><a href="{{ route('smtp.index') }}">SMS Settings</a></li>
                             @endif
                             @if ($featuresConfig['facebook_api'] == '1')
                                 <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">Facebook
                                         API</a>
                                     <ul aria-expanded="false">
                                         <li><a href="">Facebook Chat</a></li>
                                     </ul>
                                 </li>
                             @endif
                             @if ($featuresConfig['fraud_check_api'] == '1')
                                 <li><a href="{{ route('fraudCheck.index') }}">Fraud Check API</a></li>
                             @endif
                             @if ($featuresConfig['courier_api'] == '1')
                                 <li><a href="{{ route('courier.index') }}">Courier API</a></li>
                             @endif
                             @if ($featuresConfig['payment_api'] == '1')
                                 <li><a href="{{ route('payment.index') }}">Payment API</a></li>
                             @endif
                         </ul>
                     </li>
                 </ul>
             </div>


         </div>
         <div class="content-body">
             <div class="container-fluid">
                 @yield('content')
             </div>
         </div>


         <div class="footer">
             <div class="copyright">
                 <p>Copyright © {{ $webinfo->web_name }} 2025</p>
             </div>
         </div>


     </div>

     <script>
         document.addEventListener('DOMContentLoaded', function() {
             const soundElement = document.getElementById('orderAlertSound');
             const checkInterval = 5000; // ৫ সেকেন্ড পর পর চেক করবে
             const soundDuration = 5000; // ৫ সেকেন্ড সাউন্ড চলবে

             // --- সাউন্ড প্লে এবং পপআপ ফাংশন ---
             function playOrderAlert(count) {
                 if (soundElement) {
                     // ১. সাউন্ড প্লে
                     soundElement.play().catch(error => {
                         console.error("Audio playback blocked:", error);
                     });

                     // ২. ৫ সেকেন্ড পর সাউন্ড বন্ধ
                     setTimeout(() => {
                         soundElement.pause();
                         soundElement.currentTime = 0; // প্লেব্যাক শুরু থেকে সেট
                     }, soundDuration);

                     // ৩. SweetAlert2 পপআপ (সেন্টারে এবং ৫ সেকেন্ড পর চলে যাবে)
                     Swal.fire({
                         title: `🎉 ${count} টি নতুন অর্ডার!`,
                         text: 'দ্রুত অর্ডারগুলো চেক করুন।',
                         icon: 'success',
                         timer: soundDuration + 1000, // ৬ সেকেন্ড পর চলে যাবে
                         timerProgressBar: true,
                         showConfirmButton: false,
                         position: 'center', // পপআপ সেন্টারে আসবে
                         allowOutsideClick: true
                     });
                 }
             }

             // --- AJAX চেকিং ফাংশন ---
             function checkForNewOrders() {
                 $.ajax({
                     url: "{{ route('check.new.orders') }}",
                     method: 'GET',
                     success: function(response) {
                         // যদি নতুন অর্ডারের সংখ্যা > 0 হয়
                         if (response.new_count > 0) {
                             playOrderAlert(response.new_count);
                         }
                     },
                     error: function(xhr) {
                         console.error("Error checking new orders:", xhr);
                     }
                 });
             }

             // --- স্বয়ংক্রিয় চেকিং শুরু করা ---
             // প্রতি ৫ সেকেন্ড পর পর চেক করা
             setInterval(checkForNewOrders, checkInterval);

             // পেজ লোড হওয়ার সাথে সাথে একবার চেক করা
             checkForNewOrders();

             // **গুরুত্বপূর্ণ:** ব্রাউজারের অটো-প্লে ব্লক এড়াতে এই লজিক
             document.body.addEventListener('click', function() {
                 const soundElement = document.getElementById('orderAlertSound');
                 if (soundElement) soundElement.load();
             }, {
                 once: true
             });
         });
     </script>

     <script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.js" type="text/javascript"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/global/global.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/js/quixnav-init.js"></script>
     <script src="{{ asset('adminDash') }}/assets/js/custom.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/raphael/raphael.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/morris/morris.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/circle-progress/circle-progress.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/chart.js/Chart.bundle.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/gaugeJS/dist/gauge.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/flot/jquery.flot.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/flot/jquery.flot.resize.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/owl-carousel/js/owl.carousel.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/jqvmap/js/jquery.vmap.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/jqvmap/js/jquery.vmap.usa.js"></script>
     <script src="{{ asset('adminDash') }}/assets/vendor/jquery.counterup/jquery.counterup.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/js/dashboard/dashboard-1.js"></script>

     <script src="{{ asset('adminDash') }}/assets/vendor/select2/js/select2.full.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/js/plugins-init/select2-init.js"></script>
     <script src="{{ asset('adminDash') }}/assets/js/lib/jquery.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/js/lib/jquery.nanoscroller.min.js"></script>
     <script src="{{ asset('adminDash') }}/assets/js/lib/menubar/sidebar.js"></script>
     <script src="{{ asset('adminDash') }}/assets/js/lib/preloader/pace.min.js"></script>



     <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
         integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
     </script>


     <script>
         const forms = document.querySelectorAll('.settingsUpdateForm');

         forms.forEach(form => {
             form.addEventListener('submit', function(event) {

                 // ১. স্বাভাবিক সাবমিট বন্ধ করা হলো
                 event.preventDefault();

                 const currentForm = this; // এই ফর্মটিকে ভেরিয়েবলে রাখা হলো

                 Swal.fire({
                     title: 'Are you sure?',
                     text: "You won't be able to revert this!",
                     icon: 'warning',
                     showCancelButton: true,
                     confirmButtonColor: '#3085d6',
                     cancelButtonColor: '#d33',
                     confirmButtonText: 'Yes, Confirm!',
                     cancelButtonText: 'Cancel'
                 }).then((result) => {
                     if (result.isConfirmed) {
                         currentForm.submit();
                     }
                 });
             });
         });
     </script>


     @if (session('success'))
         <script>
             const Toast = Swal.mixin({
                 toast: true,
                 position: "top",
                 showConfirmButton: false,
                 timer: 3000,
                 timerProgressBar: true,
                 didOpen: (toast) => {
                     toast.onmouseenter = Swal.stopTimer;
                     toast.onmouseleave = Swal.resumeTimer;
                 }
             });
             Toast.fire({
                 icon: "success",
                 title: "{{ session('success') }}"
             });
         </script>
     @endif
     <script>
         const Toast = Swal.mixin({
             toast: true,
             position: 'top',
             showConfirmButton: false,
             timer: 2000,
             timerProgressBar: true,
         });
     </script>
     @yield('script')
     <script>
         // script.js
         $(document).ready(function() {
             // একটি ভেরিয়েবল সেট করা যা টাইমারকে ট্র্যাক করবে
             let autoDeactivateTimer;

             $('#balanceBox').on('click', function() {
                 const $box = $(this);

                 // ১. যদি বক্সটি active না থাকে, তবে active ক্লাস যুক্ত করো
                 if (!$box.hasClass('active')) {
                     $box.addClass('active');

                     // ২. যদি আগে থেকে কোনো টাইমার সেট করা থাকে, তাহলে সেটি মুছে ফেলো
                     if (autoDeactivateTimer) {
                         clearTimeout(autoDeactivateTimer);
                     }

                     // ৩. ২ মিনিটের জন্য একটি নতুন টাইমার সেট করো (২ মিনিট = ১২০,০০০ মিলিসেকেন্ড)
                     autoDeactivateTimer = setTimeout(function() {
                         $box.removeClass('active');
                         console.log("২ মিনিট পরে অটোমেটিক inactive হয়ে গেল।");
                     }, 120000); // 120000 ms = 2 মিনিট

                     console.log("বক্সে ক্লিক করা হয়েছে। ২ মিনিটের টাইমার শুরু হলো।");

                 } else {
                     // যদি বক্সটি active থাকে এবং ইউজার আবার ক্লিক করে, তাহলে সঙ্গে সঙ্গে inactive করে দাও
                     // এবং টাইমারটি বাতিল করে দাও।
                     $box.removeClass('active');
                     if (autoDeactivateTimer) {
                         clearTimeout(autoDeactivateTimer);
                         console.log("টাইমার বাতিল করা হয়েছে।");
                     }
                 }
             });
         });
     </script>
     @if ($orderpopup)
         <script>
             Swal.fire({
                 title: "Courier Created!",
                 text: "Consignment ID: {{ $orderpopup->consignment_id }}",
                 icon: "info",
                 confirmButtonText: "OK"
             }).then(function() {
                 $.ajax({
                     url: "/order/popup-seen/{{ $orderpopup->id }}",
                     type: "POST",
                     data: {
                         _token: "{{ csrf_token() }}"
                     }
                 });
             });
         </script>
     @endif

     <script>
         document.getElementById('clear-cache-btn').addEventListener('click', function(e) {
             e.preventDefault();

             let btn = this;
             let url = btn.getAttribute('data-url');
             let originalContent = btn.innerHTML;

             // বাটন লোডিং স্টেট (ঐচ্ছিক)
             btn.innerHTML = '<i class="las la-spinner la-spin fs-20"></i> <span class="ml-1">Clearing...</span>';
             btn.style.pointerEvents = 'none';

             fetch(url, {
                     method: 'GET',
                     headers: {
                         'X-Requested-With': 'XMLHttpRequest'
                     }
                 })
                 .then(response => response.json())
                 .then(data => {
                     if (data.success) {
                         Toast.fire({
                             icon: 'success',
                             title: data.message
                         });
                     } else {
                         Toast.fire({
                             icon: 'warning',
                             title: 'Failed to clear cache.'
                         });
                     }
                 })
                 .catch(error => {
                     console.error('Error:', error);
                     Toast.fire({
                         icon: 'error',
                         title: 'Something went wrong!.'
                     });
                 })
                 .finally(() => {
                     // বাটন আগের অবস্থায় ফিরিয়ে আনা
                     btn.innerHTML = originalContent;
                     btn.style.pointerEvents = 'auto';
                 });
         });
     </script>
     <div id="fb-root"></div>
     <script async defer crossorigin="anonymous"
         src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v24.0&appId=1085750086605809"></script>
 </body>

 </html>
