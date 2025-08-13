@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไขจังหวัด</h4>
                    </div>
                    <input type="hidden" id="province_trip_id" value="{{ $province_trip->province_trip_id }}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="name_maincategories">ประเทศ</label>
                                <select class="form-select btn-pill digits" id="country_id" required>
                                    <option selected disabled value="">-- กรุณาเลือก ประเทศ --</option>
                                    @foreach ($country as $item)
                                        <option value="{{ $item->country_id }}"
                                            @if ($item->country_id == $province_trip->country_id) selected @endif>
                                            {{ $item->country_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกประเทศ</div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="name_maincategories">ชื่อจังหวัด</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอกจังหวัด"
                                    id="province_trip_name" value="{{ $province_trip->province_trip_name }}" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกเลือกจังหวัด</div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="province_trip_image">อัพโหลดรูปภาพ(1280x480)</label>
                                <input class="form-control" type="file" id="province_trip_image"
                                    name="province_trip_image" onchange="previewImage(event)" accept="image/jpeg,image/png,image/jpg,image/webp">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาอัพโหลดรูปภาพ</div>
                                </div>
                                <div class="mt-3" id="image-preview">
                                    @if ($province_trip->image_path)
                                        <img src="{{ asset($province_trip->image_path) }}" alt="Current Image"
                                            class="img-fluid" style="max-width: 200px;">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('province_trip_dashboard') }}" class="btn btn-dark">กลับ</a>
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
            var province_trip_id = document.getElementById('province_trip_id').value;
            var country_id = document.getElementById('country_id').value;
            var province_trip_name = document.getElementById('province_trip_name').value;
            var province_trip_image = document.getElementById('province_trip_image').files[0];

            const formData = new FormData();
            formData.append('province_trip_id', province_trip_id);
            formData.append('country_id', country_id);
            formData.append('province_trip_name', province_trip_name);
            if (province_trip_image) {
                formData.append('province_trip_image', province_trip_image);
            }

            const url = "{{ route('update_province_trip') }}";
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
                        text: error.response.data
                            .message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });


        }
    </script>

    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('image-preview');
                output.innerHTML = '<img src="' + reader.result +
                    '" alt="New Image" class="img-fluid" style="max-width: 200px;">';
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
