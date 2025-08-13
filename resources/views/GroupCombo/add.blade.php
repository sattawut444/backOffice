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
                        <h4 class="card-title mb-0">เพิ่มชื่อคอมโบสินค้า</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">ชื่อคอมโบสินค้า</label>
                                    <input class="form-control" type="text" placeholder="กรุณากรอกชื่อคอมโบสินค้า"
                                        id="product_name" required>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกคอมโบสินค้า</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">หัวข้อ</label>
                                    <input class="form-control" type="text" placeholder="ตัวอย่าง สินค้า1 | สินค้า2"
                                        id="detail" required>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกหัวข้อสินค้า</div>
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


                            <!-- <div class="row">
                                <div class="col-md-12 text-end">
                                    <button type="button" class="btn btn-warning"
                                        onclick="resetPromotionFields()">ล้างค่า</button>
                                </div>
                            </div> -->

                            <!-- เพิ่มสินค้า -->
                            <div class="col-md-6 mb-3"></div>
                            <div class="col-md-3 mb-3">
                                <button type="button" id="addProductBtn" class="btn btn-primary mb-2">+ เพิ่มสินค้า</button>
                            </div>
                            <div id="modelproduct" class="col-md-12 mb-3"></div>

                            <!-- เพิ่ม container สำหรับแสดงรายการสินค้า -->
                            <div id="productListContainer"></div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="desciption_name_title" value="รายละเอียดสินค้า"
                                    data-bs-toggle="collapse" href="#desciptionCollapse" role="button"
                                    aria-expanded="false" aria-controls="desciptionCollapse">
                                <div class="collapse" id="desciptionCollapse">
                                    <textarea name="desciption_text" id="editor" class="form-control mt-2" placeholder="กรอกรายละเอียดสินค้า..."></textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="desciptionfileupload"
                                        name="desciptionfiles[]" multiple accept=".webp"> -->
                                    <div id="DesciptionImagePreview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="highlight_name_title" value="เส้นทางครอบคลุม"
                                    data-bs-toggle="collapse" href="#highlightCollapse" role="button"
                                    aria-expanded="false" aria-controls="highlightCollapse">
                                <div class="collapse" id="highlightCollapse">
                                    <textarea name="highlight_text" id="editor2" class="form-control mt-2" placeholder="กรอกเส้นทางครอบคลุม..."></textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="highlightfileupload"
                                        name="highlight[]" multiple accept=".webp"> -->
                                    <div id="highlightImagePreview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="about_us_name_title" value="ขบวนรถไฟที่ใช้งานได้"
                                    data-bs-toggle="collapse" href="#aboutUsCollapse" role="button"
                                    aria-expanded="false" aria-controls="aboutUsCollapse">
                                <div class="collapse" id="aboutUsCollapse">
                                    <textarea name="about_us_text" id="editor3" class="form-control mt-2" placeholder="กรอกข้อมูลขบวนรถไฟ..."></textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="about_usfileupload"
                                        name="about_us[]" multiple accept=".webp"> -->
                                    <div id="aboutUsImagePreview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="special_offer_name_title" value="สิทธิพิเศษ"
                                    data-bs-toggle="collapse" href="#specialOfferCollapse" role="button"
                                    aria-expanded="false" aria-controls="specialOfferCollapse">
                                <div class="collapse" id="specialOfferCollapse">
                                    <textarea name="special_offer_text" id="editor4" class="form-control mt-2" placeholder="กรอกสิทธิพิเศษ..."></textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="special_offerfileupload"
                                        name="special_offer[]" multiple accept=".webp"> -->
                                    <div id="specialOfferImagePreview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="voucher_note_name_title" value="การแลก Voucher"
                                    data-bs-toggle="collapse" href="#voucherNoteCollapse" role="button"
                                    aria-expanded="false" aria-controls="voucherNoteCollapse">
                                <div class="collapse" id="voucherNoteCollapse">
                                    <textarea name="voucher_note_text" id="editor5" class="form-control mt-2"
                                        placeholder="กรอกเงื่อนไขการแลก Voucher..."></textarea>
                                    <br>
                                    <!-- <input class="form-control" type="file" id="voucher_notefileupload"
                                        name="voucher_note[]" multiple accept=".webp"> -->
                                    <div id="voucherNoteImagePreview" class="mt-2"></div>
                                </div>
                            </div>
                            <div class="mb-3 form-with-border dropdown">
                                <input class="form-control" id="contact_name_title"
                                    value="เงื่อนไขเป็นไปตามที่บริษัทกำหนด" data-bs-toggle="collapse"
                                    href="#contactCollapse" role="button" aria-expanded="false"
                                    aria-controls="contactCollapse">
                                <div class="collapse" id="contactCollapse">
                                    <textarea name="contact_text" id="editor6" class="form-control mt-2"
                                        placeholder="กรอกข้อความเงื่อนไขคืนสินค้า..."></textarea>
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
                                            value="เงื่อนไขคืนสินค้า" data-bs-toggle="collapse"
                                            href="#productReturnCollapse" role="button" aria-expanded="false"
                                            aria-controls="productReturnCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="productReturnCollapse">
                                    <textarea name="product_return_name" id="editor7" class="form-control"></textarea>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="product_return_policy_name_title"
                                            value="เงื่อนไขเปลี่ยนสินค้า" data-bs-toggle="collapse"
                                            href="#productReturnPolicyCollapse" role="button" aria-expanded="false"
                                            aria-controls="productReturnPolicyCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="productReturnPolicyCollapse">
                                    <textarea name="product_return_policy_name" id="editor8" class="form-control"></textarea>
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

    const coverimg = [];
    document.getElementById('coverfileupload').addEventListener('change', function() {
        handleFileUpload('coverfileupload', 'coverImagePreview', coverimg);
    });

    console.log('coverimg', coverimg);

    const desciptionimg = [];
    document.getElementById('desciptionfileupload').addEventListener('change', function() {
        handleFileUpload('desciptionfileupload', 'DesciptionImagePreview', desciptionimg);
    });

    const highlightimg = [];
    document.getElementById('highlightfileupload').addEventListener('change', function() {
        handleFileUpload('highlightfileupload', 'highlightImagePreview', highlightimg);
    });

    const about_us = [];
    document.getElementById('about_usfileupload').addEventListener('change', function() {
        handleFileUpload('about_usfileupload', 'aboutUsImagePreview', about_us);
    });

    const special_offer = [];
    document.getElementById('special_offerfileupload').addEventListener('change', function() {
        handleFileUpload('special_offerfileupload', 'specialOfferImagePreview', special_offer);
    });

    const voucher_note = [];
    document.getElementById('voucher_notefileupload').addEventListener('change', function() {
        handleFileUpload('voucher_notefileupload', 'voucherNoteImagePreview', voucher_note);
    });

    const contact = [];
    document.getElementById('contactfileupload').addEventListener('change', function() {
        handleFileUpload('contactfileupload', 'contactImagePreview', contact);
    });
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
    // ตรวจสอบค่าที่ซ้ำใน select ทั้งหมด
    function isDuplicateProduct(selectedValue) {
        const selects = document.querySelectorAll('#modelproduct .product-select');
        for (let select of selects) {
            if (select.value === selectedValue && select !== document.activeElement) {
                return true; // พบค่าที่ซ้ำ
            }
        }
        return false; // ไม่มีค่าที่ซ้ำ
    }

    // Add product select event listener
    function addProductSelectEventListener(selectId) {
        const selectElement = document.getElementById(selectId);
        if (!selectElement) return;

        selectElement.addEventListener('change', function() {
            const productId = this.value;
            if (!productId) return;

            // ตรวจสอบว่ามีการเลือกสินค้าซ้ำหรือไม่
            if (isDuplicateProduct(productId)) {
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถเลือกสินค้าซ้ำได้ กรุณาเลือกสินค้าอื่น',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
                this.value = ''; // รีเซ็ตค่า select
                return;
            }

            const tagsInputId = `tags${selectId.replace('product_trip_id', '')}`;
            const tagsInput = document.getElementById(tagsInputId);
            if (!tagsInput) return;

            const url = `{{ url('/api/getproduct') }}/${productId}`;

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok: ' + response.statusText);
                    return response.json();
                })
                .then(data => {
                    console.log('Product Details:', data);

                    // ล้างค่าเดิมใน Tagify และเพิ่ม Tags ใหม่
                    const tagify = tagsInput._tagify;
                    tagify.removeAllTags();
                    if (data.tags && data.tags.length > 0) {
                        tagify.addTags(data.tags);
                    }
                })
                .catch(error => console.error('Error fetching product details:', error));
        });
    }

    // Add product row
    document.getElementById('addProductBtn').addEventListener('click', function() {
        const productCount = document.querySelectorAll('#modelproduct .product-item').length + 1;
        const newProductDiv = document.createElement('div');
        newProductDiv.classList.add('col-md-12', 'mb-3', 'product-item');
        newProductDiv.innerHTML = getProductRowHTML(productCount);

        // Append new product row
        document.getElementById('modelproduct').appendChild(newProductDiv);

        // Reinitialize Select2 for the new select element
        $('#product_trip_id' + productCount).select2({
            placeholder: "-- กรุณาเลือกสินค้า --",
            allowClear: true
        });

        updateProductLabelsAndIds();
    });

    // Get product row HTML
    function getProductRowHTML(productCount) {
        return `
    <div class="row mb-3 align-items-end">
       <div class="col-md-5"style="height: 100px;">
           <label for="product_trip_id${productCount}" class="form-label">สินค้า ${productCount}</label>
           <select class="form-select product-select select2" id="product_trip_id${productCount}" required>
               <option selected disabled value="">-- กรุณาเลือกสินค้า --</option>
               @foreach ($product_trip as $item)
                   @if ($item->source === 'jtr')
                       <option value="{{ $item->products_id }}">{{ $item->product_name }}</option>
                   @endif
               @endforeach
           </select>
       </div>
       <div class="col-md-4" style="height: 100px;">
           <label for="tags${productCount}" class="form-label">Tags ${productCount}</label>
           <input type="text" class="form-control tags" id="tags${productCount}" placeholder="กรอก Tags" required>
       </div>
       <div class="col-md-2"style="height: 70px;">
           <button type="button" class="btn btn-danger remove-item">ลบ</button>
       </div>
    </div>`;
    }

    // Remove product row
    $(document).on('click', '.remove-item', function() {
        $(this).closest('.product-item').remove();
        updateProductLabelsAndIds();
    });

    // Initialize Select2 on page load
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "-- กรุณาเลือกสินค้า --",
            allowClear: true
        });
    });



    // Update labels, IDs, and initialize Tagify after adding or removing products
    function updateProductLabelsAndIds() {
        const productItems = document.querySelectorAll('#modelproduct .product-item');
        productItems.forEach((item, index) => {
            item.querySelector('label').textContent = `สินค้า ${index + 1}`;
            item.querySelector('select.product-select').id = `product_trip_id${index + 1}`;
            item.querySelector('input.tags').id = `tags${index + 1}`;

            // Add event listener for product select change
            addProductSelectEventListener(`product_trip_id${index + 1}`);

            // Initialize Tagify for each product's tags input
            new Tagify(item.querySelector('input.tags'), {
                delimiters: ",", // ใช้เครื่องหมาย , เป็นตัวคั่น tags
                maxTags: 10,
                dropdown: {
                    enabled: 0,
                },
                validateTag: function(tag) {
                    // ตรวจสอบว่า tag.value เริ่มต้นด้วย # หรือไม่
                    if (!tag.value.startsWith('#')) {
                        return false; // ไม่อนุญาตหากไม่มี #
                    }

                    // ตรวจสอบว่าซ้ำในฟิลด์อื่นๆ หรือไม่
                    if (isTagDuplicateAcrossFields(tag.value)) {
                        Swal.fire({
                            title: 'เกิดข้อผิดพลาด',
                            text: `Tag "${tag.value}" ซ้ำกับฟิลด์อื่น กรุณาใช้ Tag อื่น`,
                            icon: 'error',
                            confirmButtonText: 'ตกลง',
                        });
                        return false;
                    }

                    return true; // Tag ถูกต้อง
                },
                transformTag: function(tag) {
                    // เพิ่ม # ให้อัตโนมัติหาก tag.value ไม่มี #
                    if (!tag.value.startsWith('#')) {
                        tag.value = `#${tag.value}`;
                    }
                    return tag;
                },
            });
        });
    }

    // Remove product row
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-item')) {
            event.target.closest('.product-item').remove();
            updateProductLabelsAndIds();
        }
    });

    // Gather product data and tags separately
    function gatherProductData() {
        const products = [];
        const uniquePairs = new Set();
        let hasDuplicate = false;

        document.querySelectorAll('#modelproduct .product-item').forEach((item, index) => {
            const productSelect = document.getElementById(`product_trip_id${index + 1}`);
            const productTripId = productSelect ? productSelect.value : "";
            const productName = productSelect ? productSelect.options[productSelect.selectedIndex].text.trim() : ""; // ดึงชื่อสินค้า
            const tagsInput = document.getElementById(`tags${index + 1}`);
            let tagValues = [];

            if (tagsInput && tagsInput.value.trim()) {
                try {
                    // แปลง string ของ JSON object ให้เป็น array ของ object
                    const parsedTags = JSON.parse(tagsInput.value);
                    // ดึงค่า value จากแต่ละ object ใน array
                    tagValues = parsedTags.map(tag => tag.value.startsWith("#") ? tag.value : `#${tag.value}`);
                } catch (error) {
                    console.error('Error parsing tags:', error);
                }
            }

            // ถ้า tags ว่าง ให้ใช้ชื่อสินค้าแทนและเพิ่ม # (ถ้าชื่อสินค้ามี, ตัด , ออกด้วย)
            if (tagValues.length === 0 && productName) {
                // ตัด comma ออกจากชื่อสินค้า
                var formattedProductName = productName.replace(/,/g, '');
                tagValues.push(`#${formattedProductName}`);
            }

            console.log(`Product ID: ${productTripId}, Tags:`, tagValues); // ตรวจสอบค่า tags ที่ได้

            const uniqueKey = productTripId;

            if (uniquePairs.has(uniqueKey)) {
                hasDuplicate = true;
            } else {
                uniquePairs.add(uniqueKey);
                products.push({
                    product_trip_id: productTripId,
                    tags: tagValues.join(', ') // แปลง array ของ tags เป็น string โดยคั่นด้วย ", "
                });
            }
        });

        if (hasDuplicate) {
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: 'ไม่สามารถเพิ่มสินค้าซ้ำกันได้ กรุณาตรวจสอบสินค้า',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
            return null;
        }

        return products;
    }



    function areTagsDuplicate(tags) {
        const uniqueTags = new Set(tags);
        return uniqueTags.size !== tags.length; // ถ้าจำนวน tags ไม่ตรงกับจำนวนที่ไม่ซ้ำ แสดงว่าซ้ำ
    }

    function validateTags(products) {
        for (const product of products) {
            const tagArray = product.tags.split(',');
            if (areTagsDuplicate(tagArray)) {
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: `Tags ซ้ำในสินค้า ${product.product_trip_id} กรุณาตรวจสอบ`,
                    icon: 'error',
                    confirmButtonText: 'ตกลง',
                });
                return false;
            }
        }
        return true;
    }

    function initializeTagifyForAllFields() {
        // ดึงทุกฟิลด์ที่มีคลาส .tags
        const allTagInputs = document.querySelectorAll('.tags');

        allTagInputs.forEach((input) => {
            // สร้าง Tagify สำหรับฟิลด์
            const tagifyInstance = new Tagify(input, {
                delimiters: ",", // ใช้เครื่องหมาย , แยกแท็ก
                maxTags: 10, // จำกัดแท็กสูงสุด
                dropdown: {
                    enabled: 0, // ไม่แสดง dropdown
                },
                validateTag: function(tag) {
                    // ตรวจสอบว่าแท็กเริ่มต้นด้วย # หรือไม่
                    if (!tag.value.startsWith("#")) {
                        return false; // ไม่อนุญาตหากไม่มี #
                    }

                    // ตรวจสอบว่าแท็กซ้ำในฟิลด์เดียวกันหรือไม่
                    const isDuplicateInField = isTagDuplicateInField(
                        tag.value,
                        input._tagify
                    );
                    if (isDuplicateInField) {
                        Swal.fire({
                            title: "เกิดข้อผิดพลาด",
                            text: `Tag "${tag.value}" ซ้ำในฟิลด์นี้ กรุณาใช้แท็กอื่น`,
                            icon: "error",
                            confirmButtonText: "ตกลง",
                        });
                        return false;
                    }

                    return true; // แท็กถูกต้อง
                },
                transformTag: function(tag) {
                    // เพิ่ม # อัตโนมัติถ้าไม่มี
                    if (!tag.value.startsWith("#")) {
                        tag.value = `#${tag.value}`;
                    }
                    return tag;
                },
            });
        });
    }

    // ฟังก์ชันตรวจสอบว่ามีแท็กซ้ำในฟิลด์เดียวกันหรือไม่
    function isTagDuplicateInField(newTag, tagifyInstance) {
        if (!tagifyInstance) return false; // หากไม่มี Tagify instance ให้คืนค่า false
        const existingTags = tagifyInstance.value.map((tag) => tag.value); // ดึงแท็กในฟิลด์ปัจจุบัน
        return existingTags.includes(newTag); // คืนค่าผลลัพธ์ว่าซ้ำหรือไม่
    }

    // เรียกฟังก์ชันเพื่อเริ่มต้นการทำงานของ Tagify
    initializeTagifyForAllFields();



    function submit_form(event) {
        event.preventDefault(); // Prevent page reload

        // Get the values of the Products and Covering fields
        var products = gatherProductData(); // Assuming this function gathers product data
        // var coverimg = []; // Initialize the array for storing cover images

        // Check if Products and Covering are empty
        if (products.length === 0) {
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: 'กรุณาเพิ่มสินค้า',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
            return; // Stop submission
        }

        // You should populate coverimg with the selected files
        // For example, assuming the cover images are in a file input field:


        // Gather other form data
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

        // If products data is null or tags validation fails, stop form submission
        if (products === null || !validateTags(products)) {
            return; // Stop submission if tags are duplicated
        }
        console.log('object', coverimg);
        // Prepare FormData for submission
        var formData = new FormData();
        formData.append('products', JSON.stringify(products));
        formData.append('product_name', product_name);
        formData.append('detail', detail);
        formData.append('desciption_text', desciption_text);
        formData.append('highlight_text', highlight_text);
        formData.append('about_us_text', about_us_text);
        formData.append('special_offer_text', special_offer_text);
        formData.append('voucher_note_text', voucher_note_text);
        formData.append('contact_text', contact_text);
        formData.append('product_return_name', product_return_name);
        formData.append('product_return_policy_name', product_return_policy_name);

        formData.append('desciption_name_title', document.getElementById('desciption_name_title').value);
        formData.append('highlight_name_title', document.getElementById('highlight_name_title').value);
        formData.append('about_us_name_title', document.getElementById('about_us_name_title').value);
        formData.append('special_offer_name_title', document.getElementById('special_offer_name_title').value);
        formData.append('voucher_note_name_title', document.getElementById('voucher_note_name_title').value);
        formData.append('contact_name_title', document.getElementById('contact_name_title').value);
        formData.append('product_return_name_title', document.getElementById('product_return_name_title').value);
        formData.append('product_return_policy_name_title', document.getElementById('product_return_policy_name_title').value);

        console.log("Products:", products);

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
        const url = "{{ route('post_products_group_combo_add') }}";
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
