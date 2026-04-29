<div class="card mb-3">
    <div class="card-body">
        <div class="row justify-content-between">
            <div class="mb -2 col-lg-3">
                <a href="{{ route('admin.order-create') }}" class="btn btn-primary"><span style="height: 10px">+</span> Add
                    Order</a>
            </div>
            <div class="col-lg-3">
                <div class="input-group mb-3">
                    <input id="orderSearch" name="search" type="search" class="form-control"
                        placeholder="Search with invoice id or Customer phone">
                    <div class="input-group-prepend">
                        <button class="btn btn-primary" type="button">search</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 d-flex justify-content-center">
                <div class="datePicker">
                    <input class="mr-3" type="date" name="from_date" id="from_date">
                    <input type="date" name="to_date" id="to_date">
                </div>
            </div>
            <div class="col-lg-3 d-flex justify-content-center">
                <div class="select">
                    <select class="form-control daysFilter">
                        <option value="">Filter by Days</option>
                        <option value="today">Today</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="7days">Last 7 days</option>
                        <option value="30days">Last 30 days</option>
                        <option value="this_year">This Year</option>
                        <option value="last_year">Last Year</option>
                    </select>

                </div>
            </div>
            <div class="col-lg-3">
                <select id="bulkStatus" class="form-select w-25 mb-2">
                    <option value="">Bulk Action</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="packaging">Packaging</option>
                    <option value="cancel">Cancel</option>
                </select>

                <button class="btn btn-danger btn-sm" id="bulkUpdateBtn">
                    Apply
                </button>

            </div>
            <div class="col-lg-3">
                <div class="select">
                    <select class="form-control" aria-label="Default select example">
                        <option selected>Filter by Admins</option>
                        <option value="1">Today</option>
                        <option value="2">Yesterday</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
