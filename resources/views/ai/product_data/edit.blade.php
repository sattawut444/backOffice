@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">แก้ไขข้อมูล สินค้า</h4>
                    </div>
                    <input type="hidden" id="products_id" value="{{ $product->products_id }}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-6">
                                <label class="form-label" for="name_maincategories">ชื่อสินค้า</label>
                                <input class="form-control" type="text" value="{{ $product->product_name }}" disabled>
                            </div>
                            <div class="col-md-12 mb-12">
                                <label class="form-label" for="name_maincategories">รายละเอียด</label>
                                <textarea class="form-control" id="detail" rows="10">{{ $product->data_chat }}</textarea>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก รายละเอียด</div>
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
            const formData = new FormData();

            // Get the product_id and detail data
            formData.append('products_id', document.getElementById('products_id').value);
            formData.append('detail', document.getElementById('detail').value);

            // Set the URL for the POST request
            const url = "{{ route('post_edit_product_data') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Sending the form data with POST request using axios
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
                    text: error.response.data.message, // Display the error message in the Swal alert
                    icon: 'error',
                    showConfirmButton: false,
                    showCancelButton: false,
                });
            });
        }
    </script>
@endsection
