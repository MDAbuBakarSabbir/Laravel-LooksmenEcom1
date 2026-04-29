@extends('layouts.adminLays.master')
@section('title')
    ADMINS
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Employee List</h3>
            <div class="form-group">
                <input class="form-control input-focus" type="search" name="search" id="search" placeholder="Search With Name,ID,Email,Number">
            </div>
                <a class="btn btn-primary" href="{{route('admin.create')}}">Add</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <th scope="col"><input type="checkbox" name="" id=""></th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                    <th scope="col">Status</th>
                    <th scope="col">Activity</th>
                    <th scope="col">Action</th>
                </thead>
                <tbody>
                    @forelse ($admins as $admin)
                        <tr>
                            <td><input type="checkbox" name="" id=""></td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->role }}</td>
                            <td>
                                <label class="switch">
                                    <input class="status-switch" type="checkbox" data-id="{{ $admin->id }}"
                                        {{ $admin->status == '1' ? 'checked' : '' }}>
                                    <span class="slider round" title="Click to Change Status">
                                    </span>
                                </label>
                            </td>
                            <td>
                                <p class="badge badge-success">Working</p>
                            </td>
                            <td>
                                <a href="{{route('admin.permission',$admin->id)}}" class="btn btn-primary">Permissions</a>
                            </td>
                        </tr>
                    @empty
                        <td colspan="6" class="text-center text-danger">No Color found.</td>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
        });
    </script>

    <script>
        document.querySelectorAll('.status-switch').forEach(function(btn) {
            btn.addEventListener('change', function() {
                let id = this.getAttribute('data-id');
                let status = this.checked ? 1 : 0;

                fetch("{{ route('admin.status') }}", {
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
@endsection
