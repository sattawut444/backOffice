@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formEsim" method="POST" action="{{ route('trip_planner_store_esim') }}">
                    @csrf
                    <div class="card-header">
                        <h4 class="card-title mb-0">เพิ่ม eSIM</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Day Input -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="day">จำนวนวัน</label>
                                <input class="form-control" type="number" name="day" id="day" placeholder="กรุณากรอกจำนวนวัน" min="1" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกจำนวนวันที่ถูกต้อง</div>
                                </div>
                            </div>

                            <!-- Product Selection -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="products_id">สินค้า</label>
                                <select class="form-select btn-pill digits" id="products_id" name="products_id" required>
                                    <option selected disabled value="">-- กรุณาเลือกสินค้า --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->products_id }}">{{ $product->product_name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกสินค้า</div>
                                </div>
                            </div>

                            <!-- Product Plan Selection -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="products_plans_id">แผนสินค้า</label>
                                <select class="form-select btn-pill digits" id="products_plans_id" name="products_plans_id" required disabled>
                                    <option selected disabled value="">-- กรุณาเลือกแผนสินค้า --</option>
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกแผนสินค้า</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fixed footer section -->
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">บันทึก</button>
                        <a href="{{ route('trip_planner_model_esim_dashboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        // Pass PHP data to JavaScript
        const productPlans = @json($productPlans);

        document.getElementById('products_id').addEventListener('change', function () {
            const selectedProductId = this.value; // Get selected product ID
            const productPlansDropdown = document.getElementById('products_plans_id');

            // Reset the Product Plans dropdown
            productPlansDropdown.innerHTML = '<option selected disabled value="">-- กรุณาเลือกแผนสินค้า --</option>';
            productPlansDropdown.disabled = true;

            // Filter product plans based on selected product ID
            const filteredPlans = productPlans.filter(plan => plan.products_id == selectedProductId);

            // Add filtered plans to the dropdown
            filteredPlans.forEach(plan => {
                const option = document.createElement('option');
                option.value = plan.products_plans_id;
                option.textContent = `${plan.day} ${plan.name}`;
                productPlansDropdown.appendChild(option);
            });

            // Enable dropdown if filtered plans exist
            productPlansDropdown.disabled = filteredPlans.length === 0;
        });
    </script>
@endsection
