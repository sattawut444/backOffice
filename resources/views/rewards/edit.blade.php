@php
$GlobalModel = new \App\Models\GlobalModel();

@endphp
@extends('layouts')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/tagify.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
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
    .product-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .product-card {
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        cursor: move;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .product-card.dragging {
        opacity: 0.5;
        transform: scale(0.98);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .product-card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .product-card .drag-handle {
        font-size: 20px;
        color: #6c757d;
        cursor: grab;
        padding: 5px;
    }

    .product-card .product-select-container,
    .product-card .tags-container {
        flex: 1;
        min-width: 200px;
    }

    .product-card .form-label {
        margin-bottom: 5px;
        font-weight: 500;
        color: #343a40;
    }

    .product-card .form-select,
    .product-card .form-control {
        border-radius: 6px;
    }

    .product-card .remove-btn {
        background-color: #dc3545;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        color: white;
        font-size: 14px;
        transition: background-color 0.2s;
    }

    .product-card .remove-btn:hover {
        background-color: #c82333;
    }

    @media (max-width: 768px) {
        .product-card {
            flex-direction: column;
            align-items: stretch;
        }

        .product-card .product-select-container,
        .product-card .tags-container {
            min-width: 100%;
        }
    }
  /* ปรับแต่ง Tagify container */
/* ปรับแต่ง Tagify container */
.tagify {
    border: 1px solid #ced4da;
    border-radius: 6px;
    padding: 4px;
    background-color: #fff;
    min-height: 38px;
    font-size: 0.875rem;
    display: flex; /* ใช้ flex เพื่อควบคุมการจัดวาง */
    flex-direction: column; /* จัดเรียง tags ในแนวตั้ง */
    gap: 4px; /* ระยะห่างระหว่าง tags */
}

/* ปรับแต่งแต่ละ tag */
.tagify__tag {
    background-color: #fff;
    color: #333;
    border: 1px solid #ced4da;
    border-radius: 4px;
    margin: 0; /* ลบ margin เพื่อให้ควบคุมด้วย gap ของ container */
    padding: 2px 6px;
    font-size: 0.85rem;
    display: inline-flex; /* รักษาการจัดวางภายใน tag */
    align-items: center;
    line-height: normal;
    width: fit-content; /* ปรับความกว้างให้พอดีกับเนื้อหา */
}

/* ปรับปุ่มลบใน tag */
.tagify__tag__removeBtn {
    color: #dc3545;
    margin-left: 4px;
    opacity: 0.8;
}

.tagify__tag__removeBtn:hover {
    opacity: 1;
}

/* สไตล์เมื่อ hover */
.tagify__tag:hover {
    background-color: #f8f9fa;
}

/* สไตล์ input ภายใน Tagify */
.tagify__input {
    color: #333;
    margin-top: 4px; /* ระยะห่างสำหรับ input */
}

/* สไตล์เมื่อโฟกัส */
.tagify:focus-within {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* ปรับแต่งสำหรับหน้าจอเล็ก */
@media (max-width: 576px) {
    .tagify {
        font-size: 0.8rem;
    }
    .tagify__tag {
        font-size: 0.75rem;
        padding: 1px 4px;
    }
}
    

    
    
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="add-groupproduct">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="groupproductForm" novalidate>
                    <input type="hidden" id="rewards_id" value="{{ $rewards->rewards_id }}">
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไขรางวัลสินค้า</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">ชื่อรางวัลสินค้า</label>
                                    <input class="form-control" type="text" value="{{ $rewards->name }}" placeholder="กรุณากรอกรางวัลสินค้า"
                                        id="name" required>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกรางวัลสินค้า</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">คะแนน</label>
                                    <input class="form-control" type="text" value="{{ $rewards->redeem_points }}" placeholder="กรุณากรอกคะแนน"
                                        id="redeem_points" required>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกคะแนน</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="col-form-label">
                                    <h5><b>รูปสินค้า (รูปเเรกสุด) (1920 * 1080): </b></h5>
                                    <input class="form-control" type="file" id="coverfileupload" name="cover[]"
                                        multiple accept=".webp">
                                    <div id="coverImagePreview" class="description-images">
                                        @foreach ($rewards_img as $item)
                                        <?php
                                        $count = 1;
                                        ?>
                                        <div class="image-container" data-id="{{ $item->rewards_img_id }}">
                                            <img class="preview-image" src="{{ asset($item->url_img) }}" />
                                            <div class="image-actions">
                                                <!-- Radio Button -->
                                                <label>
                                                    <input type="radio" name="selected_image"
                                                        value="{{ $item->rewards_img_id }}"
                                                        @if ($item->status_pic == 1) checked @endif
                                                    onclick="updateSelectedImage({{ $item->rewards_img_id }})" />
                                                </label>
                                                <!-- Delete Button -->
                                                <button class="delete-button" data-section="cover"
                                                    data-id="{{ $item->rewards_img_id }}">Delete</button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                           

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="description_name_title" value="รายละเอียดสินค้า" value="{{$rewards->description_name_title}}"
                                    data-bs-toggle="collapse" href="#descriptionCollapse" role="button"
                                    aria-expanded="false" aria-controls="descriptionCollapse">
                                <div class="collapse" id="descriptionCollapse">
                                    <textarea name="description_text" id="editor" class="form-control mt-2" placeholder="กรอกรายละเอียดสินค้า...">{{$rewards->description_name}}</textarea>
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
                                            value="เงื่อนไขคืนสินค้า" value="{{$rewards->product_conditions_title}}" data-bs-toggle="collapse"
                                            href="#productReturnCollapse" role="button" aria-expanded="false"
                                            aria-controls="productReturnCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="productReturnCollapse">
                                    <textarea name="product_conditions" id="editor2" class="form-control">{{$rewards->product_conditions}}</textarea>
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
<!-- Tagify CSS -->
<link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" />

<!-- Tagify JS -->
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">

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

    // ✅ 3️⃣ เชื่อมต่อฟังก์ชันกับ input file
    const coverimg = [];
    document.getElementById('coverfileupload').addEventListener('change', function() {
        handleFileUpload('coverfileupload', 'coverImagePreview', coverimg);
    });

    let deletedCoverImageIds = [];

    document.addEventListener('DOMContentLoaded', function() {
        document.body.addEventListener('click', function(e) {
            if (e.target && e.target.matches('.delete-button[data-section="cover"]')) {
                const imageContainer = e.target.closest('.image-container');
                if (imageContainer) {
                    const imageId = imageContainer.getAttribute('data-id');
                    if (imageId) {
                        deletedCoverImageIds.push(imageId);
                    }
                    imageContainer.remove();
                }
            }
        });
    });
</script>



<script>
    function updateSelectedImage(selectedImageId) {
        // URL ของ API
        const apiUrl = '{{ route('post_status_pic') }}';

        // ส่งคำขอด้วย fetch
        fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content') // สำหรับ Laravel
                },
                body: JSON.stringify({
                    selected_image_id: selectedImageId
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('API Response:', data);
                // alert('Image selection updated successfully!');
            })
            .catch(error => {
                console.error('Error updating selected image:', error);
                // alert('Failed to update image selection.');
            });
    }
</script>

<script>
    function submit_form(event) {
        event.preventDefault(); // ป้องกันการ reload หน้า
        var rewards_id = document.getElementById('rewards_id').value;
        var name = document.getElementById('name').value;
        var description_text = CKEDITOR.instances.editor.getData();
        var product_conditions = CKEDITOR.instances.editor2.getData();


        var formData = new FormData();
        formData.append('rewards_id', rewards_id);
        formData.append('name', name);

        formData.append('description_text', description_text);
        formData.append('product_conditions', product_conditions);
        
        formData.append('description_name_title', document.getElementById('description_name_title').value);
        formData.append('product_conditions_title', document.getElementById('product_conditions_title').value);


        for (var i = 0; i < coverimg.length; i++) {
            formData.append('coverimg[]', coverimg[i]);
        }
        for (var i = 0; i < deletedCoverImageIds.length; i++) {
            formData.append('deletedCoverImageIds[]', deletedCoverImageIds[i]);
        }
        const url = "{{ route('post_rewards_edit') }}";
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
                    timer: 1500 // ให้ Swal ปิดอัตโนมัติหลัง 1.5 วินาที
                })
            })
            .catch(function(error) {
                console.log(error);
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: error.response.data.message, // Display the error message in the Swal alert
                    icon: 'error',
                    showConfirmButton: false,
                    showCancelButton: false,
                });
            });
    }
</script>
@endsection
