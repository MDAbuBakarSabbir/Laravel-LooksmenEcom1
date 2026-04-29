<div class="row">
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="javascript:void(0)" class="filter-order order-status-btn" data-status="pending">
            <div class="card shadow">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <div class="stat-text">PENDING ORDER</div>
                    </div>
                    <div class="d-flex justify-content-around">
                        <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/img/orders/pending.png"
                            alt="img">
                        <div class="stat-digit" id="count-pending">{{ $countorders->where('delivery_status', 'pending')->count() }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6">
        <a href="javascript:void(0)" class="filter-order order-status-btn" data-status="new">
            <div class="card shadow">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <div class="stat-text">HOLD ORDER</div>
                    </div>
                    <div class="d-flex justify-content-around">
                        <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/img/orders/hold.png"
                            alt="img">
                        <div class="stat-digit" id="count-new">{{ $countorders->where('delivery_status', 'new')->count() }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="javascript:void(0)" class="filter-order order-status-btn" data-status="approved">
            <div class="card shadow">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <div class="stat-text">APPROVED ORDER</div>
                    </div>
                    <div class="d-flex justify-content-around">
                        <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/img/orders/approved.png"
                            alt="img">
                        <div class="stat-digit" id="count-approved">{{ $countorders->where('delivery_status', 'approved')->count() }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="javascript:void(0)" class="filter-order order-status-btn" data-status="packaging">
            <div class="card shadow">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <div class="stat-text">PACKAGING ORDER</div>
                    </div>
                    <div class="d-flex justify-content-around">
                        <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/img/orders/packaging.png"
                            alt="img">
                        <div class="stat-digit" id="count-packaging">{{ $countorders->where('delivery_status', 'packaging')->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="javascript:void(0)" class="filter-order order-status-btn" data-status="in_courier">
            <div class="card shadow">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <div class="stat-text">IN COURIER</div>
                    </div>
                    <div class="d-flex justify-content-around">
                        <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/img/orders/incourier.png"
                            alt="img">
                        <div class="stat-digit" id="count-in_courier">{{ $countorders->where('delivery_status', 'in_courier')->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="javascript:void(0)" class="filter-order order-status-btn" data-status="delivered">
            <div class="card shadow">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <div class="stat-text">DELIVERED ORDER</div>
                    </div>
                    <div class="d-flex justify-content-around">
                        <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/img/orders/delivery.png"
                            alt="img">
                        <div class="stat-digit" id="count-delivered">{{ $countorders->where('delivery_status', 'delivered')->count() }}
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3" class="filter-order order-status-btn" data-status="canceled">
        <a href="javascript:void(0)">
            <div class="card shadow">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <div class="stat-text">CANCELED ORDER</div>
                    </div>
                    <div class="d-flex justify-content-around">
                        <img style="height: 50px;" src="{{ asset('adminDash') }}/assets/img/orders/cancel.png"
                            alt="img">
                        <div class="stat-digit" id="count-canceled">{{ $countorders->where('delivery_status', 'canceled')->count() }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3" class="filter-order order-status-btn" data-status="returned">
        <a href="javascript:void(0)">
            <div class="card shadow">
                <div class="stat-widget-two card-body">
                    <div class="stat-content">
                        <div class="stat-text">RETURNED ORDER</div>
                    </div>
                    <div class="d-flex justify-content-around">
                        <img style="height: 50px;"
                            src="{{ asset('adminDash') }}/assets/img/orders/product-return.png" alt="img">
                        <div class="stat-digit" id="count-returned">{{ $countorders->where('delivery_status', 'returned')->count() }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>
