@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไข สถานี</h4>
                    </div>
                    <div class="card-body">
                        <input type="hidden" id="train_station_trip_id" value="{{ $train_station_trip->train_station_trip_id }}">
                        <div class="row">
                            <!-- เมือง -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="city_trip_id">เมือง</label>
                                <select class="form-select btn-pill digits" id="city_trip_id" required>
                                    <option selected disabled value="">-- กรุณาเลือก เมือง --</option>
                                    @foreach ($city_trip as $item)
                                        <option value="{{ $item->city_trip_id }}" @if ($item->city_trip_id == $train_station_trip->city_trip_id) selected @endif >
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือก เมือง</div>
                                </div>
                            </div>
                            <!-- การเดินทาง -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="travel_type_id">ประเภทการเดินทาง</label>
                                <select class="form-select btn-pill digits" id="travel_type_id" required>
                                    <option selected disabled value="">-- กรุณาเลือก เมือง --</option>
                                    @foreach ($travel_type as $item)
                                        <option value="{{ $item->travel_type_id }}" @if ($item->travel_type_id == $train_station_trip->travel_type_id) selected @endif>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือก ประเภทการเดินทาง</div>
                                </div>
                            </div>
                            <!-- ชื่อสถานที่ -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="train_station_trip_name">ชื่อสถานที่</label>
                                <input class="form-control" id="train_station_trip_name" type="text" placeholder="กรอก ชื่อสถานที่" value="{{ $train_station_trip->name }}" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก ชื่อสถานที่</div>
                                </div>
                            </div>
                            <!-- latitude -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="latitude">latitude</label>
                                <input class="form-control" id="latitude" type="text" value="{{ $train_station_trip->latitude }}" required oninput="validateDecimalPlaces(this)" onblur="enforceSevenDecimalPlaces(this)">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก latitude โดยมีทศนิยม 7 หลัก</div>
                                </div>
                            </div>
                            <!-- longitude -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="longitude">longitude</label>
                                <input class="form-control" id="longitude" type="text" value="{{ $train_station_trip->longitude }}"  required oninput="validateDecimalPlaces(this)" onblur="enforceSevenDecimalPlaces(this)">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก longitude โดยมีทศนิยม 7 หลัก</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('train_station_trip_dashboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')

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
            var train_station_trip_id = document.getElementById('train_station_trip_id').value;
            var city_trip_id = document.getElementById('city_trip_id').value;
            var travel_type_id = document.getElementById('travel_type_id').value;
            var latitude = document.getElementById('latitude').value;
            var longitude = document.getElementById('longitude').value;
            var train_station_trip_name = document.getElementById('train_station_trip_name').value;
           

            const formData = new FormData();
            formData.append('train_station_trip_id', train_station_trip_id);
            formData.append('city_trip_id', city_trip_id);
            formData.append('travel_type_id', travel_type_id);
            formData.append('latitude', latitude);
            formData.append('longitude', longitude);
            formData.append('train_station_trip_name', train_station_trip_name);
          

            const url = "{{ route('post_train_station_trip_edit') }}";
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
            delimiters: ", ",  // Separate tags with a comma and space
            pattern: /^#[\w\u0E00-\u0E7F]+$/,  // Regex pattern for hashtags including Thai characters
        });
    </script>
@endsection
