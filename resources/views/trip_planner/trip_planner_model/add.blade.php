@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">สร้าง Model Trip Planner</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="province_trip">จังหวัด</label>
                                <select class="form-select btn-pill digits" id="province_trip_id" required>
                                    <option selected disabled value="">-- กรุณาเลือก เมือง --</option>
                                    @foreach ($province_trip as $item)
                                        <option value="{{ $item->province_trip_id }}">
                                            {{ $item->province_trip_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกจังหวัด</div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="number">จำนวนวัน</label>
                                <input class="form-control" type="number" placeholder="กรุณากรอกจำนวนวัน" id="number_day"
                                    max="60" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกจำนวนวันไม่เกิน 60 วัน</div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="number">งบประมาณ (บาท)</label>
                                <input class="form-control" type="number" placeholder="กรุณากรอกงบประมาณ" id="budget"
                                    required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกงบประมาณ</div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="number_child">จำนวนเด็ก</label>
                                <input class="form-control" type="number" placeholder="กรุณากรอกจำนวนเด็ก"
                                    id="number_child">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกจำนวนเด็ก</div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="number_adult">จำนวนผู้ใหญ่</label>
                                <input class="form-control" type="number" placeholder="กรุณากรอกจำนวนผู้ใหญ่"
                                    id="number_adult">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกจำนวนผู้ใหญ่</div>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">

                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Pass การเดินทางที่ดีที่สุดแนะนำ</label>
                                <button class="btn btn-secondary mb-2" type="button" id="addRecommendedProductBtn">+ เพิ่มสินค้าแนะนำ</button>
                            </div>
                            <div id="recommendedProductsContainer" class="col-md-12 mb-3"></div>


                            <div class="col-md-12 mb-3"></div>

                            <div class="col-md-3 mb-3">
                                <button class="btn btn-primary mb-2" type="button" id="addProductBtn">+
                                    เพิ่มสินค้า</button>
                            </div>

                            <div id="modelproduct" class="col-md-12 mb-3"></div>

                           
                        </div>
                        <div id="modelday" class="col-md-12 mb-3"></div>
                    </div>

                    <!-- Fixed footer section with correct structure -->
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('trip_planner_model_dashboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <script>
        $(document).ready(function() {
            // Initialize Select2 for the Esim dropdowns
            $('#product_trip_other_id').select2();
            $('#product_trip_other_plan_id').select2();

            // Event listener for product_trip_other_id dropdown when the selection changes
            $('#product_trip_other_id').on('change', function() {
                const productId = $(this).val(); // Get selected product ID

                if (productId) {
                    console.log(productId); // Debugging: Log the selected product ID

                    // Call the route to get the product plans for the selected product
                    const url = `{{ route('getproductplan', ['id' => '__PRODUCT_ID__']) }}`.replace(
                        '__PRODUCT_ID__', productId
                    );

                    // Fetch product plans for the selected product ID
                    fetch(url)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok: ' + response.statusText);
                            }
                            return response.json(); // Parse the response as JSON
                        })
                        .then(data => {
                            const productPlanSelect = $('#product_trip_other_plan_id');
                            productPlanSelect.empty(); // Clear any previous options

                            // Add a default option
                            productPlanSelect.append(
                                '<option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>'
                            );

                            // Populate the dropdown with the fetched plans
                            data.forEach(plan => {
                                const option =
                                    `<option value="${plan.products_plans_id}">${plan.nameplan}</option>`;
                                productPlanSelect.append(option);
                            });

                            // Re-initialize Select2 after adding new options
                            productPlanSelect.select2();

                            // Make the product_trip_other_plan_id required when a product is selected
                            $('#product_trip_other_plan_id').prop('required', true);
                        })
                        .catch(error => {
                            console.error('Error fetching product plans:', error);
                        });
                } else {
                    // If no product is selected, clear the plans dropdown and remove required attribute
                    $('#product_trip_other_plan_id').empty().prop('required', false);
                    $('#product_trip_other_plan_id').append(
                        '<option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>');
                }
            });
        });
    </script>
    <script>
        let dayCount = 0;

        document.getElementById('number_day').addEventListener('input', function() {
            const numberOfDays = parseInt(this.value);
            if (numberOfDays > 60) {
                this.value = 60; // Set the value to the maximum allowed
            }
            const modelDayContainer = document.getElementById('modelday');
            modelDayContainer.innerHTML = ''; // Clear previous inputs
            dayCount = numberOfDays;
            for (let i = 1; i <= numberOfDays; i++) {
                const dayDiv = document.createElement('div');
                dayDiv.classList.add('mb-3');
                dayDiv.innerHTML = `
                    <div class="card">
                        <div class="card-header">
                            <h5>วัน ${i}</h5>
                        </div>
                        <div class="card-body" id="day${i}">
                            <button class="btn btn-primary mb-2 addtourism" type="button" data-day="${i}">+ เพิ่มสถานที่</button>
                            <button class="btn btn-primary mb-2 addtrip" type="button" data-day="${i}">+ เพิ่มการเดินทาง</button>
                        </div>
                    </div>
                `;
                modelDayContainer.appendChild(dayDiv);
            }
        });

        function updateLabelsAndIds(day) {
            const hotelItems = document.querySelectorAll(`#day${day} .hotel-item`);
            hotelItems.forEach((item, index) => {
                item.querySelector('label').textContent = `โรงเเรม ${index + 1}`;
                item.querySelector('select').id = `hotel_trip_id${day}_${index + 1}`;
                item.querySelector('input[id^="hotel_start_time"]').id = `hotel_start_time${day}_${index + 1}`;
                item.querySelector('input[id^="hotel_end_time"]').id = `hotel_end_time${day}_${index + 1}`;
            });

            const placeItems = document.querySelectorAll(`#day${day} .tourism-item`);
            placeItems.forEach((item, index) => {
                item.querySelector('label').textContent = `สถานที่ ${index + 1}`;
                item.querySelector('select').id = `tourism_trip_id${day}_${index + 1}`;
                item.querySelector('input[id^="tourism_trip_time"]').id = `tourism_trip_time${day}_${index + 1}`;
                item.querySelector('input[id^="tourism_trip_end_time"]').id =
                    `tourism_trip_end_time${day}_${index + 1}`;
            });

            const tripItems = document.querySelectorAll(`#day${day} .trip-item`);
            tripItems.forEach((item, index) => {
                item.querySelector('label').textContent = `การเดินทาง ${index + 1}`;
                item.querySelector('select').id = `trip_transport_id${day}_${index + 1}`;
                item.querySelector('input[id^="trip_start_time"]').id = `trip_start_time${day}_${index + 1}`;
                item.querySelector('input[id^="trip_end_time"]').id = `trip_end_time${day}_${index + 1}`;
            });
        }

        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('addhotel')) {
                const day = event.target.getAttribute('data-day');
                const hotelCount = document.querySelectorAll(`#day${day} .hotel-item`).length + 1;
                const newDiv = document.createElement('div');
                newDiv.classList.add('col-md-12', 'mb-3', 'item', 'hotel-item');
                newDiv.dataset.type = 'โรงเเรม';
                newDiv.innerHTML = `
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label" for="hotel">โรงเเรม ${hotelCount}</label>
                            <select class="form-select" id="hotel_trip_id${day}_${hotelCount}" required>
                                <option selected disabled value="">-- กรุณาเลือก โรงเเรม --</option>
                                @foreach ($hotel_trip as $item)
                                    <option value="{{ $item->hotel_trip_id }}">
                                        {{ $item->hotel_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="hotel_start_time">ช่วงเวลาเริ่มต้น</label>
                            <input type="time" id="hotel_start_time${day}_${hotelCount}" class="form-control" placeholder="เวลาเริ่มต้น" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="hotel_end_time">ช่วงเวลาสิ้นสุด</label>
                            <input type="time" id="hotel_end_time${day}_${hotelCount}" class="form-control" placeholder="เวลาสิ้นสุด" required>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-danger remove-item" type="button">ลบ</button>
                        </div>
                    </div>
                    <div class="invalid-feedback">
                        <div class="text-danger">กรุณาเลือกโรงเเรมและกรอกเวลา</div>
                    </div>
                `;
                document.getElementById(`day${day}`).appendChild(newDiv);
                updateLabelsAndIds(day); // Update labels and IDs after adding a new item
            }

            if (event.target.classList.contains('addtourism')) {
                const day = event.target.getAttribute('data-day');
                const placeCount = document.querySelectorAll(`#day${day} .tourism-item`).length + 1;
                const newDiv = document.createElement('div');
                newDiv.classList.add('col-md-12', 'mb-3', 'item', 'tourism-item');
                newDiv.dataset.type = 'สถานที่';
                newDiv.innerHTML = `
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label" for="tourism_trip">สถานที่ ${placeCount}</label>
                            <select class="form-select" id="tourism_trip_id${day}_${placeCount}" required>
                                <option selected disabled value="">-- กรุณาเลือก สถานที่ --</option>
                                @foreach ($tourism_trip as $item)
                                    <option value="{{ $item->tourism_trip_id }}">
                                        {{ $item->tourism_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 align-self-center">
                            <label class="form-label" for="tourism_trip_time">ช่วงเวลาเริ่มต้น</label>
                            <input type="time" id="tourism_trip_time${day}_${placeCount}" class="form-control" placeholder="เวลาเริ่มต้น" required>
                        </div>
                        <div class="col-md-3 align-self-center">
                            <label class="form-label" for="tourism_trip_end_time">ช่วงเวลาสิ้นสุด</label>
                            <input type="time" id="tourism_trip_end_time${day}_${placeCount}" class="form-control" placeholder="เวลาสิ้นสุด" required>
                        </div>
                        <div class="col-md-2 align-self-center">
                            <button class="btn btn-danger remove-item" type="button">ลบ</button>
                        </div>
                    </div>
                    <div class="invalid-feedback">
                        <div class="text-danger">กรุณาเลือกสถานที่และกรอกเวลา</div>
                    </div>
                `;
                document.getElementById(`day${day}`).appendChild(newDiv);
                updateLabelsAndIds(day); // Update labels and IDs after adding a new item
                $(`#tourism_trip_id${day}_${placeCount}`).select2();
            }

            if (event.target.classList.contains('addtrip')) {
                const day = event.target.getAttribute('data-day');
                const tripCount = document.querySelectorAll(`#day${day} .trip-item`).length + 1;
                const newDiv = document.createElement('div');
                newDiv.classList.add('col-md-12', 'mb-3', 'item', 'trip-item');
                newDiv.dataset.type = 'การเดินทาง';
                newDiv.innerHTML = `
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label" for="trip">การเดินทาง ${tripCount}</label>
                            <select class="form-select" id="trip_transport_id${day}_${tripCount}" required>
                                <option selected disabled value="">-- กรุณาเลือก การเดินทาง --</option>
                                @foreach ($transport_trip as $item)
                                    <option value="{{ $item->transport_trip_id }}">
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 align-self-center">
                            <label class="form-label" for="trip_start_time">ช่วงเวลาเริ่มต้น</label>
                            <input type="time" id="trip_start_time${day}_${tripCount}" class="form-control" placeholder="เวลาเริ่มต้น" required>
                        </div>
                        <div class="col-md-3 align-self-center">
                            <label class="form-label" for="trip_end_time">ช่วงเวลาสิ้นสุด</label>
                            <input type="time" id="trip_end_time${day}_${tripCount}" class="form-control" placeholder="เวลาสิ้นสุด" required>
                        </div>
                        <div class="col-md-2 align-self-center">
                            <button class="btn btn-danger remove-item" type="button">ลบ</button>
                        </div>
                    </div>
                    <div class="invalid-feedback">
                        <div class="text-danger">กรุณาเลือกการเดินทางและกรอกเวลา</div>
                    </div>
                `;
                document.getElementById(`day${day}`).appendChild(newDiv);
                updateLabelsAndIds(day); // Update labels and IDs after adding a new item
                $(`#trip_transport_id${day}_${tripCount}`).select2();
            }

            if (event.target.classList.contains('remove-item')) {
                const itemDiv = event.target.closest('.col-md-12');
                const day = itemDiv.parentElement.id.replace('day', '');
                itemDiv.remove();
                updateLabelsAndIds(day); // Update labels and IDs after removing an item
            }
        });

        function gatherTripData() {
            const trips = [];
            for (let i = 1; i <= dayCount; i++) {
                const dayTrips = {
                    day: i,
                    hotels: [],
                    places: [],
                    transports: []
                };
                const hotelItems = document.querySelectorAll(`#day${i} .hotel-item`);
                hotelItems.forEach((item, index) => {
                    const tripData = {
                        type: 'โรงเเรม',
                        hotelId: item.querySelector(`#hotel_trip_id${i}_${index + 1}`).value,
                        startTime: item.querySelector(`#hotel_start_time${i}_${index + 1}`).value,
                        endTime: item.querySelector(`#hotel_end_time${i}_${index + 1}`).value
                    };
                    dayTrips.hotels.push(tripData);
                });

                const placeItems = document.querySelectorAll(`#day${i} .tourism-item`);
                placeItems.forEach((item, index) => {
                    const tripData = {
                        type: 'สถานที่',
                        placeId: item.querySelector(`#tourism_trip_id${i}_${index + 1}`).value,
                        startTime: item.querySelector(`#tourism_trip_time${i}_${index + 1}`).value,
                        endTime: item.querySelector(`#tourism_trip_end_time${i}_${index + 1}`).value
                    };
                    dayTrips.places.push(tripData);
                });

                const transportItems = document.querySelectorAll(`#day${i} .trip-item`);
                transportItems.forEach((item, index) => {
                    const tripData = {
                        type: 'การเดินทาง',
                        transportId: item.querySelector(`#trip_transport_id${i}_${index + 1}`).value,
                        startTime: item.querySelector(`#trip_start_time${i}_${index + 1}`).value,
                        endTime: item.querySelector(`#trip_end_time${i}_${index + 1}`).value
                    };
                    dayTrips.transports.push(tripData);
                });

                trips.push(dayTrips);
            }
            return trips;
        }

        function gatherProductData() {
            const products = [];
            const productItems = document.querySelectorAll('#modelproduct .product-item');
            productItems.forEach((item, index) => {
                const productData = {
                    productId: item.querySelector(`#product_trip_id${index + 1}`).value,
                    planId: item.querySelector(`#product_trip_plan_id${index + 1}`).value
                };
                products.push(productData);
            });
            return products;
        }

        function gatherRecommendedProductData() {
            const recommendedProducts = [];
            const recommendedItems = document.querySelectorAll('#recommendedProductsContainer .recommended-product-item');

            recommendedItems.forEach((item) => {
                const productIdElement = item.querySelector('select[id^="recommended_product_trip_id"]');
                const planIdElement = item.querySelector('select[id^="recommended_product_plan_id"]');

                if (productIdElement && planIdElement) {
                    recommendedProducts.push({
                        productId: productIdElement.value,
                        planId: planIdElement.value
                    });
                } else {
                    console.warn('Missing productId or planId in recommended product item:', item);
                }
            });

            return recommendedProducts;
        }



        var forms = document.querySelectorAll('.needs-validation');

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
            const trips = gatherTripData();
            const products = gatherProductData();
            const recommendedProducts = gatherRecommendedProductData(); // เรียกใช้ฟังก์ชันสินค้าแนะนำ

            const province_trip_id = document.getElementById('province_trip_id').value;
            // const number_count = document.getElementById('number_count').value;
            const number_day = document.getElementById('number_day').value;
            const budget = document.getElementById('budget').value;
            const number_child = document.getElementById('number_child').value;
            const number_adult = document.getElementById('number_adult').value;




            const formData = new FormData();
            formData.append('province_trip_id', province_trip_id);
            // formData.append('number_count', number_count);
            formData.append('number_day', number_day);
            formData.append('budget', budget);
            formData.append('number_child', number_child);
            formData.append('number_adult', number_adult);
            formData.append('trips', JSON.stringify(trips));
            formData.append('products', JSON.stringify(products));
            formData.append('recommendedProducts', JSON.stringify(recommendedProducts)); // เพิ่มสินค้าแนะนำ

            // console.log(trips);
            // console.log(products);

            const url = "{{ route('post_trip_planner_model_add') }}";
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
                        location.reload();
                    }, 2000);
                })
                .catch(function(error) {
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data.message,
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });
        }



        function addProductSelectEventListener(selectId) {
            const selectElement = document.getElementById(selectId);
            if (selectElement) {
                // Initialize Select2 for the newly added select element
                $(selectElement).select2();

                // Use jQuery's "on" method to listen for changes on dynamically added Select2 elements
                $(selectElement).on('change', function() {
                    const productId = this.value; // Get the selected product ID

                    if (!productId) {
                        console.log('No product selected'); // Debugging line
                        return; // Exit if no product is selected
                    }

                    const productPlanSelect = document.getElementById(
                        `product_trip_plan_id${selectId.replace('product_trip_id', '')}`
                    );

                    if (!productPlanSelect) {
                        console.log('Product plan select element not found'); // Debugging line
                        return; // Exit if the element is not found
                    }

                    // Correct URL generation using template literals
                    const url = `{{ route('getproductplan', ['id' => '__PRODUCT_ID__']) }}`.replace(
                        '__PRODUCT_ID__', productId);

                    fetch(url)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok: ' + response.statusText);
                            }
                            return response.json();
                        })
                        .then(data => {
                            productPlanSelect.innerHTML =
                                '<option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>';
                            data.forEach(plan => {
                                const option = document.createElement('option');
                                option.value = plan.products_plans_id;
                                option.textContent = plan.nameplan;
                                productPlanSelect.appendChild(option);
                            });

                            // Initialize Select2 for the product plan select
                            $(productPlanSelect).select2();
                        })
                        .catch(error => {
                            console.error('Error fetching product plans:', error);
                        });
                });
            }
        }

        document.getElementById('addProductBtn').addEventListener('click', function() {
            const productCount = document.querySelectorAll('#modelproduct .product-item').length + 1;
            const newProductDiv = document.createElement('div');
            newProductDiv.classList.add('col-md-12', 'mb-3', 'product-item');
            newProductDiv.innerHTML = `
                <div class="row mb-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label" for="product_trip">สินค้า ${productCount}</label>
                        <select class="form-select product-select" id="product_trip_id${productCount}" required>
                            <option selected disabled value="">-- กรุณาเลือก สินค้า --</option>
                            @foreach ($product_trip as $item)
                                <option value="{{ $item->products_id }}">
                                    {{ $item->product_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label" for="product_trip_plan_id">เเพ็คสินค้า</label>
                        <select class="form-select" id="product_trip_plan_id${productCount}" required>
                            <option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>
                        </select>
                    </div>
                    <div class="col-md-2 align-self-center">
                        <button class="btn btn-danger remove-item" type="button">ลบ</button>
                    </div>
                </div>
                <div class="invalid-feedback">
                    <div class="text-danger">กรุณาเลือกสินค้าและกรอกจำนวนและราคา</div>
                </div>
            `;
            document.getElementById('modelproduct').appendChild(newProductDiv);
            updateProductLabelsAndIds(); // Update labels and IDs after adding a new product
            addProductSelectEventListener(`product_trip_id${productCount}`);
            $(`#product_trip_id${productCount}`).select2();
            $(`#product_trip_plan_id${productCount}`).select2();
        });

        function updateProductLabelsAndIds() {
            let productArray = [];

            const productItems = document.querySelectorAll('#modelproduct .product-item');
            productItems.forEach((item, index) => {
                item.querySelector('label').textContent = `สินค้า ${index + 1}`;
                item.querySelector('select.product-select').id = `product_trip_id${index + 1}`;
                item.querySelector('select[id^="product_trip_plan_id"]').id = `product_trip_plan_id${index + 1}`;
                addProductSelectEventListener(`product_trip_id${index + 1}`);
            });


        }

        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('remove-item')) {
                const itemDiv = event.target.closest('.product-item');
                itemDiv.remove();
                updateProductLabelsAndIds(); // Update labels and IDs after removing a product
            }
        });

        // Initialize event listeners for existing product selects
        document.querySelectorAll('.product-select').forEach(select => {
            addProductSelectEventListener(select.id);
        });

        document.addEventListener('DOMContentLoaded', function() {
    let recommendedProductCount = 1;

    document.getElementById('addRecommendedProductBtn').addEventListener('click', function() {
        const newRecommendedDiv = document.createElement('div');
        newRecommendedDiv.classList.add('col-md-12', 'mb-3', 'recommended-product-item');

        let productOptions = '';
        @foreach ($product_trip as $item)
            productOptions += `<option value="{{ $item->products_id }}">{{ $item->product_name }}</option>`;
        @endforeach

        newRecommendedDiv.innerHTML = `
            <div class="row mb-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="recommended_product_trip">สินค้าแนะนำ ${recommendedProductCount}</label>
                    <select class="form-select" id="recommended_product_trip_id${recommendedProductCount}" required>
                        <option selected disabled value="">-- กรุณาเลือก สินค้าแนะนำ --</option>
                        ${productOptions}
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="recommended_product_plan_id">แพ็คสินค้าแนะนำ</label>
                    <select class="form-select" id="recommended_product_plan_id${recommendedProductCount}" required>
                        <option selected disabled value="">-- กรุณาเลือก แพ็คสินค้าแนะนำ --</option>
                    </select>
                </div>
                <div class="col-md-2 align-self-center">
                    <button class="btn btn-danger remove-recommended-item" type="button">ลบ</button>
                </div>
            </div>
            <div class="invalid-feedback">
                <div class="text-danger">กรุณาเลือกสินค้าแนะนำและกรอกจำนวนและราคา</div>
            </div>
        `;

        document.getElementById('recommendedProductsContainer').appendChild(newRecommendedDiv);
        addRecommendedSelectEventListener(`recommended_product_trip_id${recommendedProductCount}`);
        $(`#recommended_product_trip_id${recommendedProductCount}`).select2();
        $(`#recommended_product_plan_id${recommendedProductCount}`).select2();

        recommendedProductCount++;
    });

    function addRecommendedSelectEventListener(selectId) {
        const selectElement = document.getElementById(selectId);
        if (selectElement) {
            $(selectElement).on('change', function() {
                const productId = this.value;
                if (!productId) return;

                const planSelect = document.getElementById(
                    `recommended_product_plan_id${selectId.replace('recommended_product_trip_id', '')}`);
                const url = `{{ route('getproductplan', ['id' => '__PRODUCT_ID__']) }}`.replace('__PRODUCT_ID__', productId);
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        planSelect.innerHTML = '<option selected disabled value="">-- กรุณาเลือก แพ็คสินค้าแนะนำ --</option>';
                        data.forEach(plan => {
                            const option = document.createElement('option');
                            option.value = plan.products_plans_id;
                            option.textContent = plan.nameplan;
                            planSelect.appendChild(option);
                        });
                        $(planSelect).select2();
                    })
                    .catch(error => console.error('Error fetching product plans:', error));
            });
        }
    }

    // ลบสินค้าแนะนำ
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-recommended-item')) {
            const recommendedDiv = event.target.closest('.recommended-product-item');
            recommendedDiv.remove();
        }
    });
});

    </script>
@endsection
