@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <input type="hidden" id="main_categories_id" value="{{ $maincategories->main_categories_id }}">
                    <div class="card-header">
                        <h4 class="card-title mb-0">เเก้ไข หมวดหมู่สินค้าหลัก</h4>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="name_maincategories">ชื่อหมวดหมู่สินค้าหลัก</label>
                            <input class="form-control" id="name_maincategories" type="text"
                                placeholder="กรุณากรอกชื่อหมวดหมู่สินค้าหลัก" value="{{ $maincategories->name }}" required>
                            <div class="invalid-feedback text-danger">
                                กรุณากรอกชื่อหมวดหมู่สินค้าหลัก
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mb-3">
                            <label class="form-label">ส่วนลด (%)</label>
                            <input class="form-control" type="number" placeholder="กรุณากรอกส่วนลด (%)"
                                value="{{ $maincategories->discount }}" id="discount" step="0.01" min="0"
                                max="100">
                            <div class="invalid-feedback">
                                <div class="text-danger">กรุณากรอกส่วนลด (%)</div>
                            </div>
                        </div>
                        @if(count($products) > 0)
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label">รายการสินค้า</label>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">ส่วนลด (%)</label>
                                </div>
                            </div>
                            @php $count = 1 @endphp
                            @foreach ($products as $item)
                                <input type="hidden" id="products_id{{ $count }}" value="{{ $item->products_id }}">

                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label">{{ $count }}. {{ $item->product_name }}</label>
                                    </div>
                                    <div class="col-6">
                                        <input class="form-control numeric-input" type="number" step="0.01" min="0"
                                            max="100"
                                            value="{{ $GlobalModel->get_discount_in_products_main_categories($item->products_id, $maincategories->main_categories_id) }}"
                                            id="discount_products{{ $count }}">
                                    </div>
                                </div>
                                @php $count++ @endphp
                            @endforeach
                        @endif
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
                this.value = 100; // Limit to 100%
            } else if (value < 0) {
                this.value = 0; // Ensure it does not go below 0%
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
            var discount = document.getElementById('discount').value;

            var productslist = [];
            @foreach ($products as $index => $item)
                var product_id = document.getElementById('products_id{{ $index + 1 }}').value;
                var product_discount = document.getElementById('discount_products{{ $index + 1 }}').value;
                productslist.push({
                    products_id: product_id,
                    discount: parseFloat(product_discount).toFixed(2) // Ensure 2 decimal places
                });
            @endforeach

            const formData = new FormData();
            formData.append('main_categories_id', main_categories_id);
            formData.append('name_maincategories', name_maincategories);
            formData.append('discount', parseFloat(discount).toFixed(2)); // Ensure 2 decimal places
            formData.append('productslist', JSON.stringify(productslist));

            const url = "{{ route('post_maincategories_edit') }}";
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
                        text: error.response.data.message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select all input fields with the class 'numeric-input'
            var numericInputs = document.querySelectorAll('.numeric-input');

            // Add event listener to each input field
            numericInputs.forEach(function(input) {
                input.addEventListener('input', function(e) {
                    let value = parseFloat(e.target.value);

                    if (value > 100) {
                        this.value = 100; // Limit to 100%
                    } else if (value < 0) {
                        this.value = 0; // Ensure it does not go below 0%
                    }
                });
            });
        });
    </script>
@endsection
