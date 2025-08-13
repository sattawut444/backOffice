@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <input type="hidden" id="main_categories_id" value="{{ $mainsubcategories->main_sub_categories3_id }}">
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไข หมวดหมู่สินค้าย่อย3</h4>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="name_maincategories">ชื่อหมวดหมู่สินค้าย่อย1</label>
                            <select class="form-select btn-pill digits" id="main_categories1" required>
                                <option selected disabled value="">-- กรุณาเลือก หมวดหมู่สินค้าย่อย1 --</option>
                                @foreach ($main_categories1 as $item)
                                    <option value="{{ $item->main_sub_categories1_id }}" @if ($item->main_sub_categories1_id == $mainsubcategories->main_sub_categories1_id) selected @endif>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">
                                <div class="text-danger">กรุณาเลือกหมวดหมู่สินค้าย่อย1</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="name_maincategories">ชื่อหมวดหมู่สินค้าย่อย3</label>
                            <input class="form-control" id="name_maincategories" type="text"
                                placeholder="กรุณากรอกชื่อหมวดหมู่สินค้าย่อย3" value="{{ $mainsubcategories->name }}"
                                required>
                            <div class="invalid-feedback text-danger">
                                กรุณากรอกชื่อหมวดหมู่สินค้าย่อย3
                            </div>
                        </div>
                    </div>
                   
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('mainsubcategories_dashboard3') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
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
            var main_categories_id = document.getElementById('main_categories_id').value;
            var name_maincategories = document.getElementById('name_maincategories').value;
            var main_categories1 = document.getElementById('main_categories1').value;



            const formData = new FormData();
            formData.append('main_categories_id', main_categories_id);
            formData.append('name_maincategories', name_maincategories);
            formData.append('main_categories1', main_categories1);

            const url = "{{ route('post_mainsubcategories_dashboard3_edit') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            axios.post(url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then(function(response) {
                    Swal.fire({
                        title: 'เเก้ไขข้อมูลสำเร็จ',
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
