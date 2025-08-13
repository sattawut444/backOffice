@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <form class="card needs-validation" id="formMainProductType" method="POST" novalidate>
                @csrf
                <input type="hidden" name="product_type_id" value="{{ $product_type->product_type_id }}">

                <div class="card-header">
                    <h4 class="card-title mb-0">แก้ไขประเภทสินค้าหลัก</h4>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="product_type_partner_id">
                                <h5><b>รหัสพาร์ทเนอร์:<span class="font-danger">*</span> </b></h5>
                            </label>
                            <select class="form-select btn-pill digits" id="product_type_partner_id" name="partner_id" required>
                                <option disabled value="">-- กรุณาเลือก รหัสพาร์ทเนอร์ --</option>
                                @foreach ($partner as $item)
                                    <option value="{{ $item->partner_id }}" {{ $product_type->partner_id == $item->partner_id ? 'selected' : '' }}>
                                        {{ $item->partner_id }} - {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">
                                <div class="text-danger">กรุณาเลือกประเภทสินค้า</div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="product_type_name_type" class="form-label">ประเภทสินค้า:</label>
                            <input type="text" id="product_type_name_type" name="name_type" class="form-control" value="{{ $product_type->name_type }}" placeholder="กรุณากรอกประเภทสินค้า" required>
                            <div class="invalid-feedback text-danger">กรุณากรอกประเภทสินค้า</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="product_type_short_type" class="form-label">รหัสประเภทสินค้า</label>
                            <input type="text" id="product_type_short_type" name="short_type" class="form-control" value="{{ $product_type->short_type }}" placeholder="กรุณากรอกรหัสประเภทสินค้า" required>
                            <div class="invalid-feedback text-danger">กรุณากรอกรหัสประเภทสินค้า</div>
                        </div>
                    </div>
                </div>

                <div class="card-footer text-end">
                    <button type="button" class="btn btn-primary" onclick="submitForm()">SAVE</button>
                    <a href="{{ route('main_product_type_dashboard') }}" class="btn btn-dark">กลับ</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function submitForm() {
    var form = document.getElementById('formMainProductType');
    if (form.checkValidity() === false) {
        form.classList.add('was-validated');
        return;
    }

    const formData = new FormData(form);

    axios.post("{{ route('update_main_product_type') }}", formData)
        .then(function (response) {
            Swal.fire({
                title: 'บันทึกข้อมูลสำเร็จ',
                icon: 'success',
                showConfirmButton: false,
                timer: 1500
            });
            setTimeout(() => {
                window.location.href = "{{ route('main_product_type_dashboard') }}";
            }, 1500);
        })
        .catch(function (error) {
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: error.response.data.message || 'ไม่สามารถบันทึกข้อมูลได้',
                icon: 'error',
                showConfirmButton: true
            });
        });
}


    (function () {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
    })();
</script>
@endsection
