@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="edit-groupproduct">
            <div class="row">
                <div class="col-md-12">
                    <form class="card needs-validation" id="groupproductForm" novalidate>
                        <input type="hidden" id="group_product_id" name="group_product_id" value="{{ $group_product->group_product_id }}">
                        <div class="card-header">
                            <h4 class="card-title mb-0">เเก้ไขชื่อหมวดหมู่สินค้า</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">ชื่อหมวดหมู่สินค้า</label>
                                        <input class="form-control" type="text" placeholder="กรุณากรอกชื่อหมวดหมู่สินค้า" value="{{ $group_product->name }}"
                                            id="namegroupproduct" required>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณากรอกชื่อหมวดหมู่สินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">ส่วนลด (%)</label>
                                        <input class="form-control" type="text" placeholder="กรุณากรอกส่วนลด (%)" value="{{ $group_product->discount }}"
                                            value="0" id="discount">
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณากรอกส่วนลด (%)</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button class="btn btn-primary" type="submit">บันทึก</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        document.getElementById('discount').addEventListener('input', function(event) {
            // ตรวจสอบและแปลงค่าที่รับมาเป็นตัวเลข
            const value = parseFloat(this.value);
            if (value > 100) {
                // หากค่าที่กรอกเกิน 100, ตั้งค่าช่อง input เป็น 100
                this.value = 100;
            } else if (this.value.match(/[^0-9]/)) {
                // หากค่าที่กรอกไม่ใช่ตัวเลข, ลบค่านั้นออก
                // สามารถปรับแต่ง regular expression หากต้องการอนุญาตให้มีจุดทศนิยม
                this.value = this.value.replace(/[^0-9]/g, '');
            }
        });
    </script>

    <script>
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

        function submit_form() {
            event.preventDefault();

            var group_product_id = document.getElementById('group_product_id').value;
            var namegroupproduct = document.getElementById('namegroupproduct').value;
            var discount = document.getElementById('discount').value;

            var formData = new FormData();
            formData.append('group_product_id', group_product_id);
            formData.append('namegroupproduct', namegroupproduct);
            formData.append('discount', discount);

            const url = "{{ route('post_editGroupProduct') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            axios.post(url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then(function(response) {
                    Swal.fire({
                        title: 'อัพเดตข้อมูลสำเร็จ',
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

