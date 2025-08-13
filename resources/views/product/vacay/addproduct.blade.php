@extends('layouts')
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

                                <div class="mb-3">
                                    <label for="countries">
                                        <h5><b>ประเทศ:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <select class="js-example-basic-multiple col-sm-12 job-select2" id="countries[]" multiple disabled>
                                        @foreach ($countries as $item)
                                            <option selected disabled value="">{{ $item }}</option>
                                        @endforeach
                                    </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกหมวดหมู่หลักสินค้า</div>
                                        </div>
                                </div>

                                <div class="mb-3">
                                    <label for="region">
                                        <h5><b>ภูมิภาค:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <select class="js-example-basic-multiple col-sm-12 job-select2" id="region[]" multiple>
                                        @foreach ($region as $item)
                                            <option value="{{ $item->name }}">
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกหมวดหมู่หลักสินค้า</div>
                                        </div>
                                </div>

                                <div class="row">
                                    <div class=" mb-3">
                                        <label for="product_type_name">
                                            <h5><b>หมวดหมู่หลักสินค้า: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2" id="group_product[]"
                                            multiple>
                                            @foreach ($main_categories as $item)
                                                <option value="{{ $item->main_categories_id }}" >
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกหมวดหมู่หลักสินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class=" mb-3">
                                        <label for="product_type_name">
                                            <h5><b>หมวดหมู่ย่อยสินค้า 1: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories1[]" multiple>
                                            @foreach ($main_sub_categories1 as $item)
                                                <option value="{{ $item->main_sub_categories1_id }}">{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกหมวดหมู่ย่อยสินค้า 1</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class=" mb-3">
                                        <label for="product_type_name">
                                            <h5><b>หมวดหมู่ย่อยสินค้า 2: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories2[]" multiple>
                                            @foreach ($main_sub_categories2 as $item)
                                                <option value="{{ $item->main_sub_categories2_id }}" >{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกหมวดหมู่หลักสินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class=" mb-3">
                                        <label for="product_type_name">
                                            <h5><b>หมวดหมู่ย่อยสินค้า 3: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories3[]" multiple>
                                            @foreach ($main_sub_categories3 as $item)
                                                <option value="{{ $item->main_sub_categories3_id }}" >{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกหมวดหมู่หลักสินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class=" mb-3">
                                        <label for="product_type_name">
                                            <h5><b>หมวดหมู่ย่อยสินค้า 4: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories4[]" multiple>
                                            @foreach ($main_sub_categories4 as $item)
                                                <option value="{{ $item->main_sub_categories4_id }}" >{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกหมวดหมู่หลักสินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทสินค้า:<span class="font-danger">*</span> </b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" id="product_type_name" required="">
                                            <option selected disabled value="">-- กรุณาเลือก ประเภทสินค้า --</option>
                                            @foreach ($product_type as $item)
                                                <option id="product_type_type" value="{{ $item->product_type_id }}">{{ $item->name_type }}
                                                </option>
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
                                        <input class="form-control" type="file" id="coverfileupload" name="cover[]"
                                            multiple accept=".webp">
                                        <div id="coverImagePreview"></div>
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
                                    @foreach ($product_plan as $item)
                                        <input type="hidden" id="vacay_plans_id{{ $count }}"
                                            value="{{ $item->pk_id  }}">
                                        <div class="col-md-3 mb-3">
                                            <div>
                                                <label class="form-label">รายละเอียด plans ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    id="plans{{ $count }}" value="{{ $item->validity_date }} Days">
                                            </div>
                                        </div>
                                        <input type="hidden" id="initial_price_ad{{ $count }}"
                                            value="{{ $item->wholesale_price }}">
                                        <input type="hidden" id="plans_type_ad{{ $count }}" value="sim">
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">Category: (หมวดหมู่)</label>
                                                <input class="form-control" id="category{{ $count }}" type="text"
                                                    value="{{$item->data_details}}">
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคาตั้งต้น (จากคิดสูตร) ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    value="{{$item->price}}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคาโปร ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control "
                                                    id="price_ad{{ $count }}" type="text"
                                                    value="0">
                                                <!-- You might want to display either `original_amount` or `sum` here as per your need. The current code shows `sum` twice. -->
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคา Flash_sale ที่ {{ $loop->iteration }}: </label>
                                                <input class="form-control price-inputad"
                                                    id="flash_sale_price_ad{{ $count }}" disabled type="text"
                                                    value="0">
                                            </div>
                                        </div>
                                        @php $count ++ ; @endphp
                                    @endforeach
                                </div>
                                <div class="mb-3">
                                    <label for="desciption">
                                        <h5><b>รายละเอียดสินค้า : </b></h5>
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
        CKEDITOR.replace('editor', { filebrowserImageBrowseUrl: '{{ route('gallery') }}'});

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

        const highlightimg = [];
        document.getElementById('highlightfileupload').addEventListener('change', function() {
            handleFileUpload('highlightfileupload', 'highlightImagePreview', highlightimg);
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

        function submit_form() {
            event.preventDefault();

            var tags = Array.from(tagify.value).map(tag => tag.value); // Get tags value as array
            var id_api = document.getElementById('id_api').value;
            var product_name = document.getElementById('product_name').value;
            const region = getSelectValues(document.getElementById('region[]'));
            var product_type_name = document.getElementById('product_type_name').value;
            var type_form = document.getElementById('type_form').value;
            var promotion_start_date = document.getElementById('promotion_start_date').value;
            var promotion_start_time = document.getElementById('promotion_start_time').value;
            var promotion_end_date = document.getElementById('promotion_end_date').value;
            var promotion_end_time = document.getElementById('promotion_end_time').value;
            const group_product = getSelectValues(document.getElementById('group_product[]'));
            const product_main_sub_categories1 = getSelectValues(document.getElementById('product_main_sub_categories1[]'));
            const product_main_sub_categories2 = getSelectValues(document.getElementById('product_main_sub_categories2[]'));
            const product_main_sub_categories3 = getSelectValues(document.getElementById('product_main_sub_categories3[]'));
            const product_main_sub_categories4 = getSelectValues(document.getElementById('product_main_sub_categories4[]'));

            var desciption_text = CKEDITOR.instances['editor'].getData();

            var planData = []; // Initialize an empty array to store the plan data
            @foreach ($product_plan as $item)
                var vacayPlansidValue = document.getElementById('vacay_plans_id{{ $loop->index + 1 }}').value;
                // var usdpriceValue = document.getElementById('usd_price{{ $loop->index + 1 }}').value;
                var planValue = document.getElementById('plans{{ $loop->index + 1 }}').value;
                var planstypeadValue = document.getElementById('plans_type_ad{{ $loop->index + 1 }}').value;
                var initialpriceadValue = document.getElementById('initial_price_ad{{ $loop->index + 1 }}').value;
                var categoryValue = document.getElementById('category{{ $loop->index + 1 }}').value;
                var priceadValue = document.getElementById('price_ad{{ $loop->index + 1 }}').value;
                var flash_sale_price_ad = document.getElementById('flash_sale_price_ad{{ $loop->index + 1 }}').value;
                // Create an object with the captured values
                var planObject = {
                    plans: planValue,
                    vacay_plans_id: vacayPlansidValue,
                    // usd_price: usdpriceValue,
                    plans_type_ad: planstypeadValue,
                    category: categoryValue,
                    initial_price_ad: initialpriceadValue,
                    price_ad: priceadValue,
                    flash_sale_price_ad: flash_sale_price_ad,
                };

                // Push the object containing plan data to the planData array
                planData.push(planObject);
            @endforeach

            // Loop through each input field generated by the Blade template

            var formData = new FormData();
            formData.append('id_api', id_api);
            formData.append('product_name', product_name);
            formData.append('group_product', group_product);
            formData.append('region', region);
            formData.append('product_type_name', product_type_name);
            formData.append('productType', product_type_type);
            formData.append('type_form', type_form);
            formData.append('promotion_start_date', promotion_start_date);
            formData.append('promotion_start_time', promotion_start_time);
            formData.append('promotion_end_date', promotion_end_date);
            formData.append('promotion_end_time', promotion_end_time);
            formData.append('desciption_text', desciption_text);
            formData.append('plans', JSON.stringify(planData));
            formData.append('tags', JSON.stringify(tags)); // Append tags to formData

            // console.log('planData',planData)
            group_product.forEach(group_product => formData.append('group_product[]', group_product));
            product_main_sub_categories1.forEach(product_main_sub_categories1 => formData.append('product_main_sub_categories1[]', product_main_sub_categories1));
            product_main_sub_categories2.forEach(product_main_sub_categories2 => formData.append('product_main_sub_categories2[]', product_main_sub_categories2));
            product_main_sub_categories3.forEach(product_main_sub_categories3 => formData.append('product_main_sub_categories3[]', product_main_sub_categories3));
            product_main_sub_categories4.forEach(product_main_sub_categories4 => formData.append('product_main_sub_categories4[]', product_main_sub_categories4));


            for (var i = 0; i < coverimg.length; i++) {
                formData.append('coverimg[]', coverimg[i]);
            }

            for (var i = 0; i < highlightimg.length; i++) {
                formData.append('highlightimg[]', highlightimg[i]);
            }

            // for (let [key, value] of formData.entries()) {
            //     console.log(`${key}: ${value}`);
            // }



            const url = "{{ route('post_addproductVacay') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Show loading message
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
                        var url ="{{ route('dashboardproducts') }}";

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
