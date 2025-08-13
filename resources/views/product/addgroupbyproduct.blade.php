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
                        <h4>Add Group products</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-5"></div>
                            <div class="col-md-3">
                                <button type="button" id="addProductBtns" class="btn btn-primary mb-2">+ เพิ่มสินค้า</button>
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
                                <button class="btn btn-primary" id="addProductBtn" type="submit">เพิ่มสินค้า</button>

                            </div>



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
    <!-- Plugins JS Ends-->
    <!-- Theme js-->

    <script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>

    <script>
        CKEDITOR.replace('editor', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor2', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor3', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor4', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor5', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor6', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor7', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor8', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });

        // Initialize Tagify
        var input = document.querySelector('#tags');
        var tagify = new Tagify(input, {
            delimiters: ",", // Separate tags with a comma
            pattern: /#[\w\u0E00-\u0E7F]+/, // Allow hashtags including Thai characters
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
    function addProductSelectEventListener(selectId) {
    const selectElement = document.getElementById(selectId);
    if (selectElement) {
        // Initialize Select2 for the newly added select element
        $(selectElement).select2();

        // Use jQuery's "on" method to listen for changes on dynamically added Select2 elements
        $(selectElement).on('change', function() {
            const productId = this.value; // Get the selected product ID

            if (!productId) {
                console.log('No product selected'); // Debugging line
                return; // Exit if no product is selected
            }

            console.log('Product selected:', productId);
        });
    }
}

document.getElementById('addProductBtns').addEventListener('click', function() {
    const productCount = document.querySelectorAll('#modelproduct .product-item').length + 1;
    const newProductDiv = document.createElement('div');
    newProductDiv.classList.add('col-md-12', 'mb-3', 'product-item');
    newProductDiv.innerHTML = `
        <div class="row mb-3">
    <div class="d-flex align-items-end">
        <div class="flex-grow-1 me-2">
            <label class="form-label" for="product_trip">สินค้า ${productCount}</label>
            <select class="form-select product-select" id="product_trip_id${productCount}" required>
                <option selected disabled value="">-- กรุณาเลือก สินค้า --</option>
                @foreach ($products as $item)
                    <option value="{{ $item->products_id }}">
                        {{ $item->product_name }}
                    </option>
                @endforeach
            </select>
            <div class="invalid-feedback">
                กรุณาเลือกสินค้า
            </div>
        </div>
        <div class="align-self-center">
            <button class="btn btn-danger remove-item" type="button">ลบ</button>
        </div>
    </div>
</div>

    `;
    document.getElementById('modelproduct').appendChild(newProductDiv);
    updateProductLabelsAndIds(); // Update labels and IDs after adding a new product
    addProductSelectEventListener(`product_trip_id${productCount}`);
    $(`#product_trip_id${productCount}`).select2();
});

function updateProductLabelsAndIds() {
    const productItems = document.querySelectorAll('#modelproduct .product-item');
    productItems.forEach((item, index) => {
        item.querySelector('label').textContent = `สินค้า ${index + 1}`;
        item.querySelector('select.product-select').id = `product_trip_id${index + 1}`;
        addProductSelectEventListener(`product_trip_id${index + 1}`);
    });
}

document.addEventListener('click', function(event) {
    if (event.target.classList.contains('remove-item')) {
        const itemDiv = event.target.closest('.product-item');
        itemDiv.remove();
        updateProductLabelsAndIds(); // Update labels and IDs after removing a product
    }
});

// Initialize event listeners for existing product selects
document.querySelectorAll('.product-select').forEach(select => {
    addProductSelectEventListener(select.id);
});

</script>
    <script>

            // Initializing Tagify
        var input = document.querySelector('#tags');
        var tagify = new Tagify(input, {
            delimiters: ", ",  // Separate tags with a comma and space
            pattern: /^#[\w\u0E00-\u0E7F]+$/,  // Regex pattern for hashtags including Thai characters
        });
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
    </script>

<script>

    function gatherProductData() {
            const products = [];
            const productItems = document.querySelectorAll('#modelproduct .product-item');
            productItems.forEach((item, index) => {
                const productData = {
                    productId: item.querySelector(`#product_trip_id${index + 1}`).value,

                };
                products.push(productData);
            });
            return products;
        }

    function submit_form() {
        event.preventDefault();  // Prevent form from submitting in the traditional way

            var products = gatherProductData();
            var desciption_text = CKEDITOR.instances.editor.getData();
            var highlight_text = CKEDITOR.instances.editor2.getData();
            var about_us_text = CKEDITOR.instances.editor3.getData();
            var special_offer_text = CKEDITOR.instances.editor4.getData();
            var voucher_note_text = CKEDITOR.instances.editor5.getData();
            var contact_text = CKEDITOR.instances.editor6.getData();
            var product_return_name = CKEDITOR.instances.editor7.getData();
            var product_return_policy_name = CKEDITOR.instances.editor8.getData();

            var planData = []; // Initialize an empty array to store the plan data

            // Loop through each input field generated by the Blade template
            //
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

            formData.append('desciption_name_title', document.getElementById('desciption_name_title').value);
            formData.append('highlight_name_title', document.getElementById('highlight_name_title').value);
            formData.append('about_us_name_title', document.getElementById('about_us_name_title').value);
            formData.append('special_offer_name_title', document.getElementById('special_offer_name_title').value);
            formData.append('voucher_note_name_title', document.getElementById('voucher_note_name_title').value);
            formData.append('contact_name_title', document.getElementById('contact_name_title').value);
            formData.append('product_return_name_title', document.getElementById('product_return_name_title').value);
            formData.append('product_return_policy_name_title', document.getElementById('product_return_policy_name_title').value);

            console.log('Products Data:', gatherProductData());
            // console.log('products_id:', document.getElementById('products_id').value);

            console.log('desciption',desciption_text);
            console.log('special_offer_text',special_offer_text);
            console.log('voucher_note_text',voucher_note_text);
            console.log('contact_text',contact_text);
            console.log('product_return_name',product_return_name);
            console.log('product_return_policy_name',product_return_policy_name);
        // Send data to the server using Axios
        const url = "{{ route('post_addgroupbyproduct') }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Show loading message using SweetAlert
        Swal.fire({
            title: 'กำลังบันทึกข้อมูล',
            html: '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        // Send AJAX request using Axios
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
                timer: 1500,
            });
            setTimeout(() => {
                window.location.replace("{{ route('dashboardproducts') }}");
            }, 2000);
        })
        .catch(function(error) {
            // Handle error
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: error.response.data.message, // Display the error message
                icon: 'error',
                showConfirmButton: true,
            });
        });
    }

    // Add event listener to the button
    document.getElementById('addProductBtn').addEventListener('click', function(event) {
        submit_form();  // Call the function when the button is clicked
    });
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


@endsection
