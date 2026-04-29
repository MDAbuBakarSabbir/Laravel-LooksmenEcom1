@extends('layouts.adminLays.master')
@section('title')
    ORDERS DETAILS
@endsection
@section('content')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    Customer info
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-lg-4 d-flex flex-column">
                            <span> Name: {{ $order->name }}</span>
                            <span> Number: {{ $order->phone }}</span>
                            <span> Address: {{ $order->address }}</span>
                            <div id="courierHistoryBox" class="courier-history">
                                <span class="text-info">Loading courier history...</span>
                            </div>
                        </div>
                        <div class="modal fade" id="courierDetailsModal" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Courier Details</h5>
                                        {{-- <button type="button" class="close" data-dismiss="modal">&times;</button> --}}
                                        <button class="btn-close" data-bs-dismiss="modal">&times;</button>

                                    </div>

                                    <div class="modal-body" id="courierDetailsContent">
                                        <div class="text-center text-muted">
                                            Loading details...
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 d-flex flex-column">
                            <span>Invoice ID: LM-{{ $order->id }}</span>
                            @if ($order->consignment_id != null)
                                <span>Consignment ID: {{ $order->consignment_id }}</span>
                            @endif
                            <span>Note: {{ $order->note }}</span>
                            @if ($order->comments != null)
                                <span>Comment: {{ $order->comments }}</span>
                            @endif
                        </div>
                        <div class="col-lg-4" id="status-container-{{ $order->id }}">
                            @include('AdminDash.orders.extends.statusButton', ['order' => $order])
                        </div>
                    </div>
                    <div class="row">
                        <div class="col table-responsive">
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">SL</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Product Name</th>
                                        <th scope="col">Size</th>
                                        <th scope="col">Colour</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Total</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($order->orderDetails as $key => $item)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            <td>
                                                <img style="height: 60px"
                                                    src="{{ $item->orderProduct && $item->orderProduct->firstImage ? asset('adminDash/uploads/products/' . $item->orderProduct->firstImage->image) : asset('frontend/assets/img/placeholder.jpg') }}"
                                                    alt="">
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{ $item->orderProduct->title }}</span>
                                            </td>
                                            <td>{{ $item->product_size }}</td>
                                            <td>{{ $item->product_colour }}</td>
                                            <td>{{ $item->product_qty }}</td>
                                            <td class="fw-bold">
                                                {{ $item->unit_price }}
                                            </td>
                                            <td>
                                                {{ $item->total_price }}
                                            </td>
                                        </tr>
                                    @endforeach



                                    <tr class="text-dark">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Total</td>
                                        <td>{{ $order->total_amount }}</td>
                                    </tr>
                                    <tr class="text-dark">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Discount</td>
                                        <td>{{ $order->admin_discount }}</td>
                                    </tr>
                                    <tr class="text-dark">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Coupon Discount</td>
                                        <td>{{ $order->coupon_discount }}</td>
                                    </tr>
                                    <tr class="text-dark">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Paid</td>
                                        <td>{{ $order->paid_amount }}</td>
                                    </tr>
                                    <tr class="text-dark">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Shipping Charge</td>
                                        <td>0</td>
                                    </tr>
                                    <tr class="text-dark">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Due Amount</td>
                                        <td>{{ $order->grand_total }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-lg-1"></div>
                                <div class="col-lg-2" style="text-align: center;">
                                    <h6 style="margin-bottom: 0px;">
                                        {{ $order->admin->name }}
                                    </h6>
                                    <h5 style="border-top: 2px dotted rgb(0, 0, 0);"><strong>Updated By</strong></h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-1"></div>
                                <div class="col-lg-2">
                                    <button class="btn btn-success print"><i class="fa fa-print"></i></button>
                                    <button class="btn btn-warning back">
                                        <i class="fa fa-arrow-circle-right"></i>

                                    </button>
                                    <a href="{{ route('admin.order-edit', $order->id) }}" class="btn btn-sm btn-success"
                                        style="width: 70px;">Edit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col">
            <div class="card shadow-sm mt-4">
                <div class="card-header text-white">
                    <h5 class="mb-0"><i class="fas fa-history mr-2"></i> Order Status History</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Updated By</th>
                                    <th>Status</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orderLogs as $log)
                                    <tr>
                                        <td>
                                            <span class="badge badge-info px-2 py-1">
                                                <i class="fa fa-user mr-1"></i>
                                                {{ $log->user?->name ?? 'Unknown User' }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $badgeClass = match ($log->order_status) {
                                                    'pending' => 'badge-warning',
                                                    'approved' => 'badge-success',
                                                    'cancel' => 'badge-danger',
                                                    'incourier' => 'badge-primary',
                                                    default => 'badge-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }} text-uppercase">
                                                {{ $log->order_status }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-dark">{{ $log->details }}</small><br>
                                            {{ $log->created_at->format('d M, Y | h:i A') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No history found for this
                                            order.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).on('click', '.update-status', function(e) {
            e.preventDefault();

            let btn = $(this);
            let orderId = btn.data('id');
            let status = btn.data('status');
            let container = $('#status-container-' + orderId);

            // বাটনটি সাময়িকভাবে ডিজেবল করা যাতে ডাবল ক্লিক না হয়
            btn.prop('disabled', true).text('Updating...');

            $.ajax({
                url: "{{ route('order.update.status') }}", // আপনার রাউট নাম
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: orderId,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        // কন্টেইনারের ভেতরের বাটনগুলো নতুন HTML দিয়ে রিপ্লেস করা
                        container.html(response.html);

                        // ইচ্ছা হলে একটি ছোট সাকসেস মেসেজ দেখাতে পারেন (Toastr ব্যবহার করলে ভালো হয়)
                        console.log(response.message);
                    }
                },
                error: function() {
                    alert('Something went wrong!');
                    btn.prop('disabled', false);
                }
            });
        });
    </script>




    {{-- <script>
        $(document).ready(function() {

            let phone = "{{ $order->phone ?? '' }}"; // checkout / order phone

            loadCourierHistory(phone);

            function loadCourierHistory(phone) {

                $('#courierHistoryBox').html(
                    '<span class="text-info">Loading courier history...</span>'
                );

                $.post("{{ route('courier.history') }}", {
                    phone: phone,
                    _token: "{{ csrf_token() }}"
                }, function(res) {

                    if (!res.success) {
                        $('#courierHistoryBox').html(
                            '<span class="text-danger">Courier history not available</span>'
                        );
                        return;
                    }

                    const s = res.summary;

                    $('#courierHistoryBox').html(`
                <span class="text-dark"><strong>Total Orders: ${s.total_parcel}</strong></span> |
                <span class="text-success"><strong>Successful: ${s.success_parcel}</strong></span> |
                <span class="text-danger"><strong>Cancelled: ${s.cancelled_parcel}</strong></span> |
                <span class="text-dark"><strong>Success Rate: ${parseFloat(s.success_ratio).toFixed(2)}%</strong></span>
                <button class="btn btn-sm btn-info ml-2" id="courierDetailsBtn">Details</button>
            `);

                    $('#courierDetailsBtn').on('click', function() {
                        openCourierDetails(res.details);
                    });

                }).fail(function() {
                    $('#courierHistoryBox').html(
                        '<span class="text-danger">Error loading courier history</span>'
                    );
                });
            }

            function openCourierDetails(details) {

                let html = '';

                details.forEach(courier => {
                    html += `
                <div class="card mb-3">
                    <div class="card-body d-flex align-items-center">
                        <img src="${courier.logo}" style="height:40px" class="mr-3">
                        <div>
                            <strong>${courier.name}</strong><br>
                            Total: ${courier.total_parcel} |
                            Success: <span class="text-success">${courier.success_parcel}</span> |
                            Cancelled: <span class="text-danger">${courier.cancelled_parcel}</span><br>
                            Success Rate: ${parseFloat(courier.success_ratio).toFixed(2)}%
                        </div>
                    </div>
                </div>
            `;
                });

                $('#courierDetailsContent').html(html);
                $('#courierDetailsModal').modal('show');
            }

        });
    </script> --}}
@endsection
