@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card-header">
                <h4>Edit Order</h4><br>
            </div>
            <div class="card-body add-post">
                <form class="card needs-validation" id="formMainProductType" method="POST" novalidate>
                    @csrf
                    <input type="hidden" id="id" name="id" value="{{ $order->order_id }}">

                    <div class="card-header">
                        <h4 class="card-title mb-0">แก้ไข Order</h4>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group p-4">
                            <label for="number_order">
                                <h5><b>Number Order:<span class="font-danger">*</span> </b></h5>
                            </label>
                            <input class="form-control w-100 bg-light text-dark" id="number_order" type="text"
                                value="{{ $order->number_order }}" readonly="">
                            <div class="d-flex w-100 p-1">
                                <div class="col-form-label w-50 p-3">
                                    <label for="firstname">
                                        <h5><b>Firstname:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control w-100 text-muted" id="firstname" type="text"
                                        value="{{ $order->firstname }}" required>
                                </div>
                                <div class="col-form-label w-50 p-3">
                                    <label for="lastname">
                                        <h5><b>Lastname:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control w-100 text-muted" id="lastname" type="text"
                                        value="{{ $order->lastname }}" required>
                                </div>
                            </div>
                            <div class="d-flex w-100 p-1">
                                <div class="col-form-label w-50 p-3">
                                    <label for="email">
                                        <h5><b>Email:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control w-100 text-muted" id="email" type="text"
                                        value="{{ $order->email }}" required>
                                </div>
                                <div class="col-form-label w-50 p-3">
                                    <label for="phone_number">
                                        <h5><b>Phone Number:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control w-100 text-muted" id="phone_number" type="text"
                                        value="{{ $order->phone_number }}" required>
                                </div>
                            </div>
                            <div class="d-flex w-100 p-1">
                                <div class="col-form-label w-50 p-3">
                                    <label for="created_at">
                                        <h5><b>วันสั่งซื้อ:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control w-100 bg-light text-dark" id="created_at" type="text"
                                        value="{{ $order->created_at->format('d-m-Y') }}" readonly="" >
                                </div>
                                <div class="col-form-label w-50 p-3">
                                    <label for="created_at">
                                        <h5><b>เวลาสั่งซื้อ:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control w-100 bg-light text-dark" id="created_at" type="text"
                                        value="{{ $order->created_at->format('H:i') }}" readonly="" >
                                </div>
                            </div>
                            <div class="d-flex w-100 p-1">
                                <div class="col-form-label w-50 p-3">
                                    <label for="address">
                                        <h5><b>Address:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control w-100 text-muted" id="address" type="text"
                                        value="{{ $order->address }}" required>
                                </div>
                                <div class="col-form-label w-50 p-3">
                                    <label for="province">
                                        <h5><b>Province:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <select class="form-control w-100 text-muted" id="province" required onchange="DataProvince()">
                                        <option value="" disabled selected>Select Province</option>
                                        @foreach ($province as $item)
                                            <option value="{{ $item->province_id }}" 
                                                {{ $item->province_id == $order->province_id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex w-100 p-1">
                                <div class="col-form-label w-100 p-3">
                                    <label for="amphur">
                                        <h5><b>Amphur:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <select class="form-control w-100 text-muted" id="amphur" required onchange="DataDistrict()"> 
                                        <option value="" disabled selected>Select Amphur</option>
                                        @foreach ($amphur as $item)
                                            <option value="{{ $item->amphur_id }}" 
                                                {{ $item->amphur_id == $order->amphur_id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-form-label w-100 p-3">
                                    <label for="district">
                                        <h5><b>District:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <select class="form-control w-100 text-muted" id="district" required>
                                        <option value="" disabled selected>Select District</option>
                                        @foreach ($district as $item)
                                            <option value="{{ $item->district_id }}" 
                                                {{ $item->district_id == $order->district_id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="my-class col-form-label w-100 p-3">
                                    <div class="col-form-label w-50 p-3">
                                    <label for="postal_code">
                                        <h5><b>Phone Number:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control w-100 text-muted" id="postal_code" type="text"
                                        value="{{ $order->postal_code }}" required>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button type="button" class="btn btn-primary" onclick="submitForm()">SAVE</button>
                        <a href="{{ route('order_dashboard_all') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function submitForm() {
        event.preventDefault();
        
        var id = document.getElementById('id').value;
        var firstname = document.getElementById('firstname').value;
        var lastname = document.getElementById('lastname').value;
        var email = document.getElementById('email').value;
        var phone_number = document.getElementById('phone_number').value;
        var address = document.getElementById('address').value;
        var amphur = document.getElementById('amphur').value;
        var district = document.getElementById('district').value;
        var province = document.getElementById('province').value;
        var postal_code = document.getElementById('postal_code').value;
        console.log("amphur: ",amphur)
        console.log("province: ",province)
        console.log("district: ",district)
        console.log("postal_code: ",postal_code)
    const formData = new FormData();
        formData.append('id', id);
        formData.append('firstname', firstname);
        formData.append('lastname', lastname);
        formData.append('email', email);
        formData.append('phone_number', phone_number);
        formData.append('address', address);
        formData.append('amphur', amphur);
        formData.append('district', district);
        formData.append('postal_code', postal_code);

    axios.post("{{ route('post_editOrder') }}", formData)
        .then(function (response) {
            Swal.fire({
                title: 'บันทึกข้อมูลสำเร็จ',
                icon: 'success',
                showConfirmButton: false,
                timer: 1500
            });
            setTimeout(() => {
                window.location.href = "{{ route('order_dashboard_all') }}";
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
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function DataProvince() {
        var provinceId = document.getElementById('province').value;

        var amphurSelect = document.getElementById('amphur');
        var districtSelect = document.getElementById('district');
        var postcodeSelect = document.getElementById('postal_code');

        if (provinceId) {
            axios.get(`https://api.japanallpass.com/api/address/amphur/${provinceId}`)
            .then(function(response) {
                // เคลียร์ตัวเลือกเก่าทั้งหมด ยกเว้น "Select Amphur"
                amphurSelect.innerHTML = '<option value="" disabled selected>Select Amphur</option>';
                districtSelect.innerHTML = '<option value="" disabled selected>Select District</option>';
                if (postcodeSelect) {
                    postcodeSelect.value = "";
                    postcodeSelect.selectedIndex = 0; 
                }
                for(const item of response.data.data){
                    let option = document.createElement("option");
                    option.value = item.amphur_id;
                    option.textContent = item.name;
                    amphurSelect.appendChild(option);
                }
            })
            .catch(function(error) {
                console.error("Error fetching data:", error);
            });
        }
    }
</script>
<script>
    function DataDistrict() {
        var amphur_id = document.getElementById('amphur').value;
        
        var districtSelect = document.getElementById('district');
        var postcodeSelect = document.getElementById('postal_code');

        if (amphur_id) {
            axios.get(`https://api.japanallpass.com/api/address/district/${amphur_id}`)
            .then(function(response) {
                for(const item of response.data.data){
                    let option = document.createElement("option");
                    option.value = item.district_id;
                    option.textContent = item.name;
                    districtSelect.appendChild(option);
                }
            })
            .catch(function(error) {
                console.error("Error fetching data:", error);
            });
        }
    }
</script>

@endsection
