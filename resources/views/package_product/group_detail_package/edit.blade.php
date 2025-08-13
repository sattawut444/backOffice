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
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>กรอกรายละเอียดสินค้า</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-5"></div>
                            <div class="col-md-3">
                                <button type="button" id="addProductBtn" class="btn btn-primary mb-2">+ เพิ่มสินค้า</button>
                            </div>
                        </div>
                        <div id="modelproduct" class="col-md-12 mb-3"></div>

                        <div class="card-body add-post">
                            <!-- รายละเอียดสินค้า -->
                                <div class="mb-3 form-with-border dropdown">
                                    <input class="form-control" id="desciption_name_title" value="รายละเอียดสินค้า"
                                        data-bs-toggle="collapse" href="#desciptionCollapse" role="button"
                                        aria-expanded="false" aria-controls="desciptionCollapse">
                                    <div class="collapse" id="desciptionCollapse">
                                        <textarea name="desciption_text" id="editor" class="form-control mt-2" placeholder="กรอกรายละเอียดสินค้า..."></textarea>
                                        <br>
                                        <input class="form-control" type="file" id="desciptionfileupload"
                                            name="desciptionfiles[]" multiple accept=".webp">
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
                                        <input class="form-control" type="file" id="highlightfileupload"
                                            name="highlight[]" multiple accept=".webp">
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
                                        <input class="form-control" type="file" id="about_usfileupload"
                                            name="about_us[]" multiple accept=".webp">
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
                                        <input class="form-control" type="file" id="special_offerfileupload"
                                            name="special_offer[]" multiple accept=".webp">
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
                                        <input class="form-control" type="file" id="voucher_notefileupload"
                                            name="voucher_note[]" multiple accept=".webp">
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
                                        <input class="form-control" type="file" id="contactfileupload"
                                            name="contact[]" multiple accept=".webp">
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
                                 <!-- Tags -->
                                 {{-- <div class="col-md-12">
                                    <label class="form-label" for="tags">Tags</label>
                                        <input name="tags" id="tags" placeholder="#tags"
                                        value="{{ implode(',', $products_tage->toArray()) }}">

                                </div> --}}
                            </div>

                            <div class="btn-showcase text-end">
                                <button class="btn btn-primary" id="saveProductBtn" type="submit">เพิ่มสินค้า</button>
                            </div>




                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.min.js"></script>
<script src="{{ asset('assets/js/editor/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/js/editor/ckeditor/adapters/jquery.js') }}"></script>
<script src="{{ asset('assets/js/slick/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/slick/slick.js') }}"></script>
<script src="{{ asset('assets/js/header-slick.js') }}"></script>
<script src="{{ asset('assets/js/dropzone/dropzone.js') }}"></script>
<script src="{{ asset('assets/js/dropzone/dropzone-script.js') }}"></script>
<script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('assets/js/email-app.js') }}"></script>
<script src="{{ asset('assets/js/form-validation-custom.js') }}"></script>
<script src="{{ asset('assets/js/flat-pickr/flatpickr.js') }}"></script>
<script src="{{ asset('assets/js/flat-pickr/custom-flatpickr.js') }}"></script>
<script src="{{ asset('assets/js/select2/tagify.js') }}"></script>
<script src="{{ asset('assets/js/select2/tagify.polyfills.min.js') }}"></script>
<script src="{{ asset('assets/js/select2/intltelinput.min.js') }}"></script>
<script src="{{ asset('assets/js/add-product/select4-custom.js') }}"></script>
<script src="{{ asset('assets/js/custom-add-product.js') }}"></script>
<script src="{{ asset('assets/js/height-equal.js') }}"></script>
<script src="{{ asset('assets/js/tooltip-init.js') }}"></script>
<script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>

<script>
    // Initialize CKEDITOR instances
    CKEDITOR.replace('editor', { filebrowserImageBrowseUrl: '{{ route('gallery') }}' });
    CKEDITOR.replace('editor2', { filebrowserImageBrowseUrl: '{{ route('gallery') }}' });
    CKEDITOR.replace('editor3', { filebrowserImageBrowseUrl: '{{ route('gallery') }}' });
    CKEDITOR.replace('editor4', { filebrowserImageBrowseUrl: '{{ route('gallery') }}' });
    CKEDITOR.replace('editor5', { filebrowserImageBrowseUrl: '{{ route('gallery') }}' });
    CKEDITOR.replace('editor6', { filebrowserImageBrowseUrl: '{{ route('gallery') }}' });
    CKEDITOR.replace('editor7', { filebrowserImageBrowseUrl: '{{ route('gallery') }}' });
    CKEDITOR.replace('editor8', { filebrowserImageBrowseUrl: '{{ route('gallery') }}' });

    // Function to collect data for each product
function gatherProductData() {
    const products = [];
    document.querySelectorAll('#modelproduct .product-item').forEach((item) => {
        const productTripId = item.querySelector('.product-select').value;
        const productTripPlanId = item.querySelector('.product-plan-select').value;
        products.push({ product_trip_id: productTripId, product_trip_plan_id: productTripPlanId });
    });
    return products;
}

   // Counter to keep track of product numbering
   let productCounter = 1;

// Function to add a new product row
document.getElementById('addProductBtn').addEventListener('click', function () {
    const newProductDiv = document.createElement('div');
    newProductDiv.classList.add('col-md-12', 'mb-3', 'product-item');
    newProductDiv.innerHTML = getProductRowHTML(productCounter); // Use productCounter for unique IDs
    document.getElementById('modelproduct').appendChild(newProductDiv);
    addProductSelectEventListener(`product_trip_id${productCounter}`);
    productCounter++; // Increment counter for the next product
});

// Function to get HTML for a new product row
function getProductRowHTML(counter) {
    return `
        <div class="row mb-3 align-items-end product-item">
            <div class="col-md-5">
                <label class="form-label">สินค้า ${counter}</label>
                <select class="form-select product-select" id="product_trip_id${counter}" required>
                    <option selected disabled value="">-- กรุณาเลือก สินค้า --</option>
                    @foreach ($product_trip as $item)
                        <option value="{{ $item->products_id }}">{{ $item->product_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">เเพ็คสินค้า</label>
                <select class="form-select product-plan-select" id="product_trip_plan_id${counter}" required>
                    <option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-item">ลบ</button>
            </div>
        </div>
    `;
}

// Event delegation for delete button
document.getElementById('modelproduct').addEventListener('click', function (event) {
    if (event.target.classList.contains('remove-item')) {
        event.target.closest('.product-item').remove();
    }
});

// Add event listener to load product plans dynamically based on selection
function addProductSelectEventListener(selectId) {
    const selectElement = document.getElementById(selectId);
    if (!selectElement) return;

    selectElement.addEventListener('change', function () {
        const productId = this.value;
        if (!productId) return;

        const productPlanSelect = document.getElementById(`product_trip_plan_id${selectId.replace('product_trip_id', '')}`);
        if (!productPlanSelect) return;

        const url = `{{ url('/api/getproductplan') }}/${productId}`;
        fetch(url)
            .then(response => response.ok ? response.json() : Promise.reject('Network response was not ok'))
            .then(data => {
                productPlanSelect.innerHTML = '<option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>';
                data.forEach(plan => { productPlanSelect.innerHTML += `<option value="${plan.products_plans_id}">${plan.nameplan}</option>`; });
            })
            .catch(error => console.error('Error fetching product plans:', error));
    });
}
    // Submit form data
    document.getElementById('saveProductBtn').addEventListener('click', function (event) {
        event.preventDefault();
        var products = gatherProductData();
        var desciption_text = CKEDITOR.instances.editor.getData();
        var highlight_text = CKEDITOR.instances.editor2.getData();
        var about_us_text = CKEDITOR.instances.editor3.getData();
        var special_offer_text = CKEDITOR.instances.editor4.getData();
        var voucher_note_text = CKEDITOR.instances.editor5.getData();
        var contact_text = CKEDITOR.instances.editor6.getData();
        var product_return_name = CKEDITOR.instances.editor7.getData();
        var product_return_policy_name = CKEDITOR.instances.editor8.getData();

        var formData = new FormData();
        formData.append('products', JSON.stringify(products));
        formData.append('desciption_text', desciption_text);
        formData.append('highlight_text', highlight_text);
        formData.append('about_us_text', about_us_text);
        formData.append('special_offer_text', special_offer_text);
        formData.append('voucher_note_text', voucher_note_text);
        formData.append('contact_text', contact_text);
        formData.append('product_return_name', product_return_name);
        formData.append('product_return_policy_name', product_return_policy_name);

        const url = "{{ route('post_group_detail_edit') }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        Swal.fire({ title: 'กำลังบันทึกข้อมูล', html: '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>', showConfirmButton: false, allowOutsideClick: false });

        axios.post(url, formData, {
            headers: { 'Content-Type': 'multipart/form-data', 'X-CSRF-TOKEN': csrfToken },
        })
        .then(function(response) {
            Swal.fire({ title: 'บันทึกข้อมูลสำเร็จ', icon: 'success', showConfirmButton: false, timer: 1500 });
            setTimeout(() => { window.location.replace("{{ route('dashboardproducts') }}"); }, 2000);
        })
        .catch(function(error) {
            Swal.fire({ title: 'เกิดข้อผิดพลาด', text: error.response.data.message, icon: 'error', showConfirmButton: true });
        });
    });
</script>

@endsection
