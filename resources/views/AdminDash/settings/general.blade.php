@extends('layouts.adminLays.master')
@section('title')
    WEB SETTINGS
@endsection
@section('content')
    <div class="row mb-2">
        <div class="col-lg">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('websettings.webDetails') }}" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">WebSite Name</label>
                            <input type="text" class="form-control" value="{{ $webConfig['web_name']['value'] }}"
                                placeholder="Enter Website Name" name="webName">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Website Description</label>
                            <textarea type="text" class="form-control" name="webDescription">{{ $webConfig['web_description']['value'] }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">WebSite Tags</label>
                            <input type="text" class="form-control" value="{{ $webConfig['web_tags']['value'] }}"
                                placeholder="Enter Website Name" name="webTags">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('websettings.webContact') }}" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Contact Address</label>
                            <input type="text" class="form-control" value="{{ $webConfig['contact_address']['value'] }}"
                                placeholder="Enter Website Name" name="contact_address">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" value="{{ $webConfig['contact_phone']['value'] }}"
                                placeholder="Enter Website Name" name="contact_phone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="text" class="form-control" value="{{ $webConfig['contact_email']['value'] }}"
                                placeholder="Enter Website Name" name="contact_email">
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('websettings.webMeta') }}" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" class="form-control" value="{{ $webConfig['meta_title']['value'] }}"
                                placeholder="Meta Title" name="meta_title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea type="text" class="form-control" placeholder="Meta Description" name="meta_description">{{ $webConfig['meta_description']['value'] }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Tags</label>
                            <input type="text" class="form-control" value="{{ $webConfig['meta_keyword']['value'] }}"
                                placeholder="Meta Tags" name="meta_keyword">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        {{-- === HEADER LOGO (ID 1) === --}}
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h4>Header Logo</h4>
                </div>
                <div class="card-body">
                    <div class="container mt-2">
                        <form action="{{ route('websettings.headerLogo') }}" method="POST" enctype="multipart/form-data"
                            class="settingsUpdateForm">
                            @csrf

                            <input type="file" name="header_logo_image" id="image-input-1" accept="image/*" hidden>

                            <div class="image-upload-box" id="upload-box-1">
                                <span class="plus-icon">+</span>
                                <img class="image-preview" id="image-preview-1"
                                    src="{{ $webConfig['web_logo']['value'] ? asset('adminDash/assets/img/layouts/' . $webConfig['web_logo']['value']) : '#' }}"
                                    alt="Image Preview"
                                    style="{{ $webConfig['web_logo']['value'] ? 'display:block;' : 'display:none;' }}">
                            </div>

                            {{-- NOTE: Change name attribute to "header_logo_image" to be unique --}}
                            @error('header_logo_image')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror

                            <button type="submit" class="btn btn-primary mt-3">Upload Header Logo</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- --- --}}

        {{-- === FOOTER LOGO (ID 2) === --}}
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h4>Footer Logo</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('websettings.footerLogo') }}" method="POST" enctype="multipart/form-data"
                        class="settingsUpdateForm">
                        @csrf

                        <input type="file" name="footer_logo_image" id="image-input-2" accept="image/*" hidden>

                        <div class="image-upload-box" id="upload-box-2">
                            <span class="plus-icon">+</span>
                            <img class="image-preview" id="image-preview-2" src="{{ $webConfig['footer_logo']['value'] ? asset('adminDash/assets/img/layouts/' . $webConfig['footer_logo']['value']) : '#' }}" alt="Image Preview" style="{{ $webConfig['footer_logo']['value'] ? 'display:block;' : 'display:none;' }}">
                        </div>

                        {{-- NOTE: Change name attribute to "footer_logo_image" to be unique --}}
                        @error('footer_logo_image')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary mt-3">Upload Footer Logo</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- --- --}}

        {{-- === FAVICON (ID 3) === --}}
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h4>Favicon</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('websettings.favicon') }}" method="POST" enctype="multipart/form-data"
                        class="settingsUpdateForm">
                        @csrf

                        <input type="file" name="favicon_image" id="image-input-3" accept="image/*" hidden>

                        <div class="image-upload-box" id="upload-box-3">
                            <span class="plus-icon">+</span>
                            <img class="image-preview" id="image-preview-3" src="{{ $webConfig['web_favicon']['value'] ? asset('adminDash/assets/img/layouts/' . $webConfig['web_favicon']['value']) : '#' }}" alt="Image Preview" style="{{ $webConfig['web_favicon']['value'] ? 'display:block;' : 'display:none;' }}">
                        </div>

                        {{-- NOTE: Change name attribute to "favicon_image" to be unique --}}
                        @error('favicon_image')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary mt-3">Upload Favicon</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h3>Google TAG</h3>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">GOOGLE TAG MANAGER ID</label>
                            <input type="text" class="form-control" name="gtagid" placeholder="GTM-XXXXXX">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">GOOGLE Domain Verification</label>
                            <textarea type="text" class="form-control" name="gdomainverify"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h3>FB Pixel</h3>
                </div>
                <div class="card-body">
                    <form action="" method="POST" class="settingsUpdateForm">
                        @csrf
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Facebook Pixel Code</label>
                            <textarea class="form-control" name="gtagid"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Facebook Domain Verification</label>
                            <textarea type="text" class="form-control" name="fbdomainverify"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Facebook Page Iframe</label>
                            <textarea type="text" class="form-control" name="fbiframe"></textarea>
                        </div>
                        @if ($featuresConfig['facebook_api'] == '1')
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Facebook Chat Plugin Code</label>
                                <textarea class="form-control" name="fbchatplugin"></textarea>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg">
            <div class="card">
                <div class="card-header">
                    <h3>Maintainance Mode</h3>
                </div>
                <div class="card-body">
                    <label class="switch">
                        <input class="status-switch" type="checkbox" data-name="maintainance"
                            data-url="{{ route('websettings.maintainance') }}"
                            {{ $webConfig['maintainance']['status'] == '1' ? 'checked' : '' }}>
                        <span class="slider round" title="Click for Deactive">
                        </span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    {{--  --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Function to set up the preview logic for a single element set
            function setupImageUploader(index) {
                const uploadBox = document.getElementById(`upload-box-${index}`);
                const imageInput = document.getElementById(`image-input-${index}`);
                const imagePreview = document.getElementById(`image-preview-${index}`);

                if (!uploadBox || !imageInput || !imagePreview) {
                    console.error(`Missing elements for index ${index}`);
                    return;
                }

                // 1. Make the Box Clickable
                uploadBox.addEventListener('click', function() {
                    imageInput.click();
                });

                // 2. Handle Image Selection and Preview
                imageInput.addEventListener('change', function(event) {
                    const file = event.target.files[0];

                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            imagePreview.src = e.target.result;
                            uploadBox.classList.add('has-image');
                        };
                        reader.readAsDataURL(file);
                    } else {
                        imagePreview.src = "#";
                        uploadBox.classList.remove('has-image');
                    }
                });
            }

            // Initialize the setup for each image field (1, 2, and 3)
            setupImageUploader(1);
            setupImageUploader(2);
            setupImageUploader(3);
        });

        document.getElementById(`image-input-${index}`).addEventListener('change', function() {
            const file = this.files[0];
            const imagePreview = document.getElementById(`image-preview-${index}`);

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    uploadBox.classList.add('has-image');
                }

                reader.readAsDataURL(file);
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // CSRF Token setup for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('.status-switch').on('change', function() {
                const switchElement = $(this);
                const name = switchElement.data('name');
                const url = switchElement.data('url');
                const newStatus = switchElement.is(':checked') ? 1 : 0;

                const actionText = newStatus === 1 ? 'ACTIVATE' : 'DEACTIVATE';
                const confirmColor = newStatus === 1 ? '#dc3545' : '#28a745';

                // --- SweetAlert2 Confirmation ---
                Swal.fire({
                    title: `${actionText} Maintenance Mode?`,
                    text: `Are you sure you want to ${actionText.toLowerCase()} the site?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: confirmColor,
                    cancelButtonColor: '#6c7784',
                    confirmButtonText: `Yes, ${actionText} it!`
                }).then((result) => {
                    if (result.isConfirmed) {
                        // --- AJAX Request ---
                        $.ajax({
                            url: url,
                            method: 'POST',
                            data: {
                                name: name,
                                status: newStatus
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Updated!', response.message, 'success');

                                    // Optional: Update the switch title dynamically
                                    const title = newStatus === 1 ?
                                        'Click to Deactivate' : 'Click to Activate';
                                    switchElement.next('.slider').attr('title', title);
                                } else {
                                    // If the server returns an error but AJAX succeeds
                                    Swal.fire('Error!', 'Could not update status.',
                                        'error');
                                }
                            },
                            error: function(xhr) {
                                // If AJAX fails (e.g., 401 Unauthorized, 404 Not Found)
                                Swal.fire('Error!',
                                    'An error occurred. Check console for details.',
                                    'error');
                                // Revert the switch visually on failure
                                switchElement.prop('checked', !newStatus);
                                console.error(xhr.responseText);
                            }
                        });

                    } else {
                        // User clicked cancel, revert the switch to its original state
                        switchElement.prop('checked', !newStatus);
                    }
                });
            });
        });
    </script>
@endsection
