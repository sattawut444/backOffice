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
                    <input type="hidden" id="products_id" value="{{ $products->products_id }}">
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไขคอมโบสินค้า</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">ชื่อคอมโบสินค้า</label>
                                    <input class="form-control" type="text" value="{{ $products->product_name }}" placeholder="กรุณากรอกชื่อคอมโบสินค้า"
                                        id="product_name" required>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกคอมโบสินค้า</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">หัวข้อ</label>
                                    <input class="form-control" type="text" value="{{ $products->detail }}" placeholder="ตัวอย่าง สินค้า1 | สินค้า2"
                                        id="detail" required>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกคอมโบสินค้า</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="col-form-label">
                                    <h5><b>รูปสินค้า (รูปเเรกสุด) (1920 * 1080): </b></h5>
                                    <input class="form-control" type="file" id="coverfileupload" name="cover[]"
                                        multiple accept=".webp">
                                    <div id="coverImagePreview" class="description-images">
                                        @foreach ($product_cover_img as $item)
                                        <?php
                                        $count = 1;
                                        ?>
                                        <div class="image-container" data-id="{{ $item->product_cover_img_id }}">
                                            <img class="preview-image" src="{{ asset($item->url_img) }}" />
                                            <div class="image-actions">
                                                <!-- Radio Button -->
                                                <label>
                                                    <input type="radio" name="selected_image"
                                                        value="{{ $item->product_cover_img_id }}"
                                                        @if ($item->status_home == 1) checked @endif
                                                    onclick="updateSelectedImage({{ $item->product_cover_img_id }})" />
                                                </label>
                                                <!-- Delete Button -->
                                                <button class="delete-button" data-section="cover"
                                                    data-id="{{ $item->product_cover_img_id }}">Delete</button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3 justify-content-center">
                                <button type="button" id="addProductBtn" class="btn btn-primary mb-2">+ เพิ่มสินค้า</button>
                            </div>
                            <div class="col-md-6 mb-3 w-100" id="productContainer"></div>



                            <div id="modelproduct" class="col-md-12 mb-3"></div>

                            <!-- เพิ่ม container สำหรับแสดงรายการสินค้า -->
                            <div id="productListContainer"></div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="desciption_name_title" value="รายละเอียดสินค้า" value="{{$products->desciption_name_title}}"
                                    data-bs-toggle="collapse" href="#desciptionCollapse" role="button"
                                    aria-expanded="false" aria-controls="desciptionCollapse">
                                <div class="collapse" id="desciptionCollapse">
                                    <textarea name="desciption_text" id="editor" class="form-control mt-2" placeholder="กรอกรายละเอียดสินค้า...">{{$products->desciption_name}}</textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="desciptionfileupload"
                                        name="desciptionfiles[]" multiple accept=".webp"> -->
                                    <div id="DesciptionImagePreview" class="mt-2"></div>
                                </div>
                            </div>


                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="highlight_name_title" value="เส้นทางครอบคลุม" value="{{$products->highlight_name_title}}"
                                    data-bs-toggle="collapse" href="#highlightCollapse" role="button"
                                    aria-expanded="false" aria-controls="highlightCollapse">
                                <div class="collapse" id="highlightCollapse">
                                    <textarea name="highlight_text" id="editor2" class="form-control mt-2" placeholder="กรอกเส้นทางครอบคลุม...">{{$products->highlight_name}}</textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="highlightfileupload"
                                        name="highlight[]" multiple accept=".webp"> -->
                                    <div id="highlightImagePreview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="about_us_name_title" value="ขบวนรถไฟที่ใช้งานได้" value="{{$products->about_us_name_title}}"
                                    data-bs-toggle="collapse" href="#aboutUsCollapse" role="button"
                                    aria-expanded="false" aria-controls="aboutUsCollapse">
                                <div class="collapse" id="aboutUsCollapse">
                                    <textarea name="about_us_text" id="editor3" class="form-control mt-2" placeholder="กรอกข้อมูลขบวนรถไฟ...">{{$products->about_us_name}}</textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="about_usfileupload"
                                        name="about_us[]" multiple accept=".webp"> -->
                                    <div id="aboutUsImagePreview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="special_offer_name_title" value="สิทธิพิเศษ" value="{{$products->special_offer_name_title}}"
                                    data-bs-toggle="collapse" href="#specialOfferCollapse" role="button"
                                    aria-expanded="false" aria-controls="specialOfferCollapse">
                                <div class="collapse" id="specialOfferCollapse">
                                    <textarea name="special_offer_text" id="editor4" class="form-control mt-2" placeholder="กรอกสิทธิพิเศษ...">{{$products->special_offer_name}}</textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="special_offerfileupload"
                                        name="special_offer[]" multiple accept=".webp"> -->
                                    <div id="specialOfferImagePreview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="voucher_note_name_title" value="การแลก Voucher" value="{{$products->voucher_note_name_title}}"
                                    data-bs-toggle="collapse" href="#voucherNoteCollapse" role="button"
                                    aria-expanded="false" aria-controls="voucherNoteCollapse">
                                <div class="collapse" id="voucherNoteCollapse">
                                    <textarea name="voucher_note_text" id="editor5" class="form-control mt-2"
                                        placeholder="กรอกเงื่อนไขการแลก Voucher...">{{$products->voucher_note_name}}</textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="voucher_notefileupload"
                                        name="voucher_note[]" multiple accept=".webp"> -->
                                    <div id="voucherNoteImagePreview" class="mt-2"></div>
                                </div>
                            </div>
                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="contact_name_title"
                                    value="เงื่อนไขเป็นไปตามที่บริษัทกำหนด" value="{{$products->contact_name_title}}" data-bs-toggle="collapse"
                                    href="#contactCollapse" role="button" aria-expanded="false"
                                    aria-controls="contactCollapse">
                                <div class="collapse" id="contactCollapse">
                                    <textarea name="contact_text" id="editor6" class="form-control mt-2"
                                        placeholder="กรอกข้อความเงื่อนไขคืนสินค้า...">{{$products->contact_name}}</textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="contactfileupload"
                                        name="contact[]" multiple accept=".webp"> -->
                                    <div id="contactImagePreview" class="mt-2"></div>
                                </div>
                            </div>
                            <div class="mb-3 form-with-border dropdown">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="product_return_name_title"
                                            value="เงื่อนไขคืนสินค้า" value="{{$products->product_return_name_title}}" data-bs-toggle="collapse"
                                            href="#productReturnCollapse" role="button" aria-expanded="false"
                                            aria-controls="productReturnCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="productReturnCollapse">
                                    <textarea name="product_return_name" id="editor7" class="form-control">{{$products->product_return_name}}</textarea>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="product_return_policy_name_title"
                                            value="{{ $products->product_return_policy_name_title }}" data-bs-toggle="collapse"
                                            href="#productReturnPolicyCollapse" role="button" aria-expanded="false"
                                            aria-controls="productReturnPolicyCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="productReturnPolicyCollapse">
                                    <textarea name="product_return_policy_name" id="editor8" class=" form-control">{{ $products->product_return_policy_name }}</textarea>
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
    CKEDITOR.replace('editor3', {
        filebrowserImageBrowseUrl: "{{ route('gallery', ['_token' => csrf_token() ]) }}"
    });
    CKEDITOR.replace('editor4', {
        filebrowserImageBrowseUrl: "{{ route('gallery', ['_token' => csrf_token() ]) }}"
    });
    CKEDITOR.replace('editor5', {
        filebrowserImageBrowseUrl: "{{ route('gallery', ['_token' => csrf_token() ]) }}"
    });
    CKEDITOR.replace('editor6', {
        filebrowserImageBrowseUrl: "{{ route('gallery', ['_token' => csrf_token() ]) }}"
    });
    CKEDITOR.replace('editor7', {
        filebrowserImageBrowseUrl: "{{ route('gallery', ['_token' => csrf_token() ]) }}"
    });
    CKEDITOR.replace('editor8', {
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
    let productsData = @json($products_group_combo_list);
    let productOptions = `@foreach ($product_trip as $item)
        @if ($item->source === 'jtr')
            <option value="{{ $item->products_id }}">{{ $item->product_name }}</option>
        @endif
    @endforeach`;

    // Sort productsData by order
    productsData.sort((a, b) => (a.order || 999) - (b.order || 999));
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let productContainer = document.getElementById("productContainer");
        const tagifyInstances = new WeakMap(); // ใช้ WeakMap เพื่อจัดการ Tagify instances

        console.log("Products Data (Edit Mode):", productsData);

        // โหลดสินค้าจากฐานข้อมูลที่มีอยู่
        productsData.forEach((product, index) => {
            addProductItem(product.products_id, product.tags, true, product.order || (index + 1));
        });

        // เพิ่มสินค้าใหม่เมื่อกดปุ่ม
        document.getElementById("addProductBtn").addEventListener("click", function() {
            console.log("ปุ่มเพิ่มสินค้าถูกคลิก");
            const maxProducts = 100;
            if (document.querySelectorAll(".product-item").length >= maxProducts) {
                Swal.fire('Error', `ไม่สามารถเพิ่มสินค้าได้เกิน ${maxProducts} รายการ`, 'error');
                return;
            }
            addProductItem("", "", false);
        });

        // ลบสินค้า
        productContainer.addEventListener("click", function(event) {
            if (event.target.classList.contains("remove-item")) {
                Swal.fire({
                    title: 'ยืนยันการลบ',
                    text: 'คุณต้องการลบสินค้านี้หรือไม่?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'ลบ',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const item = event.target.closest(".product-item");
                        const tagsInput = item.querySelector(".tags-input");
                        // ลบ Tagify instance จาก WeakMap
                        if (tagifyInstances.has(tagsInput)) {
                            tagifyInstances.get(tagsInput).destroy();
                            tagifyInstances.delete(tagsInput);
                        }
                        item.remove();
                        updateProductNumbers();
                    }
                });
            }
        });

        // ฟังก์ชันเพิ่มสินค้า
        function addProductItem(productId = "", tags = "", isEditMode = false, order = null) {
            let productItems = document.querySelectorAll(".product-item");
            let productCount = order || productItems.length + 1;

            if (!productContainer) {
                console.error("❌ ไม่พบ productContainer");
                return;
            }

            if (typeof productOptions === "undefined") {
                console.error("❌ productOptions ไม่มีค่า");
                return;
            }

            // แปลง tags เป็นสตริงสำหรับ input
            let tagsString = Array.isArray(tags) ? tags.join(', ') : (tags || "");

            let productItem = `
           <div class="row mb-4 product-item align-items-center g-3" id="productRow${productCount}" style="--base-padding: 12px; padding: 0 var(--base-padding); max-width: 100%; border-radius: 8px; background-color: #f8f9fa;" draggable="true" data-order="${productCount}">
    <!-- Drag Handle -->
    <div class="col-auto d-flex align-items-center">
        <span class="drag-handle text-muted" style="cursor: move; font-size: 1.25rem; padding: 8px;" title="ลากเพื่อจัดเรียง"><i class="bi bi-grip-vertical"></i></span>
    </div>
    <!-- Product Selection -->
    <div class="col-12 col-md-6 col-lg-5">
        <label for="product_trip_id${productCount}" class="form-label fw-semibold text-dark mb-1">สินค้า ${productCount}</label>
        <select class="form-select product-select select2" id="product_trip_id${productCount}" required aria-label="เลือกสินค้า ${productCount}">
            <option selected disabled value="">-- กรุณาเลือกสินค้า --</option>
            ${productOptions}
        </select>
    </div>
    <!-- Tags Input -->
    <div class="col-auto col-md-6">
        <label for="tags${productCount}" class="form-label fw-semibold text-dark mb-1">แท็ก ${productCount}</label>
        <input type="text" class="form-control tags-input" id="tags${productCount}" value="${tagsString}" required aria-label="แท็กสำหรับสินค้า ${productCount}">
    </div>
    <!-- Remove Button -->
    <div class="col-12 col-md-auto d-flex align-items-end">
        <button type="button" class="btn btn-danger remove-item px-3 py-2" aria-label="ลบสินค้า ${productCount}" title="ลบสินค้า">ลบ</button>
    </div>
</div>
            `;

            productContainer.insertAdjacentHTML("beforeend", productItem);

            let selectElement = document.getElementById(`product_trip_id${productCount}`);
            if (isEditMode && productId) {
                selectElement.value = productId;
            }

            $(".select2").select2();

            let tagInput = document.getElementById(`tags${productCount}`);
            if (!tagInput) {
                console.error(`❌ ไม่พบ input tags${productCount}`);
                return;
            }

            console.log(`🟢 เพิ่มสินค้า ${productCount} และกำลังสร้าง Tagify`);

            let tagify = new Tagify(tagInput, {
                delimiters: ",",
                maxTags: 10,
                transformTag: (tagData) => {
                    if (!tagData.value.startsWith("#")) {
                        tagData.value = `#${tagData.value}`;
                    }
                },
                dropdown: { enabled: 0 }
            });

            // เก็บ Tagify instance ใน WeakMap โดยใช้ tagInput เป็น key
            tagifyInstances.set(tagInput, tagify);

            console.log("✅ Tagify สร้างสำเร็จสำหรับ tags${productCount}");
        }

        // อัปเดตหมายเลขสินค้าและจัดการ Tagify
function updateProductNumbers() {
    let productItems = document.querySelectorAll(".product-item");
    let tagsData = [];

    // เก็บข้อมูลแท็กจาก Tagify instances
    productItems.forEach((item, index) => {
        const tagsInput = item.querySelector(".tags-input");
        const tagify = tagifyInstances.get(tagsInput);
        const tags = tagify ? tagify.value.map(tag => tag.value) : [];
        tagsData.push({ tagsInput, tags });
        console.log(`📋 เก็บแท็กสำหรับ item ${index + 1}:`, tags);
    });

    // อัปเดต DOM และคืนค่าแท็ก
    productItems.forEach((item, index) => {
        let num = index + 1; // เริ่มนับจาก 1

        // อัปเดต ID, label และ data-order
        item.id = `productRow${num}`;
        item.setAttribute('data-order', num); // อัปเดต data-order ตาม index (เริ่มจาก 1)
        item.querySelector("label[for^='product_trip_id']").textContent = `สินค้า ${num}`;
        item.querySelector("label[for^='tags']").textContent = `Tags ${num}`;
        item.querySelector(".product-select").id = `product_trip_id${num}`;
        const tagsInput = item.querySelector(".tags-input");
        tagsInput.id = `tags${num}`;

        // อัปเดต Tagify instance และคืนค่าแท็ก
        const tagify = tagifyInstances.get(tagsInput);
        if (tagify) {
            const tagData = tagsData[index];
            if (tagData && tagData.tags.length) {
                tagify.removeTags(); // ลบแท็กเก่าก่อน
                tagify.addTags(tagData.tags); // เพิ่มแท็กจากข้อมูลที่เก็บไว้
                console.log(`🔄 คืนค่าแท็กให้ tags${num}:`, tagData.tags);
            }
        } else {
            console.warn(`⚠️ ไม่พบ Tagify instance สำหรับ tags${num}`);
        }
    });

    console.log("🔢 อัปเดตหมายเลขสินค้า, แท็ก, และ order เสร็จสิ้น");
}

        // Drag and Drop Logic
        let draggedItem = null;

        productContainer.addEventListener('dragstart', function(e) {
            if (e.target.classList.contains('product-item')) {
                draggedItem = e.target;
                e.target.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', e.target.outerHTML);
            }
        });

        productContainer.addEventListener('dragend', function(e) {
            if (draggedItem) {
                draggedItem.classList.remove('dragging');
                draggedItem = null;
            }
        });

        productContainer.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
        });

        productContainer.addEventListener('drop', function(e) {
            e.preventDefault();
            if (draggedItem) {
                const dropTarget = e.target.closest('.product-item');
                if (dropTarget && dropTarget !== draggedItem) {
                    const allItems = Array.from(productContainer.querySelectorAll('.product-item'));
                    const draggedIndex = allItems.indexOf(draggedItem);
                    const targetIndex = allItems.indexOf(dropTarget);

                    if (draggedIndex < targetIndex) {
                        dropTarget.after(draggedItem);
                    } else {
                        dropTarget.before(draggedItem);
                    }
                    updateProductNumbers();
                }
            }
        });

        productContainer.addEventListener('dragenter', function(e) {
            const target = e.target.closest('.product-item');
            if (target && target !== draggedItem) {
                target.classList.add('drag-over');
            }
        });

        productContainer.addEventListener('dragleave', function(e) {
            const target = e.target.closest('.product-item');
            if (target) {
                target.classList.remove('drag-over');
            }
        });
    });
</script>

<script>
    function gatherProductData() {
    let productsData = [];
    let hasError = false;

    let productItems = document.querySelectorAll(".product-item");

    console.log("จำนวน .product-item:", productItems.length);

    productItems.forEach((item, index) => {
        let productIdInput = item.querySelector(`[id^="product_trip_id"]`);
        let tagsInput = item.querySelector(`[id^="tags"]`);
        let order = parseInt(item.getAttribute('data-order')) || (index + 1);

        let productId = productIdInput?.value || "";
        let tagsArray = [];

        // ดึงข้อมูลจาก Tagify instance
        const tagify = tagsInput?.__tagify;
        if (tagify) {
            tagsArray = tagify.value.map(tag => tag.value);
            console.log(`🟢 ดึงแท็กจาก Tagify สำหรับ item ${index + 1}:`, tagsArray);
        } else {
            // Fallback ถ้า Tagify ไม่เริ่มต้น
            const tagsRaw = tagsInput?.value || "";
            if (tagsRaw) {
                tagsArray = tagsRaw.split(',').map(tag => tag.trim()).filter(tag => tag);
                console.warn(`⚠️ Tagify ไม่เริ่มต้นสำหรับ item ${index + 1}, ใช้ tagsRaw:`, tagsArray);
            }
        }

        // ถ้า tagsArray ว่างเปล่า ให้ใช้ชื่อสินค้าจาก select element
        if (tagsArray.length === 0 && productId) {
            const selectElement = item.querySelector(`[id^="product_trip_id"]`);
            const selectedOption = selectElement?.selectedOptions[0];
            let productName = selectedOption?.text || "";
            if (productName) {
                // ตัดเครื่องหมายคอมม่าออกจากชื่อสินค้า
                productName = productName.replace(/,/g, '');
                tagsArray = [`#${productName}`]; // เพิ่ม # นำหน้าชื่อสินค้า
                console.log(`🟢 ใช้ชื่อสินค้าเป็นแท็กสำหรับ item ${index + 1}:`, tagsArray);
           }
        }

        let tagsString = tagsArray.join(", ");

        if (!productId) {
            console.warn(`❌ Product ID ของ item ${index + 1} ไม่มีค่า`);
            hasError = true;
        }

        productsData.push({
            products_id: productId,
            tags: tagsString,
            order: order
        });
    });

    console.log("📦 ข้อมูลที่รวบรวมได้:", productsData);

    if (hasError) {
        Swal.fire('Error', 'กรุณากรอกข้อมูลสินค้าให้ครบถ้วน', 'error');
        return null;
    }

    return productsData;
}
</script>

<script>
    function updateSelectedImage(selectedImageId) {
        // URL ของ API
        const apiUrl = '{{ route('post_status_home') }}';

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
        var products_id = document.getElementById('products_id').value;
        var product_name = document.getElementById('product_name').value;
        var detail = document.getElementById('detail').value;
        var desciption_text = CKEDITOR.instances.editor.getData();
        var highlight_text = CKEDITOR.instances.editor2.getData();
        var about_us_text = CKEDITOR.instances.editor3.getData();
        var special_offer_text = CKEDITOR.instances.editor4.getData();
        var voucher_note_text = CKEDITOR.instances.editor5.getData();
        var contact_text = CKEDITOR.instances.editor6.getData();
        var product_return_name = CKEDITOR.instances.editor7.getData();
        var product_return_policy_name = CKEDITOR.instances.editor8.getData();

        const productsData = gatherProductData();
    if (!productsData) {
        console.error("❌ No product data to submit");
        return;
    }


        var formData = new FormData();
        formData.append('product_name', product_name);
        formData.append('products_id', products_id);
        formData.append('detail', detail);

        formData.append('desciption_text', desciption_text);
        formData.append('highlight_text', highlight_text);
        formData.append('about_us_text', about_us_text);
        formData.append('special_offer_text', special_offer_text);
        formData.append('voucher_note_text', voucher_note_text);
        formData.append('contact_text', contact_text);
        formData.append('product_return_name', product_return_name);
        formData.append('product_return_policy_name', product_return_policy_name);
        // formData.append('products', productsData);
        formData.append('products', JSON.stringify(productsData)); // 🔥 แปลงเป็น JSON string ก่อนส่ง
        console.log("ข้อมูลที่กำลังส่ง:", JSON.stringify({
            products: productsData
        }));

        formData.append('desciption_name_title', document.getElementById('desciption_name_title').value);
        formData.append('highlight_name_title', document.getElementById('highlight_name_title').value);
        formData.append('about_us_name_title', document.getElementById('about_us_name_title').value);
        formData.append('special_offer_name_title', document.getElementById('special_offer_name_title').value);
        formData.append('voucher_note_name_title', document.getElementById('voucher_note_name_title').value);
        formData.append('contact_name_title', document.getElementById('contact_name_title').value);
        formData.append('product_return_name_title', document.getElementById('product_return_name_title').value);
        formData.append('product_return_policy_name_title', document.getElementById('product_return_policy_name_title').value);

        for (var i = 0; i < coverimg.length; i++) {
            formData.append('coverimg[]', coverimg[i]);
        }
        for (var i = 0; i < deletedCoverImageIds.length; i++) {
            formData.append('deletedCoverImageIds[]', deletedCoverImageIds[i]);
        }
        const url = "{{ route('update_products_group_combo') }}";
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
