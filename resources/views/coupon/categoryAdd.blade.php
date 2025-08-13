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
                        <h4 class="mb-0">Create Category </h4><br>
                        <form class="card needs-validation" id="couponForm" novalidate>
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="col-form-label pt-0">Nmae Category :<span class="font-danger">*</span></div>
                                        <input class="form-control" id="category_name" type="text" rows="5" value="" required>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="product_name">
                                            <div class="col-form-label pt-0">รายละเอียด :</div>
                                        </label>
                                        <textarea id="detail" class="form-control" rows="5"></textarea>
                                    </div>
                                </div>
                                <br>
                            <div class="card-footer">
                                <button class="btn btn-primary" id="addcoupon" type="submit">Create</button>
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

            function submitForm(event) {
                event.preventDefault(); // Prevent the form from submitting traditionally max_discount

                const name = document.getElementById('category_name').value;
                const detail = document.getElementById('detail').value;
                const formData = new FormData();
                formData.append('name', name);
                formData.append('detail', detail);

                const url = "{{ route('post_add_category') }}";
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
                                .error, // Display the error message in the Swal alert
                            icon: 'error',
                            showConfirmButton: false,
                            showCancelButton: false,
                        });
                    });
            }
        });
    </script>
    
@endsection
