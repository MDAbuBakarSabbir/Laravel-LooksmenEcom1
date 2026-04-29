<div class="aiz-user-sidenav-wrap position-relative z-1 shadow-sm">
                    <div class="aiz-user-sidenav rounded overflow-auto c-scrollbar-light pb-5 pb-xl-0">
                        <div class="p-4 text-xl-center mb-4 border-bottom bg-primary text-white position-relative">
                            <span class="avatar avatar-md mb-3">
                                <img src="https://www.store.looksmen.com/public/assets/img/avatar-place.png"
                                    class="image rounded-circle"
                                    onerror="this.onerror=null;this.src='https://www.store.looksmen.com/public/assets/img/avatar-place.png';">
                            </span>
                            <h4 class="h5 fs-16 mb-1 fw-600">{{ Auth::user()->name }}</h4>
                            <div class="text-truncate opacity-60">{{ Auth::user()->email }}</div>
                        </div>

                        <div class="sidemnenu mb-3">
                            <ul class="aiz-side-nav-list px-2" data-toggle="aiz-side-menu">

                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('dashboard') }}" class="aiz-side-nav-link active">
                                        <i class="las la-home aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">Dashboard</span>
                                    </a>
                                </li>

                                <li class="aiz-side-nav-item">
                                    <a href="{{route('purchaseHistory')}}" class="aiz-side-nav-link ">
                                        <i class="las la-file-alt aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">Purchase History</span>
                                    </a>
                                </li>

                                <li class="aiz-side-nav-item">
                                    <a href="{{route('wishlist')}}" class="aiz-side-nav-link ">
                                        <i class="la la-heart-o aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">Wishlist</span>
                                    </a>
                                </li>

                                <li class="aiz-side-nav-item">
                                    <a href="{{route('compare')}}" class="aiz-side-nav-link ">
                                        <i class="la la-refresh aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">Compare</span>
                                    </a>
                                </li>

                                <li class="aiz-side-nav-item">
                                    <a href="" class="aiz-side-nav-link ">
                                        <i class="lab la-sketch aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">Classified Products</span>
                                    </a>
                                </li>

                                <li class="aiz-side-nav-item">
                                    <a href="{{route('conversation')}}" class="aiz-side-nav-link ">
                                        <i class="las la-comment aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">Conversations</span>
                                    </a>
                                </li>

                                <li class="aiz-side-nav-item">
                                    <a href="{{route('myWallet')}}" class="aiz-side-nav-link ">
                                        <i class="las la-dollar-sign aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">My Wallet</span>
                                    </a>
                                </li>

                                <li class="aiz-side-nav-item">
                                    <a href="{{route('supportTicket')}}" class="aiz-side-nav-link ">
                                        <i class="las la-atom aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">Support Ticket</span>
                                    </a>
                                </li>

                                <li class="aiz-side-nav-item">
                                    <a href="" class="aiz-side-nav-link ">
                                        <i class="las la-user aiz-side-nav-icon"></i>
                                        <span class="aiz-side-nav-text">Manage Profile</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>

                    <div class="fixed-bottom d-xl-none bg-white border-top d-flex justify-content-between px-2"
                        style="box-shadow: 0 -5px 10px rgb(0 0 0 / 10%);">
                        <a class="btn btn-sm p-2 d-flex align-items-center" href="{{route('logout')}}">
                            <i class="las la-sign-out-alt fs-18 mr-2"></i>
                            <span>Logout</span>
                        </a>
                        <button class="btn btn-sm p-2 " data-toggle="class-toggle" data-backdrop="static"
                            data-target=".aiz-mobile-side-nav" data-same=".mobile-side-nav-thumb">
                            <i class="las la-times la-2x"></i>
                        </button>
                    </div>
                </div>
