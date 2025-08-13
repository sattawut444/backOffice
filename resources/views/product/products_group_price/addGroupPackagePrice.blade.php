@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="productGroupForm" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">จัดกลุ่มส่วนลดสินค้า</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="groupName">ชื่อกลุ่ม</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอกชื่อกลุ่ม" id="product_group_price_name" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกชื่อกลุ่ม</div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="groupName">รายละเอียด</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอกรายละเอียด" id="product_group_price_detail" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกรายละเอียด</div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3"></div>
                            <div class="col-md-3 mb-3">
                                <button class="btn btn-primary mb-2" type="button" id="addProductButton">+ เพิ่มสินค้า</button>
                            </div>
                            <div id="productListContainer" class="col-md-12 mb-3"></div>
                            <p id="productCountDisplay">จำนวนสินค้า: 0</p>
                        </div>
                        <div id="productDetailsContainer" class="col-md-12 mb-3"></div>
                    </div>
                    <div class="card-footer text-end">
                        <div class="col-md-2 mb-3">
                            <label class="form-label">ราคาทั้งหมด</label>
                            <input class="form-control" id="totalPriceDisplay" type="text" value="-- ราคาทั้งหมด --" disabled>
                        </div>
                        <button class="btn btn-primary" type="submit">บันทึก</button>
                        <a href="{{ route('products_group_price_dashboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <script>
        const products = @json($products);
        const productPlans = @json($products_plans);
        const currencyRates = @json($currency_uob);

        // console.log('Products:', products);
        // console.log('Product Plans:', productPlans);
        // console.log('Currency Rates:', currencyRates);

        $('#addProductButton').click(function() {
            const productCount = $('#productListContainer .product-item').length + 1;
            const newProductHtml = `
                <div class="col-md-12 mb-3 product-item">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label">สินค้า ${productCount}</label>
                                    <select class="form-select product-select" id="productSelect${productCount}" required>
                                        <option selected disabled value="">-- กรุณาเลือกสินค้า --</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">แพ็คเกจ</label>
                                    <select class="form-select" id="planSelect${productCount}" required>
                                        <option selected disabled value="">-- กรุณาเลือกแพ็คเกจ --</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">ราคาเริ่มต้น</label>
                                    <input class="form-control" id="basePrice${productCount}" type="text" value="-- ราคา --" disabled>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">ราคาหลังคำนวณ%</label>
                                    <input class="form-control" id="calculatedPrice${productCount}" type="text" value="-- ราคา --" disabled>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">ส่วนลด (%)</label>
                                    <div class="input-group">
                                        <input class="form-control" type="number" id="discountInput${productCount}" placeholder="กรอกส่วนลด %" min="0" max="100" oninput="calculateDiscountedPrice(${productCount})">
                                        <span class="input-group-text px-1">%</span>
                                    </div>
                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณากรอกส่วนลด</div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">ราคารวม</label>
                                    <input class="form-control" id="totalPrice${productCount}" type="text" value="-- ราคารวม --" disabled>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button class="btn btn-danger remove-item" type="button">ลบ</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            $('#productListContainer').append(newProductHtml);

            const productSelect = $(`#productSelect${productCount}`);
            products.forEach(product => {
                productSelect.append(`<option value="${product.products_id}">${product.product_name}</option>`);
            });

            productSelect.select2({
                placeholder: '-- กรุณาเลือกสินค้า --',
                allowClear: true
            });

            addProductChangeListeners(productCount);
            updateProductCountDisplay();
        });

        function updateBasePrice(productCount, selectedPlan) {
            let currencyId = selectedPlan.airalo_plans_id !== null || selectedPlan.vacay_plans_id !== null ? 2 : 1;
            const selectedCurrency = currencyRates.find(rate => rate.currency_id === currencyId);

            if (!selectedCurrency) {
                console.log('Currency not found for currencyId:', currencyId);
                return;
            }

            const priceThb = selectedCurrency.price_thb || 1;
            const calculatedBasePrice = selectedPlan.original_amount * priceThb;

            $(`#basePrice${productCount}`).val(calculatedBasePrice.toFixed(2));

            // console.log('Selected Plan:', selectedPlan);
            // console.log('Currency ID:', currencyId);
            // console.log('Selected Currency:', selectedCurrency);
            // console.log('Calculated Base Price:', calculatedBasePrice);
        }

        function calculateDiscountedPrice(productCount) {
            const basePrice = parseFloat($(`#calculatedPrice${productCount}`).val()) || 0;
            const discount = parseFloat($(`#discountInput${productCount}`).val()) || 0;
            const discountedPrice = basePrice - (basePrice * discount / 100);
            $(`#totalPrice${productCount}`).val(discountedPrice.toFixed(2));
            updateOverallTotalPrice();
        }

        function updateOverallTotalPrice() {
            let overallTotal = 0;
            $('.product-item').each(function() {
                const itemTotal = parseFloat($(this).find('[id^="totalPrice"]').val()) || 0;
                overallTotal += itemTotal;
            });
            $('#totalPriceDisplay').val(overallTotal.toFixed(2));
        }

        function addProductChangeListeners(productCount) {
            $(`#productSelect${productCount}`).on('change', function() {
                const selectedProductId = $(this).val();
                const availablePlans = productPlans.filter(plan => plan.products_id == selectedProductId);

                const planSelect = $(`#planSelect${productCount}`);
                planSelect.empty();
                planSelect.append('<option selected disabled value="">-- กรุณาเลือกแพ็คเกจ --</option>');
                availablePlans.forEach(plan => {
                    planSelect.append(`<option value="${plan.products_plans_id}">${plan.day} ${plan.name}</option>`);
                });
            });

            $(`#planSelect${productCount}`).on('change', function() {
                const selectedPlanId = $(this).val();
                const selectedPlan = productPlans.find(plan => plan.products_plans_id == selectedPlanId);

                if (selectedPlan) {
                    updateBasePrice(productCount, selectedPlan);
                    $(`#calculatedPrice${productCount}`).val(selectedPlan.initial_price);
                    calculateDiscountedPrice(productCount);
                }
            });
        }

        $(document).on('click', '.remove-item', function() {
            $(this).closest('.product-item').remove();
            updateProductCountDisplay();
            updateOverallTotalPrice();
        });

        function updateProductCountDisplay() {
            const productCount = $('#productListContainer .product-item').length;
            $('#productCountDisplay').text(`จำนวนสินค้า: ${productCount}`);
            $('#productListContainer .product-item').each(function(index) {
                $(this).find('label').first().text(`สินค้า ${index + 1}`);
            });
        }

        updateProductCountDisplay();

        $('#productGroupForm').on('submit', function(e) {
    e.preventDefault();
    submitForm();
});

function submitForm() {
    const productGroupPriceName = document.getElementById('product_group_price_name').value.trim();
    const productGroupPrice = document.getElementById('totalPriceDisplay').value.trim();
    const productGroupPriceDetail = document.getElementById('product_group_price_detail').value.trim();

    const productsPlans = [];

    $('#productListContainer .product-item').each(function() {
        const productId = $(this).find('.product-select').val();
        const planId = $(this).find('[id^="planSelect"]').val();
        const basePrice = $(this).find('[id^="basePrice"]').val();
        const calculatedPrice = $(this).find('[id^="calculatedPrice"]').val();
        const discount = $(this).find('[id^="discountInput"]').val();
        const totalPrice = $(this).find('[id^="totalPrice"]').val();

        productsPlans.push({
            products_id: productId,
            products_plans_id: planId,
            original_amount: basePrice,
            calculated_price: calculatedPrice,
            discount: discount,
            total_price:totalPrice
        });
    });

//     console.log('Sending data:', {
//     product_group_price_name: productGroupPriceName,
//     product_group_price: productGroupPrice,
//     product_group_price_detail: productGroupPriceDetail,
//     products_plans: productsPlans
// });


    if (!productGroupPriceName || !productGroupPriceDetail || productsPlans.length === 0) {
        Swal.fire({ title: 'กรุณากรอกข้อมูลให้ครบถ้วน', icon: 'warning' });
        return;
    }

    const formData = new FormData();
    formData.append('product_group_price_name', productGroupPriceName);
    formData.append('product_group_price', productGroupPrice);
    formData.append('product_group_price_detail', productGroupPriceDetail);
    formData.append('products_plans', JSON.stringify(productsPlans));

    axios.post("{{ route('post_product_group_price_add') }}", formData, {
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
    })
    .then(response => {
        console.log('Success:', response);
        Swal.fire({ title: 'บันทึกข้อมูลสำเร็จ', icon: 'success', showConfirmButton: false });
        setTimeout(() => location.reload(), 2000);
    })
    .catch(error => {
    console.error('Error:', error);
    console.log('Error response:', error.response);
    Swal.fire({
        title: 'เกิดข้อผิดพลาด',
        text: error.response ? error.response.data.message : 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้',
        icon: 'error'
    });
});

}


    </script>
@endsection
