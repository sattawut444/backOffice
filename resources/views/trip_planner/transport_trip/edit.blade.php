@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">แก้ไขข้อมูลการเดินทาง</h4>
                    </div>
                    <div class="card-body">
                        <input type="hidden" id="transport_trip_id" value="{{ $transport_trip->transport_trip_id }}">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="transport_trip_name">ชื่อประเภทการเดินทาง</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอกประเภทการเดินทาง" id="transport_trip_name" value="{{ $transport_trip->name }}"
                                    required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกเลือกประเภทการเดินทาง</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('transport_trip_dashboard') }}" class="btn btn-dark">กลับ</a>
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
            var transport_trip_id = document.getElementById('transport_trip_id').value;
            var transport_trip_name = document.getElementById('transport_trip_name').value;

            const formData = new FormData();
            formData.append('transport_trip_id',transport_trip_id);
            formData.append('transport_trip_name', transport_trip_name);

            const url = "{{ route('post_transport_trip_edit') }}";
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
