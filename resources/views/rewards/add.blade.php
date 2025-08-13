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
                        <h4 class="card-title mb-0">เพิ่มรางวัลสินค้า</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">ชื่อรางวัลสินค้า</label>
                                    <input class="form-control" type="text" placeholder="กรุณากรอกชื่อรางวัลสินค้า"
                                        id="name" required>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกชื่อรางวัลสินค้า</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">คะแนน</label>
                                    <input class="form-control" type="text" placeholder="กรุณากรอกคะแนน"
                                        id="redeem_points" required>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกคะแนน</div>
                                    </div>
                                </div>
                            </div>


                            <div class="mb-3">
                                <div class="col-form-label">
                                    <h5><b>รูปสินค้า (รูปเเรกสุด) (1920 * 1080) :<span class="font-danger">*</span> </b></h5>
                                    <input class="form-control" type="file" id="coverfileupload" name="cover[]"
                                        multiple accept=".webp" required>
                                    <div id="coverImagePreview"></div>
                                </div>
                            </div>


                           <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="description_name_title" value="รายละเอียดสินค้า"
                                    data-bs-toggle="collapse" href="#descriptionCollapse" role="button"
                                    aria-expanded="false" aria-controls="descriptionCollapse">
                                <div class="collapse" id="descriptionCollapse">
                                    <textarea name="description_text" id="editor" class="form-control mt-2" placeholder="กรอกรายละเอียดสินค้า..."></textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="desciptionfileupload"
                                        name="desciptionfiles[]" multiple accept=".webp"> -->
                                    <div id="DescriptionImagePreview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="product_conditions_title"
                                            value="เงื่อนไขสินค้า" data-bs-toggle="collapse"
                                            href="#productReturnCollapse" role="button" aria-expanded="false"
                                            aria-controls="productReturnCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="productReturnCollapse">
                                    <textarea name="product_conditions" id="editor2" class="form-control"></textarea>
                                </div>
                            </div>
                        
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


<script>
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

    
</script>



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

    function submit_form(event) {
        event.preventDefault(); // Prevent page reload

        // Gather other form data
        var name = document.getElementById('name').value;
        var redeem_points = document.getElementById('redeem_points').value;
        var description_text = CKEDITOR.instances.editor.getData();
        var product_conditions = CKEDITOR.instances.editor2.getData();


        
        
        // Prepare FormData for submission
        var formData = new FormData();
        formData.append('name', name);
        formData.append('redeem_points', redeem_points);
        formData.append('description_text', description_text);
        formData.append('description_name_title', document.getElementById('description_name_title').value);


        formData.append('product_conditions', product_conditions);
        formData.append('product_conditions_title', document.getElementById('product_conditions_title').value);



        // Append cover images if any
        // for (var i = 0; i < coverimg.length; i++) {
        //     formData.append('coverimg[]', coverimg[i]);
        // }
        if (coverimg.length === 0) {
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: 'กรุณาอัปโหลดรูปภาพ',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
            return false; // หยุดการทำงาน

        } else {
            for (var i = 0; i < coverimg.length; i++) {
                formData.append('coverimg[]', coverimg[i]);
            }
            // ส่ง formData ไปยังเซิร์ฟเวอร์
        }



        // Prepare the URL and CSRF Token for the POST request
        const url = "{{ route('post_rewards_add') }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Send the form data to the server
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
                    showCancelButton: false,
                });
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            })
            .catch(function(error) {
                console.log(error);
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: error.response.data.message, // Display error message from backend
                    icon: 'error',
                    showConfirmButton: false,
                    showCancelButton: false,
                });
            });
    }
</script>
@endsection
