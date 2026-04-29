@php
    use App\Models\FeatureActivation;

    $features = FeatureActivation::all();
    $featuresConfig = $features->pluck('status', 'name')->toArray();
@endphp

@extends('layouts.AdminLays.master')
@section('title')
    INCOMPLETE ORDERS
@endsection
@section('content')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="thead-light">
                                <th><input type="checkbox" name="" id=""></th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </thead>
                            <tbody>
                                @foreach ($incomOrders as $incomOrder)
                                    <tr>
                                        <td><input type="checkbox" name="" id=""></td>
                                        <td class="text-dark">
                                            <strong>{{ $incomOrder->name }} </strong><br>
                                            {{ $incomOrder->address }},{{ $incomOrder->thana }},{{ $incomOrder->district }}
                                        </td>
                                        <td>
                                            {{ $incomOrder->phone }} <br>
                                            @if ($featuresConfig['fraud_check_api'] == 1)
                                                <button type="button" class="btn btn-xs btn-danger fraud-check-btn mt-2"
                                                    data-phone="{{ $incomOrder->phone }}"
                                                    style="padding: 2px 5px; font-size: 10px;">
                                                    <span class="btn-text">Fraud Check</span>
                                                    <span class="spinner-border spinner-border-sm d-none"
                                                        role="status"></span>
                                                </button>
                                                <div class="fraud-result mt-1" style="font-size: 11px; line-height: 1.2;">
                                                </div>
                                            @endif
                                        </td>
                                        <td>Total: {{ $incomOrder->grand_total }} BDT</td>
                                        <td>
                                            <span class="badge badge-warning">Status : {{ $incomOrder->status }}</span><br>
                                            Attempted At: {{ $incomOrder->created_at->format('M d, Y H:i A') }} <br>
                                        </td>
                                        <td>
                                            <a title="Confirm Order" class="mr-2" id="confirmIncomOrder"
                                                href="{{ route('banner.edit', $incomOrder->id) }}"><img style="height: 30px"
                                                    src="{{ asset('adminDash/assets/img/layouts/confirmOrder.png') }}"
                                                    alt=""></a>
                                            <a title="Edit" class="mr-2"
                                                href="{{ route('banner.edit', $incomOrder->id) }}"><img
                                                    style="height: 20px"
                                                    src="{{ asset('adminDash/assets/img/layouts/edit.png') }}"
                                                    alt=""></a>
                                            <a title="Cancel" class="mr-2"
                                                href="{{ route('banner.destroy', $incomOrder->id) }}"><img
                                                    style="height: 20px"
                                                    src="{{ asset('adminDash/assets/img/layouts/delete.png') }}"
                                                    alt=""></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $incomOrders->links() }}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="courierDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Courier History Detail</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="courier_detail_content">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script>
        var lastCourierData = {};

        $(document).ready(function() {
            // ১. ফ্রড চেক বাটন ক্লিক
            $(document).on('click', '.fraud-check-btn', function(e) {
                e.preventDefault();
                let btn = $(this);
                let phone = btn.data('phone');
                let resultDiv = btn.siblings('.fraud-result');
                let btnText = btn.find('.btn-text');
                let spinner = btn.find('.spinner-border');

                // ফোন নম্বরকেই আইডি হিসেবে ধরছি
                let rowId = phone;

                if (!phone) return alert("Phone not found!");

                btn.prop('disabled', true);
                btnText.text('Checking...');
                spinner.removeClass('d-none');

                $.ajax({
                    url: "{{ route('fraud.check') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        phone: phone
                    },
                    success: function(response) {
                        if (response.status === "success" && response.courierData) {
                            lastCourierData[rowId] = response.courierData;
                            let summary = response.courierData.summary;

                            let html = `
                            <div class="mt-2 p-2 border rounded bg-white open-detail" data-id="${rowId}" style="font-size: 11px; cursor: pointer; border-left: 4px solid #dc3545 !important; display: block; position: relative; z-index: 1;">
                                <div class="d-flex justify-content-between pointer-none">
                                    <b class="text-dark">Success: ${summary.success_ratio}%</b>
                                    <span class="text-primary font-weight-bold">View Details</span>
                                </div>
                                <div class="text-muted">Total Parcel: ${summary.total_parcel}</div>
                            </div>`;
                            resultDiv.html(html);
                        } else {
                            resultDiv.html(
                                '<small class="text-muted">No history found</small>');
                        }
                    },
                    error: function() {
                        resultDiv.html('<small class="text-danger">Failed to load</small>');
                    },
                    complete: function() {
                        btn.prop('disabled', false);
                        btnText.text('Fraud Check');
                        spinner.addClass('d-none');
                    }
                });
            });

            // ২. ভিউ ডিটেইলস ক্লিক (পপ-আপ ওপেন করার জন্য)
            $(document).on('click', '.open-detail', function(e) {
                e.preventDefault();
                e.stopPropagation(); // অন্য কোনো ক্লিক ইভেন্ট বাধা দেওয়া

                let id = $(this).data('id');
                let fullData = lastCourierData[id];
                let html = '';

                if (fullData) {
                    const courierKeys = ['pathao', 'redx', 'steadfast', 'paperfly', 'parceldex'];
                    courierKeys.forEach(function(key) {
                        let courier = fullData[key];
                        if (courier && courier.name) {
                            let total = parseInt(courier.total_parcel) || 0;
                            html += `
                            <div class="d-flex align-items-center mb-3 p-2 border-bottom">
                                <img src="${courier.logo}" style="width: 45px; height: 45px; object-fit: contain;" class="mr-3 border p-1 bg-white">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0" style="font-weight:bold">${courier.name}</h6>
                                    <small class="text-muted">Total: ${courier.total_parcel} | Success: ${courier.success_parcel} | Cancel: ${courier.cancelled_parcel}</small>
                                </div>
                                <div class="badge badge-primary p-1">${courier.success_ratio}%</div>
                            </div>`;
                        }
                    });

                    $('#courier_detail_content').html(html);

                    // পপ-আপ দেখানোর ম্যানুয়াল পদ্ধতি (সবচেয়ে কার্যকর)
                    $('#courierDetailModal').modal({
                        show: true,
                        backdrop: 'static'
                    });
                    $('#courierDetailModal').modal('show');
                }
            });

            // ৩. ক্লোজ বাটন ম্যানুয়াল ফিক্স
            $(document).on('click', '[data-dismiss="modal"], [data-bs-dismiss="modal"], .close', function() {
                $('#courierDetailModal').modal('hide');
                $('.modal-backdrop').remove(); // কালো পর্দা সরানোর জন্য
                $('body').removeClass('modal-open');
            });
        });
    </script>
@endsection
