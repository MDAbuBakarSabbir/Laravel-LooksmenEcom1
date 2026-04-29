@extends('layouts.adminLays.master')
@section('content')
    <div class="container-fluid">
        <h2>📊 Order Status Dashboard</h2>

        {{-- status section start --}}

        <div class="row">
            <div class="col-lg-3 col-sm-6">
                <a href="#" class="order-status-card" data-status="new">
                    <div class="card shadow">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">NEW ORDER</div>
                            </div>
                            <div class="d-flex justify-content-around">
                                <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/images/orders/boxes.png"
                                    alt="img">
                                <div class="stat-digit">{{ $countorders->where('delivery_status', 'new')->count() }}</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="#" class="order-status-card" data-status="pending">
                    <div class="card shadow">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">PENDING ORDER</div>
                            </div>
                            <div class="d-flex justify-content-around">
                                <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/images/orders/pending.png"
                                    alt="img">
                                <div class="stat-digit">{{ $countorders->where('delivery_status', 'pending')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="#" class="order-status-card" data-status="approved">
                    <div class="card shadow">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">APPROVED ORDER</div>
                            </div>
                            <div class="d-flex justify-content-around">
                                <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/images/orders/approved.png"
                                    alt="img">
                                <div class="stat-digit">{{ $countorders->where('delivery_status', 'approved')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="#" class="order-status-card" data-status="packaging">
                    <div class="card shadow">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">PACKAGING ORDER</div>
                            </div>
                            <div class="d-flex justify-content-around">
                                <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/images/orders/packaging.png"
                                    alt="img">
                                <div class="stat-digit">{{ $countorders->where('delivery_status', 'packaging')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="#" class="order-status-card" data-status="in_courier">
                    <div class="card shadow">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">IN COURIER</div>
                            </div>
                            <div class="d-flex justify-content-around">
                                <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/images/orders/incourier.png"
                                    alt="img">
                                <div class="stat-digit">{{ $countorders->where('delivery_status', 'in_courier')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="#" class="order-status-card" data-status="delivered">
                    <div class="card shadow">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">DELIVERED ORDER</div>
                            </div>
                            <div class="d-flex justify-content-around">
                                <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/images/orders/delivery.png"
                                    alt="img">
                                <div class="stat-digit">{{ $countorders->where('delivery_status', 'delivered')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="#" class="order-status-card" data-status="cancelled">
                    <div class="card shadow">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">CANCELED ORDER</div>
                            </div>
                            <div class="d-flex justify-content-around">
                                <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/images/orders/cancel.png"
                                    alt="img">
                                <div class="stat-digit">{{ $countorders->where('delivery_status', 'canceled')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6">
                <a href="#" class="order-status-card" data-status="returned">
                    <div class="card shadow">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">RETURNED ORDER</div>
                            </div>
                            <div class="d-flex justify-content-around">
                                <img style="height: 50px;"
                                    src="{{ asset('adminDash') }}/assets/images/orders/product-return.png"
                                    alt="img">
                                <div class="stat-digit">{{ $countorders->where('delivery_status', 'returned')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- status section end  --}}
    </div>
    <table class="table">
        <thead class="thead-light">
            <tr>
                <th scope="col"><input type="checkbox" id="orderCheckAll"></th>
                <th scope="col">Customer</th>
                <th scope="col">Product</th>
                <th scope="col">Invoice ID</th>
                <th scope="col">Amount</th>
                <th scope="col">Status</th>
                <th scope="col">Comment</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody class="oldData" id="order-table-body">

            {{-- result section start --}}

            @forelse ($countorders as $order)
                @include('adminDash.orders.extends.order_rows')
            @empty
                <tr>
                    <td colspan="8" class="text-center text-danger">No Order found.</td>
                </tr>

                {{-- result section end  --}}
            @endforelse
        </tbody>

    </table>
@endsection
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @push('scripts')
<script>
    $('.order-status-card').click(function() {
    alert("কার্ড ক্লিক সফল হয়েছে!");
    console.log("ক্লিক সফল");
});
    // নিশ্চিত করুন যে পুরো কোডটি DOM Ready হওয়ার পরেই চলছে
    $(document).ready(function() {
        const orderTableBody = $('#order-table-body');
        // REPLACE 'admin.orders.filter' with your actual route name
        // এই রাউটটিই আপনার Laravel Controller-এর filterByStatus মেথডে পয়েন্ট করবে।
        const filterOrdersRoute = '{{ route('admin.orders.filter') }}';

        // --- Function to Fetch and Display Orders via AJAX ---
        function fetchOrdersByStatus(status) {
            // Loading Spinner
            orderTableBody.html('<tr><td colspan="8" class="text-center"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></td></tr>');

            // AJAX Request
            $.ajax({
                url: filterOrdersRoute,
                type: 'GET',
                data: { delivery_status: status },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Laravel-কে বোঝানো হচ্ছে এটি একটি AJAX রিকোয়েস্ট
                },
                success: function(response) {
                    if (response && response.html) {
                        orderTableBody.html(response.html);
                        localStorage.setItem('lastOrderStatus', status);
                    } else {
                         orderTableBody.html('<tr><td colspan="8" class="text-center text-warning">Received invalid data format from server.</td></tr>');
                    }
                },
                error: function(xhr) {
                    // Network tab থেকে ত্রুটির বিস্তারিত দেখুন
                    let errorMessage = 'AJAX Request Failed. Status: ' + xhr.status;
                    if (xhr.status === 404) {
                        errorMessage = '404: Route is incorrect. Check {{ route('admin.orders.filter') }}.';
                    } else if (xhr.status === 500) {
                        errorMessage = '500: Server Error. Check your OrderController@filterByStatus logic.';
                    }
                    orderTableBody.html('<tr><td colspan="8" class="text-center text-danger">' + errorMessage + '</td></tr>');
                    console.error("AJAX Error details:", xhr);
                }
            });
        }

        // --- Handle Status Card Click ---
        // নিশ্চিত করুন যে .order-status-card ক্লাসটি Anchor (<a>) ট্যাগের সাথে যুক্ত আছে।
        $('.order-status-card').on('click', function(e) {
            e.preventDefault(); // Stop page reload (এটি নিশ্চিত কাজ করছে)
            const selectedStatus = $(this).data('status'); // data-status ভ্যালু ধরা হচ্ছে

            if (selectedStatus) {
                fetchOrdersByStatus(selectedStatus);
            } else {
                console.warn("data-status attribute missing on the clicked card.");
            }
        });

        // --- Persistence on Page Load ---
        const lastStatus = localStorage.getItem('lastOrderStatus');
        if (lastStatus && lastStatus !== 'all') {
            // যদি কোনো স্ট্যাটাস লোকাল স্টোরেজে থাকে, তাহলে পেজ লোড হওয়ার সাথে সাথে ডেটা ফিল্টার করো
            fetchOrdersByStatus(lastStatus);
        }
    });
</script>
@endpush
@section('script')

    {{-- @push('scripts')
        <script>
            $(document).ready(function() {
                const orderTableBody = $('#order-table-body');
                // const selectedStatus = $(this).data('status');
                // IMPORTANT: Replace this with your actual route that handles the order filtering
                const filterOrdersRoute = '{{ route('admin.orders.filter') }}';

                // --- 1. Function to Fetch and Display Orders ---
                function fetchOrdersByStatus(status) {
                    // Add a loading indicator while fetching data
                    orderTableBody.html(
                        '<tr><td colspan="8" class="text-center"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></td></tr>'
                        );

                    // Perform AJAX request to Laravel backend
                    $.ajax({
                        url: filterOrdersRoute,
                        type: 'GET',
                        data: {
                            delivery_status: status
                        },
                        success: function(response) {
                            // Check if the response contains the 'html' key and update the table
                            if (response && response.html) {
                                orderTableBody.html(response.html);
                                // Store the selected status in local storage for persistence
                                localStorage.setItem('lastOrderStatus', status);
                            } else {
                                // Handle unexpected response format
                                orderTableBody.html(
                                    '<tr><td colspan="8" class="text-center text-warning">Received invalid data from server.</td></tr>'
                                    );
                            }
                        },
                        error: function(xhr) {
                            console.error("Error fetching orders:", xhr.responseText);
                            console.error("Status:", xhr.status);
                            let errorMessage = 'Error loading orders. Check Controller/Route.';
                            if (xhr.status === 404) {
                                errorMessage = 'Server route not found (404). Check the route name.';
                            } else if (xhr.status === 500) {
                                errorMessage = 'Server error (500). Check Laravel Controller logic.';
                            }
                            orderTableBody.html('<tr><td colspan="8" class="text-center text-danger">' +
                                errorMessage + '</td></tr>');
                        }
                    });
                }

                // --- 2. Handle Status Card Click ---
                $('.order-status-card').on('click', function(e) {
                    e.preventDefault(); // Prevent the default link behavior
                    const selectedStatus = $(this).data('status');
                    fetchOrdersByStatus(selectedStatus);
                });

                // --- 3. Persistence on Page Load (Using Local Storage) ---
                const lastStatus = localStorage.getItem('lastOrderStatus');

                if (lastStatus lastStatus !== 'all') {
                    // Check if there's a stored status and fetch orders for it
                    fetchOrdersByStatus(lastStatus);
                } else {
                    // If no status is stored (first visit), fetch all orders or default status ('new')
                    // In your current setup, the Blade logic already shows $countorders (likely all or default)
                    // upon first load, so we might just clear the local storage item.
                    // Or, we can set a default, e.g., 'new' or 'all' if you have an 'all' endpoint.
                    // Let's assume on first load, the server-side rendering is sufficient,
                    // and we'll only use AJAX for subsequent filtering.
                }

                // Optional: Add logic for 'Show All' if needed
                // $('.show-all-orders').on('click', function() {
                //     localStorage.removeItem('lastOrderStatus');
                //     fetchOrdersByStatus('all'); // Assuming 'all' is a valid filter status
                // });
            });
        </script>
    @endpush --}}
@endsection
