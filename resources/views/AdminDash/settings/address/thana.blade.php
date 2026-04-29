<table class="table">
    <thead class="thead-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Thana Name</th>
            <th scope="col">District Name</th>
            <th scope="col">Status</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($thanas as $thana)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $thana->name }}</td>
                <td>{{ $thana->district->name }}</td>
                <td>
                    <label class="switch">
                        <input class="Thanastatus-switch" type="checkbox" data-id="{{ $thana->id }}"
                            {{ $thana->status == '1' ? 'checked' : '' }}>
                        <span class="slider round" title="Click to change status">
                        </span>
                    </label>
                </td>
                <td>
                    <a class="mr-2 text-primary" href="javascript:void(0)"><i class="fa-solid fa-pen-to-square"></i></a>
                    <button style="border: navy; background-color: white;" class="text-danger" href=""><i
                            class="fa-solid fa-trash"></i></button>
                </td>
            </tr>
        @empty
        @endforelse

    </tbody>
</table>
<div class="mt-2">
    {{ $thanas->appends(['thana_page' => request('thana_page')])->links() }}
</div>


<script>
        document.querySelectorAll('.Thanastatus-switch').forEach(function(btn) {
            btn.addEventListener('change', function() {
                let id = this.getAttribute('data-id');
                let status = this.checked ? 1 : 0;

                fetch("{{ route('thana.status') }}", {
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
