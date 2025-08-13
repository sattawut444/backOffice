@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <input type="hidden" id="main_categories_id" value="{{ $mainsubcategories->main_sub_categories1_id }}" >
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไข หมวดหมู่สินค้าย่อย1</h4>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="name_maincategories">ชื่อหมวดหมู่สินค้าย่อย1</label>
                            <input class="form-control" id="name_maincategories" type="text"
                                placeholder="กรุณากรอกชื่อหมวดหมู่สินค้าย่อย1" value="{{ $mainsubcategories->name }}" required>
                            <div class="invalid-feedback text-danger">
                                กรุณากรอกชื่อหมวดหมู่สินค้าย่อย1
                            </div>
                        </div>
                    </div>
                  
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('mainsubcategories_dashboard1') }}" class="btn btn-dark">กลับ</a>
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
            var main_categories_id = document.getElementById('main_categories_id').value;
            var name_maincategories = document.getElementById('name_maincategories').value;

            const formData = new FormData();
            formData.append('main_categories_id', main_categories_id);
            formData.append('name_maincategories', name_maincategories);

            const url = "{{ route('post_mainsubcategories_dashboard1_edit') }}";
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