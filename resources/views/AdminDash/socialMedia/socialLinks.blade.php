@extends('layouts.AdminLays.master')
@section('title')
    SOCIAL MEDIA
@endsection
@section('content')
    <style>
        /* মূল পিকারের কন্টেইনার */
        #icon-picker-container {
            width: 100%;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            position: relative;
        }

        /* সার্চ ইনপুট স্টাইল */
        #icon-search {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* আইকন গ্রিড ভিউ */
        #icon-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            /* ৬টি কলামে আইকন দেখাবে */
            gap: 5px;
            /* আইকনগুলোর মাঝে দূরত্ব */
            max-height: 250px;
            /* উচ্চতা স্থির, যাতে স্ক্রল করা যায় */
            overflow-y: auto;
            padding: 5px;
            border: 1px solid #eee;
            border-radius: 4px;
        }

        /* একক আইকনের স্টাইল */
        .icon-item {
            text-align: center;
            padding: 8px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.2s;
            line-height: 1;
            /* অপ্রয়োজনীয় স্পেস কমানোর জন্য */
        }

        .icon-item:hover {
            background-color: #f0f0f0;
        }

        /* আইকন সাইজ */
        .icon-item i {
            font-size: 1.5em;
            /* আইকনগুলো বড় দেখাবে */
            color: #333;
        }
    </style>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h3>Social Media Links</h3>
                    <button id="addSocialMedia" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</button>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead class="thead-dark">
                            <tr>
                                <th><input type="checkbox" name="" id=""></th>
                                <th>Socal Media</th>
                                <th>Socal Media Link</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="socialLinkTableBody">
                            @forelse ($socialLinks as $socialLink)
                                <tr>
                                    <td><input type="checkbox" name="" id=""></td>
                                    <td><i class="fa-brands {{ $socialLink->social_icon }} fa-2x"></i></td>
                                    <td>{{ $socialLink->social_link }}</td>
                                    <td><label class="switch">
                                            <input class="socialstatus-switch" type="checkbox"
                                                data-id="{{ $socialLink->id }}"
                                                {{ $socialLink->status == '1' ? 'checked' : '' }}>
                                            <span class="slider round" title="Click to change status">
                                            </span>
                                        </label>
                                    </td>
                                    <td>
                                        <a title="Edit" href="{{ route('social.edit') }}" class="mr-2"><img
                                                style="height: 25px"
                                                src="{{ asset('adminDash/assets/img/layouts/edit.png') }}"
                                                alt=""></a>
                                        <a title="Delete" href="javascript:void(0)" data-id="{{ $socialLink->id }}"
                                            class="dataDeleteBtn"><img style="height: 25px"
                                                src="{{ asset('adminDash/assets/img/layouts/delete.png') }}"
                                                alt=""></a>

                                    </td>
                                </tr>

                            @empty
                                <td colspan="5" class="text-center text-danger">No Social Media Link Found</td>
                            @endforelse
                        </tbody>
                    </table>
                    <div id="socialMediaFormModal" class="modal">
                        <div class="modal-content">
                            <h3 style="margin-bottom:15px;">Add Social Media</h3>
                            <form id="social-form" action="{{ route('social.store') }}" method="POST">
                                @csrf
                                <label>Social Media Icon</label>
                                <input type="text" id="selected-icon" placeholder="Selected Icon will show here"
                                    name="social_icon" required readonly>
                                <div id="icon-picker-container" class="mb-2">
                                    <input type="text" id="icon-search" placeholder="Search Icon...">
                                    <div id="icon-grid">
                                    </div>
                                </div>
                                <label>Social Media Link</label>
                                <input type="text" name="social_link" placeholder="Enter Social Media Link" required>

                                <button type="submit" class="btn btn-success submit-btn">Submit</button>
                                <button type="button" class="btn btn-danger cancel-btn" id="cancelBtn">Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.dataDeleteBtn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const socialId = this.dataset.id;
                    // const deleteUrl = form.getAttribute('href');
                    const deleteUrl = `/admin/socialmedia/destroy/${socialId}`;

                    // 2. SweetAlert2 কনফার্মেশন পপআপ দেখানো
                    Swal.fire({
                        title: 'Are You Sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, Delete!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch(deleteUrl, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector(
                                            'meta[name="csrf-token"]').getAttribute(
                                            'content')
                                    },
                                })
                                .then(response => {

                                    if (!response.ok) {
                                        throw new Error(
                                            'নেটওয়ার্ক রেসপন্স ঠিক ছিল না');
                                    }
                                    return response
                                        .json();
                                })
                                .then(data => {

                                    if (data
                                        .success) {

                                        Toast.fire({
                                            icon: 'success',
                                            title: 'Social Media Delete successfull'
                                        });

                                        const parentRow = button.closest(
                                            'tr');
                                        if (parentRow) {
                                            parentRow.remove();
                                        } else {
                                            window.location.reload();
                                        }


                                    } else {
                                        Swal.fire(
                                            'ব্যর্থ!',
                                            data.message ||
                                            'ডিলিট করা সম্ভব হয়নি।',
                                            'error'
                                        );
                                    }
                                })
                                .catch(error => {
                                    // 5. AJAX বা নেটওয়ার্কের ত্রুটি হলে
                                    console.error('ডিলিট অপারেশনে একটি ত্রুটি হয়েছে:',
                                        error);
                                    Swal.fire(
                                        'ত্রুটি!',
                                        'ডিলিট করার সময় নেটওয়ার্ক সমস্যা হয়েছে।',
                                        'error'
                                    );
                                });
                        }
                    });
                });
            });
        });
    </script>
    <script>

        const allFontAwesomeIcons = [
            "fa-facebook",
            "fa-twitter",
            "fa-instagram",
            "fa-linkedin",
            "fa-youtube",
            "fa-whatsapp",
            "fa-github",
            "fa-google",
            "fa-pinterest",
            "fa-snapchat",
            "fa-tiktok",
            "fa-discord",
            "fa-telegram",
            "fa-reddit",
            "fa-viber",
        ];

        const iconGrid = document.getElementById('icon-grid');
        const searchInput = document.getElementById('icon-search');
        const selectedIconInput = document.getElementById('selected-icon');
        const pickerContainer = document.getElementById('icon-picker-container');


        function displayIcons(icons) {
            iconGrid.innerHTML = ''; // গ্রিড খালি করা

            icons.forEach(iconName => {
                const iconItem = document.createElement('div');
                iconItem.classList.add('icon-item');

                // i ট্যাগ ব্যবহার করে আইকনটি দেখানো
                iconItem.innerHTML = `<i class="fa-brands ${iconName}"></i>`;

                // আইকনে ক্লিক ইভেন্ট
                iconItem.addEventListener('click', () => {
                    handleIconSelection(iconName);
                });

                iconGrid.appendChild(iconItem);
            });
        }

        /**
         * আইকন সিলেক্ট হলে কী হবে
         * @param {string} iconName - সিলেক্ট করা আইকন ক্লাস
         */
        function handleIconSelection(iconName) {
            selectedIconInput.value = iconName; // ইনপুট ফিল্ডে নাম সেট করা
            console.log(`সিলেক্ট করা হয়েছে: ${iconName}`);
        }

        // ১. পেজ লোড হওয়ার সাথে সাথে সব আইকন দেখান
        displayIcons(allFontAwesomeIcons);

        // ২. সার্চ ফাংশনালিটি
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();

            // সার্চ টার্ম অনুযায়ী আইকন তালিকা ফিল্টার করা
            const filteredIcons = allFontAwesomeIcons.filter(iconName =>
                iconName.includes(searchTerm)
            );

            displayIcons(filteredIcons); // ফিল্টার করা আইকনগুলো ডিসপ্লে করা
        });





        // document.addEventListener('DOMContentLoaded', function() {
        //     const form = document.getElementById('social-form');

        //     if (form) {
        //         form.addEventListener('submit', async function(event) {
        //             event.preventDefault();

        //             // সাবমিট বাটনে লোডিং স্টেট যোগ করা যেতে পারে
        //             const submitButton = form.querySelector('.submit-btn');
        //             submitButton.disabled = true;
        //             submitButton.textContent = 'Submitting...'; // লোডিং টেক্সট

        //             const formData = new FormData(form);
        //             const url = form.getAttribute('action');

        //             try {
        //                 // ফর্ম ডেটা সার্ভারে পোস্ট করা
        //                 const response = await fetch(url, {
        //                     method: 'POST',
        //                     body: formData,
        //                 });

        //                 // সার্ভার রেসপন্স চেক করা
        //                 if (response.ok) {
        //                     const result = await response.json();

        //                     // সফল হলে SweetAlert দেখানো
        //                     await Swal.fire({
        //                         icon: 'success',
        //                         title: 'Success!',
        //                         text: result.message || 'Social media link added successfully!',
        //                         showConfirmButton: false,
        //                         timer: 2000 // ২ সেকেন্ড পরে অটোমেটিক বন্ধ
        //                     });

        //                     // ফর্ম রিসেট করা
        //                     form.reset();

        //                 } else {
        //                     // যদি সার্ভার 4xx বা 5xx ত্রুটি দেয়
        //                     const error = await response.json();
        //                     let titleText = 'Submission Failed!';
        //                     let errorHtml = '';

        //                     if (error.errors) {
        //                         // Laravel Validation Error হ্যান্ডেল করা এবং HTML লিস্ট তৈরি করা
        //                         titleText = 'Validation Failed!';
        //                         errorHtml = '<ul>';
        //                         for (const field in error.errors) {
        //                             error.errors[field].forEach(message => {
        //                                 errorHtml += `<li>${message}</li>`;
        //                             });
        //                         }
        //                         errorHtml += '</ul>';

        //                     } else if (error.message) {
        //                         errorHtml = error.message;
        //                     }

        //                     // ব্যর্থ হলে SweetAlert দেখানো
        //                     await Swal.fire({
        //                         icon: 'error',
        //                         title: titleText,
        //                         html: errorHtml || 'An unknown error occurred.',
        //                     });
        //                 }
        //             } catch (error) {
        //                 // নেটওয়ার্ক বা অন্য কোনো অপ্রত্যাশিত ত্রুটি হ্যান্ডেল করা
        //                 console.error('Network or unexpected error:', error);
        //                 await Swal.fire({
        //                     icon: 'error',
        //                     title: 'Error!',
        //                     text: 'An unexpected network error occurred. Please try again.',
        //                 });
        //             } finally {
        //                 // সাবমিট বাটনকে আবার স্বাভাবিক অবস্থায় ফিরিয়ে আনা
        //                 submitButton.disabled = false;
        //                 submitButton.textContent = 'Submit';
        //             }
        //         });
        //     }
        // });
    </script>
    <script>
        // --------- CITY MODAL ----------
        const socialMediaFormModal = document.getElementById('socialMediaFormModal');
        const addSocialMedia = document.getElementById('addSocialMedia');
        const cancelCityBtn = document.getElementById('cancelBtn');

        addSocialMedia.onclick = function() {
            socialMediaFormModal.classList.add('show');
        }

        cancelCityBtn.onclick = function() {
            socialMediaFormModal.classList.remove('show');
        }

        window.addEventListener('click', function(event) {
            if (event.target === socialMediaFormModal) {
                socialMediaFormModal.classList.remove('show');
            }
        });

        document.getElementById('social-form').addEventListener('submit', function(e) {
            e.preventDefault(); // পেজ রিলোড আটকাবে

            let formData = new FormData(this);
            let submitBtn = this.querySelector('.submit-btn');
            let currentForm = this;
            submitBtn.disabled = true; // ডাবল ক্লিক আটকানোর জন্য
            submitBtn.textContent = 'Submitting...';

            fetch("{{ route('social.store') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        let socialLink = result.data;

                        let tableBody = document.getElementById('socialLinkTableBody');
                        let newRow =
                            `
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><i class="fa-brands ${socialLink.social_icon}"></i></td>
                            <td>${socialLink.social_link}</td>
                            <td>
                                <label class="switch">
                                    <input class="status-switch" type="checkbox" data-id="${socialLink.id}" checked>
                                    <span class="slider round"></span>
                                </label>
                            </td>
                            <td>
                                <a class="mr-3" href="/admin/pages/edit/${socialLink.id}">
                                    <img style="height: 20px" src="{{ asset('adminDash') }}/assets/img/layouts/edit.png">
                                </a>
                                <a class="pageDeleteBtn" data-id="${socialLink.id}" href="javascript:void(0)">
                                    <img style="height: 20px" src="{{ asset('adminDash') }}/assets/img/layouts/delete.png">
                                </a>
                            </td>
                        </tr>
                    `;

                        // ২. টেবিলের একদম উপরে নতুন ডেটা যোগ করা
                        tableBody.insertAdjacentHTML('afterbegin', newRow);
                        currentForm.reset();
                        // ৩. ফর্ম রিসেট ও মোডাল বন্ধ
                        // document.getElementById('socialLinkTableBody');
                        document.getElementById('socialMediaFormModal').classList.remove('show');

                        // ৪. সাকসেস এলার্ট
                        if (typeof Toast !== "undefined") {
                            Toast.fire({
                                icon: 'success',
                                title: result.message || 'Saved successfully',
                            });
                        } else {
                            Swal.fire('Success!', result.message, 'success');
                        }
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
        document.querySelectorAll('.socialstatus-switch').forEach(function(btn) {
            btn.addEventListener('change', function() {
                let id = this.getAttribute('data-id');
                let status = this.checked ? 1 : 0;

                fetch("{{ route('social.status') }}", {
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
@section('script')
@endsection
