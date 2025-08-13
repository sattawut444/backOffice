@extends('layouts')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="job-search">
                <div class="card-body pb-0">
                    <div class="job-description">
                        <h4 class="mb-0">เเก้ไข คูปอง </h4>
                        <form class="card needs-validation" id="couponForm" novalidate>
                            <input type="hidden" id="category_id" value="{{ $id }}">
                            <div class="col-sm-12">
                                <br>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">ชื่อคูปอง :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="category_name" type="text"
                                            value="{{ $CouponsCategory->name }}" required>
                                        <div class="invalid-feedback">กรุณาเลือกชื่อคูปอง</div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="product_name">
                                            <div class="col-form-label pt-0">รายละเอียด :</div>
                                        </label>
                                        <textarea id="detail" class="form-control" rows="5">{{$CouponsCategory->detail}} </textarea>
                                    </div>
                                </div>
                                <br>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary" id="addcoupon" type="submit">Update</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var forms = document.querySelectorAll('.needs-validation');

            // Loop over them and prevent submission
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        submitForm(event); // Pass the event to the submitForm function
                    }

                    form.classList.add('was-validated');
                }, false);
            });

            // Ensure the function is in the global scope or at least in the same scope from which it is being called
            function getSelectValues(select) {
                var result = [];
                var options = select && select.options;
                var opt;

                for (var i = 0, iLen = options.length; i < iLen; i++) {
                    opt = options[i];

                    if (opt.selected) {
                        result.push(opt.value || opt.text);
                    }
                }
                return result;
            }


            function submitForm(event) {
                event.preventDefault(); // Prevent the form from submitting traditionally max_discount

                const categoryId = document.getElementById('category_id').value;
                const categoryName = document.getElementById('category_name').value;
                const categoryDetail = document.getElementById('detail').value;

                const formData = new FormData();
                formData.append('categoryId', categoryId);
                formData.append('categoryName', categoryName);
                formData.append('categoryDetail', categoryDetail);

                const url = "{{ route('post_edit_category') }}";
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
        });
    </script>
@endsection
