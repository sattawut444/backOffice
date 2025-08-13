@extends('layouts')
<?php $GlobalModel = new \App\Models\GlobalModel(); ?>
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/tagify.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.css">

    <!-- CSS for styling image previews -->
    <style>
        .image-container {
            display: inline-block;
            text-align: center;
            margin: 10px;
            /* ระยะห่างระหว่างรูปภาพ */
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            background: #f9f9f9;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin: 5px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .delete-button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 5px;
            font-size: 12px;
        }

        .delete-button:hover {
            background-color: #d32f2f;
        }

        .image-preview-section {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }

        .swal2-modal-loading .swal2-popup {
            padding: 0;
        }

        .swal2-modal-loading .swal2-title {
            display: none;
        }

        /* Editor styling */
        .toolbar-box {
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .editor-plans {
            min-height: 120px;
        }

        .cke_chrome {
            border-radius: 4px !important;
        }

        .cke_top {
            background: #f8f9fa !important;
            border-bottom: 1px solid #ddd !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Add Product</h4>
                    </div>
                    <div class="card-body add-post">
                        <form class="row needs-validation" novalidate="">
                            <input type="hidden" id="id_api" name="id_api" value="{{ $product[0]->id }}">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label for="product_name">
                                        <h5><b>ชื่อสินค้า:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control" id="product_name" type="text"
                                        value="{{ $product[0]->name }}" required="">
                                    <div class="invalid-feedback">กรุณากรอกชื่อสินค้า</div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทสินค้า:<span class="font-danger">*</span></b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" name="product_type_id" id="product_type_name" required>
                                            <option selected disabled value="">-- กรุณาเลือก ประเภทสินค้า --</option>
                                            @foreach ($product_type as $item)
                                                <option value="{{ $item->product_type_id }}">{{ $item->name_type }}</option>
                                            @endforeach
                                        </select>

                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทสินค้า</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="type_form">
                                            <h5><b>รูปเเบบ ฟอร์มสินค้า: </b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" id="type_form" required="">
                                            <option selected disabled value="">-- กรุณาเลือก รูปเเบบ ฟอร์มสินค้า --</option>
                                            @foreach ($type_form as $item)
                                                <option value="{{ $item->form_product_id }}">{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกฟอร์มสินค้า</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="col-form-label">
                                        <h5><b>รูปสินค้า (รูปเเรกสุด) (1920 * 1080): </b></h5>
                                        <div class="d-flex gap-2 mb-2">
                                            <input class="form-control" type="file" id="coverfileupload" name="cover[]"
                                                multiple accept=".webp,.jpg,.jpeg,.png">
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearCoverImages()">ล้างรูปภาพ</button>
                                        </div>
                                        <small class="form-text text-muted">สามารถเลือกไฟล์รูปภาพได้หลายไฟล์ (.webp, .jpg, .jpeg, .png) ขนาดสูงสุด 5MB ต่อไฟล์ สูงสุด 10 ไฟล์ต่อส่วน</small>
                                        <div id="coverImagePreview" class="image-preview-section">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="promotion_start_date">
                                            <h5><b>วัน - เวลา เริ่มต้นที่จัดโปรโมชั่น (Flash sale) :</b></h5>
                                        </label>
                                        <div class="row"> <!-- Start row for inputs -->
                                            <div class="col-6"> <!-- First half of the space -->
                                                <input class="form-control" id="promotion_start_date" type="date">
                                            </div>
                                            <div class="col-6"> <!-- Second half of the space -->
                                                <input class="form-control" id="promotion_start_time" type="time">
                                            </div>
                                        </div> <!-- End row for inputs -->
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="promotion_start_date">
                                            <h5><b>วัน - เวลา สิ้นสุดที่จัดโปรโมชั่น (Flash sale) :</b></h5>
                                        </label>
                                        <div class="row"> <!-- Start row for inputs -->
                                            <div class="col-6"> <!-- First half of the space -->
                                                <input class="form-control" id="promotion_end_date" type="date">
                                            </div>
                                            <div class="col-6"> <!-- Second half of the space -->
                                                <input class="form-control" id="promotion_end_time" type="time">
                                            </div>
                                        </div> <!-- End row for inputs -->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 text-end">
                                        <button type="button" class="btn btn-warning"
                                            onclick="resetPromotionFields()">ล้างค่า</button>
                                    </div>
                                </div>
                                @php $count = 1; @endphp
                                <div class="row">
                                    @foreach ($hotel_plans as $item)
                                        <input type="hidden" id="original_amount{{ $count }}"
                                            value="{{ $item->price }}">
                                        <input type="hidden" id="hotel_plans_id{{ $count }}"
                                            value="{{ $item->id }}">
                                        <div class="col-md-3 mb-3">
                                            <div>
                                                <label class="form-label">ชื่อห้อง ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text" id="plans{{ $count }}"
                                                    value="">
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ชื่อห้อง ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    id="plans_type{{ $count }}" value="{{ $item->type }}"
                                                    disabled>
                                            </div>
                                        </div>

                                        @php $sum =  $item->price * $currency_uob->price_thb ; @endphp
                                        <input type="hidden" id="original_amount{{ $count }}"
                                            value="{{ $item->price }}">
                                        <input type="hidden" id="initial_price{{ $count }}"
                                            value="{{ $sum }}">

                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคาตั้งต้น (จากคิดสูตร) ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    value="{{ number_format($sum, 2, '.', ',') }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคาโปร ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control " id="price{{ $count }}"
                                                    type="text" value="0">
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคา Flash_sale: </label>
                                                <input class="form-control flash_sale_price"
                                                    id="flash_sale_price{{ $count }}" disabled type="text"
                                                    value="0">
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">room code ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    id="plans_type{{ $count }}" value="{{ $GlobalModel->get_room_code_plan_hotel($item->id) }}"
                                                    disabled>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <div>
                                                <label class="form-label">รูปภาพสำหรับ ห้อง ที่ {{ $loop->iteration }}:</label>
                                                <div class="d-flex gap-2 mb-2">
                                                    <input class="form-control" type="file" id="plans_images{{ $count }}" name="plans_images{{ $count }}[]" multiple accept=".webp,.jpg,.jpeg,.png">
                                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearPlanImages({{ $count }})">ล้างรูปภาพ</button>
                                                </div>
                                                <small class="form-text text-muted">สามารถเลือกไฟล์รูปภาพได้หลายไฟล์ (.webp, .jpg, .jpeg, .png) ขนาดสูงสุด 5MB ต่อไฟล์ สูงสุด 10 ไฟล์ต่อส่วน</small>
                                                <div id="plansImagePreview{{ $count }}" class="image-preview-section">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div>
                                                <label class="form-label">รายละเอียดเพิ่มเติม ห้อง ที่ {{ $loop->iteration }}:</label>
                                                <div class="toolbar-box">
                                                    <textarea class="form-control editor-plans" id="plans_detail{{ $count }}"
                                                        name="plans_detail{{ $count }}" rows="3" placeholder="กรอกรายละเอียดเพิ่มเติมของ plans นี้...">{{ $item->description ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        @php $count ++ ; @endphp
                                    @endforeach
                                </div>
                                <div class="mb-3">
                                    <label for="desciption">
                                        <h5><b>รายละเอียดโรงเเรม : </b></h5>
                                    </label>
                                    <div class="toolbar-box">
                                        <div class="toolbar-box">
                                            <div id="toolbar"></div>
                                            <textarea name="desciption_text" id="editor"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="btn-showcase text-end"><br>

                                <button class="btn btn-primary" id="addProductBtn" type="submit">เพิ่มสินค้า</button>

                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.min.js"></script>
    <!-- Plugins JS start-->
    <script src="{{ asset('assets/js/editor/ckeditor/ckeditor.js') }}"></script>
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
    <script src="{{ asset('assets/js/editors/quill.js') }}"></script>
    <script src="{{ asset('assets/js/custom-add-product.js') }}"></script>
    <script src="{{ asset('assets/js/height-equal.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip-init.js') }}"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->

    <script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>


    <script>
        // Main description editor configuration
        CKEDITOR.replace('editor', {
            filebrowserImageBrowseUrl: "{{ route('gallery') }}",
            height: 300,
            toolbar: [
                { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'SpellChecker', 'Scayt'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] },
                { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
            ],
            removeButtons: '',
            language: 'th'
        });

        // Initialize editors for plan details
        document.addEventListener('DOMContentLoaded', function() {
            const planEditors = document.querySelectorAll('.editor-plans');
            planEditors.forEach(function(textarea, index) {
                CKEDITOR.replace(textarea, {
                    filebrowserImageBrowseUrl: "{{ route('gallery') }}",
                    height: 150,
                    toolbar: [
                        { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                        { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight'] },
                        { name: 'links', items: ['Link', 'Unlink'] },
                        { name: 'insert', items: ['Image'] },
                        { name: 'styles', items: ['Font', 'FontSize'] },
                        { name: 'colors', items: ['TextColor', 'BGColor'] }
                    ],
                    removeButtons: '',
                    language: 'th',
                    on: {
                        instanceReady: function(evt) {
                            // Add custom styling when editor is ready
                            this.document.getBody().setStyle('font-family', 'Arial, sans-serif');
                            this.document.getBody().setStyle('font-size', '14px');
                        }
                    }
                });
            });
        });

        // Function to get all editor content
        function getAllEditorContent() {
            var content = {};

            // Get main editor content
            if (CKEDITOR.instances['editor']) {
                content.mainDescription = CKEDITOR.instances['editor'].getData();
            }

            // Get plan detail editor content
            @foreach ($hotel_plans as $item)
                var count = {{ $loop->index + 1 }};
                if (CKEDITOR.instances['plans_detail' + count]) {
                    content['plans_detail_' + count] = CKEDITOR.instances['plans_detail' + count].getData();
                }
            @endforeach

            return content;
        }

        // Function to clear all editors
        function clearAllEditors() {
            if (CKEDITOR.instances['editor']) {
                CKEDITOR.instances['editor'].setData('');
            }

            @foreach ($hotel_plans as $item)
                var count = {{ $loop->index + 1 }};
                if (CKEDITOR.instances['plans_detail' + count]) {
                    CKEDITOR.instances['plans_detail' + count].setData('');
                }
            @endforeach
        }

        // Function to clear all images
        function clearAllImages() {
            // Clear cover images
            coverimg.length = 0;
            document.getElementById('coverImagePreview').innerHTML = '';
            document.getElementById('coverfileupload').value = '';
            updateCoverImageCount();

            // Clear plans images
            @foreach ($hotel_plans as $item)
                var count = {{ $loop->index + 1 }};
                if (plansImages[count]) {
                    plansImages[count].length = 0;
                }
                var previewElement = document.getElementById('plansImagePreview' + count);
                if (previewElement) {
                    previewElement.innerHTML = '';
                }
                var inputElement = document.getElementById('plans_images' + count);
                if (inputElement) {
                    inputElement.value = '';
                }
                            // Update image count display
            updateImageCount(count);
        @endforeach
        updateTotalImageSummary();
        }

    </script>

<script>
    document.getElementById('product_type_name').addEventListener('change', function () {
        console.log(this.value, 'product_type_id');
    });
</script>

    <script>
        function resetPromotionFields() {
            // ล้างวันที่เริ่มต้นและเวลาที่เริ่มต้น
            document.getElementById('promotion_start_date').value = '';
            document.getElementById('promotion_start_time').value = '';

            // ล้างวันที่สิ้นสุดและเวลาสิ้นสุด
            document.getElementById('promotion_end_date').value = '';
            document.getElementById('promotion_end_time').value = '';

            // ล้างค่าในช่องราคา Flash Sale
            document.querySelectorAll('.flash_sale_price').forEach(function(input) {
                input.value = 0; // ตั้งค่า Flash Sale เป็น 0
                input.disabled = true;
            });


        }
        function handleFileUpload(inputId, previewId, imageArray) {
            const input = document.getElementById(inputId);
            const files = input.files;
            const preview = document.getElementById(previewId);
            const maxFileSize = 5 * 1024 * 1024; // 5MB
            const maxFiles = 10; // Maximum 10 files per section

            // Check if adding these files would exceed the limit
            if (imageArray.length + files.length > maxFiles) {
                swal("Error", `จำนวนไฟล์เกินขีดจำกัด (สูงสุด ${maxFiles} ไฟล์ต่อส่วน)`, "error");
                input.value = '';
                return;
            }

            // Read and display newly added files
            for (let i = 0; i < files.length; i++) {
                const file = files[i];

                // Check file size
                if (file.size > maxFileSize) {
                    swal("Error", `ไฟล์ ${file.name} มีขนาดใหญ่เกินไป (สูงสุด 5MB)`, "error");
                    continue;
                }

                // Validate file type - support multiple image formats
                const allowedTypes = ['image/webp', 'image/jpeg', 'image/jpg', 'image/png'];
                if (allowedTypes.includes(file.type)) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        // Create a preview container for each file
                        const imgContainer = document.createElement('div');
                        imgContainer.classList.add('image-container');

                        const imgElement = document.createElement('img');
                        imgElement.src = event.target.result;
                        imgElement.classList.add('preview-image');
                        imgContainer.appendChild(imgElement);

                        // Add file info
                        const fileInfo = document.createElement('div');
                        fileInfo.style.cssText = 'font-size: 12px; color: #666; margin-top: 5px;';
                        const fileSizeMB = (file.size / 1024 / 1024).toFixed(2);
                        fileInfo.textContent = `${file.name} (${fileSizeMB} MB)`;

                        // Add warning if file is too large
                        if (file.size > 5 * 1024 * 1024) {
                            fileInfo.style.color = '#dc3545';
                            fileInfo.innerHTML += ' ⚠️';
                        }

                        imgContainer.appendChild(fileInfo);

                        // Unique ID for the file in the array
                        const fileId = Date.now() + i;
                        file.fileId = fileId; // Assign an ID to the file object
                        imageArray.push(file); // Add the file to the array

                        // Update image count after adding the file
                        setTimeout(() => {
                            if (previewId.includes('plansImagePreview')) {
                                const planIndex = previewId.replace('plansImagePreview', '');
                                updateImageCount(planIndex);
                                updateTotalImageSummary();
                            } else if (previewId === 'coverImagePreview') {
                                updateCoverImageCount();
                                updateTotalImageSummary();
                            }
                        }, 100);

                        // Create a delete button
                        const deleteButton = document.createElement('button');
                        deleteButton.textContent = 'ลบ';
                        deleteButton.classList.add('delete-button');
                        deleteButton.onclick = () => {
                            // Find and remove the file from the array
                            const index = imageArray.findIndex(x => x.fileId === fileId);
                            if (index !== -1) imageArray.splice(index, 1);
                            imgContainer.remove(); // Remove the preview container

                            // Update image count if it's a plans image
                            if (previewId.includes('plansImagePreview')) {
                                const planIndex = previewId.replace('plansImagePreview', '');
                                updateImageCount(planIndex);
                                updateTotalImageSummary();
                            } else if (previewId === 'coverImagePreview') {
                                updateCoverImageCount();
                                updateTotalImageSummary();
                            }
                        };
                        imgContainer.appendChild(deleteButton);

                        preview.appendChild(imgContainer);
                    };
                    reader.readAsDataURL(file);
                } else {
                    swal("Error", `ไฟล์ ${file.name} ไม่ใช่ไฟล์รูปภาพที่ถูกต้อง`, "error");
                }
            }
        }

        const coverimg = [];
        document.getElementById('coverfileupload').addEventListener('change', function() {
            handleFileUpload('coverfileupload', 'coverImagePreview', coverimg);
        });

        // Function to update cover image count
        function updateCoverImageCount() {
            const count = coverimg.length;
            const maxFiles = 10;
            const remaining = maxFiles - count;
            const previewElement = document.getElementById('coverImagePreview');
            const countElement = previewElement.querySelector('.image-count') || createCoverImageCountElement();
            countElement.textContent = `จำนวนรูปภาพ: ${count}/${maxFiles} ไฟล์ (เหลือ ${remaining} ไฟล์)`;

            // Add warning when approaching limit
            if (remaining <= 2 && remaining > 0) {
                countElement.style.color = '#ffc107';
            } else if (remaining === 0) {
                countElement.style.color = '#dc3545';
            } else {
                countElement.style.color = '#007bff';
            }

            // Show message when no images are selected
            if (count === 0) {
                const noImageMsg = previewElement.querySelector('.no-image-msg') || createCoverNoImageMessage();
                noImageMsg.style.display = 'block';
                // Show default upload message
                const defaultMsg = previewElement.querySelector('.text-center.text-muted');
                if (defaultMsg) {
                    defaultMsg.style.display = 'block';
                }
                // Show upload icon
                const uploadIcon = previewElement.querySelector('.fa-image');
                if (uploadIcon) {
                    uploadIcon.style.display = 'block';
                }
            } else {
                const noImageMsg = previewElement.querySelector('.no-image-msg');
                if (noImageMsg) {
                    noImageMsg.style.display = 'none';
                }
                // Hide default upload message
                const defaultMsg = previewElement.querySelector('.text-center.text-muted');
                if (defaultMsg) {
                    defaultMsg.style.display = 'none';
                }
                // Hide upload icon
                const uploadIcon = previewElement.querySelector('.fa-image');
                if (uploadIcon) {
                    uploadIcon.style.display = 'none';
                }
            }
        }

        function createCoverNoImageMessage() {
            const previewElement = document.getElementById('coverImagePreview');
            const msgElement = document.createElement('div');
            msgElement.className = 'no-image-msg';
            msgElement.style.cssText = 'text-align: center; color: #6c757d; font-style: italic; padding: 20px;';
            msgElement.textContent = 'ยังไม่มีรูปภาพที่เลือก';
            previewElement.appendChild(msgElement);
            return msgElement;
        }

        function createCoverImageCountElement() {
            const previewElement = document.getElementById('coverImagePreview');
            const countElement = document.createElement('div');
            countElement.className = 'image-count';
            countElement.style.cssText = 'font-weight: bold; color: #007bff; margin-bottom: 10px;';
            previewElement.insertBefore(countElement, previewElement.firstChild);
            return countElement;
        }

        // Function to update total image summary
        function updateTotalImageSummary() {
            const summaryElement = document.getElementById('totalImageSummary');
            let totalImages = coverimg.length;
            let totalSize = 0;
            let summaryText = `รูปภาพหลัก: ${coverimg.length} ไฟล์`;

            // Calculate total size for cover images
            coverimg.forEach(file => {
                totalSize += file.size;
            });

            @foreach ($hotel_plans as $item)
                var count = {{ $loop->index + 1 }};
                var planImages = plansImages[count] ? plansImages[count].length : 0;
                totalImages += planImages;
                summaryText += ` | Plans ${count}: ${planImages} ไฟล์`;

                // Calculate total size for plan images
                if (plansImages[count]) {
                    plansImages[count].forEach(file => {
                        totalSize += file.size;
                    });
                }
            @endforeach

            const totalSizeMB = (totalSize / 1024 / 1024).toFixed(2);
            const maxTotalFiles = 50; // Maximum total files across all sections
            if (totalImages === 0) {
                summaryElement.innerHTML = '<em class="text-muted">ยังไม่มีรูปภาพที่เลือก</em>';
            } else {
                summaryText += ` | รวมทั้งหมด: ${totalImages}/${maxTotalFiles} ไฟล์ (${totalSizeMB} MB)`;

                // Add warning if total size is too large
                if (totalSize > 50 * 1024 * 1024) { // 50MB limit
                    summaryText += ` <span class="text-danger">⚠️ ขนาดไฟล์รวมใหญ่เกินไป (สูงสุด 50MB)</span>`;
                }

                // Add warning if total files exceed limit
                if (totalImages > maxTotalFiles) {
                    summaryText += ` <span class="text-danger">⚠️ จำนวนไฟล์รวมเกินขีดจำกัด (สูงสุด ${maxTotalFiles} ไฟล์)</span>`;
                }

                summaryElement.innerHTML = summaryText;
            }
        }

        // Function to clear images for a specific plan
        function clearPlanImages(planIndex) {
            if (plansImages[planIndex]) {
                plansImages[planIndex].length = 0;
            }
            const previewElement = document.getElementById('plansImagePreview' + planIndex);
            if (previewElement) {
                previewElement.innerHTML = '';
            }
            const inputElement = document.getElementById('plans_images' + planIndex);
            if (inputElement) {
                inputElement.value = '';
            }
            updateImageCount(planIndex);
            updateTotalImageSummary();
        }

        // Function to clear cover images
        function clearCoverImages() {
            coverimg.length = 0;
            document.getElementById('coverImagePreview').innerHTML = '';
            document.getElementById('coverfileupload').value = '';
            updateCoverImageCount();
            updateTotalImageSummary();
        }

        // Initialize plans images arrays
        const plansImages = {};
        @foreach ($hotel_plans as $item)
            plansImages[{{ $loop->index + 1 }}] = [];
            document.getElementById('plans_images{{ $loop->index + 1 }}').addEventListener('change', function() {
                handleFileUpload('plans_images{{ $loop->index + 1 }}', 'plansImagePreview{{ $loop->index + 1 }}', plansImages[{{ $loop->index + 1 }}]);
            });
        @endforeach

        // Initialize total image summary on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateTotalImageSummary();

            // Initialize image counts for all sections
            updateCoverImageCount();
            @foreach ($hotel_plans as $item)
                updateImageCount({{ $loop->index + 1 }});
            @endforeach
        });

        // Function to update image count display
        function updateImageCount(planIndex) {
            const count = plansImages[planIndex] ? plansImages[planIndex].length : 0;
            const maxFiles = 10;
            const remaining = maxFiles - count;
            const previewElement = document.getElementById('plansImagePreview' + planIndex);
            const countElement = previewElement.querySelector('.image-count') || createImageCountElement(planIndex);
            countElement.textContent = `จำนวนรูปภาพ: ${count}/${maxFiles} ไฟล์ (เหลือ ${remaining} ไฟล์)`;

            // Add warning when approaching limit
            if (remaining <= 2 && remaining > 0) {
                countElement.style.color = '#ffc107';
            } else if (remaining === 0) {
                countElement.style.color = '#dc3545';
            } else {
                countElement.style.color = '#007bff';
            }

            // Show message when no images are selected
            if (count === 0) {
                const noImageMsg = previewElement.querySelector('.no-image-msg') || createNoImageMessage(planIndex);
                noImageMsg.style.display = 'block';
                // Show default upload message
                const defaultMsg = previewElement.querySelector('.text-center.text-muted');
                if (defaultMsg) {
                    defaultMsg.style.display = 'block';
                }
                // Show upload icon
                const uploadIcon = previewElement.querySelector('.fa-image');
                if (uploadIcon) {
                    uploadIcon.style.display = 'block';
                }
            } else {
                const noImageMsg = previewElement.querySelector('.no-image-msg');
                if (noImageMsg) {
                    noImageMsg.style.display = 'none';
                }
                // Hide default upload message
                const defaultMsg = previewElement.querySelector('.text-center.text-muted');
                if (defaultMsg) {
                    defaultMsg.style.display = 'none';
                }
                // Hide upload icon
                const uploadIcon = previewElement.querySelector('.fa-image');
                if (uploadIcon) {
                    uploadIcon.style.display = 'none';
                }
            }
        }

        function createNoImageMessage(planIndex) {
            const previewElement = document.getElementById('plansImagePreview' + planIndex);
            const msgElement = document.createElement('div');
            msgElement.className = 'no-image-msg';
            msgElement.style.cssText = 'text-align: center; color: #6c757d; font-style: italic; padding: 20px;';
            msgElement.innerHTML = '<i class="fa fa-image" style="font-size: 2rem; opacity: 0.5; display: block; margin-bottom: 10px;"></i><p>ยังไม่มีรูปภาพที่เลือก</p>';
            previewElement.appendChild(msgElement);
            return msgElement;
        }

        function createImageCountElement(planIndex) {
            const previewElement = document.getElementById('plansImagePreview' + planIndex);
            const countElement = document.createElement('div');
            countElement.className = 'image-count';
            countElement.style.cssText = 'font-weight: bold; color: #007bff; margin-bottom: 10px;';
            previewElement.insertBefore(countElement, previewElement.firstChild);
            return countElement;
        }



    </script>

    <script>

        var forms = document.querySelectorAll('.needs-validation');

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        submit_form();
                    }

                    form.classList.add('was-validated');
                }, false);
            });

        function getSelectValues(select) {
            var result = [];
            var options = select && select.options;
            var opt;

            for (var i = 0, iLen = options.length; i < iLen; i++) {
                opt = options[i];

                if (opt.selected) {
                    result.push(opt.value || opt.text);
                }
            }
            return result;
        }

        function submit_form() {
            event.preventDefault();

            // Check total file size before submitting
            let totalSize = 0;
            coverimg.forEach(file => {
                totalSize += file.size;
            });

            @foreach ($hotel_plans as $item)
                var count = {{ $loop->index + 1 }};
                if (plansImages[count]) {
                    plansImages[count].forEach(file => {
                        totalSize += file.size;
                    });
                }
            @endforeach

            if (totalSize > 50 * 1024 * 1024) { // 50MB limit
                swal("Error", "ขนาดไฟล์รวมใหญ่เกินไป (สูงสุด 50MB) กรุณาลดขนาดไฟล์หรือลบไฟล์บางส่วน", "error");
                return;
            }

            // Check total number of files
            let totalFiles = coverimg.length;
            @foreach ($hotel_plans as $item)
                var count = {{ $loop->index + 1 }};
                if (plansImages[count]) {
                    totalFiles += plansImages[count].length;
                }
            @endforeach

            if (totalFiles > 50) { // 50 files limit
                swal("Error", "จำนวนไฟล์รวมเกินขีดจำกัด (สูงสุด 50 ไฟล์) กรุณาลบไฟล์บางส่วน", "error");
                return;
            }

            var id_api = document.getElementById('id_api').value;
            var product_name = document.getElementById('product_name').value;

            var product_type_name = document.getElementById('product_type_name').value;
            var type_form = document.getElementById('type_form').value;
            var promotion_start_date = document.getElementById('promotion_start_date').value;
            var promotion_start_time = document.getElementById('promotion_start_time').value;
            var promotion_end_date = document.getElementById('promotion_end_date').value;
            var promotion_end_time = document.getElementById('promotion_end_time').value;


            var desciption_text = CKEDITOR.instances['editor'].getData();

            var planData = []; // Initialize an empty array to store the plan data
            @foreach ($hotel_plans as $item)
                var count = {{ $loop->index + 1 }};
                var hotelPlansIdValue = document.getElementById('hotel_plans_id' + count).value;
                var planValue = document.getElementById('plans' + count).value;
                var plansTypeValue = document.getElementById('plans_type' + count).value;
                var initialPriceValue = document.getElementById('initial_price' + count).value;
                var priceValue = document.getElementById('price' + count).value;
                var flashSalePriceValue = document.getElementById('flash_sale_price' + count).value;
                var originalAmountValue = document.getElementById('original_amount' + count).value;

                // Get CKEditor content for plan details
                var planDetailValue = '';
                if (CKEDITOR.instances['plans_detail' + count]) {
                    planDetailValue = CKEDITOR.instances['plans_detail' + count].getData();
                }

                // Create an object with the captured values
                var planObject = {
                    plans: planValue,
                    hotel_plans_id: hotelPlansIdValue,
                    plans_type: plansTypeValue,
                    initial_price: initialPriceValue,
                    original_amount: originalAmountValue,
                    price: priceValue,
                    flash_sale_price: flashSalePriceValue,
                    plans_detail: planDetailValue,
                };

                // Push the object containing plan data to the planData array
                planData.push(planObject);
            @endforeach

            // Loop through each input field generated by the Blade template

            var formData = new FormData();
            formData.append('id_api', id_api);
            formData.append('product_name', product_name);
            formData.append('product_type_name', product_type_name);
            formData.append('type_form', type_form);
            formData.append('promotion_start_date', promotion_start_date);
            formData.append('promotion_start_time', promotion_start_time);
            formData.append('promotion_end_date', promotion_end_date);
            formData.append('promotion_end_time', promotion_end_time);
            formData.append('desciption_text', desciption_text);
            formData.append('plans', JSON.stringify(planData));

            // console.log('planData',planData)


            for (var i = 0; i < coverimg.length; i++) {
                formData.append('coverimg[]', coverimg[i]);
            }

            // Add plans images to formData
            @foreach ($hotel_plans as $item)
                var count = {{ $loop->index + 1 }};
                if (plansImages[count] && plansImages[count].length > 0) {
                    for (var j = 0; j < plansImages[count].length; j++) {
                        formData.append('plans_images_' + count + '[]', plansImages[count][j]);
                    }
                }
            @endforeach



            // for (let [key, value] of formData.entries()) {
            //     console.log(`${key}: ${value}`);
            // }

            // Show all data to be submitted in the console
            console.log('Submitting data:', {
                id_api,
                product_name,
                product_type_name,
                type_form,
                promotion_start_date,
                promotion_start_time,
                promotion_end_date,
                promotion_end_time,
                desciption_text,
                planData,
                coverimg,
                plansImages
            });


            const url = "/hotel_hokuto/post_hotel_hakuto_add";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // // Show loading message
            Swal.fire({
                title: 'กำลังบันทึกข้อมูล',
                html: '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>',
                showConfirmButton: false,
                allowOutsideClick: false, // Prevent clicking outside the modal
                customClass: {
                    popup: 'swal2-modal-loading' // Apply custom CSS class for styling
                }
            });

            // Send AJAX request
            axios.post(url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then(function(response) {
                    // Handle success
                    Swal.fire({
                        title: 'บันทึกข้อมูลสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500, // Close after 1.5 seconds
                    });
                    setTimeout(() => {
                        var url ="{{ route('hotel_hokuto_dashboard') }}";

                        window.location.replace(url);
                    }, 2000);
                })
                .catch(function(error) {
                    // Handle error
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data.message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: true,
                    });
                });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select all inputs with the class 'price-input'
            const priceInputs = document.querySelectorAll('.price-input');

            // Add event listener to each input
            priceInputs.forEach(function(input) {
                input.addEventListener('input', function(e) {
                    // Allow numbers and dot, restrict to only one dot and two decimal places
                    let value = e.target.value;

                    // First, replace any characters that are not digit or dot
                    value = value.replace(/[^0-9.]/g, '');

                    // Next, ensure only one dot is present
                    value = value.replace(/(\..*)\./g, '$1');

                    // Split the string at the dot, if present
                    const parts = value.split('.');

                    // If there's a part after the dot, truncate it to two digits
                    if (parts.length > 1) {
                        parts[1] = parts[1].slice(0, 2); // Take only first two digits after the dot
                        value = parts.join('.'); // Rejoin the parts into a full string
                    }

                    e.target.value = value;
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('promotion_start_date');
            const startTimeInput = document.getElementById('promotion_start_time');
            const endDateInput = document.getElementById('promotion_end_date');
            const endTimeInput = document.getElementById('promotion_end_time');

            function checkDatesAndTimes() {
                // Check if all date and time inputs have values
                if (startDateInput.value && startTimeInput.value && endDateInput.value && endTimeInput.value) {
                    // Select all elements with the class 'price-input' and remove the 'disabled' attribute
                    document.querySelectorAll('.price-inputad').forEach(function(input) {
                        input.disabled = false; // Enable the input
                    });
                    document.querySelectorAll('.price-inputch').forEach(function(input) {
                        input.disabled = false; // Enable the input
                    });
                }
            }

            // Add event listeners to all date and time inputs
            [startDateInput, startTimeInput, endDateInput, endTimeInput].forEach(input => {
                input.addEventListener('change', checkDatesAndTimes);
            });
        });
    </script>
@endsection
