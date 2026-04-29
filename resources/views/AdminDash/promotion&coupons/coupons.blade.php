@extends('layouts.adminLays.master')
@section('title')
    COUPONS
@endsection
@section('content')

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h3>Coupons List</h3>
                    <button id="addCoupon" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <th><input type="checkbox" name="" id=""></th>
                                <th>Type</th>
                                <th>Code</th>
                                <th>Discount</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </thead>
                            <tbody id="couponTableBody">
                                @forelse ($coupons as $coupon)
                                    <tr>
                                        <td><input type="checkbox" name="" id=""></td>
                                        <td>
                                            @if ($coupon->coupon_type == 'total_order')
                                                Total Order
                                            @else
                                                Product
                                            @endif
                                        </td>
                                        <td>{{ $coupon->code }}</td>
                                        <td>{{ $coupon->discount }}</td>
                                        <td>{{ $coupon->start_date }}</td>
                                        <td>{{ $coupon->end_date }}</td>
                                        <td>
                                            <label class="switch">
                                                <input class="status-switch" type="checkbox" data-id="{{ $coupon->id }}"
                                                    {{ $coupon->status == '1' ? 'checked' : '' }}>
                                                <span class="slider round" title="Click to change status">
                                                </span>
                                            </label>
                                        </td>
                                        <td>
                                            <a title="Edit" class="mr-3 editCoupon" href="javascript:void(0)" id="editCoupon"
                                                data-id="{{ $coupon->id }}">
                                                <img style="height: 20px"
                                                    src="{{ asset('adminDash') }}/assets/img/layouts/edit.png"
                                                    alt="" title="Edit">
                                            </a>
                                            <a class="couponDeleteBtn" data-id="{{ $coupon->id }}"
                                                href="javascript:void(0)" title="Delete">
                                                <img style="height: 20px"
                                                    src="{{ asset('adminDash') }}/assets/img/layouts/delete.png"
                                                    alt="">
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div id="couponModal" class="modal">
                        <div class="modal-content">
                            <h3 style="margin-bottom:15px;">Add Coupons</h3>
                            <form id="addCouponForm">
                                @csrf
                                <label>User Type</label>
                                <select class="form-control" name="user_type" id="" required>
                                    <option value="" selected disabled>User Type</option>
                                    <option value="auth">Authorised Users</option>
                                    <option value="all">All Users</option>
                                </select>
                                <div class="row mt-3">
                                    <div class="col">
                                        <label>Coupon Type</label>
                                        <select class="form-control" name="coupon_type" required id="">
                                            <option value="" selected disabled>Coupon Type</option>
                                            <option value="product" disabled>Product</option>
                                            <option value="total_order">Total Order</option>
                                        </select>
                                    </div>
                                    <div class="col">
                                        <label>Use Type</label>
                                        <select class="form-control" name="use_type" id="" required>
                                            <option value="" selected disabled>Use Type</option>
                                            <option value="single">Single Use</option>
                                            <option value="multi">Multiple Use</option>
                                        </select>
                                    </div>
                                </div>
                                <label class="mt-3">Minimum Cart Amount</label>
                                <input type="number" name="min_cart_amount" placeholder="Enter Minimum Order/Cart Amount">
                                <label>Coupon Code</label>
                                <input type="text" name="code" placeholder="Enter Coupon Code" required>
                                <label>Coupon Details</label>
                                <input type="text" name="details" placeholder="Enter Coupon Details">
                                <label>Discount Type</label>
                                <select class="form-control" name="discount_type" id="">
                                    <option value="" selected disabled>Select Discount Type</option>
                                    <option value="percent">Percent</option>
                                    <option value="static">static</option>
                                </select>
                                <label class="mt-3">Discount</label>
                                <input type="number" name="discount" placeholder="Enter Discount" required>
                                <label>Quantity</label>
                                <input type="number" name="quantity" placeholder="Enter Coupons Quantity" required>
                                <div class="row">
                                    <div class="col-6">
                                        <label>Start Date</label>
                                        <input type="date" name="start_date" placeholder="Enter Discount" required>
                                    </div>
                                    <div class="col-6">
                                        <label>End Date</label>
                                        <input type="date" name="end_date" placeholder="Enter Discount" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success submit-btn">Submit</button>
                                <button type="button" class="btn btn-danger cancel-btn" id="cancelBtn">Cancel</button>
                            </form>
                        </div>
                    </div>

                    <div id="couponEditModal" class="modal">
                        <div class="modal-content">
                            <h3 style="margin-bottom:15px;">Edit Coupons</h3>
                            <form id="editCouponForm">
                                @csrf
                                <input type="hidden" id="edit_coupon_id" name="id">
                                <label>User Type</label>
                                <select class="form-control" name="user_type" id="user_type" required>
                                    <option value="" selected disabled>User Type</option>
                                    <option value="auth">Authorised Users</option>
                                    <option value="all">All Users</option>
                                </select>
                                <div class="row mt-3">
                                    <div class="col">
                                        <label>Coupon Type</label>
                                        <select class="form-control" name="coupon_type" required id="coupon_type">
                                            <option value="" selected disabled>Coupon Type</option>
                                            <option value="product" disabled>Product</option>
                                            <option value="total_order">Total Order</option>
                                        </select>
                                    </div>
                                    <div class="col">
                                        <label>Use Type</label>
                                        <select class="form-control" name="use_type" id="use_type" required>
                                            <option value="" selected disabled>Use Type</option>
                                            <option value="single">Single Use</option>
                                            <option value="multi">Multiple Use</option>
                                        </select>
                                    </div>
                                </div>
                                <label class="mt-3">Minimum Cart Amount</label>
                                <input type="text" name="min_cart_amount"
                                    placeholder="Enter Minimum Order/Cart Amount" id="min_cart_amount">
                                <label>Coupon Code</label>
                                <input type="text" name="code" placeholder="Enter Coupon Code" required id="code">
                                <label>Coupon Details</label>
                                <input type="text" name="details" placeholder="Enter Coupon Details" id="details">
                                <label>Discount Type</label>
                                <select class="form-control" name="discount_type" id="discount_type">
                                    <option value="" selected disabled>Select Discount Type</option>
                                    <option value="percent">Percent</option>
                                    <option value="static">static</option>
                                </select>
                                <label class="mt-3">Discount</label>
                                <input type="number" name="discount" placeholder="Enter Discount" required id="discount">
                                <label>Quantity</label>
                                <input type="number" name="quantity" placeholder="Enter Coupons Quantity" required id="quantity">
                                <div class="row">
                                    <div class="col-6">
                                        <label>Start Date</label>
                                        <input type="date" name="start_date" placeholder="Enter Discount" required id="start_date">
                                    </div>
                                    <div class="col-6">
                                        <label>End Date</label>
                                        <input type="date" name="end_date" placeholder="Enter Discount" required id="end_date">
                                    </div>
                                </div>

                                <button type="submit" class="submit-btn">Submit</button>
                                <button type="button" class="cancel-btn" id="cancelEditBtn">Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const couponModal = document.getElementById('couponModal');
        const addCouponBtn = document.getElementById('addCoupon');
        const cancelCityBtn = document.getElementById('cancelBtn');

        addCouponBtn.onclick = function() {
            couponModal.classList.add('show');
        }

        cancelCityBtn.onclick = function() {
            couponModal.classList.remove('show');
        }

        window.addEventListener('click', function(event) {
            if (event.target === couponModal) {
                couponModal.classList.remove('show');
            }
        });
        document.getElementById('addCouponForm').addEventListener('submit', function(e) {
            e.preventDefault(); // পেজ রিলোড আটকাবে

            let formData = new FormData(this);
            let submitBtn = this.querySelector('.submit-btn');
            submitBtn.disabled = true; // ডাবল ক্লিক আটকানোর জন্য

            fetch("{{ route('coupon.store') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        let coupon = result.data;

                        let tableBody = document.getElementById('couponTableBody');
                        let newRow = `
                <tr>
                    <td><input type="checkbox"></td>
                    <td>${coupon.type == 'total_order' ? 'Total Order' : 'Product'}</td>
                    <td>${coupon.code}</td>
                    <td>${coupon.discount}</td>
                    <td>${coupon.start_date}</td>
                    <td>${coupon.end_date}</td>
                    <td>
                        <label class="switch">
                            <input class="status-switch" type="checkbox" data-id="${coupon.id}" checked>
                            <span class="slider round"></span>
                        </label>
                    </td>
                    <td>
                        <a class="mr-3" href="/admin/pages/edit/${coupon.id}">
                            <img style="height: 20px" src="{{ asset('adminDash') }}/assets/img/layouts/edit.png">
                        </a>
                        <a class="pageDeleteBtn" data-id="${coupon.id}" href="javascript:void(0)">
                            <img style="height: 20px" src="{{ asset('adminDash') }}/assets/img/layouts/delete.png">
                        </a>
                    </td>
                </tr>
            `;

                        // ২. টেবিলের একদম উপরে নতুন ডেটা যোগ করা
                        tableBody.insertAdjacentHTML('afterbegin', newRow);

                        // ৩. ফর্ম রিসেট ও মোডাল বন্ধ
                        document.getElementById('addCouponForm').reset();
                        document.getElementById('couponModal').classList.remove('show');

                        // ৪. সাকসেস এলার্ট
                        Toast.fire({
                            icon: 'success',
                            title: result.message,
                        });
                    } else {
                        Toast.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Something went wrong!',
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Toast.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please check all required fields.',
                    });
                })
                .finally(() => {
                    submitBtn.disabled = false;
                });
        });
    </script>

    <script>
        const couponEditModal = document.getElementById('couponEditModal');
        const cancelEditCouponBtn = document.getElementById('cancelEditBtn');

        $(document).('click', '.editCoupon', function() {
            let id = $(this).data('id');
            console.log("Fetching data for ID:", id);

            fetch(`admin/coupon/edit/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_coupon_id').value = data.id;
                    document.getElementById('edit_coupon_type').value = data.type;
                    document.getElementById('edit_code').value = data.code;
                    document.getElementById('edit_discount').value = data.discount;
                    document.getElementById('edit_discount_type').value = data.discount_type;
                    document.getElementById('edit_start_date').value = data.start_date;
                    document.getElementById('edit_end_date').value = data.end_date;

                    couponEditModal.classList.add('show');
                });

        });

        cancelEditCouponBtn.onclick = function() {
            couponEditModal.classList.remove('show');
        }

        window.addEventListener('click', function(event) {
            if (event.target === couponEditModal) {
                couponEditModal.classList.remove('show');
            }
        });
        document.getElementById('editCouponForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let id = document.getElementById('edit_coupon_id').value;
            let formData = new FormData(this);

            let submitBtn = this.querySelector('.submit-btn');
            submitBtn.disabled = true;

            fetch(`/coupon/update/${id}`, {
                    method: "POST",
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        Toast.fire({
                            icon: 'success',
                            title: result.message,
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Toast.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Something went wrong!',
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Toast.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please check all required fields.',
                    });
                })
                .finally(() => {
                    submitBtn.disabled = false;
                });
        });
    </script>

    <script>
        document.querySelectorAll('.status-switch').forEach(function(btn) {
            btn.addEventListener('change', function() {
                let id = this.getAttribute('data-id');
                let status = this.checked ? 1 : 0;

                fetch("{{ route('coupon.status') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            id: id,
                            status: status
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Toast.fire({
                                icon: 'success',
                                title: status == 1 ? 'Activated Successfully' :
                                    'Deactivated Successfully'
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Something went wrong'
                            });
                        }
                    })
                    .catch(err => {
                        Toast.fire({
                            icon: 'error',
                            title: 'Server Error'
                        });
                    });
            });
        });
    </script>
    <script>
        $(document).on('click', '.couponDeleteBtn', function(e) {
            e.preventDefault();

            let id = $(this).data('id'); // বাটনের data-id থেকে আইডি নিবে
            let row = $(this).closest('tr'); // ডিলিট করার পর এই রো-টি রিমুভ করবে
            let url = "{{ route('coupon.delete', ':id') }}";
            url = url.replace(':id', id);

            // সুইটঅ্যালার্ট কনফার্মেশন
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // অ্যাজাক্স কল
                    fetch(url, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // রিলোড ছাড়াই টেবিল থেকে রো-টি সরিয়ে ফেলবে
                                row.fadeOut(500, function() {
                                    $(this).remove();
                                });

                                // Swal.fire(
                                //     'Deleted!',
                                //     data.message,
                                //     'success'
                                // );
                                Toast.fire({
                                    icon: 'success',
                                    title: data.message,
                                });
                            } else {
                                Swal.fire('Error!', 'Could not delete the item.', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        });
                }
            });
        });
    </script>
@endsection
