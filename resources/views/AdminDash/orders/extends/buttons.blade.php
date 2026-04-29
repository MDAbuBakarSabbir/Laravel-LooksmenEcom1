@php
    $currentStatus = $order->delivery_status;
@endphp
@if ($currentStatus == 'pending')
    <li><button class="dropdown-item status-update-btn btn-success" data-id="{{ $order->id }}"
            data-status="approved">Approved</button>
    <li><button class="dropdown-item status-update-btn btn-info" data-id="{{ $order->id }}"
            data-status="hold">Hold</button></li>
    </li>
    <li><button class="dropdown-item status-update-btn btn-warning" data-id="{{ $order->id }}"
            data-status="packaging">Packaging</button>
    </li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a class="text-dark"
                href="{{ route('admin.order-edit', $order->id) }}">Edit</a></button></li>
    <li><button class="dropdown-item status-update-btn btn-danger" data-id="{{ $order->id }}"
            data-status="cancel">Cancel</button></li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a class="text-dark"
                href="{{ route('admin.order-show', $order->id) }}">View</a></button></li>


    {{-- PENDING স্ট্যাটাস হলে: new, approved, packaging, edit, cancel --}}
@elseif ($currentStatus == 'hold')
    <li><button class="dropdown-item status-update-btn btn-secondary" data-id="{{ $order->id }}"
            data-status="pending">Pending</button></li>
    <li><button class="dropdown-item status-update-btn btn-success" data-id="{{ $order->id }}"
            data-status="approved">Approved</button></li>
    <li><button class="dropdown-item status-update-btn btn-warning" data-id="{{ $order->id }}"
            data-status="packaging">Packaging</button></li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a
                href="{{ route('admin.order-edit', $order->id) }}" class="text-dark">Edit</a></button></li>
    <li><button class="dropdown-item status-update-btn btn-danger" data-id="{{ $order->id }}"
            data-status="cancel">Cancel</button></li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a class="text-dark"
                href="{{ route('admin.order-show', $order->id) }}">View</a></button></li>

    {{-- APPROVED স্ট্যাটাস হলে: pending, packaging, edit, cancel --}}
@elseif ($currentStatus == 'approved')
    <li><button class="dropdown-item status-update-btn btn-warning" data-id="{{ $order->id }}"
            data-status="packaging">Packaging</button>
    </li>
    <li><button class="dropdown-item status-update-btn btn-info" data-id="{{ $order->id }}"
            data-status="pending">Pending</button></li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a class="text-dark"
                href="{{ route('admin.order-edit', $order->id) }}">Edit</a></button></li>
    <li><button class="dropdown-item status-update-btn btn-danger" data-id="{{ $order->id }}"
            data-status="cancel">Cancel</button></li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a class="text-dark"
                href="{{ route('admin.order-show', $order->id) }}">View</a></button></li>

    {{-- PACKAGING স্ট্যাটাস হলে: pending, incourier, edit, cancel --}}
@elseif ($currentStatus == 'packaging')
    <li><button class="dropdown-item status-update-btn btn-primary" data-id="{{ $order->id }}"
            data-status="incourier">In Courier</button>
    </li>
    <li><button class="dropdown-item status-update-btn btn-info" data-id="{{ $order->id }}"
            data-status="pending">Pending</button></li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a class="text-dark"
                href="{{ route('admin.order-edit', $order->id) }}">Edit</a></button></li>
    <li><button class="dropdown-item status-update-btn btn-danger" data-id="{{ $order->id }}"
            data-status="cancel">Cancel</button></li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a class="text-dark"
                href="{{ route('admin.order-show', $order->id) }}">View</a></button></li>

    {{-- CANCEL স্ট্যাটাস হলে: pending, incourier, edit, packaging --}}
@elseif ($currentStatus == 'cancel')
    <li><button class="dropdown-item status-update-btn btn-info" data-id="{{ $order->id }}"
            data-status="pending">Pending</button></li>
    <li><button class="dropdown-item status-update-btn btn-primary" data-id="{{ $order->id }}"
            data-status="incourier">In Courier</button>
    </li>
    <li><button class="dropdown-item status-edit-btn btn-secondary"><a href=""
                class="text-dark">Edit</a></button></li>
    <li><button class="dropdown-item status-update-btn btn-warning" data-id="{{ $order->id }}"
            data-status="packaging">Packaging</button>
    </li>
    <li><button class="dropdown-item status-edit-btn"><a class="btn-secondary" class="text-dark"
                href="{{ route('admin.order-show', $order->id) }}">View</a></button></li>
@endif
