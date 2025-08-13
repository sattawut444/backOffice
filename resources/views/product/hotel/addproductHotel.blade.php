@extends('layouts')
@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">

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
                        <h4>Add Hotel</h4>
                    </div>
                    <div class="card-body add-post">
                        <form id="productForm" class="row needs-validation" novalidate>
                            <div class="col-sm-12">
                                <!-- ชื่อสินค้า -->
                                <div class="mb-3">
                                    <label for="product_name">
                                        <h5><b>ชื่อสินค้า:<span class="font-danger">*</span></b></h5>
                                    </label>
                                    <input class="form-control border border-dark" id="product_name" type="text" value="" required>
                                    <div class="invalid-feedback">กรุณากรอกชื่อสินค้า</div>
                                </div>

                                 <!-- address -->
                                 <div class="mb-3">
                                    <label for="address">
                                        <h5><b>ที่อยู่:<span class="font-danger">*</span></b></h5>
                                    </label>
                                    <input class="form-control border border-dark" id="address" type="text" value="" required>
                                    <div class="invalid-feedback">กรุณากรอกที่อยู่</div>
                                </div>

                                 <!-- detail -->
                                 <div class="mb-3">
                                    <label for="detail">
                                        <h5><b>รายละเอียด:<span class="font-danger">*</span></b></h5>
                                    </label>
                                    <input class="form-control border border-dark" id="detail" type="text" value="" required>
                                    <div class="invalid-feedback">กรุณากรอกรายละเอียด</div>
                                </div>
                                 <!-- phone -->
                                 <div class="mb-3">
                                    <label for="detail">
                                        <h5><b>เบอร์โทร:<span class="font-danger">*</span></b></h5>
                                    </label>
                                    <input class="form-control border border-dark" id="phone_number" type="phone_number" value="" required>
                                    <div class="invalid-feedback">กรุณากรอกรายละเอียด</div>
                                </div>
                                 <!-- facilities -->
                                 <div class="mb-3">
                                    <label for="detail">
                                        <h5><b>สิ่งอำนวยความสะดวก:<span class="font-danger">*</span></b></h5>
                                    </label>
                                    <input class="form-control border border-dark" id="facilities" type="facilities" value="" required>
                                    <div class="invalid-feedback">กรุณากรอกรายละเอียด</div>
                                </div>
                                <!-- ประเภทสินค้า -->
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทสินค้า:<span class="font-danger">*</span> </b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" id="product_type_name" required="">
                                            <option selected disabled value="">-- กรุณาเลือก ประเภทสินค้า --</option>
                                            @foreach ($product_type as $item)
                                                <option value="{{ $item->product_type_id }}">{{ $item->name_type }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทสินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- ประเภทcatagory -->
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="category">
                                            <h5><b>category:<span class="font-danger">*</span> </b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" id="category" required="">
                                            <option selected disabled value="">-- กรุณาเลือก ประเภทสินค้า --</option>
                                            @foreach ($hotel_category as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทสินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- ประเภท hotel type -->
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="type">
                                            <h5><b>hotel type:<span class="font-danger">*</span> </b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" id="type" required="">
                                            <option selected disabled value="">-- กรุณาเลือก ประเภทสินค้า --</option>
                                            @foreach ($hotel_type as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือก hotel type</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ฟอร์มสินค้า -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>
                                            <h5><b>รูปแบบฟอร์มสินค้า:<span class="font-danger">*</span></b></h5>
                                        </label>
                                        <select disabled class="form-select btn-pill digits" id="type_form" required>
                                            <option disabled value="">-- กรุณาเลือกรูปแบบฟอร์มสินค้า --</option>
                                            @foreach ($type_form as $item)
                                                <option value="{{ $item->form_product_id }}"
                                                    @if($item->form_product_id == 20) selected @endif>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">กรุณาเลือกรูปแบบฟอร์มสินค้า</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="col-form-label">
                                        <h5><b>รูปสินค้า (รูปเเรกสุด) (1920 * 1080): <span class="font-danger">*</span></b>
                                        </h5>
                                        <input class="form-control" type="file" id="coverfileupload" name="cover[]"
                                            multiple accept=".webp" required>
                                        <div id="coverImagePreview"></div>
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
                                            value="{{ $item->original_amount }}">
                                        <input type="hidden" id="hotel_plans_id{{ $count }}"
                                            value="{{ $item->hotel_plans_id }}">
                                        <div class="col-md-3 mb-3">
                                            <div>
                                                <label class="form-label">รายละเอียด plans ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text" id="plans{{ $count }}"
                                                    value="{{ $item->title }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ประเภท plans ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    id="plans_type{{ $count }}" value="{{ $item->name }}"
                                                    disabled>
                                            </div>
                                        </div>

                                        @php $sum = $currency_uob->price_thb * $item->original_amount; @endphp
                                        <input type="hidden" id="original_amount{{ $count }}"
                                            value="{{ $item->original_amount }}">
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
                                        @php $count ++ ; @endphp
                                    @endforeach
                                </div>
                                <!-- Container สำหรับ Select และความน่าจะเป็น -->
                                <div class="container">
                                    <div id="probabilityListContainer" class="mt-4"></div>
                                </div>
                                <br>
                                
                                <br>
                                <div class="btn-showcase text-end">
                                    <button class="btn btn-primary" id="addProductBtn"
                                        type="submit">เพิ่มสินค้า</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        const rate_yen = {{ $GlobalModel->get_thb_price_by_yen() }};
    </script>
    <!-- Plugins JS start-->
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
    <script src="{{ asset('assets/js/select2/intltelinput.min.js') }}"></script>
    <script src="{{ asset('assets/js/add-product/select4-custom.js') }}"></script>
    <script src="{{ asset('assets/js/custom-add-product.js') }}"></script>
    <script src="{{ asset('assets/js/height-equal.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip-init.js') }}"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->

    <script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>

    <script>
        function resetPromotionFields() {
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
    </script>

    <script>
        document.getElementById('addProductBtn').addEventListener('click', function(event) {
    event.preventDefault();  // Prevent form submission and page reload

    var product_name = document.getElementById('product_name').value;
    var address = document.getElementById('address').value;
    var detail = document.getElementById('detail').value;
    var phone_number = document.getElementById('phone_number').value;
    var facilities = document.getElementById('facilities').value;
    var category = document.getElementById('category').value;
    var type = document.getElementById('type').value;
    var type_form = document.getElementById('type_form').value;
    var product_type_name = document.getElementById('product_type_name').value;
    
    // Create plans array from the form data
    var planArray = [];
    var count = 1;
    @foreach ($hotel_plans as $item)
        var plan = {
            plans: document.getElementById('plans' + count).value,
            plans_type_ad: document.getElementById('plans_type' + count).value,
            hotels_plans_id: document.getElementById('hotel_plans_id' + count).value,
            category: category,
            initial_price_ad: document.getElementById('initial_price' + count).value,
            price_ad: document.getElementById('price' + count).value,
            flash_sale_price_ad: document.getElementById('flash_sale_price' + count).value
        };
        planArray.push(plan);
        count++;
    @endforeach
    
    const planArrayJson = JSON.stringify(planArray);

    var formData = new FormData();
    formData.append('product_name', product_name);
    formData.append('address', address);
    formData.append('detail', detail);
    formData.append('category', category);
    formData.append('type', type);
    formData.append('phone_number', phone_number);
    formData.append('facilities', facilities);
    formData.append('planArray', planArrayJson);
    formData.append('product_type_name', product_type_name);
    formData.append('type_form', type_form);

    for (var i = 0; i < coverimg.length; i++) {
        formData.append('coverimg[]', coverimg[i]);
    }

    for (let [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
    }

    const url = "{{ route('post_productHotel') }}";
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
                var url = "{{ route('hotel_hokuto_dashboard') }}";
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
