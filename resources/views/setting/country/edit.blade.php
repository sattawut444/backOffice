@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไขประเทศ</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="name_maincategories">ประเทศ</label>
                                    <select class="form-select btn-pill digits" id="country_id" required>
                                        <option selected disabled value="">-- กรุณาเลือก ประเทศ --</option>
                                        @foreach ($countrys as $item)
                                            <option value="{{ $item->country_id }}"
                                                @if ($item->country_id == $country->country_id) selected @endif>
                                                {{ $item->country_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณาเลือกประเทศ</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Image Upload for 1280x480 -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="country_image">อัพโหลดรูปภาพ(1280x480)</label>
                                <input class="form-control" type="file" id="country_image" name="country_image"
                                    onchange="previewImage(event, 'new-image-preview-1280')"
                                    accept="image/jpeg,image/png,image/jpg,image/webp">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาอัพโหลดรูปภาพ</div>
                                </div>

                                <!-- แสดงรูปภาพเก่า -->
                                <div class="mt-3" id="current-image-preview-1280">
                                    @if ($country->country_image)
                                        <img src="{{ asset($country->country_image) }}" alt="Current Image"
                                            class="img-fluid" style="max-width: 200px;">
                                    @endif
                                </div>

                                <!-- แสดงตัวอย่างรูปภาพใหม่ -->
                                <div class="mt-3" id="new-image-preview-1280"></div>
                            </div>

                            <!-- Image Upload for 450x450 -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="country_image450">อัพโหลดรูปภาพ(450x450)</label>
                                <input class="form-control" type="file" id="country_image450" name="country_image450"
                                    onchange="previewImage(event, 'new-image-preview-450')"
                                    accept="image/jpeg,image/png,image/jpg,image/webp">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาอัพโหลดรูปภาพ</div>
                                </div>

                                <!-- แสดงรูปภาพเก่า -->
                                <div class="mt-3" id="current-image-preview-450">
                                    @if ($country->country_image450)
                                        <img src="{{ asset($country->country_image450) }}" alt="Current Image"
                                            class="img-fluid" style="max-width: 200px;">
                                    @endif
                                </div>

                                <!-- แสดงตัวอย่างรูปภาพใหม่ -->
                                <div class="mt-3" id="new-image-preview-450"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('country_dashboard') }}" class="btn btn-dark">กลับ</a>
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
            var country_id = document.getElementById('country_id').value;
            var country_image = document.getElementById('country_image').files[0];
            var country_image450 = document.getElementById('country_image450').files[0];

            const formData = new FormData();
            formData.append('country_id', country_id);
            if (country_image) {
                formData.append('country_image', country_image); // Add 1280x480 image
            }
            if (country_image450) {
                formData.append('country_image450', country_image450); // Add 450x450 image
            }

            const url = "{{ route('update_country') }}";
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
                        text: error.response.data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });
        }

        // Preview Image Function
        function previewImage(event, previewId) {
            var reader = new FileReader();
            reader.onload = function() {
                // Determine which preview to hide based on the image being uploaded
                var currentPreview1280 = document.getElementById('current-image-preview-1280');
                var currentPreview450 = document.getElementById('current-image-preview-450');

                // Hide the current image preview for 1280x480 if it's the respective input
                if (previewId === 'new-image-preview-1280' && currentPreview1280) {
                    currentPreview1280.style.display = 'none';
                    currentPreview1280.innerHTML = '';
                }

                // Hide the current image preview for 450x450 if it's the respective input
                if (previewId === 'new-image-preview-450' && currentPreview450) {
                    currentPreview450.style.display = 'none';
                    currentPreview450.innerHTML = '';
                }

                // Show the new image in the correct preview section
                var output = document.getElementById(previewId);
                output.innerHTML = '<img src="' + reader.result +
                    '" alt="New Image" class="img-fluid" style="max-width: 200px;">';
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        // Add event listeners to both file input fields
        document.getElementById('country_image').addEventListener('change', function(event) {
            previewImage(event, 'new-image-preview-1280');
        });

        document.getElementById('country_image450').addEventListener('change', function(event) {
            previewImage(event, 'new-image-preview-450');
        });
    </script>
@endsection
