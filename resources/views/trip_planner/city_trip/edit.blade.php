@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไข เมือง</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="name_maincategories">จังหวัด</label>
                                <select class="form-select btn-pill digits" id="province_trip_id" required>
                                    <option selected disabled value="">-- กรุณาเลือก จังหวัด --</option>
                                    @foreach ($province_trip as $item)
                                        <option value="{{ $item->province_trip_id }}"
                                            @if ($item->province_trip_id == $city_trip->province_trip_id ) selected @endif>
                                            {{ $item->province_trip_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกจังหวัด</div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="name_maincategories">ชื่อเมือง</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอกเมือง" id="city_trip_name" value="{{ $city_trip->name }}"
                                    required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกเลือกเมือง</div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('city_trip_dashboard') }}" class="btn btn-dark">กลับ</a>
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
            var city_trip_name = document.getElementById('city_trip_name').value;
            var city_trip_id = {{ $city_trip->city_trip_id }};

            const formData = new FormData();
            formData.append('province_trip_id', province_trip_id);
            formData.append('city_trip_name', city_trip_name);
            formData.append('city_trip_id', city_trip_id);



            const url = "{{ route('update_post_city_trip') }}";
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
@endsection
