@forelse ($orders as $order)
    <tr>
        <td scope="row"><input type="checkbox" class="order-check" value="{{ $order->id }}"></td>
        <td class="text-dark font-weight-bold">
            {{ $order->name }} <br>
            {{ $order->phone }} <br>
            {{ $order->address }}
        </td>
        <td class="text-dark font-weight-bold">
            <img style="height: 100px; width: 100px" src="{{ asset('favicon.png') }}" alt=""><br>
            Drop Shoulder T-Shirt <br>
            Size: XL Colour: White
        </td>
        <td class="text-dark font-weight-bold">LM-{{ $order->id }}</td>
        <td class="text-dark font-weight-bold">
            Total: {{ $order->total_amount }} BDT <br>
            Paid: {{ $order->paid_amount ?? 0 }} BDT <br>
            Due: {{ $order->grand_total }} BDT <br>
        </td>
        <td class="text-dark font-weight-bold">
            Status: <span id="status-badge-{{ $order->id }}"
                class="badge {{ $order->delivery_status == 'cancel' ? 'bg-danger' : 'bg-info' }} text-white">{{ ucfirst($order->delivery_status) }}</span><br>
            @if ($order->delivery_status != 'new')
                Updated at: {{ $order->updated_at->format('d M, Y') }} <br>
            @else
                Created at: {{ $order->created_at->format('d M, Y') }} <br>
            @endif

        </td>
        <td class="text-dark font-weight-bold">
            {{ $order->comments }}
        </td>
        <td>
            <div class="basic-dropdown">
                <div class="dropdown">
                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="dropdown-menu" id="dropdown-menu-{{ $order->id }}" x-placement="bottom-start"
                        style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 35px, 0px);">

                        @include('adminDash.orders.extends.buttons')
                    </div>
                </div>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center text-danger">No Order found.</td>
    </tr>
@endforelse

<script>
    $(document).ready(function() {

        $(document).on('click', '.status-update-btn', function(e) {
            e.preventDefault();

            let orderId = $(this).data('id');
            let status = $(this).data('status');
            let badge = $('#status-badge-' + orderId);

            $.ajax({
                url: "/admin/orders/status", // রাউট চেক করুন
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}", // CSRF টোকেন
                    id: orderId,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        // ১. ব্যাজ টেক্সট আপডেট
                        badge.text(response.status_text);
                        $('#dropdown-menu-' + response.order_id).html(response
                        .new_dropdown);
                        // ২. কালার আপডেট (Cancel হলে লাল, অন্যথায় নীল)
                        badge.removeClass('bg-info bg-danger').addClass(response
                            .badge_class);

                        // ৩. Mixin Success Alert
                        Toast.fire({
                            icon: 'success',
                            title: 'Status updated to ' + response.status_text
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText); // এরর ডিবাগ করার জন্য
                    Toast.fire({
                        icon: 'error',
                        title: 'Error: Could not update status'
                    });
                }
            });
        });
    });
</script>
