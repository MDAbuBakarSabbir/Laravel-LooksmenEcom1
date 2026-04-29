@extends('layouts.AdminLays.master')
@section('title')
    PERMISSIONS
@endsection
@section('content')
    <style>
        /* সুইচের আসল ডিজাইন */
        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 22px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #2196F3;
        }

        input:checked+.slider:before {
            transform: translateX(18px);
        }

        /* গোল কোণা করার জন্য */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }
    </style>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    Assign Permissions
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Admin Name</label>
                        <input type="email" class="form-control" value="{{ $admin->name }}" disabled>
                    </div>
                    <h3><strong>PERMISSIONS LIST </strong></h3>
                    <form action="" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">View Role</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="1" id="permission_1">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Add Role</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="2" id="permission_2">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Delete Role</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Edit Role</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">View Dashboard</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Create Order</span>
                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Manage Order</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Create Sale</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Manage Sale</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Create Purchase</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Manage Purchase</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Create Product</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Manage Product</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Create Category</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Manage Category</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Manage Accounts</span>
                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Create Credit</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Delete Credit</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Edit Credit</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Create Debit</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">delete debit</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">edit debit</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">create attribute</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage attribute</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">create supplier</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage supplier</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">create and manage slider</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">create and manage merchant</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Manage Product</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">create reseller</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage reseller</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage team</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage users</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage customers</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage reports</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage basic set up</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage admin</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage carieer</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage wholessale</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Return Order</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Shipment Order</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Delivered Order</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;"> manage fund transfer</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage team</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">manage company</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-1">
                                <div
                                    class="d-flex justify-content-between align-items-center border rounded p-2 bg-white shadow-sm">
                                    <span style="font-size: 14px; font-weight: 600;">Packaging Order</span>

                                    <label class="switch mb-0">
                                        <input type="checkbox" name="permissions[]" value="3" id="permission_3">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-center mt-3"><button type="submit"
                                class="btn btn-primary"><!---->Submit
                            </button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
