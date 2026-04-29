@php
    use App\Models\Reviews;
    use Illuminate\Support\Facades\Http;

    $reviews = Reviews::all();

    $pageId = '728349017033680'; // আপনার পেজের আইডি বা ইউজারনেম
    $accessToken = '4b6c433bdefd1ed2d4462d715c5822e5'; // আপনার পার্মানেন্ট এক্সেস টোকেন

    // ফেসবুক গ্রাফ এপিআই কল
    $response = Http::get("https://graph.facebook.com/v18.0/{$pageId}", [
        'fields' => 'engagement,followers_count',
        'access_token' => $accessToken,
    ]);

    if ($response->successful()) {
        $data = $response->json();

        $likes = $data['engagement']['count'] ?? 0;
        $followers = $data['followers_count'] ?? 0;
    } else {
        $likes = 'Data not found';
        $followers = 'Data not found';
    }

@endphp

@extends('layouts.AdminLays.master')
@section('title')
    DASHBOARD
@endsection
@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-lg-3 col-sm-6">
            <a href="{{ route('order-new') }}">
                <div class="card">
                    <div class="stat-widget-two card-body">
                        <div class="stat-content">
                            <div class="stat-text">NEW ORDER</div>
                        </div>
                        <div class="d-flex justify-content-around">
                            {{-- <div class="progress-bar progress-bar-success w-85" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div> --}}
                            <img style="height: 50px;" src="{{ asset('adminDash/assets/img/orders/boxes.png') }}"
                                alt="img">
                            <div class="stat-digit">{{ $orders->where('delivery_status', 'new')->count() }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-sm-6">
            <a href="{{ route('order-pending') }}">
                <div class="card">
                    <div class="stat-widget-two card-body">
                        <div class="stat-content">
                            <div class="stat-text">PENDING ORDER</div>
                        </div>
                        <div class="d-flex justify-content-around">
                            {{-- <div class="progress-bar progress-bar-success w-85" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div> --}}
                            <img style="height: 50px;" src="{{ asset('adminDash/assets/img/orders/pending.png') }}"
                                alt="img">
                            <div class="stat-digit">{{ $orders->where('delivery_status', 'pending')->count() }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-sm-6">
            <a href="{{ route('order-delivered') }}">
                <div class="card">
                    <div class="stat-widget-two card-body">
                        <div class="stat-content">
                            <div class="stat-text">DELIVERED ORDER</div>
                        </div>
                        <div class="d-flex justify-content-around">
                            {{-- <div class="progress-bar progress-bar-success w-85" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div> --}}
                            <img style="height: 50px;" src="{{ asset('adminDash/assets/img/orders/delivery.png') }}"
                                alt="img">
                            <div class="stat-digit">{{ $orders->where('delivery_status', 'delivered')->count() }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-sm-6">
            <a href="{{ route('order-index') }}">
                <div class="card">
                    <div class="stat-widget-two card-body">
                        <div class="stat-content">
                            <div class="stat-text">ALL ORDER</div>
                        </div>
                        <div class="d-flex justify-content-around">
                            {{-- <div class="progress-bar progress-bar-success w-85" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div> --}}
                            <img style="height: 50px;" src="{{ asset('adminDash/assets/img/orders/all.png') }}"
                                alt="img">
                            <div class="stat-digit">{{ $orders->count() }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <div class="row mb-4">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col d-flex align-item-center justify-content-center p-0 mb-3">
                            <h3>Total Statistics</h3>
                        </div>
                    </div>
                    <div class="row d-flex justify-content-evenly">
                        <!-- Chart 1 -->
                        <div class="chart-box col-3">
                            <canvas id="deliverySuccessChart"></canvas>
                            <div class="chart-label">Order Confirmation Rate</div>

                        </div>
                        <!-- Chart 2 -->
                        <div class="chart-box col-3">
                            <canvas id="pendingChart"></canvas>
                            <div class="chart-label">Delivery Pending Rate</div>
                        </div>
                        <!-- Chart 3 -->
                        <div class="chart-box col-3">
                            <canvas id="deliverySuccessChart"></canvas>
                            <div class="chart-label">Delivery Success Rate</div>
                        </div>
                        <!-- Chart 4 -->
                        <div class="chart-box col-3">
                            <canvas id="cancelChart"></canvas>
                            <div class="chart-label">Delivery Cancel Rate</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-block">
                    <h4 class="card-title">GAUGE CHART</h4>
                    <div class="ct-gauge-chart"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="m-t-10">
                        <h4 class="card-title">Customer Feedback</h4>
                        <h2 class="mt-3">{{ $reviews->count() }}</h2>
                    </div>
                    <div class="widget-card-circle mt-5 mb-5" id="info-circle-card">
                        <i class="ti-control-shuffle pa"></i>
                    </div>
                    <ul class="widget-line-list m-b-15">
                        <li class="border-right">99% <br><span class="text-success"><i class="ti-hand-point-up"></i>
                                Positive</span></li>
                        <li>1% <br><span class="text-danger"><i class="ti-hand-point-down"></i>Negative</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-12 col-xxl-6 col-xl-4 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Product Sold</h4>
                    <div class="card-action">
                        <div class="dropdown custom-dropdown">
                            <div data-toggle="dropdown">
                                <i class="ti-more-alt"></i>
                            </div>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#">Option 1</a>
                                <a class="dropdown-item" href="#">Option 2</a>
                                <a class="dropdown-item" href="#">Option 3</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart py-4">
                        <canvas id="sold-product"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Recent Orders</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>quantity</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    use App\Models\Orders;
                                    $latestOrder = Orders::latest('id')->paginate(5);
                                @endphp
                                @forelse ($latestOrder as $order)
                                    <tr>
                                        <td>LM- {{ $order->id }}</td>
                                        <td>
                                            <span>{{$order->name}}</span><br>
                                            <span>{{$order->phone}}</span>
                                        </td>
                                        <td><span>1 pcs</span></td>
                                        <td><span class="badge {{($order->delivery_status == 'cancel') ? 'badge-danger':'badge-success'}}">{{ $order->delivery_status }}</span></td>
                                    </tr>
                                @empty
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Top 3 Products</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Product ID</th>
                                    <th>Product image</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topSellingProducts as $topSellingProduct)
                                    <tr>
                                        <td>LM- {{ $topSellingProduct->code }}</td>
                                        <td>
                                            <div class="proImg">
                                                <img style="height: 50px"
                                                    src="{{ $topSellingProduct->firstImage ? asset('adminDash/uploads/products/' . $topSellingProduct->firstImage->image) : asset('frontEnd/assets/img/placeholder.jpg') }}"
                                                    alt="">
                                            </div>
                                        </td>
                                        <td><span>{{ $topSellingProduct->title }}</span></td>
                                        <td><span>{{ $topSellingProduct->stock }} pcs</span></td>

                                    </tr>
                                @empty
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="row">

        <div class="col-xl-12 col-xxl-6 col-lg-6 col-md-12">
            <div class="row">

                <div class="col-xl-3 col-lg-6 col-sm-6 col-xxl-6 col-md-6">
                    <a href="">
                        <div class="card">
                            <div class="social-graph-wrapper widget-facebook">
                                <span class="s-icon"><i class="fa-brands fa-square-facebook"></i></span>
                            </div>
                            <div class="row">
                                <div class="col-6 border-right">
                                    <div class="pt-3 pb-3 pl-0 pr-0 text-center">
                                        <h4 class="m-1"><span
                                                class="counter">{{ number_format((float) ($likes ?? 0)) }}</span></h4>
                                        <p class="m-0">Likes</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="pt-3 pb-3 pl-0 pr-0 text-center">
                                        <h4 class="m-1"><span
                                                class="counter">{{ number_format((float) ($followers ?? 0)) }}</span></h4>
                                        <p class="m-0">Followers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6 col-xxl-6 col-md-6">
                    <a href="">
                        <div class="card">
                            <div class="social-graph-wrapper widget-linkedin">
                                <span class="s-icon"><i class="fa-brands fa-instagram"></i></span>
                            </div>
                            <div class="row">
                                <div class="col-6 border-right">
                                    <div class="pt-3 pb-3 pl-0 pr-0 text-center">
                                        <h4 class="m-1"><span class="counter">89</span> k</h4>
                                        <p class="m-0">Posts</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="pt-3 pb-3 pl-0 pr-0 text-center">
                                        <h4 class="m-1"><span class="counter">119</span> k</h4>
                                        <p class="m-0">Followers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6 col-xxl-6 col-md-6">
                    <a href="">
                        <div class="card">
                            <div class="social-graph-wrapper widget-googleplus">
                                <span class="s-icon"><i class="fa-brands fa-youtube"></i></span>
                            </div>
                            <div class="row">
                                <div class="col-6 border-right">
                                    <div class="pt-3 pb-3 pl-0 pr-0 text-center">
                                        <h4 class="m-1"><span class="counter">89</span> k</h4>
                                        <p class="m-0">Videos</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="pt-3 pb-3 pl-0 pr-0 text-center">
                                        <h4 class="m-1"><span class="counter">119</span> k</h4>
                                        <p class="m-0">Subscribers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-lg-6 col-sm-6 col-xxl-6 col-md-6">
                    <a href="">
                        <div class="card">
                            <div class="social-graph-wrapper widget-twitter">
                                <span class="s-icon"><i class="fa-brands fa-tiktok"></i></span>
                            </div>
                            <div class="row">
                                <div class="col-6 border-right">
                                    <div class="pt-3 pb-3 pl-0 pr-0 text-center">
                                        <h4 class="m-1"><span class="counter">89</span> k</h4>
                                        <p class="m-0">Posts</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="pt-3 pb-3 pl-0 pr-0 text-center">
                                        <h4 class="m-1"><span class="counter">119</span> k</h4>
                                        <p class="m-0">Followers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
    <div class="fb-page" data-href="https://www.facebook.com/looksmenstore" data-tabs="" data-width=""
        data-height="" data-small-header="true" data-adapt-container-width="true" data-hide-cover="true"
        data-show-facepile="true">
        <blockquote cite="https://www.facebook.com/looksmenstore" class="fb-xfbml-parse-ignore"><a
                href="https://www.facebook.com/looksmenstore">𝐋𝐎𝐎𝐊𝐒𝐌𝐄𝐍</a></blockquote>
    </div>
    <style>
        #hiddenNumber {
            display: none;
            font-weight: bold;
        }

        .chart-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .chart-box {
            width: 300px;
        }

        .chart-label {
            margin-top: -20px;
            font-weight: 600;
            color: #555;
            text-align: center;
        }

        canvas {
            max-width: 100%;
        }
    </style>
    <script>
        const deliveryRate = 50;
        const pendingRate = 40;
        const cancelRate = 30;

        const chartData = [{
                id: "deliverySuccessChart",
                color: "#28a745", // Green
                value: deliveryRate,
            },
            {
                id: "pendingChart",
                color: "#ffc107", // Yellow
                value: pendingRate,
            },
            {
                id: "cancelChart",
                color: "#dc3545", // Red
                value: cancelRate,
            },
        ];

        const centerTextPlugin = {
            id: "centerText",
            beforeDraw(chart) {
                const {
                    width
                } = chart;
                const {
                    height
                } = chart;
                const ctx = chart.ctx;
                const value = chart.config.data.datasets[0].data[0];
                const color = chart.config.data.datasets[0].backgroundColor[0];

                ctx.restore();
                ctx.font = "bold 35px Arial";
                ctx.textBaseline = "middle";
                ctx.textAlign = "center";
                ctx.fillStyle = color;
                ctx.fillText(value.toFixed(2) + "%", width / 2, height / 1.5);
                ctx.save();
            }
        };

        Chart.register(centerTextPlugin);

        chartData.forEach(chart => {
            const ctx = document.getElementById(chart.id).getContext("2d");

            new Chart(ctx, {
                type: "doughnut",
                data: {
                    // labels: ["Rate", "Empty"],
                    datasets: [{
                        data: [chart.value, 100 - chart.value],
                        backgroundColor: [chart.color, "#e0e0e0"],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    rotation: -90,
                    circumference: 180,
                    cutout: "60%",
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                    animation: {
                        // animateRotate: true,
                        duration: 1200
                    }
                }
            });
        });
    </script>
@endsection
