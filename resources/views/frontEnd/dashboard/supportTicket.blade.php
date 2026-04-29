@extends('layouts.frontEnd.master')
@section('title')
    SUPPORT TICKET
@endsection
@section('content')
    <section class="py-5">
        <div class="container">
            <div class="d-flex align-items-start">

                @include('frontEnd.dashboard.partials.usersideNav')

                <div class="aiz-user-panel">
                    <div class="aiz-titlebar mt-2 mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h1 class="h3">Purchase History</h1>
                            </div>
                        </div>
                    </div>
                    <div class="row gutters-10">
                        <div class="col-lg">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Support</h3>
                                    <a onclick="createSupport()" href="javascript:void(0)"
                                        class="btn btn-primary">Create</a>
                                </div>
                                <div class="card-body">
                                    <div class="table responsive">
                                        <table class="table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Ticket ID</th>
                                                    <th>Status</th>
                                                    <th>Subject</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td><span class="badge badge-success"></span>On-going</td>
                                                    <td>Payment</td>
                                                    <td>14 January 2026</td>
                                                    <td>Chat</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row gutters-10">
                        <div class="col-lg">
                            <div class="card">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="modal fade" id="SupportTicketModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_title">Create Support Ticket</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="supportTicketForm" method="POST" action="">
                        @csrf
                        <div id="method_field"></div>
                        <div class="row">
                            <div class="col-md-2"><label>Subject</label></div>
                            <div class="col-md-10">
                                <input class="form-control mb-3" name="subject">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2"><label>Description</label></div>
                            <div class="col-md-10">
                                <textarea class="form-control mb-3" name="description" required></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-light mr-3" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function createSupport() {
            $('#supportTicketForm').attr('action', "{{ route('addresses.store') }}");

            $('#SupportTicketModal').modal('show');
        }
    </script>
@endsection
