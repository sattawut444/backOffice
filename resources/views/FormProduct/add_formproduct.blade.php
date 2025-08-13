@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formproducty" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เพิ่มฟอร์มสินค้า</h4>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="name_formproduct">ชื่อฟอร์มสินค้า</label>
                            <input class="form-control" id="name_formproduct" type="text"
                                placeholder="กรุณากรอกชื่อสินค้า" required>
                            <div class="invalid-feedback text-danger">
                                กรุณากรอกชื่อสินค้า
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" id="type1" type="checkbox">
                                <label class="form-check-label" for="type1">เพศ-ชื่อ-นามสกุล (ภาษาอังกฤษ ตามหน้า
                                    passport)</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" id="type2" type="checkbox">
                                <label class="form-check-label" for="type2">วันเดือนปีเกิด</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" id="type3" type="checkbox">
                                <label class="form-check-label" for="type3">ระบุวันใช้งานจริง</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" id="type4" type="checkbox">
                                <label class="form-check-label" for="type4">วันเดินทางออกจากไทย</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" id="type5" type="checkbox">
                                <label class="form-check-label" for="type5">หมายเลขpassport</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" id="type6" type="checkbox">
                                <label class="form-check-label" for="type6">ประเทศ</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" id="type7" type="checkbox">
                                <label class="form-check-label" for="type7">ที่อยู่</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" id="type8" type="checkbox">
                                <label class="form-check-label" for="type8">ช่วงเวลา</label>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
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
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        event.preventDefault();
                        setCheckboxValues();
                        submit_form();
                    }

                    form.classList.add('was-validated');
                }, false);
            });

        function setCheckboxValues() {
            var checkboxes = document.querySelectorAll('.form-check-input');
            checkboxes.forEach(function(checkbox) {
                checkbox.value = checkbox.checked ? 1 : 0;
            });
        }

        function submit_form() {
            var name_formproduct = document.getElementById('name_formproduct').value;
            var type1 = document.getElementById('type1').value;
            var type2 = document.getElementById('type2').value;
            var type3 = document.getElementById('type3').value;
            var type4 = document.getElementById('type4').value;
            var type5 = document.getElementById('type5').value;
            var type6 = document.getElementById('type6').value;
            var type7 = document.getElementById('type7').value;
            var type8 = document.getElementById('type8').value;




            const formData = new FormData();
            formData.append('name_formproduct', name_formproduct);
            formData.append('type1', type1);
            formData.append('type2', type2);
            formData.append('type3', type3);
            formData.append('type4', type4);
            formData.append('type5', type5);
            formData.append('type6', type6);
            formData.append('type7', type7);
            formData.append('type8', type8);




            const url = "{{ route('post_add_formproduct') }}";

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


            // console.log({
            //     name_formproduct: name_formproduct,
            //     type1: type1,
            //     type2: type2,
            //     type3: type3,
            //     type4: type4,
            //     type5: type5
            // });

        }
    </script>
@endsection
