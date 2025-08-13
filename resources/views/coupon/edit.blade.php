@extends('layouts')
@section('css')
<!-- {{-- <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}"> --}} -->
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="job-search">
            <div class="card-body pb-0">
                <div class="job-description">
                    <h4 class="mb-0">เเก้ไข คูปอง </h4>
                    <form class="card needs-validation" id="couponForm" novalidate>
                        <input type="hidden" id="coupons_id" value="{{ $id }}">
                        <div class="col-sm-12">
                            <br>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="col-form-label pt-0">ชื่อคูปอง :<span class="font-danger">*</span></div>
                                    <input class="form-control" id="coupon_name" type="text" value="{{ $coupon->coupon_name }}" required>
                                    <div class="invalid-feedback">กรุณาเลือกชื่อคูปอง</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="col-form-label pt-0">ประเภทส่วนลด :<span class="font-danger">*</span>
                                    </div>
                                    <select class="js-example-basic-single col-sm-12 job-select2" id="discount_type" onchange="sendDiscountType()">
                                        <option selected disabled value="">-- กรุณาเลือก ประเภทส่วนลด --</option>
                                        @foreach ($DiscountType as $item)
                                        <option value="{{ $item['id'] }}" @if ($coupon->discount_type === $item['id']) selected @endif>{{ $item['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">กรุณาเลือกประเภทส่วนลด</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="col-form-label pt-0">ประเภทคูปอง :<span class="font-danger">*</span>
                                    </div>
                                    <select class="js-example-basic-single col-sm-12 job-select2" id="special_coupon" aria-label="Default select example">
                                        <option selected disabled value="">--กรุณาเลือกประเภทคูปอง--</option>
                                        @foreach ($CouponType as $item)
                                        <option value="{{ $item['id'] }}" @if ($coupon->special_coupon === $item['id']) selected @endif>{{ $item['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">--กรุณาเลือกประเภทส่วนลด--</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="col-form-label pt-0">มูลค่าส่วนลด :<span class="font-danger">*</span>
                                    </div>
                                    <input class="form-control" id="discount_amount" type="number" value="{{ $coupon->discount_amount }}" required="">
                                    <div class="invalid-feedback">กรุณากรอกชื่อสินค้า</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="col-form-label pt-0">มูลค่าส่วนลดสูงสุด :</div>
                                    <input class="form-control" id="max_discount" type="number" value="{{ $coupon->max_discount }}" required
                                    >
                                    <div class="invalid-feedback">กรุณาเลือกชื่อคูปอง</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="col-form-label pt-0">ยอดสั่งซื้อขั้นต่ำ :<span class="font-danger">*</span></div>
                                    <input class="form-control" id="minimum_order" type="text" value="{{ $coupon->minimum_order }}" required>
                                    <div class="invalid-feedback">กรุณาเลือกชื่อคูปอง</div>
                                </div>
                                <!-- <div class="col-md-6 mb-3">
                                    <div class="col-form-label pt-0">ยอดสั่งซื้อสูงสุด :<span class="font-danger">*</span></div>
                                    <input class="form-control" id="maximum_order" type="text" value="{{ $coupon->maximum_order }}" required>
                                    <div class="invalid-feedback">กรุณาเลือกชื่อคูปอง</div>
                                </div> -->
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="limit_per_coupon">
                                        <div class="col-form-label pt-0">จำนวนคูปอง :</div>
                                    </label>
                                    <input class="form-control" type="number" id="limit_per_coupon" value="{{ $coupon->limit_per_coupon }}" placeholder="ใช้งานได้ไม่จำกัด">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="limit_per_person">
                                        <div class="col-form-label pt-0">ลิมิตการใช้งาน :</div>
                                    </label>
                                    <input class="form-control" type="number" id="limit_per_person" value="{{ $coupon->limit_per_person }}" placeholder="ใช้งานได้ไม่จำกัด">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="limit_product">
                                        <div class="col-form-label pt-0">ซื้อสินค้าขั้นต่ำ X ชิ้น :</div>
                                    </label>
                                    <input class="form-control" type="number" id="limit_product" value="{{ $coupon->limit_product }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="limit_product">
                                        <div class="col-form-label pt-0">คูปองที่เก็บไปแล้ว :</div>
                                    </label>
                                    <input class="form-control" type="number" id="coupon_used" value="{{ $coupon->limit_per_coupon - $coupon->remaining_coupons}}" readonly style="background-color: #e9ecef; color: #6c757d;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="limit_product">
                                        <div class="col-form-label pt-0">คูปองที่เหลือ :</div>
                                    </label>
                                    <input class="form-control" type="number" id="remaining_coupons" value="{{ $coupon->remaining_coupons }}" readonly style="background-color: #e9ecef; color: #6c757d;">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="coupon_start_date">
                                        <div class="col-form-label pt-0">วัน - เวลา เริ่มต้นใช่คูปอง :<span class="font-danger">*</span></div>
                                    </label>
                                    <div class="row">
                                        <!-- Start row for inputs -->
                                        <div class="col-6">
                                            <!-- First half of the space -->
                                            <input class="form-control" id="coupon_start_date" value="{{ $coupon->coupon_start_date }}" type="date">
                                        </div>
                                        <div class="col-6">
                                            <!-- Second half of the space -->
                                            <input class="form-control" id="coupon_start_time" value="{{ $coupon->coupon_start_time }}" type="time">
                                        </div>
                                    </div> <!-- End row for inputs -->
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="coupon_start_date">
                                        <div class="col-form-label pt-0">วัน - เวลา สิ้นสุดใช่คูปอง :<span class="font-danger">*</span></div>
                                    </label>
                                    <div class="row">
                                        <!-- Start row for inputs -->
                                        <div class="col-6">
                                            <!-- First half of the space -->
                                            <input class="form-control" id="coupon_end_date" value="{{ $coupon->coupon_end_date }}" type="date">
                                        </div>
                                        <div class="col-6">
                                            <!-- Second half of the space -->
                                            <input class="form-control" id="coupon_end_time" value="{{ $coupon->coupon_end_time }}" type="time">
                                        </div>
                                    </div> <!-- End row for inputs -->
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="product_name">
                                        <div class="col-form-label pt-0">สินค้าร่วมรายการ :</div>
                                    </label>
                                    {{-- <select class="js-data-example-ajax col-sm-12 job-select2" name="products[]" id="products"
                                            multiple>
                                            @foreach ($products as $item)
                                                <!-- ตรวจสอบว่ามี code_products_plans หรือไม่, ถ้าไม่มีให้ใช้ code_products -->
                                                @php
                                                    $code = $item->code_products_plans
                                                        ? '[' . $item->code_products_plans . ']'
                                                        : '[' . $item->code_products . ']';
                                                @endphp

                                                <option value="{{ $item->list_products_id }}"
                                    @if (in_array($item->list_products_id, $couponProducts)) selected @endif>
                                    {{ $code }} {{ $item->name_product }}
                                    </option>
                                    @endforeach

                                    </select> --}}
                                    <select class="js-data-example-ajax col-sm-12 job-select2" name="products[]" id="products" multiple></select>
                                </div>

                            </div>

                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="product_name">
                                        <div class="col-form-label pt-0">สินค้าไม่ร่วมรายการ :</div>
                                    </label>
                                    <select class="js-data-example-ajax col-sm-12 job-select2" name="products_no[]" id="products_no" multiple>
                                    </select>
                                </div>
                            </div>

                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="product_name">
                                        <div class="col-form-label pt-0">หมวดหมู่สินค้า :</div>
                                    </label>
                                    <select class="js-example-basic-multiple col-sm-12 job-select2" id="group_product" multiple>
                                        @foreach ($group_product as $item)
                                        <option value="{{ $item->main_categories_id }}" @if (in_array($item->main_categories_id, $couponsgroupproduct)) selected @endif>
                                            {{ $item->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="product_name">
                                        <div class="col-form-label pt-0">หมวดหมู่สินค้าที่ไม่ร่วมรายการ :</div>
                                    </label>
                                    <select class="js-example-basic-single col-sm-12 job-select2" id="group_product_no" multiple>
                                        @foreach ($group_product as $item)
                                        <option value="{{ $item->main_categories_id }}" @if (in_array($item->main_categories_id, $couponsgroupproductNo)) selected @endif>
                                            {{ $item->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">กรุณาเลือกประเภทส่วนลด</div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>
                                        <?php
                                        $data = $coupon->status_checkbox;
                                        if (!empty($data)) {
                                            $checkbox = explode(',', $data);
                                            $checkbox1 = isset($checkbox[0]) ? $checkbox[0] : 0;
                                            $checkbox2 = isset($checkbox[1]) ? $checkbox[1] : 0;
                                        } else {
                                            $checkbox1 = 0;
                                            $checkbox2 = 0;
                                        }
                                    ?>
                                        <input id="coupon_restriction_1" type="checkbox" name="coupon_restriction_1" {{ $checkbox1 ? 'checked' : '' }}> ไม่สามารถใช้ร่วมกับคูปองอื่นๆได้
                                    </label>
                                    <label>
                                        <input id="coupon_restriction_2" type="checkbox" name="coupon_restriction_2" {{ $checkbox2 ? 'checked' : '' }}> ไม่สามารถใช้ร่วมกับสินค้าลดราคาได้ โดยคูปองส่วนลดสินค้าจะสามารถใช้ได้เฉพาะกับสินค้าราคาปกติเท่านั้น หรือคูปองส่วนลดตะกร้าสินค้าจะสามารถใช้ได้เฉพาะกับตะกร้าสินค้าราคาเท่านั้น
                                    </label>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="product_name">
                                        <div class="col-form-label pt-0">รายละเอียด :</div>
                                    </label>
                                    <textarea id="selected-text" class="col-sm-12" rows="5">{{ $coupon->detail }}</textarea>
                                </div>
                            </div>
                            <br>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-primary" id="addcoupon" type="submit">อัพเดตคูปอง</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
@section('javascript')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-bar-rating/1.2.2/jquery.barrating.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded"
        , function() {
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

                const coupons_id = document.getElementById('coupons_id').value;
                const couponName = document.getElementById('coupon_name').value;
                const discountType = document.getElementById('discount_type').value;
                const discountAmount = document.getElementById('discount_amount').value;
                const maxDiscount = document.getElementById('max_discount').value;
                const minimumOrder = document.getElementById('minimum_order').value;
                // const maximumOrder = document.getElementById('maximum_order').value;
                const maximumOrder = 0;
                const couponStartDate = document.getElementById('coupon_start_date').value;
                const couponStartTime = document.getElementById('coupon_start_time').value;
                const couponEndDate = document.getElementById('coupon_end_date').value;
                const couponEndTime = document.getElementById('coupon_end_time').value;
                const products = getSelectValues(document.getElementById('products'));
                const productsNo = getSelectValues(document.getElementById('products_no'));
                const groupProduct = getSelectValues(document.getElementById('group_product'));
                const groupProductNo = getSelectValues(document.getElementById('group_product_no'));
                const detail = document.getElementById('selected-text').value;
                const limitPerCoupon = document.getElementById('limit_per_coupon').value;
                const limitPerPerson = document.getElementById('limit_per_person').value;
                const limitProduct = document.getElementById('limit_product').value;
                const couponUsed = document.getElementById('coupon_used').value;
                const specialCoupon = document.getElementById('special_coupon').value;
                const checkbox = [
                    document.getElementById('coupon_restriction_1').checked ? 1 : 0
                    , document.getElementById('coupon_restriction_2').checked ? 2 : 0
                ].join(',');
                const formData = new FormData();
                formData.append('coupons_id', coupons_id);
                formData.append('couponName', couponName);
                formData.append('discountType', discountType);
                formData.append('discountAmount', discountAmount);
                formData.append('maxDiscount', maxDiscount);
                formData.append('minimumOrder', minimumOrder);
                formData.append('maximumOrder', maximumOrder);
                formData.append('couponStartDate', couponStartDate);
                formData.append('couponStartTime', couponStartTime);
                formData.append('couponEndDate', couponEndDate);
                formData.append('couponEndTime', couponEndTime);
                products.forEach(product => formData.append('products[]', product));
                productsNo.forEach(productNo => formData.append('productsNo[]', productNo));
                groupProduct.forEach(group => formData.append('groupProduct[]', group));
                groupProductNo.forEach(groupNo => formData.append('groupProductNo[]', groupNo));
                formData.append('detail', detail);
                formData.append('limitPerCoupon', limitPerCoupon);
                formData.append('limitPerPerson', limitPerPerson);
                formData.append('limitProduct', limitProduct);
                formData.append('couponUsed', couponUsed);
                formData.append('specialCoupon', specialCoupon);
                formData.append('checkbox', checkbox);
                // console.log(groupProductNo);

                const url = "{{ route('post_edit_coupon') }}";
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                axios.post(url, formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                            , 'X-CSRF-TOKEN': csrfToken
                        , }
                    , })
                    .then(function(response) {
                        Swal.fire({
                            title: 'บันทึกข้อมูลสำเร็จ'
                            , icon: 'success'
                            , showConfirmButton: false
                            , showCancelButton: false
                        , });
                        setTimeout(() => {
                            location.reload(); // Reload the page after a certain delay
                        }, 2000);
                    })
                    .catch(function(error) {
                        console.log(error);
                        Swal.fire({
                            title: 'เกิดข้อผิดพลาด'
                            , text: error.response.data
                                .message, // Display the error message in the Swal alert
                            icon: 'error'
                            , showConfirmButton: false
                            , showCancelButton: false
                        , });
                    });
            }

        });
    $(document).ready(function(){
        if ($('#products').length){
            var selectedProducts = @json($products);
            var preselectedItems = [];
            if (selectedProducts && selectedProducts.length > 0) {
                var ids = Array.isArray(selectedProducts) && selectedProducts[0] && typeof selectedProducts[0] === 'object' ?
                    selectedProducts.map(item => item.list_products_id) :
                    selectedProducts;


                $.ajax({
                    url: '{{ route('search_coupon') }}'
                    , data: {
                        ids: ids.join(',')
                    }
                    , dataType: 'json'
                    , async: false
                    , success: function(data) {
                        preselectedItems = data.items || [];

                    }
                    , error: function(xhr) {
                        console.error('Preselect AJAX error for #products:', xhr.status, xhr.responseText);
                    }
                });
            } else {

            }
            // เริ่มต้น Select2 สำหรับก้อนที่สอง: ข้อมูลใหม่
            $('#products').select2({
                placeholder: 'ค้นหาสินค้า...'
                , ajax: {
                    url: '{{ route('search_coupon') }}'
                    , dataType: 'json'
                    , delay: 250
                    , data: function(params) {
                        return {
                            q: params.term || ''
                            , page: params.page || 1
                        };
                    }
                    , processResults: function(data, params) {

                        params.page = params.page || 1;
                        var result = {
                            results: data.items
                            , pagination: {
                                more: data.more
                            }
                        };

                        return result;
                    }
                    , cache: true
                    , error: function(xhr, status, error) {
                        console.error('AJAX request error:', status, error, xhr.responseText);
                    }
                }
                , escapeMarkup: function(markup) {
                    return markup;
                }
                , minimumInputLength: 0
                , dropdownAutoWidth: true
                , width: '100%'
            });
            // เพิ่ม pre-selected items (ก้อนแรก)
            if (preselectedItems.length > 0) {
                $('#products').empty();
                preselectedItems.forEach(function(item) {
                    if (!Array.from($('#products')[0].options).some(opt => opt.value == item.id)) {
                        var option = new Option(item.text, item.id, true, true);
                        $('#products').append(option);
                    }
                });
                $('#products').trigger('change');

            }

            // ป้องกัน duplicates เมื่อเลือกใหม่ (ก้อนที่สอง)
            $('#products').on('select2:select', function(e) {

                const selectElement = document.getElementById('products');
                const selectedValues = getSelectValues(selectElement);
                const uniqueValues = [...new Set(selectedValues)];


                $('#products').empty();
                uniqueValues.forEach(value => {
                    let foundItem = preselectedItems.find(item => item.id == value);
                    let text = foundItem ? foundItem.text : e.params.data.text;
                    if (!text) {
                        text = e.params.data.text;
                    }
                    const option = new Option(text, value, true, true);
                    $('#products').append(option);
                });
                $('#products').trigger('change');

                const formData = new FormData();
                uniqueValues.forEach(value => formData.append('products[]', value));

            });

        } else {
            console.log('Element #products NOT found');
        }
        if ($('#products_no').length) {


            var selectedProductsNo = @json($productsNo);

            var preselectedItemsNo = [];

            if (selectedProductsNo && selectedProductsNo.length > 0) {
                var ids = Array.isArray(selectedProductsNo) && selectedProductsNo[0] && typeof selectedProductsNo[0] === 'object' ?
                    selectedProductsNo.map(item => item.list_products_id) :
                    selectedProductsNo;

                $.ajax({
                    url: '{{ route('search_coupon') }}'
                    , data: {
                        ids: ids.join(',')
                    }
                    , dataType: 'json'
                    , async: false
                    , success: function(data) {
                        preselectedItemsNo = data.items || [];

                    }
                    , error: function(xhr) {
                        console.error('Preselect AJAX error for #products_no:', xhr.status, xhr.responseText);
                    }
                });
            } else {
                console.log('Element #products NOT found');
            }
            // เริ่มต้น Select2 สำหรับก้อนที่สอง: ข้อมูลใหม่
            $('#products_no').select2({
                placeholder: 'ค้นหาสินค้า...'
                , ajax: {
                    url: '{{ route('search_coupon') }}'
                    , dataType: 'json'
                    , delay: 250
                    , data: function(params) {

                        return {
                            q: params.term || ''
                            , page: params.page || 1
                        };
                    }
                    , processResults: function(data, params) {

                        params.page = params.page || 1;
                        var result = {
                            results: data.items
                            , pagination: {
                                more: data.more
                            }
                        };

                        return result;
                    }
                    , cache: true
                    , error: function(xhr, status, error) {
                        console.error('AJAX request error:', status, error, xhr.responseText);
                    }
                }
                , escapeMarkup: function(markup) {
                    return markup;
                }
                , minimumInputLength: 0
                , dropdownAutoWidth: true
                , width: '100%'
            });
            // เพิ่ม pre-selected items (ก้อนแรก)
            if (preselectedItemsNo.length > 0) {
                $('#products_no').empty();
                preselectedItemsNo.forEach(function(item) {
                    if (!Array.from($('#products_no')[0].options).some(opt => opt.value == item.id)) {
                        var option = new Option(item.text, item.id, true, true);
                        $('#products_no').append(option);
                    }
                });
                $('#products_no').trigger('change');
                console.log('Pre-selected items added to select');
            }

            // ป้องกัน duplicates เมื่อเลือกใหม่ (ก้อนที่สอง)
            $('#products_no').on('select2:select', function(e) {

                const selectElement = document.getElementById('products_no');
                const selectedValues = getSelectValues(selectElement);
                const uniqueValues = [...new Set(selectedValues)];


                $('#products_no').empty();
                uniqueValues.forEach(value => {
                    let foundItem = preselectedItemsNo.find(item => item.id == value);
                    let text = foundItem ? foundItem.text : e.params.data.text;
                    if (!text) {
                        text = e.params.data.text;
                    }
                    const option = new Option(text, value, true, true);
                    $('#products_no').append(option);
                });
                $('#products_no').trigger('change');

                const formData = new FormData();
                uniqueValues.forEach(value => formData.append('products_no[]', value));

            });


        } else {
            console.log('Element #products NOT found');
        }

      
    });
    function sendDiscountType() {
        let discountType = document.getElementById("discount_type").value
        // let productContainer = document.getElementById("productContainer");
        let maxDiscountInput = document.getElementById("max_discount");
        // let ButtonType5 = document.getElementById("ButtonType5")
        // let ButtonType6 = document.getElementById("ButtonType6")
        let dataButton = document.getElementById("dataButton")
        // Check if discount type is 2 and handle max discount input
        if (discountType === "2" || discountType === "3" || discountType === "6") {
            maxDiscountInput.value = "0";
            maxDiscountInput.disabled = true;
        } else {
            maxDiscountInput.disabled = false;
        }
    
    }

</script>
<script>   

    document.addEventListener('DOMContentLoaded', function() {
        sendDiscountType();
    });
</script>

@endsection
