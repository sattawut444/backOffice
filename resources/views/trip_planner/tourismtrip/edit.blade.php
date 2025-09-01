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
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">แก้ไขสถานที่</h4>
                    </div>
                    <input type="hidden" id="tourism_trip_id" value="{{ $tourism_trip->tourism_trip_id }}">
                    <div class="card-body">
                        <div class="row">
                            <!-- เมือง -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="city_trip_id">เมือง</label>
                                <select class="form-select btn-pill digits" id="city_trip_id" required>
                                    <option selected disabled value="">-- กรุณาเลือก เมือง --</option>
                                    @foreach ($city_trip as $item)
                                        <option value="{{ $item->city_trip_id }}"
                                            @if ($item->city_trip_id == $tourism_trip->city_trip_id) selected @endif>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกเมือง</div>
                                </div>
                            </div>
                            <!-- ประเภท -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="category">ประเภท</label>
                                <select class="form-select btn-pill digits" id="category" required>
                                    <option selected disabled value="">-- กรุณาเลือก ประเภท --</option>
                                    <option value="station" @if($tourism_trip->type == 'station') selected @endif>สถานี</option>
                                    <option value="place" @if($tourism_trip->type == 'place') selected @endif>สถานที่เที่ยว</option>
                                    <option value="restaurant" @if($tourism_trip->type == 'restaurant') selected @endif>ร้านอาหาร</option>
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือก ประเภท</div>
                                </div>
                            </div>
                            <!-- ชื่อสถานที่ -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tourism_name">ชื่อสถานที่</label>
                                <input class="form-control" id="tourism_name" type="text" placeholder="กรอก ชื่อสถานที่"
                                    value="{{ $tourism_trip->tourism_name }}" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก ชื่อสถานที่</div>
                                </div>
                            </div>
                            <!-- ข้อมูลทริป -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tourism_detail">ข้อมูลทริป</label>
                                <input class="form-control" id="tourism_detail" type="text" placeholder="กรอก ข้อมูลทริป"
                                value="{{ $tourism_trip->tourism_detail }}" >
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก ข้อมูลทริป</div>
                                </div>
                            </div>
                            <!-- latitude -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="latitude">latitude</label>
                                <input class="form-control" id="latitude" type="text"
                                    value="{{ $tourism_trip->latitude }}" required oninput="validateDecimalPlaces(this)"
                                    onblur="enforceSevenDecimalPlaces(this)">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก latitude โดยมีทศนิยม 7 หลัก</div>
                                </div>
                            </div>
                            <!-- longitude -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="longitude">longitude</label>
                                <input class="form-control" id="longitude" type="text"
                                    value="{{ $tourism_trip->longitude }}" required oninput="validateDecimalPlaces(this)"
                                    onblur="enforceSevenDecimalPlaces(this)">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก longitude โดยมีทศนิยม 7 หลัก</div>
                                </div>
                            </div>
                            <!-- อัพโหลดรูปภาพ (1280x480) -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tourism_trips_image_1280">อัพโหลดรูปภาพ (1920 * 1080)</label>
                                <input class="form-control" type="file" id="tourism_trips_image_1280"
                                    name="tourism_trips_image_1280" onchange="previewImage(event, 'image-preview-1280')"
                                    accept="image/jpeg,image/png,image/jpg,image/webp">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาอัพโหลดรูปภาพ (1920 * 1080)</div>
                                </div>
                                <div class="mt-3" id="image-preview-1280">
                                    @if ($tourism_trip->image_path)
                                        <img src="{{ asset($tourism_trip->image_path) }}" alt="Current Image"
                                            class="img-fluid" style="max-width: 200px;">
                                    @endif
                                </div>
                                <button type="button" class="btn btn-danger mt-2" id="remove-image-button-1280"
                                    style="display:none;" onclick="removeImage('image-preview-1280', 'tourism_trips_image_1280')">ลบรูปภาพ</button>
                            </div>

                            <!-- อัพโหลดรูปภาพ (450x450) -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="tourism_trips_image_450">อัพโหลดรูปภาพ (450x450)</label>
                                <input class="form-control" type="file" id="tourism_trips_image_450"
                                    name="tourism_trips_image_450" onchange="previewImage(event, 'image-preview-450')"
                                    accept="image/jpeg,image/png,image/jpg,image/webp">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาอัพโหลดรูปภาพ (450x450)</div>
                                </div>
                                <div class="mt-3" id="image-preview-450">
                                    @if ($tourism_trip->image_path_450)
                                        <img src="{{ asset($tourism_trip->image_path_450) }}" alt="Current Image"
                                            class="img-fluid" style="max-width: 200px;">
                                    @endif
                                </div>
                                <button type="button" class="btn btn-danger mt-2" id="remove-image-button-450"
                                    style="display:none;" onclick="removeImage('image-preview-450', 'tourism_trips_image_450')">ลบรูปภาพ</button>
                            </div>

                            <!-- ราคา -->
                            <div class="col-md-6 mb-3">
                                <div class="row mb-3">
                                    <!-- ช่วงราคา (ขั้นต่ำ) -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="minPrice">ช่วงราคา (ขั้นต่ำ) (JPY)</label>
                                        <input class="form-control" id="minPrice" type="number" value="{{ $tourism_trip->minPrice }}">
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณากรอก ราคาเริ่มต้น</div>
                                        </div>
                                    </div>

                                    <!-- ช่วงราคา (ขั้นสูง) -->
                                    <div class="col-md-6">
                                        <label class="form-label" for="maxPrice">ช่วงราคา (ขั้นสูง) (JPY)</label>
                                        <input class="form-control" id="maxPrice" type="number" value="{{ $tourism_trip->maxPrice }}">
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
                                        <option value="{{ $item->list_products_id }}"
                                            @if (in_array($item->list_products_id, $tourism_trip_product)) selected @endif>
                                            {{ $code }} {{ $item->name_product }}
                                        </option>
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
                                        <option value="{{ $item->list_products_id }}"
                                            @if (in_array($item->list_products_id, $tourism_trip_travel_product)) selected @endif>
                                            {{ $code }} {{ $item->name_product }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- รายละเอียด -->
                            <div style="padding: 12px;">
                            <div class="col-md-12 mb-3 bordered-textarea">
                                <label class="form-label" for="detail">รายละเอียด</label>
                                <textarea class="form-control" id="detail" rows="5">{{ $tourism_trip->detail }}</textarea>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก รายละเอียด</div>
                                </div>
                            </div>
                              <!-- ไม่มีรถไฟผ่าน -->
                              <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="no_train_passing"
                                           @if($tourism_trip->no_train_passing == 1) checked @endif>
                                    <label class="form-check-label" for="no_train_passing">
                                        ไม่มีรถไฟผ่าน
                                    </label>
                                </div>
                            </div>
                            </div>
                            <!-- Tags -->
                            <div class="col-md-12">
                                <label class="form-label" for="tags">Tags</label>
                                <input name="tags" id="tags" placeholder="#tags"
                                    value="{{ implode(',', $tags_tourism_trip->toArray()) }}">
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
        CKEDITOR.replace('detail', {
            filebrowserImageBrowseUrl: '{{ route("gallery") }}'
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 for the dropdowns
            $('#city_trip_id').select2();
            $('#products\\[\\]').select2();
            $('#travel_products\\[\\]').select2();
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
            var tourism_trip_id = document.getElementById('tourism_trip_id').value;
            var city_trip_id = document.getElementById('city_trip_id').value;
            var tourism_name = document.getElementById('tourism_name').value;
            var tourism_detail = document.getElementById('tourism_detail').value;
            var latitude = document.getElementById('latitude').value;
            var longitude = document.getElementById('longitude').value;
            var detail = CKEDITOR.instances.detail.getData();
            var minPrice = document.getElementById('minPrice').value;
            var maxPrice = document.getElementById('maxPrice').value;
            var category = document.getElementById('category').value;
            var no_train_passing = document.getElementById('no_train_passing').checked ? 1 : 0;
            var tourism_trips_image_1280 = document.getElementById('tourism_trips_image_1280').files[0];
            var tourism_trips_image_450 = document.getElementById('tourism_trips_image_450').files[0];
            var tags = Array.from(tagify.value).map(tag => tag.value);
            var selectedProducts = Array.from(document.querySelectorAll('#products\\[\\] option:checked')).map(option => option.value);
            var selectedTravelProducts = Array.from(document.querySelectorAll('#travel_products\\[\\] option:checked')).map(option => option.value);

            const formData = new FormData();
            formData.append('tourism_trip_id', tourism_trip_id);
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

            if (tourism_trips_image_1280) {
                formData.append('tourism_trips_image_1280', tourism_trips_image_1280);
            }
            if (tourism_trips_image_450) {
                formData.append('tourism_trips_image_450', tourism_trips_image_450);
            }

            const url = "{{ route('update_tourism_trip') }}";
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
                        showCancelButton: false,
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                })
                .catch(function(error) {
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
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
            const value = input.value;
            const decimalPlaces = 7;

            if (!value.includes('.')) {
                input.value = parseFloat(value).toFixed(decimalPlaces);
            } else {
                const parts = value.split('.');
                if (parts[1].length < decimalPlaces) {
                    input.value = parseFloat(value).toFixed(decimalPlaces);
                }
            }
        }

        function previewImage(event, previewId) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById(previewId);
                output.innerHTML = '<img src="' + reader.result +
                    '" alt="New Image" class="img-fluid" style="max-width: 200px;">';
                document.getElementById('remove-' + previewId).style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        function removeImage(previewId, inputId) {
            document.getElementById(previewId).innerHTML = '';
            document.getElementById(inputId).value = '';
            document.getElementById('remove-' + previewId).style.display = 'none';
        }

        // Initializing Tagify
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
