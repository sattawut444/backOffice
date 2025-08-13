@extends('layouts')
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

<!-- CSS for styling image previews -->
<style>
    .image-container {
        display: inline-block;
        text-align: center;
        margin: 10px;
        /* ระยะห่างระหว่างรูปภาพ */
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

    .form-with-border {
        border: 1px solid black;
        padding: 15px;
        border-radius: 5px;
    }
</style>
@endsection
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <form class="card needs-validation" id="package_product_form" novalidate>
                <input type="hidden" id="package_product_id" value="{{ $packageProduct->package_product_id }}">
                <div class="card-header">
                    <h4 class="card-title mb-0">แก้ไขแพ็คเก็จสินค้า</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- แพ็คเก็จสินค้า -->
                        <div class="col-md-6 mb-3">
                            <label for="package_product_name" class="form-label">แพ็คเก็จสินค้า:</label>
                            <input type="text" id="package_product_name" class="form-control" value="{{ $packageProduct->name }}" placeholder="กรุณากรอกแพ็คเก็จสินค้า" required>
                            <div class="invalid-feedback text-danger">กรุณากรอกแพ็คเก็จสินค้า</div>
                        </div>


                        <div class="mb-3">
                            <div class="col-form-label">
                                <h5><b>รูปสินค้า (รูปเเรกสุด) (1920 * 1080): </b></h5>
                                <input class="form-control" type="file" id="coverfileupload" name="cover[]"
                                    multiple accept=".webp">
                                <div id="coverImagePreview" class="description-images">
                                    @foreach ($package_product_cover_img as $item)
                                    <?php
                                    $count = 1;
                                    ?>
                                    <div class="image-container" data-id="{{ $item->package_product_cover_img_id }}">
                                        <img class="preview-image" src="{{ asset($item->url_img) }}" />
                                        <div class="image-actions">
                                            <!-- Radio Button -->
                                            <label>
                                                <input type="radio" name="selected_image"
                                                    value="{{ $item->package_product_cover_img_id }}"
                                                    @if ($item->status_home == 1) checked @endif
                                                onclick="updateSelectedImage({{ $item->package_product_cover_img_id }})" />
                                            </label>
                                            <!-- Delete Button -->
                                            <button class="delete-button" data-section="cover"
                                                data-id="{{ $item->package_product_cover_img_id }}">Delete</button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3"></div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-primary mb-2" type="button" id="addProductButton">+ เพิ่มสินค้า</button>
                        </div>
                        <div id="productListContainer" class="col-md-12 mb-3"></div>
                        <div class="col-md-6 mb-3">
                            <p id="productCountDisplay">จำนวนสินค้า: 0</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="groupName">ลดราคารวม</label>
                            <input class="form-control" type="number" placeholder="ส่วนลดราคารวม" value="{{ $packageProduct->final_discount }}" id="final_discount" required>
                            <div class="invalid-feedback">
                                <div class="text-danger">กรุณากรอกราคา</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ราคาทั้งหมด</label>
                            <input class="form-control" id="totalPriceDisplay" value="{{ $packageProduct->price }}" type="text" value="-- ราคาทั้งหมด --" disabled>
                        </div>

                    </div>
                    <div id="productDetailsContainer" class="col-md-12 mb-3"></div>
                    <div class="mb-3 form-with-border dropdown">
                        <input class="form-control" id="desciption_name_title" value="รายละเอียดสินค้า"
                            data-bs-toggle="collapse" href="#desciptionCollapse" role="button"
                            aria-expanded="false" aria-controls="desciptionCollapse">
                        <div class="collapse" id="desciptionCollapse">
                            <textarea name="desciption_text" id="editor" class="form-control mt-2" placeholder="กรอกรายละเอียดสินค้า...">{{ $packageProduct->desciption_name }}</textarea>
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
                            <textarea name="highlight_text" id="editor2" class="form-control mt-2" placeholder="กรอกเส้นทางครอบคลุม...">{{ $packageProduct->highlight_name }}</textarea>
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
                            <textarea name="about_us_text" id="editor3" class="form-control mt-2" placeholder="กรอกข้อมูลขบวนรถไฟ...">{{ $packageProduct->about_us_name }}</textarea>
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
                            <textarea name="special_offer_text" id="editor4" class="form-control mt-2" placeholder="กรอกสิทธิพิเศษ...">{{ $packageProduct->special_offer_name }}</textarea>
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
                                placeholder="กรอกเงื่อนไขการแลก Voucher...">{{ $packageProduct->voucher_note_name }}</textarea>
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
                                placeholder="กรอกข้อความเงื่อนไขคืนสินค้า...">{{ $packageProduct->contact_name }}</textarea>
                            <br>
                            <!-- <input class="form-control" type="file" id="contactfileupload"
                                        name="contact[]" multiple accept=".webp"> -->
                            <div id="contactImagePreview" class="mt-2"></div>
                        </div>
                    </div>
                    <div class="mb-3 form-with-border dropdown">
                        <input class="form-control" id="product_return_name_title"
                            value="เงื่อนไขคืนสินค้า" data-bs-toggle="collapse"
                            href="#productReturnCollapse" role="button" aria-expanded="false"
                            aria-controls="productReturnCollapse">
                        <div class="collapse" id="productReturnCollapse">
                            <textarea name="product_return_name" id="editor7" class="form-control">{{ $packageProduct->product_return_name }}</textarea>
                        </div>
                    </div>

                    <div class="mb-3 form-with-border dropdown">
                        <input class="form-control" id="product_return_policy_name_title"
                            value="เงื่อนไขเปลี่ยนสินค้า" data-bs-toggle="collapse"
                            href="#productReturnPolicyCollapse" role="button" aria-expanded="false"
                            aria-controls="productReturnPolicyCollapse">
                        <div class="collapse" id="productReturnPolicyCollapse">
                            <textarea name="product_return_policy_name" id="editor8" class="form-control">{{ $packageProduct->product_return_policy_name }}</textarea>
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="col-sm-12">
                        <label class="form-label" for="tags">Tags</label>
                        <input name="tags" id="tags" placeholder="กรุณากรอก Tags" />
                    </div>

                </div>

                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">SAVE</button>
                    <a href="{{ route('package_product_dashboard') }}" class="btn btn-dark">กลับ</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">

<!-- Tagify CSS -->
<link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" />

<!-- Tagify JS -->
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.min.js"></script>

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
    document.addEventListener("DOMContentLoaded", function() {
        // ค้นหา input element
        const input = document.querySelector("#tags");

        if (!input) {
            console.error("ไม่พบ input ที่มี ID 'tags'");
            return; // หยุดการทำงานถ้าไม่มี input
        }

        // ดึงข้อมูลเริ่มต้นจาก PHP และแปลงเป็น JSON
        const initialTags = <?php echo json_encode(explode(',', $packageProduct->tags ?? '')) ?>;

        // ตรวจสอบว่า initialTags เป็นอาร์เรย์และไม่ว่างเปล่า
        const tagsArray = Array.isArray(initialTags) && initialTags.length > 0 ?
            initialTags.map(tag => tag.trim()).filter(tag => tag) : [];

        // กำหนดการตั้งค่า Tagify
        const tagifyConfig = {
            delimiters: ", ",
            enforceWhitelist: false,
            maxTags: 10,
            dropdown: {
                maxItems: 5,
                classname: "tags-look",
                enabled: 0,
                closeOnSelect: false
            },
            transformTag: (tagData) => {
                tagData.value = tagData.value.trim();
                if (tagData.value && !tagData.value.startsWith("#")) {
                    tagData.value = "#" + tagData.value;
                }
                return tagData;
            }
        };

        try {
            // สร้าง Tagify instance
            window.tagify = new Tagify(input, tagifyConfig);

            // ตั้งค่าแท็กเริ่มต้น
            if (tagsArray.length > 0) {
                window.tagify.addTags(tagsArray);
            }

            console.log("Tagify ถูกโหลดสำเร็จ:", window.tagify);
            console.log("Initial Tags:", tagsArray);
        } catch (error) {
            console.error("เกิดข้อผิดพลาดในการโหลด Tagify:", error);
        }
    });

    // ฟังก์ชันดึงค่า tags
    function gatherProduct() {
        if (!window.tagify) {
            console.error("Tagify ยังไม่ถูกโหลด!");
            return null; // คืนค่า null และไม่แจ้งเตือนเพื่อลดการรบกวน
        }

        const tagsString = window.tagify.value.map(tag => tag.value).join(",");
        console.log("Tags ที่ดึงมาได้:", tagsString);
        return tagsString || ""; // คืนค่า string ว่างถ้าไม่มีแท็ก
    }
</script>

<script>
    const products = @json($products);
    const productPlans = @json($products_plans);
    const packageProductList = @json($package_product_list);
    console.log('packageProductList', packageProductList);

    // แสดงสินค้าทั้งหมดที่มีใน packageProductList
    packageProductList.forEach((product, index) => {
        const productCount = index + 1;

        // สร้างตัวเลือกแพ็คเกจสำหรับสินค้าแต่ละตัว
        const productPlanOptions = productPlans.filter(plan => plan.products_id === product.products_id).map(plan => {
            return `<option value="${plan.products_plans_id}" ${product.products_plans_id === plan.products_plans_id ? 'selected' : ''}>${plan.day} ${plan.name}</option>`;
        }).join('');

        const newProductHtml = `
    <div class="col-md-12 mb-3 product-item" id="productItem${productCount}">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                     <div class="col-md-4">
                        <label class="form-label">สินค้า ${productCount}</label>
                        <select class="form-select product-select" id="productSelect${productCount}" required>
                            <option selected disabled value="">-- กรุณาเลือกสินค้า --</option>
                            ${products.map(item =>
                                `<option value="${item.products_id}" ${product && product.products_id === item.products_id ? 'selected' : ''}>${item.product_name}</option>`
                            ).join('')}
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">แพ็คเกจ</label>
                        <select class="form-select" id="planSelect${productCount}" required>
                            <option selected disabled value="">-- กรุณาเลือกแพ็คเกจ --</option>
                            ${productPlanOptions} <!-- เพิ่มตัวเลือกแพ็คเกจที่เกี่ยวข้อง -->
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">จำนวน</label>
                        <input class="form-control" type="number" id="quantityInput${productCount}" value="${product.qty}" min="1" oninput="calculateDiscountedPrice(${productCount})">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">ราคาเริ่มต้น</label>
                        <input class="form-control" id="initial_price${productCount}" type="text" value="${product.initial_price}" disabled>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">ส่วนลด (THB)</label>
                        <div class="input-group">
                            <input class="form-control" type="number" id="discountBahtInput${productCount}" placeholder="กรอกส่วนลดบาท" min="0" max="100" value="${product.discount_baht}" oninput="calculateDiscountedPrice(${productCount})">
                            <span class="input-group-text px-1">Baht</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">ราคารวม</label>
                        <input class="form-control" id="totalPrice${productCount}" type="text" value="${product.calculated_price}" disabled>
                    </div>
                    <div class="col-md-1 text-end">
                        <button class="btn btn-danger remove-item" type="button">ลบ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>`;

        $('#productListContainer').append(newProductHtml);

        // 📌 ทำให้ Select2 ทำงานกับสินค้าใหม่
        setTimeout(() => {
            $(`#productSelect${productCount}`).select2({
                placeholder: "เลือกสินค้า",
                allowClear: true
            });
            $(`#planSelect${productCount}`).select2({
                placeholder: "เลือกแพ็คเกจ",
                allowClear: true
            });
        }, 100); // รอโหลด DOM ให้เสร็จก่อนใช้ Select2

        updateProductList();
    });

    // 📌 ใช้ event delegation เพื่อให้ Select2 ทำงานเมื่อมีการเปลี่ยนค่า
    $(document).on('change', '.product-select', function() {
        console.log(`เลือกสินค้า: ${$(this).val()}`);
    });

    // 📌 ใช้ event delegation จับการคลิกที่ปุ่มลบ
    $(document).on('click', '.remove-item', function() {
        $(this).closest('.product-item').fadeOut(300, function() {
            $(this).remove();
            updateProductList(); // 📌 อัปเดตรายการสินค้าใหม่หลังลบ
        });
    });

    // 📌 ฟังก์ชันอัปเดตหมายเลขสินค้าและจำนวนสินค้าทั้งหมด
    function updateProductList() {
        const productItems = $('#productListContainer .product-item');
        const productCount = productItems.length;

        $('#productCountDisplay').text(`จำนวนสินค้า: ${productCount}`);

        // รีเซ็ตหมายเลขสินค้าให้ถูกต้อง (1, 2, 3,...)
        productItems.each(function(index) {
            $(this).find('.form-label:first').text(`สินค้า ${index + 1}`);
        });

        // ถ้าไม่มีสินค้าเหลือ
        if (productCount === 0) {
            $('#productCountDisplay').text('ไม่มีสินค้า');
        }
    }

    // ฟังก์ชันเพิ่มสินค้าใหม่
    $('#addProductButton').on('click', function() {
        const newProductCount = $('#productListContainer .product-item').length + 1;

        const newProductHtml = `
    <div class="col-md-12 mb-3 product-item" id="productItem${newProductCount}">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                     <div class="col-md-4">
                        <label class="form-label">สินค้า ${newProductCount}</label>
                        <select class="form-select product-select" id="productSelect${newProductCount}" required>
                            <option selected disabled value="">-- กรุณาเลือกสินค้า --</option>
                            ${products.map(item =>
                                `<option value="${item.products_id}">${item.product_name}</option>`
                            ).join('')}
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">แพ็คเกจ</label>
                        <select class="form-select" id="planSelect${newProductCount}" required>
                            <option selected disabled value="">-- กรุณาเลือกแพ็คเกจ --</option>
                            ${productPlans.map(plan =>
                                `<option value="${plan.products_plans_id}">${plan.day} ${plan.name}</option>`
                            ).join('')}
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">จำนวน</label>
                        <input class="form-control" type="number" id="quantityInput${newProductCount}" value="1" min="1" oninput="calculateDiscountedPrice(${newProductCount})">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">ราคาเริ่มต้น</label>
                        <input class="form-control" id="initial_price${newProductCount}" type="text" value="0" disabled>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">ส่วนลด (THB)</label>
                        <div class="input-group">
                            <input class="form-control" type="number" id="discountBahtInput${newProductCount}" placeholder="กรอกส่วนลดบาท" min="0" max="100" value="0" oninput="calculateDiscountedPrice(${newProductCount})">
                            <span class="input-group-text px-1">Baht</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">ราคารวม</label>
                        <input class="form-control" id="totalPrice${newProductCount}" type="text" value="0" disabled>
                    </div>
                    <div class="col-md-1 text-end">
                        <button class="btn btn-danger remove-item" type="button">ลบ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>`;

        // เพิ่ม HTML ใหม่ลงใน container
        $('#productListContainer').append(newProductHtml);

        // 📌 ทำให้ Select2 ทำงานกับสินค้าใหม่
        setTimeout(() => {
            $(`#productSelect${newProductCount}`).select2({
                placeholder: "เลือกสินค้า",
                allowClear: true
            });
            $(`#planSelect${newProductCount}`).select2({
                placeholder: "เลือกแพ็คเกจ",
                allowClear: true
            });
        }, 100); // รอโหลด DOM ให้เสร็จก่อนใช้ Select2

        updateProductList(); // อัปเดตหมายเลขสินค้าใหม่
    });
</script>

<script>
    // เมื่อเลือกสินค้าในแต่ละรายการ
    $(document).on('change', '.product-select', function() {
        const productCount = $(this).attr('id').replace('productSelect', ''); // ดึง productCount จาก ID
        const productId = $(this).val(); // รับค่าจากการเลือกสินค้า
        const planSelect = $(`#planSelect${productCount}`);

        // รีเซ็ตตัวเลือกแพ็คเกจ
        planSelect.empty();
        planSelect.append('<option selected disabled value="">-- กรุณาเลือกแพ็คเกจ --</option>');

        // ฟิลเตอร์แพ็คเกจตามสินค้า
        const filteredPlans = productPlans.filter(plan => plan.products_id == productId);

        // ตรวจสอบว่ามีแพ็คเกจตรงกับสินค้าหรือไม่
        if (filteredPlans.length > 0) {
            filteredPlans.forEach((plan, index) => {
                planSelect.append(`
                <option value="${plan.products_plans_id}">${plan.day} ${plan.name}</option>
            `);
            });

            // ตรวจสอบว่า product นี้เป็น source jtr หรือไม่
            const selectedProduct = products.find(product => product.products_id == productId); // ค้นหาสินค้าจากข้อมูล products
            if (selectedProduct && selectedProduct.source === 'jtr') {
                // เลือกแพ็คเกจแรกโดยอัตโนมัติ
                planSelect.val(filteredPlans[0].products_plans_id).trigger('change');
            }
        } else {
            planSelect.append('<option disabled value="">ไม่มีแพ็คเกจสำหรับสินค้านี้</option>');
        }

        // คำนวณราคาหลังจากเลือกสินค้าใหม่
        calculateDiscountedPrice(productCount);
    });

    // เมื่อเลือกแพ็คเกจ
    $(document).on('change', '.product-select, .form-select', function() {
        const productCount = $(this).closest('.product-item').find('.product-select').attr('id').replace('productSelect', ''); // ดึง productCount จาก ID
        const productId = $(`#productSelect${productCount}`).val(); // รับค่าจากการเลือกสินค้า
        const planId = $(`#planSelect${productCount}`).val(); // รับค่าจากการเลือกแพ็คเกจ
        const initialPriceInput = $(`#initial_price${productCount}`);

        if (productId && planId) {
            // หาราคาจาก products_plans ที่ตรงกับ productId และ planId
            const selectedPlan = productPlans.find(plan => plan.products_id == productId && plan.products_plans_id == planId);

            if (selectedPlan) {
                // แสดงราคาใน input
                initialPriceInput.val(selectedPlan.initial_price);
            }
        }

        // คำนวณราคาหลังจากเลือกแพ็คเกจใหม่
        calculateDiscountedPrice(productCount);
    });

    // เมื่อกรอกส่วนลด
    $(document).on('input', '.discount-baht', function() {
        const productCount = $(this).attr('id').replace('discountBahtInput', ''); // ดึง productCount จาก ID
        calculateDiscountedPrice(productCount);
    });

    function calculateDiscountedPrice(productCount) {
        // ดึงค่าจาก input
        let initialPrice = parseFloat(document.getElementById(`initial_price${productCount}`).value) || 0;

        // ดึงค่าส่วนลดเป็นบาท
        let discountBaht = parseFloat(document.getElementById(`discountBahtInput${productCount}`).value) || 0;

        // ดึงค่าจำนวนสินค้าที่เลือก
        let quantity = parseInt(document.getElementById(`quantityInput${productCount}`).value) || 1;

        // คำนวณราคาต่อหน่วยและราคารวมต่อรายการ
        let priceAfterDiscount = initialPrice;
        let totalPrices = priceAfterDiscount * quantity;
        let totalPrice = totalPrices - discountBaht;

        // อัปเดตราคารวมของสินค้าแต่ละตัว
        document.getElementById(`totalPrice${productCount}`).value = totalPrice.toFixed(2);

        // คำนวณราคารวมทั้งหมดจากทุก `totalPrice`
        updateOverallTotalPrice();
    }

    // เมื่อคลิกปุ่มลบ .product-item
    $(document).on('click', '.remove-item', function() {
        // ลบ .product-item ที่ปุ่มนี้อยู่
        $(this).closest('.product-item').remove();

        // อัปเดตราคารวมทั้งหมดหลังจากลบ
        updateOverallTotalPrice();
    });

    // ฟังก์ชันการคำนวณราคาหลังจากหักส่วนลด
    function updateOverallTotalPrice() {
        let overallTotal = 0;

        // เลือกทุกๆ .product-item และคำนวณผลรวม
        $('.product-item').each(function() {
            const itemTotal = parseFloat($(this).find('[id^="totalPrice"]').val()) || 0;
            overallTotal += itemTotal; // บวกค่าของแต่ละรายการ
        });

        // เมื่อกรอกส่วนลด
        const discountPrice = parseFloat($('#final_discount').val()) || 0; // รับค่าจาก input ที่มี id="price"
        console.log("ค่าที่กรอกในราคา:", discountPrice); // ตรวจสอบว่าได้ค่าจริงหรือไม่

        // ตรวจสอบค่าที่กรอก
        if (isNaN(discountPrice) || discountPrice < 0) {
            alert("กรุณากรอกส่วนลดที่เป็นตัวเลขที่ถูกต้อง");
            $('#final_discount').val(''); // เคลียร์ค่าในช่องกรอก
            return; // หยุดการคำนวณหากกรอกไม่ถูกต้อง
        }

        // ลดค่าจากราคาทั้งหมดตามที่กรอกใน input
        let updatedTotal = overallTotal - discountPrice;

        // ตรวจสอบว่า updatedTotal จะเป็นค่าลบหรือไม่ ถ้าเป็นค่าลบให้ตั้งเป็น 0
        updatedTotal = updatedTotal < 0 ? 0 : updatedTotal;

        // อัปเดตราคารวมทั้งหมดที่ #totalPriceDisplay
        $('#totalPriceDisplay').val(updatedTotal.toFixed(2)); // แสดงผลลัพธ์ที่คำนวณใหม่ในรูปแบบทศนิยม 2 ตำแหน่ง
    }

    // เมื่อกรอกส่วนลดใน #price ให้เรียกใช้ updateOverallTotalPrice()
    $(document).on('input', '#final_discount', function() {
        updateOverallTotalPrice();
    });
</script>

<script>
    $(document).on('input', '[id^="discountInput"]', function() {
        const productCount = $(this).attr('id').replace('discountInput', '');
        const discountPercent = parseFloat($(this).val()) || 0;

        if (discountPercent) {
            $(`#discountBahtInput${productCount}`).prop('disabled', true).val('');
        } else {
            $(`#discountBahtInput${productCount}`).prop('disabled', false);
        }

        // ✅ ตรวจสอบว่าเปอร์เซ็นต์ส่วนลดไม่เกิน 100%
        if (discountPercent > 100) {
            $(this).addClass('is-invalid');
            $(`#discountError${productCount}`).text("ส่วนลดต้องไม่เกิน 100%").show();
        } else {
            $(this).removeClass('is-invalid');
            $(`#discountError${productCount}`).hide();
        }

        calculateDiscountedPrice(productCount);
    });

    $(document).on('input', '[id^="discountBahtInput"]', function() {
        const productCount = $(this).attr('id').replace('discountBahtInput', '');
        const discountBaht = parseFloat($(this).val()) || 0;
        const basePrice = parseFloat($(`#basePrice${productCount}`).val()) || 0;

        if (discountBaht) {
            $(`#discountInput${productCount}`).prop('disabled', true).val('');
        } else {
            $(`#discountInput${productCount}`).prop('disabled', false);
        }

        calculateDiscountedPrice(productCount);
    });
</script>

<script>
    function updateSelectedImage(selectedImageId) {
        // URL ของ API
        const apiUrl = '{{ route('post_package_pic_status_home')}}';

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
    document.getElementById('package_product_form').addEventListener('submit', function(event) {
        event.preventDefault(); // หยุดการรีโหลดหน้าเว็บเมื่อส่งฟอร์ม

        // เรียกใช้ฟังก์ชันสำหรับส่งข้อมูลผ่าน axios
        submitForm();
    });
    // Submit form with Axios
    function submitForm() {
        const package_product_id = document.getElementById('package_product_id').value;
        const package_product_name = document.getElementById('package_product_name').value;
        const totalPriceDisplay = document.getElementById('totalPriceDisplay').value;
        const final_discount = document.getElementById('final_discount').value;

        // ดึงค่าจาก CKEditor
        const desciption_text = CKEDITOR.instances.editor.getData();
        const highlight_text = CKEDITOR.instances.editor2.getData();
        const about_us_text = CKEDITOR.instances.editor3.getData();
        const special_offer_text = CKEDITOR.instances.editor4.getData();
        const voucher_note_text = CKEDITOR.instances.editor5.getData();
        const contact_text = CKEDITOR.instances.editor6.getData();
        const product_return_name = CKEDITOR.instances.editor7.getData();
        const product_return_policy_name = CKEDITOR.instances.editor8.getData();

        // ดึงค่า tags เป็น string
        const tagString = gatherProduct();
        if (tagString === null) return; // ถ้าค่า null ให้หยุดทำงาน

        const productsPlans = [];

        $('#productListContainer .product-item').each(function() {
            const productId = $(this).find('.product-select').val();
            const planId = $(this).find('[id^="planSelect"]').val();
            const initial_price = $(this).find('[id^="initial_price"]').val();
            const calculatedPrice = $(this).find('[id^="calculatedPrice"]').val();
            const qty = $(this).find('[id^="quantityInput"]').val();
            const discount = $(this).find('[id^="discountInput"]').val();
            const discountBaht = $(this).find('[id^="discountBahtInput"]').val();
            const totalPrice = $(this).find('[id^="totalPrice"]').val();

            productsPlans.push({
                package_product_id: package_product_id,
                products_id: productId,
                products_plans_id: planId,
                initial_price: initial_price,
                calculated_price: calculatedPrice,
                qty: qty,
                discount: discount,
                discount_baht: discountBaht,
                total_price: totalPrice
            });
        });

        const formData = new FormData();
        formData.append('package_product_id', package_product_id);
        formData.append('package_product_name', package_product_name);
        formData.append('totalPriceDisplay', totalPriceDisplay);
        formData.append('final_discount', final_discount);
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

        formData.append('products_plans', JSON.stringify(productsPlans));

        formData.append('tags', tagString);


        for (var i = 0; i < coverimg.length; i++) {
            formData.append('coverimg[]', coverimg[i]);
        }
        for (var i = 0; i < deletedCoverImageIds.length; i++) {
            formData.append('deletedCoverImageIds[]', deletedCoverImageIds[i]);
        }

        // ใช้ axios เพื่อส่งข้อมูล
        axios.post("{{ route('post_package_product_edit') }}", formData, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                Swal.fire({
                    title: 'บันทึกข้อมูลสำเร็จ',
                    icon: 'success',
                    showConfirmButton: false
                });
                // ป้องกันการรีโหลดหน้าเว็บหลังจากบันทึกสำเร็จ
            })
            .catch(function(error) {
                console.log(error);
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: error.response.data.message, // แสดงข้อความผิดพลาดจาก backend
                    icon: 'error',
                    showConfirmButton: false,
                    showCancelButton: false,
                });
            });
    }
</script>
@endsection
