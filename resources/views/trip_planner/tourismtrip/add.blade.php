@extends('layouts')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/quill.snow.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" href="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.css" rel="stylesheet" type="text/css" />

    <style>
        .bordered-textarea {
            border: 1px solid #b3b1b3;
            padding: 10px;
            border-radius: 5px;
        }

        .image-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .image-preview-item {
            position: relative;
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
            background: #f8f9fa;
        }

        .image-preview-item img {
            max-width: 150px;
            max-height: 150px;
            border-radius: 3px;
            display: block;
        }

        .image-preview-item .btn-danger {
            position: absolute;
            top: 5px;
            right: 5px;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            font-size: 14px;
            line-height: 1;
            z-index: 10;
            padding: 0;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เพิ่มสถานที่</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- เมือง -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="city_trip_id">เมือง</label>
                                <select class="form-select btn-pill digits" id="city_trip_id" required>
                                    <option selected disabled value="">-- กรุณาเลือก เมือง --</option>
                                    @foreach ($city_trip as $item)
                                        <option value="{{ $item->city_trip_id }}">
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือก เมือง</div>
                                </div>
                            </div>
                            <!-- ประเภท -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="category">ประเภท</label>
                                <select class="form-select btn-pill digits" id="category" required>
                                    <option value="station">สถานี</option>
                                    <option value="place">สถานที่เที่ยว</option>
                                    <option value="restaurant">ร้านอาหาร</option>
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือก ประเภท</div>
                                </div>
                            </div>
                            <!-- ชื่อสถานที่ -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tourism_name">ชื่อสถานที่</label>
                                <input class="form-control" id="tourism_name" type="text" placeholder="กรอก ชื่อสถานที่" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก ชื่อสถานที่</div>
                                </div>
                            </div>
                            <!-- ข้อมูลทริป -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tourism_detail">ข้อมูลทริป</label>
                                <input class="form-control" id="tourism_detail" type="text" placeholder="กรอก ข้อมูลทริป" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก ข้อมูลทริป</div>
                                </div>
                            </div>
                            <!-- latitude -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="latitude">latitude</label>
                                <input class="form-control" id="latitude" type="text" value="0.0000000" required oninput="validateDecimalPlaces(this)" onblur="enforceSevenDecimalPlaces(this)">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก latitude โดยมีทศนิยม 7 หลัก</div>
                                </div>
                            </div>
                            <!-- longitude -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="longitude">longitude</label>
                                <input class="form-control" id="longitude" type="text" value="0.0000000" required oninput="validateDecimalPlaces(this)" onblur="enforceSevenDecimalPlaces(this)">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก longitude โดยมีทศนิยม 7 หลัก</div>
                                </div>
                            </div>
                            <!-- อัพโหลดรูปภาพ 1280*480px -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tourism_trips_image_1280">อัพโหลดรูปภาพ(1920 * 1080)</label>
                                <input class="form-control" type="file" id="tourism_trips_image_1280"
                                    name="tourism_trips_image_1280[]" onchange="previewMultipleImages(event, 'image-preview-1280')"
                                    accept="image/webp" multiple>
                                <small class="form-text text-muted">กด Ctrl+คลิก (หรือ Cmd+คลิก บน Mac) เพื่อเลือกรูปภาพหลายรูป (เฉพาะไฟล์ WebP เท่านั้น)</small>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาอัพโหลดรูปภาพ WebP (1920 * 1080)</div>
                                </div>
                                <div class="mt-3 image-preview-container" id="image-preview-1280"></div>
                                <button type="button" class="btn btn-danger mt-2" id="remove-image-button-1280" style="display:none;" onclick="removeAllImages('image-preview-1280', 'tourism_trips_image_1280')">ลบรูปภาพทั้งหมด</button>
                            </div>
                            <!-- อัพโหลดรูปภาพ 450*450px -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tourism_trips_image_450">อัพโหลดรูปภาพ(450x450)</label>
                                <input class="form-control" type="file" id="tourism_trips_image_450"
                                    name="tourism_trips_image_450[]" onchange="previewMultipleImages(event, 'image-preview-450')"
                                    accept="image/webp" multiple>
                                <small class="form-text text-muted">กด Ctrl+คลิก (หรือ Cmd+คลิก บน Mac) เพื่อเลือกรูปภาพหลายรูป (เฉพาะไฟล์ WebP เท่านั้น)</small>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาอัพโหลดรูปภาพ WebP (450x450)</div>
                                </div>
                                <div class="mt-3 image-preview-container" id="image-preview-450"></div>
                                <button type="button" class="btn btn-danger mt-2" id="remove-image-button-450" style="display:none;" onclick="removeAllImages('image-preview-450', 'tourism_trips_image_450')">ลบรูปภาพทั้งหมด</button>
                            </div>
                            <!-- ราคา -->
                            <div class="col-md-6 mb-3">
                                <div class="row mb-3">
                                    <!-- ช่วงราคา (ขั้นต่ำ) -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="minPrice">ช่วงราคา (ขั้นต่ำ) (JPY)</label>
                                        <input class="form-control" id="minPrice" type="number" value="0" onblur="finalizePrice(this)">
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณากรอก ราคาเริ่มต้น</div>
                                        </div>
                                    </div>

                                    <!-- ช่วงราคา (ขั้นสูง) -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="maxPrice">ช่วงราคา (ขั้นสูง) (JPY)</label>
                                        <input class="form-control" id="maxPrice" type="number" value="0" onblur="finalizePrice(this)">
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณากรอก ราคาสูงสุด</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- สินค้า -->
                            <div class="col-md-12">
                                <label for="product_name">
                                    <div class="col-form-label pt-0">สินค้า(การเดินทาง) :</div>
                                </label>
                                <select class="js-example-basic-multiple col-sm-12 job-select2" id="products[]"
                                    multiple>
                                    @foreach ($products_list as $item)
                                        @php
                                            $code = $item->code_products_plans
                                                ? '[' . $item->code_products_plans . ']'
                                                : '[' . $item->code_products . ']';
                                        @endphp
                                        <option value="{{ $item->list_products_id }}">{{ $code }} {{ $item->name_product }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- สินค้า(สถานที่) -->
                            <div class="col-md-12">
                                <label for="travel_product_name">
                                    <div class="col-form-label pt-0">สินค้า(สถานที่) :</div>
                                </label>
                                <select class="js-example-basic-multiple col-sm-12 job-select2" id="travel_products[]"
                                    multiple>
                                    @foreach ($products_list as $item)
                                        @php
                                            $code = $item->code_products_plans
                                                ? '[' . $item->code_products_plans . ']'
                                                : '[' . $item->code_products . ']';
                                        @endphp
                                        <option value="{{ $item->list_products_id }}">{{ $code }} {{ $item->name_product }}</option>
                                    @endforeach
                                </select>
                            </div>
                              <!-- รายละเอียด -->
                              <div style="padding: 12px;">
                              <div class="col-md-12 mb-3 bordered-textarea">
                                <label class="form-label" for="detail">รายละเอียด</label>
                                <textarea style="min-height: 1000px;" class="form-control" id="detail" rows="5" required></textarea>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก รายละเอียด</div>
                                </div>
                                </div>
                            </div>
                              <!-- ไม่มีรถไฟผ่าน -->
                              <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="no_train_passing">
                                    <label class="form-check-label" for="no_train_passing">
                                        ไม่มีรถไฟผ่าน
                                    </label>
                                </div>
                            </div>
                            <!-- Tags -->
                            <div class="col-md-12">
                                <label class="form-label" for="tags">Tags</label>
                                <input name="tags" id="tags" placeholder="#tags" value="">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('tourism_trip_dashboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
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
    <script src="{{ asset('../assets/js/slick/slick.js') }}"></script>
    <script src="{{ asset('../assets/js/header-slick.js') }}"></script>
    <!-- calendar js-->
    <script src="{{ asset('../assets/js/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('../assets/js/dropzone/dropzone-script.js') }}"></script>
    <script src="{{ asset('../assets/js/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('../assets/js/select2/select2-custom.js') }}"></script>
    <script src="{{ asset('../assets/js/email-app.js') }}"></script>
    <script src="{{ asset('../assets/js/form-validation-custom.js') }}"></script>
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
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">

    <script>
        // Initialize CKEditor for all textarea fields
        CKEDITOR.replace('detail');
    </script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 for the city dropdown
            $('#city_trip_id').select2();

            // Initialize Select2 for both product dropdowns
            $('.js-example-basic-multiple').select2({
                placeholder: "กรุณาเลือกสินค้า",
                allowClear: true
            });
        });
    </script>
    <script>
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    event.preventDefault();
                    submit_form();
                }
                form.classList.add('was-validated');
            }, false);
        });

        function submit_form() {
            var city_trip_id = document.getElementById('city_trip_id').value;
            var tourism_name = document.getElementById('tourism_name').value;
            var tourism_detail = document.getElementById('tourism_detail').value;
            var latitude = document.getElementById('latitude').value;
            var longitude = document.getElementById('longitude').value;
            var detail = CKEDITOR.instances.detail.getData();
            var minPrice = document.getElementById('minPrice').value;
            var maxPrice = document.getElementById('maxPrice').value;
            var category = document.getElementById('category').value;
            var tourism_trips_image_1280 = document.getElementById('tourism_trips_image_1280').files;
            var tourism_trips_image_450 = document.getElementById('tourism_trips_image_450').files;
            var tags = Array.from(tagify.value).map(tag => tag.value);
            var no_train_passing = document.getElementById('no_train_passing').checked ? 1 : 0;


            // Get selected values from Select2 dropdowns
            var selectedProducts = $('#products\\[\\]').val() || [];
            var selectedTravelProducts = $('#travel_products\\[\\]').val() || [];
            let combinedProducts = selectedProducts.concat(selectedTravelProducts);

           console.log(selectedProducts, 'selectedProducts');
           console.log(selectedTravelProducts, 'selectedTravelProducts');

            // Validate required images
            if (tourism_trips_image_1280.length === 0) {
                Swal.fire({
                    title: 'กรุณาอัพโหลดรูปภาพ',
                    text: 'กรุณาอัพโหลดรูปภาพขนาด 1920x1080',
                    icon: 'warning',
                    showConfirmButton: true,
                });
                return;
            }

            if (tourism_trips_image_450.length === 0) {
                Swal.fire({
                    title: 'กรุณาอัพโหลดรูปภาพ',
                    text: 'กรุณาอัพโหลดรูปภาพขนาด 450x450',
                    icon: 'warning',
                    showConfirmButton: true,
                });
                return;
            }

            // Debug information
            console.log('1280 images count:', tourism_trips_image_1280.length);
            console.log('450 images count:', tourism_trips_image_450.length);

            const formData = new FormData();
            formData.append('city_trip_id', city_trip_id);
            formData.append('tourism_name', tourism_name);
            formData.append('tourism_detail', tourism_detail);
            formData.append('latitude', latitude);
            formData.append('longitude', longitude);
            formData.append('detail', detail);
            formData.append('minPrice', minPrice);
            formData.append('maxPrice', maxPrice);
            formData.append('category', category);
            formData.append('no_train_passing', no_train_passing);
            formData.append('tags', JSON.stringify(tags));
            formData.append('products', JSON.stringify(selectedProducts));
            formData.append('travel_products', JSON.stringify(selectedTravelProducts));
            formData.append('all_products', JSON.stringify(combinedProducts));

            console.log(combinedProducts, 'combinedProducts');
            // Add 1280 images
            if (tourism_trips_image_1280.length > 0) {
                for (let i = 0; i < tourism_trips_image_1280.length; i++) {
                    formData.append('tourism_trips_image_1280[]', tourism_trips_image_1280[i]);
                    console.log('Adding 1280 image:', tourism_trips_image_1280[i].name);
                }
            }

            // // Add 450 images
            if (tourism_trips_image_450.length > 0) {
                for (let i = 0; i < tourism_trips_image_450.length; i++) {
                    formData.append('tourism_trips_image_450[]', tourism_trips_image_450[i]);
                    console.log('Adding 450 image:', tourism_trips_image_450[i].name);
                }
            }

            // Debug FormData contents
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }

            const url = "{{ route('post_tourism_trip_add') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Show loading
            Swal.fire({
                title: 'กำลังอัพโหลด...',
                text: 'กรุณารอสักครู่',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            axios.post(url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    timeout: 60000, // 60 seconds timeout
                })
                .then(function(response) {
                    console.log('Success response:', response);
                    Swal.fire({
                        title: 'บันทึกข้อมูลสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                })
                .catch(function(error) {
                    console.error('Error details:', error);
                    console.error('Error response:', error.response);

                    let errorMessage = 'เกิดข้อผิดพลาดในการอัพโหลด';
                    let errorDetails = '';

                    if (error.response && error.response.data) {
                        if (error.response.data.message) {
                            errorMessage = error.response.data.message;
                        }

                        if (error.response.data.errors) {
                            errorDetails = Object.entries(error.response.data.errors)
                                .map(([field, messages]) => `${field}: ${Array.isArray(messages) ? messages.join(', ') : messages}`)
                                .join('\n');
                        }
                    }

                    // Show detailed error information
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        html: `
                            <div style="text-align: left;">
                                <p><strong>${errorMessage}</strong></p>
                                ${errorDetails ? `<pre style="font-size: 12px; background: #f8f9fa; padding: 10px; border-radius: 5px; margin-top: 10px;">${errorDetails}</pre>` : ''}
                            </div>
                        `,
                        icon: 'error',
                        showConfirmButton: true,
                        width: '600px'
                    });
                });
        }

        function validateDecimalPlaces(input) {
            const value = input.value;
            const decimalPlaces = 7;
            if (value.includes('.')) {
                const parts = value.split('.');
                if (parts[1].length > decimalPlaces) {
                    input.value = parts[0] + '.' + parts[1].slice(0, decimalPlaces);
                }
            }
        }

        function enforceSevenDecimalPlaces(input) {
            const value = parseFloat(input.value).toFixed(7);
            input.value = value;
        }

        function validateImageFile(file, maxSizeMB = 10) {
            const maxSize = maxSizeMB * 1024 * 1024; // Convert MB to bytes
            const allowedTypes = ['image/webp'];

            if (file.size > maxSize) {
                Swal.fire({
                    title: 'ไฟล์ใหญ่เกินไป',
                    text: `ขนาดไฟล์ต้องไม่เกิน ${maxSizeMB}MB`,
                    icon: 'error',
                    showConfirmButton: true,
                });
                return false;
            }

            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    title: 'ประเภทไฟล์ไม่ถูกต้อง',
                    text: 'กรุณาเลือกไฟล์รูปภาพ WebP เท่านั้น',
                    icon: 'error',
                    showConfirmButton: true,
                });
                return false;
            }

            return true;
        }

        function previewMultipleImages(event, previewId) {
            const files = event.target.files;
            const inputElement = event.target;
            const previewContainer = document.getElementById(previewId);

            // Don't clear existing images if we're adding more
            if (files.length === 0) {
                previewContainer.innerHTML = '';
            }

            console.log(`Selected ${files.length} files for ${previewId}`);

            let validFiles = [];

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                console.log(`File ${i + 1}: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)}MB)`);

                // Validate each file
                if (!validateImageFile(file)) {
                    continue; // Skip invalid files
                }

                validFiles.push(file);
                const reader = new FileReader();

                reader.onload = function(e) {
                    const imageDiv = document.createElement('div');
                    imageDiv.className = 'image-preview-item';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-fluid';
                    img.title = file.name;

                    const deleteBtn = document.createElement('button');
                    deleteBtn.type = 'button';
                    deleteBtn.className = 'btn btn-sm btn-danger';
                    deleteBtn.innerHTML = '×';
                    deleteBtn.title = 'ลบรูปภาพ';
                    deleteBtn.onclick = function() {
                        removeSingleImage(imageDiv, file, inputElement);
                    };

                    imageDiv.appendChild(img);
                    imageDiv.appendChild(deleteBtn);
                    previewContainer.appendChild(imageDiv);
                };

                reader.readAsDataURL(file);
            }

            // Update the input files to only include valid files
            if (validFiles.length !== files.length) {
                const dt = new DataTransfer();
                validFiles.forEach(file => dt.items.add(file));
                inputElement.files = dt.files;
            }

            // Show success message if multiple files selected
            if (validFiles.length > 1) {
                Swal.fire({
                    title: 'เลือกรูปภาพสำเร็จ',
                    text: `เลือก ${validFiles.length} รูปภาพ`,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false,
                });
            }

            // Show remove all button if there are images
            const removeButton = document.getElementById('remove-image-button-' + previewId.split('-').pop());
            if (removeButton && validFiles.length > 0) {
                removeButton.style.display = 'block';
            }
        }

        function removeSingleImage(imageDiv, file, inputElement) {
            // Remove the image div from preview
            imageDiv.remove();

            // Create a new FileList without the removed file
            const dt = new DataTransfer();
            const files = inputElement.files;

            for (let i = 0; i < files.length; i++) {
                if (files[i] !== file) {
                    dt.items.add(files[i]);
                }
            }

            inputElement.files = dt.files;

            // Hide remove all button if no images left
            const previewContainer = imageDiv.parentElement;
            if (previewContainer.children.length === 0) {
                const removeButton = document.getElementById('remove-image-button-' + previewContainer.id.split('-').pop());
                if (removeButton) {
                    removeButton.style.display = 'none';
                }
            }
        }

        function removeAllImages(previewId, inputId) {
            document.getElementById(previewId).innerHTML = '';
            document.getElementById(inputId).value = '';
            document.getElementById('remove-image-button-' + previewId.split('-').pop()).style.display = 'none';
        }

        // Initialize Tagify
        var input = document.querySelector('#tags');
        var tagify = new Tagify(input, {
            enforceWhitelist: false,
            transformTag: function (tagData) {
                if (!tagData.value.startsWith("#")) {
                    tagData.value = "#" + tagData.value;
                }
            },
            pattern: /^#[\wก-๙]+$/,
        });
    </script>
@endsection
