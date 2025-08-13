@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เพิ่มหมวดหมู่สินค้าหลัก</h4>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="name_maincategories">ชื่อหมวดหมู่สินค้าหลัก</label>
                            <input class="form-control" id="name_maincategories" type="text"
                                placeholder="กรุณากรอกชื่อหมวดหมู่สินค้าหลัก" required>
                            <div class="invalid-feedback text-danger">
                                กรุณากรอกชื่อหมวดหมู่สินค้าหลัก
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mb-3">
                            <label class="form-label">ส่วนลด (%)</label>
                            <input class="form-control" type="number" step="0.01" min="0" max="100"
                                placeholder="กรุณากรอกส่วนลด (%)" value="0" id="discount">
                            <div class="invalid-feedback">
                                <div class="text-danger">กรุณากรอกส่วนลด (%)</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('maincategories_dashboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        document.getElementById('discount').addEventListener('input', function(event) {
            let value = parseFloat(this.value);
            if (value > 100) {
                this.value = 100; // Limit the value to 100%
            } else if (value < 0) {
                this.value = 0; // Ensure it does not go below 0
            }
            // Allow decimal values and ensure 2 decimal places
        });

        document.getElementById('discount').addEventListener('blur', function(event) {
            let value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2); // Format to 2 decimal places on blur
            }
        });
    </script>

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
            var name_maincategories = document.getElementById('name_maincategories').value;
            var discount = parseFloat(document.getElementById('discount').value).toFixed(2); // Ensure 2 decimal places

            const formData = new FormData();
            formData.append('name_maincategories', name_maincategories);
            formData.append('discount', discount);

            const url = "{{ route('post_maincategories_add') }}";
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
    </script>
@endsection
