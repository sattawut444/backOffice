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
                        <h4>Create Product</h4>
                    </div>
                    <div class="card-body add-post">
                        <form class="row needs-validation" novalidate="">
                        @foreach ($product as $item)
                            <div class="col-sm-12">
                            <input type="hidden" id="id" value="{{ $id }}">
                                <div class="mb-3">
                                    <label for="product_name">
                                        <h5><b>ชื่อสินค้า:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control" id="product_name" type="text"
                                        value="{{ $item->name }}" required="">
                                    <div class="invalid-feedback">กรุณากรอกชื่อสินค้า</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Interface Name :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="interface_name" type="text" value="{{ $item->pk_id }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Interface_Name</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Data Details :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="data_details" type="text" value="{{ $item->data_details }}" required="">
                                        <div class="invalid-feedback">กรุณากรอก Data_details</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Resource :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="resource" type="text" value="{{ $item->resource }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Resource</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Brand :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="brand" type="text" value="{{ $item->brand }}" required="">
                                        <div class="invalid-feedback">กรุณากรอก Brand</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Type :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="type" type="text" value="{{ $item->type }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก type</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">System :</div>
                                        <input class="form-control" id="system" type="text" value="{{ $item->system }}">
                                        <div class="invalid-feedback">กรุณากรอก System</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">TotalGB :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="totalGB" type="number" value="{{ $item->totalGB }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก TotalGB</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Validity Date :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="validity_date" type="number" value="{{ $item->validity_date }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Validity Date</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Usage Days Count :</div>
                                        <input class="form-control" id="usage_days_count" type="text" value="{{ $item->usage_days_count }}">
                                        <div class="invalid-feedback">กรุณากรอก Usage Days Count</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Cut Off Time :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="cut_off_time" type="text" value="{{ $item->cut_off_time }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Cut Off Time</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">APN :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="apn" type="text" value="{{ $item->apn }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก APN</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Activate Within :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="activate_within" type="text" value="{{ $item->activate_within }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Activate Within</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Check Usage :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="check_usage" type="number" value="{{ $item->check_usage }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Check Usage</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Remark :</div>
                                        <input class="form-control" id="remark" type="text" value="{{ $item->remark }}">
                                        <div class="invalid-feedback">กรุณากรอก Remark</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">4G-5G :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="4G_5G" type="text" value="{{ $item['4G_5G'] }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Check Usage</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Supported Countries :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="supported_countries" type="text" value="{{ $item->supported_countries }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Supported Countries</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Region :</div>
                                        <input class="form-control" id="region" type="number" value="{{ $item->region }}">
                                        <div class="invalid-feedback">กรุณากรอก Region</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Network :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="network" type="text" value="{{ $item->network }}"required="">
                                        <div class="invalid-feedback">กรุณากรอก Network</div>
                                    </div>
                                </div>
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div class="col-md-2 mb-3">
                                        <div>
                                            <label class="form-label">Discount :</label>
                                            <input class="form-control " id="discount"
                                                type="number" value="{{ $item->discount }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <div>
                                            <label class="form-label">price:</label>
                                            <input class="form-control " id="price"
                                                type="number" value="{{ $item->price }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <div>
                                            <label class="form-label">Wholesale Price:</label>
                                            <input class="form-control " id="wholesale_price"
                                                type="number" value="{{ $item->wholesale_price }}">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="btn-showcase text-end"><br>
                                <button class="btn btn-primary" id="addProductBtn" type="submit">Save Edit</button>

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
            var id = document.getElementById('id').value;
            var product_name = document.getElementById('product_name').value;
            var interface_name = document.getElementById('interface_name').value;
            var data_details = document.getElementById('data_details').value;
            var resource = document.getElementById('resource').value;
            var brand = document.getElementById('brand').value;
            var type = document.getElementById('type').value;
            var system = document.getElementById('system').value;
            var totalGB = document.getElementById('totalGB').value;
            var validity_date = document.getElementById('validity_date').value;
            var usage_days_count = document.getElementById('usage_days_count').value;
            var cut_off_time = document.getElementById('cut_off_time').value;
            var apn = document.getElementById('apn').value;
            var activate_within = document.getElementById('activate_within').value;
            var check_usage = document.getElementById('check_usage').value;
            var remark = document.getElementById('remark').value;
            var generation = document.getElementById('4G_5G').value;
            var supported_countries = document.getElementById('supported_countries').value;
            var region = document.getElementById('region').value;
            var network = document.getElementById('network').value;
            var discount = document.getElementById('discount').value;
            var price = document.getElementById('price').value;
            var wholesale_price = document.getElementById('wholesale_price').value;

            var formData = new FormData();
            formData.append('id', id);
            formData.append('product_name', product_name);
            formData.append('interface_name', interface_name);
            formData.append('data_details', data_details);
            formData.append('resource', resource);
            formData.append('brand', brand);
            formData.append('type', type);
            formData.append('system', system);
            formData.append('totalGB', totalGB);
            formData.append('validity_date', validity_date);
            formData.append('usage_days_count', usage_days_count);
            formData.append('cut_off_time', cut_off_time);
            formData.append('apn', apn);
            formData.append('activate_within', activate_within);
            formData.append('check_usage', check_usage);
            formData.append('remark', remark);
            formData.append('generation', generation);
            formData.append('supported_countries', supported_countries);
            formData.append('region', region);
            formData.append('network', network);
            formData.append('discount', discount);
            formData.append('price', price);
            formData.append('wholesale_price', wholesale_price);
            formData.append('tags', JSON.stringify(tags)); // Append tags to formData

            const url = "{{ route('post_edit_createproductVacay') }}";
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
                        var url ="{{ route('dashboardVacay') }}";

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

@endsection
