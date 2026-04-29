@extends('layouts.adminLays.master')
@section('title')
    SLIDER
@endsection
@section('content')
    <style>
        .image-upload-box {
            width: 300px;
            height: 130px;
            border: 2px dashed #ccc;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            background-size: cover;
            background-position: center;
            margin-right: 10px;
        }

        .image-upload-box i {
            font-size: 40px;
            color: #bbb;
        }

        .remove-img-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            background: red;
            color: #fff;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
    <div class="row">
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h3>Slider</h3>
                    <a id="addSlider" href="javascript:void(0)" class="btn btn-primary">+ADD</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <th scope=""><input type="checkbox" name="" id=""></th>
                                <th>Image</th>
                                <th>URL</th>
                                <th>Status</th>
                                <th>Action</th>
                            </thead>
                            <tbody id="sliderTableBody">
                                @forelse ($sliders as $slider)
                                    <tr>
                                        <td><input type="checkbox" name="" id=""></td>
                                        <td>
                                            <img height="100px"
                                                src="{{ asset('adminDash/uploads/slider&banner') }}/{{ $slider->image }}"
                                                alt="">
                                        </td>
                                        <td>{{ $slider->url }}</td>
                                        <td>
                                            <label class="switch">
                                                <input class="status-switch" type="checkbox" data-id="{{ $slider->id }}"
                                                    {{ $slider->status == '1' ? 'checked' : '' }}>
                                                <span class="slider round" title="Click to change status">
                                                </span>
                                            </label>
                                        </td>
                                        <td>
                                            <a class="mr-2" href="{{ route('slider.edit', $slider->id) }}"><img
                                                    style="height: 20px"
                                                    src="{{ asset('adminDash/assets/img/layouts/edit.png') }}"
                                                    alt=""></a>
                                            <a href="{{ route('slider.destroy', $slider->id) }}"><img style="height: 20px"
                                                    src="{{ asset('adminDash/assets/img/layouts/delete.png') }}"
                                                    alt=""></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-danger">Slider Not Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div id="sliderModal" class="modal">
            <div class="modal-content">
                <h3 style="margin-bottom:15px;">Add Slider</h3>
                <form id="addSliderForm">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Slider Images&nbsp;(1687x656&nbsp;px)<span class="text-danger">*</span></label>
                        <div class="d-flex flex-wrap" id="image-preview-area">
                            <div class="image-upload-box" onclick="document.getElementById('image-input').click()">
                                <i class="fa fa-plus"></i>
                            </div>
                        </div>
                        <input type="file" id="image-input" class="d-none" name="image">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Link</label>
                        <input type="text" class="form-control" name="url">
                    </div>

                    <button type="submit" class="btn btn-success submit-btn">Submit</button>
                    <button type="button" class="btn btn-danger cancel-btn" id="cancelBtn">Cancel</button>
                </form>
            </div>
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

                fetch("{{ route('slider.status') }}", {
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
        const sliderModal = document.getElementById('sliderModal');
        const addSliderBtn = document.getElementById('addSlider');
        const cancelBtn = document.getElementById('cancelBtn');

        addSliderBtn.onclick = function() {
            sliderModal.classList.add('show');
        }

        cancelBtn.onclick = function() {
            sliderModal.classList.remove('show');
            const form = document.getElementById('addSliderForm');
            const uploadBox = document.querySelector('.image-upload-box');
            uploadBox.innerHTML = '<i class="fa fa-plus"></i>';
            uploadBox.style.border = "2px dashed #ccc";
            form.reset();
        }

        window.addEventListener('click', function(event) {
            if (event.target === sliderModal) {
                sliderModal.classList.remove('show');
            }
        });
        document.getElementById('addSliderForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let submitBtn = this.querySelector('.submit-btn');
            submitBtn.disabled = true;

            fetch("{{ route('slider.store') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        let slider = result.data;

                        let tableBody = document.getElementById('sliderTableBody');
                        let newRow = `
                                        <tr>
                                            <td><input type="checkbox"></td>
                                            <td><img height="100px" src="{{ asset('adminDash/uploads/slider&banner') }}/${slider.image}" alt=""></td>
                                            <td>${slider.url}</td>
                                            <td>
                                                <label class="switch">
                                                    <input class="status-switch" type="checkbox" data-id="${slider.id}" checked>
                                                    <span class="slider round"></span>
                                                </label>
                                            </td>
                                            <td>
                                                <a class="mr-3" href="/admin/sliders/edit/${slider.id}">
                                                    <img style="height: 20px" src="{{ asset('adminDash') }}/assets/img/layouts/edit.png">
                                                </a>
                                                <a class="pageDeleteBtn" data-id="${slider.id}" href="javascript:void(0)">
                                                    <img style="height: 20px" src="{{ asset('adminDash') }}/assets/img/layouts/delete.png">
                                                </a>
                                            </td>
                                        </tr>
                                    `;

                        tableBody.insertAdjacentHTML('afterbegin', newRow);

                        // ৩. ফর্ম রিসেট ও মোডাল বন্ধ
                        document.getElementById('addSliderForm').reset();
                        document.getElementById('sliderModal').classList.remove('show');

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

        document.getElementById('image-input').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const uploadBox = document.querySelector('.image-upload-box');

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    // বক্সের ভেতরের কন্টেন্ট (প্লাস আইকন) মুছে ফেলে ইমেজ ট্যাগ বসিয়ে দিবে
                    uploadBox.innerHTML =
                        `<img src="${e.target.result}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">`;

                    // বর্ডার বা স্টাইল পরিবর্তন করতে চাইলে এখানে করতে পারেন
                    uploadBox.style.border = "none";
                }

                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
