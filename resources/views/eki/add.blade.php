@php
$GlobalModel = new \App\Models\GlobalModel();

@endphp
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/tagify.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
<link rel="stylesheet" href="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.css" rel="stylesheet" type="text/css" />

<style>
    .image-container {
        display: inline-block;
        text-align: center;
        margin: 10px;
    }

    .preview-image {
        max-width: 200px;
        max-height: 200px;
        margin: 5px;
    }

    .delete-button {
        background-color: #f44336;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 5px;
    }

    .delete-button:hover {
        background-color: #d32f2f;
    }

    .swal2-modal-loading .swal2-popup {
        padding: 0;
    }

    .swal2-modal-loading .swal2-title {
        display: none;
    }

    .bordered-textarea {
        border: 2px solid #000;
        padding: 10px;
        border-radius: 5px;
    }

    /* Popup styles */
    .popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .popup-content {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        width: 80%;
        max-width: 600px;
        margin: auto;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    .close-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 24px;
        cursor: pointer;
    }

    .popup-content h1 {
        text-align: center;
        margin-bottom: 20px;
    }

    .form-with-border {
        border: 1px solid black;
        padding: 15px;
        border-radius: 5px;
    }
</style>

@endsection
@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="add-groupproduct">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="groupproductForm" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">📍 Eki Location</h4>
                    </div>

                <div class="card-body">
                    <!-- SECTION: Location Details -->
                    <h5 class="mb-3 mt-2 border-bottom pb-2">ข้อมูลสถานที่</h5>
                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Location</label>
                        <input class="form-control" type="text" placeholder="กรุณากรอก location" id="eki_name" required>
                        <div class="invalid-feedback text-danger">กรุณากรอก location</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">จังหวัด</label>
                        <input class="form-control" type="text" placeholder="กรุณากรอกจังหวัด" id="eki_province" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกจังหวัด</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ภูมิภาค</label>
                        <input class="form-control" type="text" placeholder="กรุณากรอกภูมิภาค" id="eki_region" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกภูมิภาค</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">หมวดหมู่</label>
                        <input class="form-control" type="text" placeholder="กรุณากรอกหมวดหมู่" id="eki_category" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกหมวดหมู่</div>
                    </div>
                    </div>

                    <!-- SECTION: Coordinates -->
                    <h5 class="mb-3 mt-4 border-bottom pb-2">พิกัด (Coordinates)</h5>
                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">ละติจูด (Latitude)</label>
                        <input class="form-control" type="text" placeholder="กรุณากรอกละติจูด" id="eki_latitude" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกละติจูด</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ลองจิจูด (Longitude)</label>
                        <input class="form-control" type="text" placeholder="กรุณากรอกลองจิจูด" id="eki_longitude" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกลองจิจูด</div>
                    </div>
                    </div>

                    <!-- SECTION: Points -->
                    <h5 class="mb-3 mt-4 border-bottom pb-2">คะแนนสะสม</h5>
                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">คะแนน</label>
                        <input class="form-control" type="text" placeholder="กรุณากรอกคะแนน" id="eki_points" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกคะแนน</div>
                    </div>
                    </div>

                    <!-- SECTION: Images -->
                    <h5 class="mb-3 mt-4 border-bottom pb-2">รูปภาพ</h5>
                    <div class="mb-3">
                    <label class="form-label"><b>รูปสถานที่ (รูปแรกสุด) (1920 x 1080) <span class="text-danger">*</span></b></label>
                    <input class="form-control" type="file" id="coverfileupload" name="cover[]" accept=".webp" multiple required>
                    <div id="coverImagePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                    </div>

                    <div class="mb-3">
                    <label class="form-label"><b>รูป Stamp (1920 x 1080) <span class="text-danger">*</span></b></label>
                    <input class="form-control" type="file" id="coverfileuploadstamp" name="cover[]" accept=".webp" multiple required>
                    <div id="coverImagePreviewStamp" class="d-flex flex-wrap gap-2 mt-2"></div>
                    </div>
                </div>

                <div class="card-footer text-end">
                    <button class="btn btn-primary" type="button" onclick="submit_form(event)">บันทึก</button>
                </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.min.js"></script>
<!-- Plugins JS start-->
<script src="{{ asset('assets/js/editor/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/js/editor/ckeditor/adapters/jquery.js') }}"></script>
<script src="{{ asset('assets/js/slick/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/slick/slick.js') }}"></script>
<script src="{{ asset('assets/js/header-slick.js') }}"></script>
<!-- calendar js-->
<script src="{{ asset('assets/js/dropzone/dropzone.js') }}"></script>
<script src="{{ asset('assets/js/dropzone/dropzone-script.js') }}"></script>
<script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('assets/js/email-app.js') }}"></script>
<script src="{{ asset('assets/js/form-validation-custom.js') }}"></script>
<!-- Plugins JS Ends-->

<!-- calendar js-->
<script src="{{ asset('assets/js/flat-pickr/flatpickr.js') }}"></script>
<script src="{{ asset('assets/js/flat-pickr/custom-flatpickr.js') }}"></script>
<script src="{{ asset('assets/js/select2/tagify.js') }}"></script>
<script src="{{ asset('assets/js/select2/tagify.polyfills.min.js') }}"></script>
<script src="{{ asset('assets/js/select2/intltelinput.min.js') }}"></script>
<script src="{{ asset('assets/js/add-product/select4-custom.js') }}"></script>
<script src="{{ asset('assets/js/custom-add-product.js') }}"></script>
<script src="{{ asset('assets/js/height-equal.js') }}"></script>
<script src="{{ asset('assets/js/tooltip-init.js') }}"></script>

<script>
    CKEDITOR.replace('editor', {
        filebrowserImageBrowseUrl: "{{ route('gallery', ['_token' => csrf_token() ]) }}"
    });

    CKEDITOR.replace('editor2', {
        filebrowserImageBrowseUrl: "{{ route('gallery', ['_token' => csrf_token() ]) }}"
    });
    
</script>

<!-- <script>
    function handleFileUpload(inputId, previewId, imageArray) {
        const input = document.getElementById(inputId);
        const files = input.files;
        const preview = document.getElementById(previewId);

        // Read and display newly added files
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            // Validate file type
            if (file.type === 'image/webp') {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create a preview container for each file
                    const imgContainer = document.createElement('div');
                    imgContainer.classList.add('image-container');

                    const imgElement = document.createElement('img');
                    imgElement.src = event.target.result;
                    imgElement.classList.add('preview-image');
                    imgContainer.appendChild(imgElement);

                    // Unique ID for the file in the array
                    const fileId = Date.now() + i;
                    file.fileId = fileId; // Assign an ID to the file object
                    imageArray.push(file); // Add the file to the array

                    // Create a delete button
                    const deleteButton = document.createElement('button');
                    deleteButton.textContent = 'Delete';
                    deleteButton.classList.add('delete-button');
                    deleteButton.onclick = () => {
                        // Find and remove the file from the array
                        const index = imageArray.findIndex(x => x.fileId === fileId);
                        if (index !== -1) imageArray.splice(index, 1);
                        imgContainer.remove(); // Remove the preview container
                    };
                    imgContainer.appendChild(deleteButton);

                    preview.appendChild(imgContainer);
                };
                reader.readAsDataURL(file);
            } else {
                swal("Error", "Only .webp images are allowed!", "error");
                input.value = ''; // Reset the input
            }
        }
    }

    const coverimg = [];
    document.getElementById('coverfileupload').addEventListener('change', function() {
        handleFileUpload('coverfileupload', 'coverImagePreview', coverimg);
    });

    console.log('coverimg', coverimg);

    
</script> -->




<script>
    function displayCoverFileNames() {
        const input = document.getElementById('picture');
        const previewDiv = document.getElementById('coverImagePreview');
        previewDiv.innerHTML = ''; // ล้างข้อมูลเก่า
        const files = input.files;

        if (files.length > 0) {
            for (let i = 0; i < files.length; i++) {
                previewDiv.innerHTML += `<p>${files[i].name}</p>`;
            }
        } else {
            previewDiv.innerHTML = '<p class="text-danger">กรุณาเลือกไฟล์รูปภาพ</p>';
        }
    }
</script>

<script>
    const coverImages = [];
    const stampImages = [];

    function handleFileUpload(inputId, previewId, imageArray) {
        const input = document.getElementById(inputId);
        const files = input.files;
        const preview = document.getElementById(previewId);

        // Don't clear existing images, append new ones
        // preview.innerHTML = '';
        // imageArray.length = 0;

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (file.type === 'image/webp') {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'position-relative';

                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.className = 'img-thumbnail';
                    img.style.width = '120px';
                    img.style.height = '120px';
                    img.style.objectFit = 'cover';

                    const fileId = Date.now() + i;
                    file.fileId = fileId;
                    imageArray.push(file);

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-sm btn-danger position-absolute top-0 end-0';
                    removeBtn.textContent = 'x';
                    removeBtn.onclick = () => {
                        const index = imageArray.findIndex(f => f.fileId === fileId);
                        if (index !== -1) imageArray.splice(index, 1);
                        wrapper.remove();
                    };

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);
                    preview.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            } else {
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: 'เฉพาะไฟล์ .webp เท่านั้น',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
                input.value = '';
                break;
            }
        }
    }

    document.getElementById('coverfileupload').addEventListener('change', function() {
        handleFileUpload('coverfileupload', 'coverImagePreview', coverImages);
    });

    document.getElementById('coverfileuploadstamp').addEventListener('change', function() {
        handleFileUpload('coverfileuploadstamp', 'coverImagePreviewStamp', stampImages);
    });

    function submit_form(event) {
        event.preventDefault();

        // Validate required fields
        const requiredFields = {
            'eki_name': 'Location',
            'eki_province': 'จังหวัด',
            'eki_region': 'ภูมิภาค',
            'eki_category': 'หมวดหมู่',
            'eki_latitude': 'ละติจูด',
            'eki_longitude': 'ลองจิจูด',
            'eki_points': 'คะแนน'
        };

        for (const [fieldId, fieldName] of Object.entries(requiredFields)) {
            const field = document.getElementById(fieldId);
            if (!field.value.trim()) {
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: `กรุณากรอก${fieldName}`,
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
                field.focus();
                return;
            }
        }

        // Validate images
        if (coverImages.length === 0) {
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: 'กรุณาอัปโหลดรูปสถานที่',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
            return;
        }

        if (stampImages.length === 0) {
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: 'กรุณาอัปโหลดรูป Stamp',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
            return;
        }

        // Prepare FormData
        const formData = new FormData();
        
        // Add text fields
        formData.append('eki_name', document.getElementById('eki_name').value);
        formData.append('eki_province', document.getElementById('eki_province').value);
        formData.append('eki_region', document.getElementById('eki_region').value);
        formData.append('eki_category', document.getElementById('eki_category').value);
        formData.append('eki_latitude', document.getElementById('eki_latitude').value);
        formData.append('eki_longitude', document.getElementById('eki_longitude').value);
        formData.append('eki_points', document.getElementById('eki_points').value);

        // Add images
        coverImages.forEach((file, index) => {
            formData.append('coverimg[]', file);
        });

        stampImages.forEach((file, index) => {
            formData.append('stampimg[]', file);
        });

        // Show loading state
        Swal.fire({
            title: 'กำลังบันทึกข้อมูล',
            text: 'กรุณารอสักครู่...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Send the form data to the server
        const url = "{{ route('post_eki_add') }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        axios.post(url, formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
                'X-CSRF-TOKEN': csrfToken,
            },
        })
        .then(function(response) {
            Swal.fire({
                title: 'บันทึกข้อมูลสำเร็จ',
                icon: 'success',
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.location.reload();
            });
        })
        .catch(function(error) {
            console.error(error);
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: error.response?.data?.message || 'เกิดข้อผิดพลาดในการบันทึกข้อมูล',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
        });
    }
</script>

@endsection
