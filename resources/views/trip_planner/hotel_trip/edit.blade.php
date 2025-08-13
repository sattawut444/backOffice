@extends('layouts')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไข โรงเเรม</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- เมือง -->
                            <input type="hidden" id="hotel_trip_id" value="{{ $hotel_trip->hotel_trip_id }}">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="city_trip_id">เมือง</label>
                                <select class="form-select btn-pill digits" id="city_trip_id" required>
                                    <option selected disabled value="">-- กรุณาเลือก เมือง --</option>
                                    @foreach ($city_trip as $item)
                                        <option value="{{ $item->city_trip_id }}"
                                            @if ($item->city_trip_id == $hotel_trip->city_trip_id) selected @endif>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือก เมือง</div>
                                </div>
                            </div>
                            <!-- ชื่อโรงเเรม -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="hotel_name">ชื่อโรงเเรม</label>
                                <input class="form-control" id="hotel_name" type="text" placeholder="กรอก ชื่อโรงเเรม"
                                    value="{{ $hotel_trip->hotel_name }}" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก ชื่อโรงเเรม</div>
                                </div>
                            </div>
                            <!-- latitude -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="latitude">latitude</label>
                                <input class="form-control" id="latitude" type="text"
                                    value="{{ $hotel_trip->latitude }}" required oninput="validateDecimalPlaces(this)"
                                    onblur="enforceSevenDecimalPlaces(this)">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก latitude โดยมีทศนิยม 7 หลัก</div>
                                </div>
                            </div>
                            <!-- longitude -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="longitude">longitude</label>
                                <input class="form-control" id="longitude" type="text"
                                    value="{{ $hotel_trip->longitude }}" required oninput="validateDecimalPlaces(this)"
                                    onblur="enforceSevenDecimalPlaces(this)">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก longitude โดยมีทศนิยม 7 หลัก</div>
                                </div>
                            </div>
                            <!--ช่วงเวลา เช็คอิน - เช็คเอาท์ -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="check_in_time">ช่วงเวลา เช็คอิน - เช็คเอาท์ :</label>
                                <div class="input-group">
                                    <input class="form-control" id="check_in_time" type="time"
                                        value="{{ $hotel_trip->check_in_time }}" required>
                                    <span class="input-group-text">-</span>
                                    <input class="form-control" id="check_out_time" type="time"
                                        value="{{ $hotel_trip->check_out_time }}" required>
                                </div>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกช่วงเวลา เช็คอิน - เช็คเอาท์</div>
                                </div>
                            </div>
                            <!--ช่วงราคาของห้องพักโรงแรม -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="price_range">ช่วงราคาของห้องพักโรงแรม :</label>
                                <div class="input-group">
                                    <input class="form-control" id="price_min" type="number" placeholder="ต่ำสุด"
                                        value="{{ $hotel_trip->price_start }}" required>
                                    <span class="input-group-text">-</span>
                                    <input class="form-control" id="price_max" type="number" placeholder="สูงสุด"
                                        value="{{ $hotel_trip->price_end }}" required>
                                </div>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกช่วงราคาของห้องพักโรงแรม</div>
                                </div>
                            </div>

                            <!-- รายละเอียด -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="detail">รายละเอียด</label>
                                <textarea class="form-control" id="detail" rows="5">{{ $hotel_trip->detail }}</textarea>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก รายละเอียด</div>
                                </div>
                            </div>
                            <!-- นโยบายการยกเลิกการจอง -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="cancellation_policy">นโยบายการยกเลิกการจอง</label>
                                <textarea class="form-control" id="cancellation_policy" rows="3">{{ $hotel_trip->cancellation_policy }}</textarea>
                            </div>
                            <!-- อัพโหลดรูปภาพ -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="hotel_trip_image">อัพโหลดรูปภาพ</label>
                                <input class="form-control" type="file" id="hotel_trip_image" name="hotel_trip_image"
                                    onchange="previewImage(event)" accept="image/jpeg,image/png,image/jpg,image/webp">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาอัพโหลดรูปภาพ</div>
                                </div>
                                <div class="mt-3" id="image-preview">
                                    @if ($hotel_trip->image_path)
                                        <img src="{{ asset($hotel_trip->image_path) }}" alt="Current Image"
                                            class="img-fluid" style="max-width: 200px;">
                                    @endif
                                </div>
                                <button type="button" class="btn btn-danger mt-2" id="remove-image-button"
                                    style="display:none;" onclick="removeImage()">ลบรูปภาพ</button>
                            </div>

                            <!-- สถานที่ใกล้เคียง -->
                            <div class="col-md-12">
                                <label for="tourism_trip">
                                    <div class="col-form-label pt-0">สถานที่ใกล้เคียง :</div>
                                </label>
                                <select class="js-example-basic-multiple col-sm-12 job-select2" id="tourism_trip[]"
                                    multiple>
                                    @foreach ($tourism_trip as $item)
                                        <option value="{{ $item->tourism_trip_id }}"
                                            @if (in_array($item->tourism_trip_id, $nearby_places_of_hotel)) selected @endif> {{ $item->tourism_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- Tags -->
                            <div class="col-md-12">
                                <label class="form-label" for="tags">Tags</label>
                                <input name="tags" id="tags" placeholder="#tags"
                                    value="{{ implode(',', $tags_hotel_trip->toArray()) }}">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('hotel_trip_dashboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.min.js"></script>

    <script>
        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation');

        // Loop over them and prevent submission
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
            var hotel_trip_id = document.getElementById('hotel_trip_id').value;
            var city_trip_id = document.getElementById('city_trip_id').value;
            var hotel_name = document.getElementById('hotel_name').value;
            var latitude = document.getElementById('latitude').value;
            var longitude = document.getElementById('longitude').value;
            var check_in_time = document.getElementById('check_in_time').value;
            var check_out_time = document.getElementById('check_out_time').value;
            var price_min = document.getElementById('price_min').value;
            var price_max = document.getElementById('price_max').value;
            var detail = document.getElementById('detail').value;
            var cancellation_policy = document.getElementById('cancellation_policy').value;
            var hotel_trip_image = document.getElementById('hotel_trip_image').files[0];
            var tags = Array.from(tagify.value).map(tag => tag.value); // Get tags value as array
            var tourism_trip = Array.from(document.getElementById('tourism_trip[]').selectedOptions).map(option => option
                .value);

            const formData = new FormData();
            formData.append('hotel_trip_id', hotel_trip_id);
            formData.append('city_trip_id', city_trip_id);
            formData.append('hotel_name', hotel_name);
            formData.append('latitude', latitude);
            formData.append('longitude', longitude);
            formData.append('check_in_time', check_in_time);
            formData.append('check_out_time', check_out_time);
            formData.append('price_min', price_min);
            formData.append('price_max', price_max);
            formData.append('detail', detail);
            formData.append('cancellation_policy', cancellation_policy);
            formData.append('tags', JSON.stringify(tags)); // Append tags to formData
            formData.append('tourism_trip', JSON.stringify(tourism_trip)); // Append tourism_trip array to formData

            if (hotel_trip_image) {
                formData.append('hotel_trip_image', hotel_trip_image);
            }

            const url = "{{ route('update_hotel_trip') }}";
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
                        location.reload(); // Reload the page after a certain delay
                    }, 2000);
                })
                .catch(function(error) {
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data.message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });
        }

        function validatePrice(input) {
            const value = parseFloat(input.value);
            if (isNaN(value) || value < 0) {
                input.value = "0.00";
            } else {
                input.value = value.toFixed(2);
            }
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

        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('image-preview');
                output.innerHTML = '<img src="' + reader.result +
                    '" alt="New Image" class="img-fluid" style="max-width: 200px;">';
                document.getElementById('remove-image-button').style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        function removeImage() {
            var imageInput = document.getElementById('tourism_trips_image');
            var imagePreview = document.getElementById('image-preview');
            var removeButton = document.getElementById('remove-image-button');

            imageInput.value = ''; // Clear the input value
            imagePreview.innerHTML = ''; // Clear the preview
            removeButton.style.display = 'none'; // Hide the remove button
        }

        // Initializing Tagify
        var input = document.querySelector('#tags');
        var tagify = new Tagify(input, {
            delimiters: ",", // Separate tags with a comma
            pattern: /#[\w\u0E00-\u0E7F]+/, // Allow hashtags including Thai characters
        });
    </script>
@endsection
