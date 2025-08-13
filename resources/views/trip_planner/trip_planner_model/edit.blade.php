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
                                        <option value="{{ $item->province_trip_id }}"
                                            {{ $item->province_trip_id == $modeltripplanner->province_trip_id ? 'selected' : '' }}>
                                            {{ $item->province_trip_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกจังหวัด</div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="number_day">จำนวนวัน</label>
                                <input class="form-control" type="number" placeholder="กรุณากรอกจำนวนวัน" id="number_day"
                                    value="{{ $modeltripplanner->number_day }}" max="60" required disabled>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกจำนวนวันไม่เกิน 60 วัน</div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="budget">งบประมาณ (บาท)</label>
                                <input class="form-control" type="number" placeholder="กรุณากรอกงบประมาณ" id="budget"
                                    value="{{ $modeltripplanner->budget }}" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกงบประมาณ</div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="number_child">จำนวนเด็ก</label>
                                <input class="form-control" type="number" placeholder="กรุณากรอกจำนวนเด็ก"
                                    id="number_child" value="{{ $modeltripplanner->number_child }}">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกจำนวนเด็ก</div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="number_adult">จำนวนผู้ใหญ่</label>
                                <input class="form-control" type="number" placeholder="กรุณากรอกจำนวนผู้ใหญ่"
                                    id="number_adult" value="{{ $modeltripplanner->number_adult }}">
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกจำนวนผู้ใหญ่</div>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Pass การเดินทางที่ดีที่สุดแนะนำ</label>
                            </div>

                            <div class="col-md-3 mb-3">
                                <button class="btn btn-secondary mb-2" type="button" id="addRecommendedProductBtn">+ เพิ่มสินค้าแนะนำ</button>
                            </div>

                            <div id="recommendedProductsContainer" class="col-md-12 mb-3"></div>



                            <div class="col-md-12 mb-3"></div>

                            <div class="col-md-3 mb-3">
                                <button class="btn btn-primary mb-2" type="button" id="addProductBtn">+
                                    เพิ่มสินค้า</button>
                            </div>

                            <div id="modelproduct" class="col-md-12 mb-3"></div>


                            <div id="modelday" class="col-md-12 mb-3"></div>
                        </div>
                    </div>

                    <!-- Footer Section -->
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
        document.addEventListener('DOMContentLoaded', function() {
            // เรียกใช้งาน select2 สำหรับ dropdown สินค้า Esim และแพ็คเกจ Esim
            $('#product_trip_other_id').select2();
            $('#product_trip_other_plan_id').select2();

            const product_trip_other_plan_id = document.getElementById('product_trip_other_plan_id');


            // ฟังการเปลี่ยนแปลงของ dropdown สินค้า Esim
            $('#product_trip_other_id').on('change', function() {
                const selectedProductId = $(this).val(); // ค่าที่ถูกเลือกจาก dropdown
                // console.log('Selected product ID:', selectedProductId);
                fetchProductPlansother(selectedProductId, null);
            });

            // ฟังก์ชันสำหรับดึงข้อมูลแพ็คเกจสินค้า
            function fetchProductPlansother(Productsother_Id, Productsotherplan_Id) {
                if (Productsother_Id) {

                    const url = `{{ route('getproductplan', ['id' => '__PRODUCT_ID__']) }}`.replace(
                        '__PRODUCT_ID__', Productsother_Id);
                    fetch(url)
                        .then(response => response.json()) // แปลงผลลัพธ์ที่ได้เป็น JSON
                        .then(data => {

                            // ล้างตัวเลือกเก่าออก
                            product_trip_other_plan_id.innerHTML =
                                '<option selected disabled value="">-- กรุณาเลือก แพ็คเกจสินค้า --</option>';

                            // เติมข้อมูลแพ็คเกจที่ดึงมาใน dropdown
                            data.forEach(plan => {
                                const option = document.createElement('option');
                                option.value = plan.products_plans_id;
                                option.textContent = plan.nameplan;
                                product_trip_other_plan_id.appendChild(option);
                            });

                            // เรียกใช้งาน select2 อีกครั้งหลังจากเพิ่มตัวเลือกใหม่
                            $('#product_trip_other_plan_id').select2();

                            // หากมีการตั้งค่า Productsotherplan_Id ให้เลือกตัวเลือกที่กำหนดไว้ล่วงหน้า
                            if (Productsotherplan_Id) {
                                $('#product_trip_other_plan_id').val(Productsotherplan_Id).trigger('change');
                            }
                        })
                        .catch(error => console.error('Error fetching product plans:', error));
                }
            }

            // หากมีการตั้งค่า productsotherid และ productsotherplanid จากเซิร์ฟเวอร์
            if (productsotherid) {
                fetchProductPlansother(productsotherid, productsotherplanid);
            }
        });
    </script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const numberDayInput = document.getElementById('number_day');
            const modelDayContainer = document.getElementById('modelday');
            let dayCount = 0;

            let days = @json($days);
            if (numberDayInput.value) {
                let numberOfDays = parseInt(numberDayInput.value);

                // Validate maximum days allowed (60)
                if (numberOfDays > 60) {
                    numberOfDays = 60;
                    numberDayInput.value = 60; // Set the input value to the maximum allowed
                }

                // Clear previous day content
                modelDayContainer.innerHTML = '';
                dayCount = numberOfDays;


                for (let i = 1; i <= numberOfDays; i++) {
                    const dayDiv = document.createElement('div');
                    dayDiv.classList.add('mb-3');


                    // Build day HTML structure
                    let dayHtml = `
                        <div class="card">
                            <div class="card-header">
                                <h5>วัน ${i}</h5>
                            </div>
                        <div class="card-body" id="day${i}">
                        <button class="btn btn-primary mb-2 addtourism" type="button" data-day="${i}">+ เพิ่มสถานที่</button>
                        <button class="btn btn-primary mb-2 addtrip" type="button" data-day="${i}">+ เพิ่มการเดินทาง</button>
                    `;

                    dayDiv.innerHTML = dayHtml;
                    modelDayContainer.appendChild(dayDiv);
                    // Append existing data from $days for this specific day
                    if (days[i]) {
                        days[i].forEach((item, index) => {
                            if (item.type === "โรงเเรม") {
                                const day = i;
                                const hotelCount = document.querySelectorAll(`#day${day} .hotel-item`)
                                    .length + 1;
                                const newDiv = document.createElement('div');
                                newDiv.classList.add('col-md-12', 'mb-3', 'item', 'hotel-item');
                                newDiv.dataset.type = 'โรงเเรม';
                                newDiv.innerHTML = `
                                    <div class="row mb-3 align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label" for="hotel">โรงเเรม ${hotelCount}</label>
                                            <select class="form-select" id="hotel_trip_id${day}_${hotelCount}" required>
                                                <option selected disabled value="">-- กรุณาเลือก โรงเเรม --</option>
                                                @foreach ($hotel_trip as $hotelItem)
                                                    <option value="{{ $hotelItem->hotel_trip_id }}"
                                                        ${item.hotel_trip_id == "{{ $hotelItem->hotel_trip_id }}" ? 'selected' : ''}>
                                                        {{ $hotelItem->hotel_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="hotel_start_time">ช่วงเวลาเริ่มต้น</label>
                                            <input type="time" id="hotel_start_time${i}_${hotelCount}" value=${item.hotel_start_time}  class="form-control" placeholder="เวลาเริ่มต้น" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="hotel_end_time">ช่วงเวลาสิ้นสุด</label>
                                            <input type="time" id="hotel_end_time${i}_${hotelCount}" value=${item.hotel_end_time} class="form-control" placeholder="เวลาสิ้นสุด" required>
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

                            if (item.type === "สถานที่") {
                                const day = i;
                                const placeCount = document.querySelectorAll(`#day${day} .tourism-item`)
                                    .length + 1;
                                const newDiv = document.createElement('div');
                                newDiv.classList.add('col-md-12', 'mb-3', 'item', 'tourism-item');
                                newDiv.dataset.type = 'สถานที่';
                                newDiv.innerHTML = `
                                    <div class="row mb-3 align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label" for="tourism_trip">สถานที่ ${placeCount}</label>
                                            <select class="form-select" id="tourism_trip_id${day}_${placeCount}" required>
                                                <option selected disabled value="">-- กรุณาเลือก สถานที่ --</option>
                                                @foreach ($tourism_trip as $tourismItem)
                                                     <option value="{{ $tourismItem->tourism_trip_id }}"
                                                         ${item.tourism_trip_id == "{{ $tourismItem->tourism_trip_id }}" ? 'selected' : ''}>
                                                          {{ $tourismItem->tourism_name }}
                                                     </option>
                                                 @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3 align-self-center">
                                            <label class="form-label" for="tourism_trip_time">ช่วงเวลาเริ่มต้น</label>
                                            <input type="time" id="tourism_trip_time${i}_${placeCount}" value=${item.tourism_trip_start_time} class="form-control" placeholder="เวลาเริ่มต้น" required>
                                        </div>
                                        <div class="col-md-3 align-self-center">
                                            <label class="form-label" for="tourism_trip_end_time">ช่วงเวลาสิ้นสุด</label>
                                            <input type="time" id="tourism_trip_end_time${i}_${placeCount}" value=${item.tourism_trip_end_time} class="form-control" placeholder="เวลาสิ้นสุด" required>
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

                            if (item.type === "การเดินทาง") {
                                const day = i;
                                const tripCount = document.querySelectorAll(`#day${day} .trip-item`)
                                    .length + 1;
                                const newDiv = document.createElement('div');
                                newDiv.classList.add('col-md-12', 'mb-3', 'item', 'trip-item');
                                newDiv.dataset.type = 'การเดินทาง';
                                newDiv.innerHTML = `
                                    <div class="row mb-3 align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label" for="trip">การเดินทาง ${tripCount}</label>
                                            <select class="form-select" id="trip_transport_id${i}_${tripCount}" required>
                                                 <option selected disabled value="">-- กรุณาเลือก การเดินทาง --</option>
                                                 @foreach ($transport_trip as $transportItem)
                                                     <option value="{{ $transportItem->transport_trip_id }}"
                                                         ${item.transport_trip_id == "{{ $transportItem->transport_trip_id }}" ? 'selected' : ''}>
                                                         {{ $transportItem->name }}
                                                     </option>
                                                 @endforeach
                                             </select>
                                        </div>
                                        <div class="col-md-3 align-self-center">
                                            <label class="form-label" for="trip_start_time">ช่วงเวลาเริ่มต้น</label>
                                            <input type="time" id="trip_start_time${i}_${tripCount}" value="${item.transport_trip_start_time}" class="form-control" placeholder="เวลาเริ่มต้น" required>
                                        </div>
                                        <div class="col-md-3 align-self-center">
                                            <label class="form-label" for="trip_end_time">ช่วงเวลาสิ้นสุด</label>
                                            <input type="time" id="trip_end_time${i}_${tripCount}" value="${item.transport_trip_end_time}" class="form-control" placeholder="เวลาสิ้นสุด" required>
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
                                $(`#trip_transport_id${i}_${tripCount}`).select2();

                            }
                        });
                    }


                    // Insert the generated HTML into the DOM

                }
            }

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
                    item.querySelector('input[id^="hotel_start_time"]').id =
                        `hotel_start_time${day}_${index + 1}`;
                    item.querySelector('input[id^="hotel_end_time"]').id =
                        `hotel_end_time${day}_${index + 1}`;
                });

                const placeItems = document.querySelectorAll(`#day${day} .tourism-item`);
                placeItems.forEach((item, index) => {
                    item.querySelector('label').textContent = `สถานที่ ${index + 1}`;
                    item.querySelector('select').id = `tourism_trip_id${day}_${index + 1}`;
                    item.querySelector('input[id^="tourism_trip_time"]').id =
                        `tourism_trip_time${day}_${index + 1}`;
                    item.querySelector('input[id^="tourism_trip_end_time"]').id =
                        `tourism_trip_end_time${day}_${index + 1}`;
                });

                const tripItems = document.querySelectorAll(`#day${day} .trip-item`);
                tripItems.forEach((item, index) => {
                    item.querySelector('label').textContent = `การเดินทาง ${index + 1}`;
                    item.querySelector('select').id = `trip_transport_id${day}_${index + 1}`;
                    item.querySelector('input[id^="trip_start_time"]').id =
                        `trip_start_time${day}_${index + 1}`;
                    item.querySelector('input[id^="trip_end_time"]').id =
                        `trip_end_time${day}_${index + 1}`;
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
                            transportId: item.querySelector(`#trip_transport_id${i}_${index + 1}`)
                                .value,
                            startTime: item.querySelector(`#trip_start_time${i}_${index + 1}`).value,
                            endTime: item.querySelector(`#trip_end_time${i}_${index + 1}`).value
                        };
                        dayTrips.transports.push(tripData);
                    });

                    trips.push(dayTrips);
                }
                return trips;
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
                const model_trip_planner_id = "{{ $modeltripplanner->model_trip_planner_id }}";

                const formData = new FormData();
                formData.append('model_trip_planner_id', model_trip_planner_id);
                formData.append('province_trip_id', document.getElementById('province_trip_id').value);

                formData.append('number_day', document.getElementById('number_day').value);
                formData.append('budget', document.getElementById('budget').value);
                formData.append('number_child', document.getElementById('number_child').value);
                formData.append('number_adult', document.getElementById('number_adult').value);
                formData.append('trips', JSON.stringify(trips));
                formData.append('products', JSON.stringify(products));
                formData.append('recommendedProducts', JSON.stringify(recommendedProducts)); // เพิ่มสินค้าแนะนำ

                const url = "{{ route('post_trip_planner_model_edit') }}";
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

            let model_trip_planner_product = @json($model_trip_planner_product);
            let productCount = 1;

            // Loop through each product in the JSON array and create a new product item in the form
            model_trip_planner_product.forEach(function(product) {
                const newProductDiv = document.createElement('div');
                newProductDiv.classList.add('col-md-12', 'mb-3', 'product-item');

                // Generate options for the product select element with selected product
                let productOptions = '';
                let preselectedPlanId = product.products_plans_id;

                @foreach ($product_trip as $item)
                    productOptions +=
                        `<option value="{{ $item->products_id }}" ${product.products_id == {{ $item->products_id }} ? 'selected' : ''}>{{ $item->product_name }}</option>`;
                @endforeach

                newProductDiv.innerHTML = `
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label" for="product_trip">สินค้า ${productCount}</label>
                            <select class="form-select product-select" id="product_trip_id${productCount}" required>
                                <option selected disabled value="">-- กรุณาเลือก สินค้า --</option>
                                ${productOptions}
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label" for="product_trip_plan_id">เเพ็คสินค้า</label>
                            <select class="form-select" id="product_trip_plan_id${productCount}" required>
                                <option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>
                            </select>
                        </div>
                        <div class="col-md-2 align-self-center">
                            <button class="btn btn-danger remove-item-product" type="button">ลบ</button>
                        </div>
                    </div>
                    <div class="invalid-feedback">
                        <div class="text-danger">กรุณาเลือกสินค้าและกรอกจำนวนและราคา</div>
                    </div>
                `;

                document.getElementById('modelproduct').appendChild(newProductDiv);

                // Initialize Select2 for the product and plan selects
                $(`#product_trip_id${productCount}`).select2();
                $(`#product_trip_plan_id${productCount}`).select2();

                updateProductLabelsAndIds();
                addProductSelectEventListener(`product_trip_id${productCount}`, preselectedPlanId);

                productCount++;
            });

            // Event listener to add a new product item
            document.getElementById('addProductBtn').addEventListener('click', function() {
                const productCount = document.querySelectorAll('#modelproduct .product-item').length + 1;
                const newProductDiv = document.createElement('div');
                newProductDiv.classList.add('col-md-12', 'mb-3', 'product-item');

                let productOptions = '';
                @foreach ($product_trip as $item)
                    productOptions +=
                        `<option value="{{ $item->products_id }}">{{ $item->product_name }}</option>`;
                @endforeach

                newProductDiv.innerHTML = `
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label" for="product_trip">สินค้า ${productCount}</label>
                            <select class="form-select product-select" id="product_trip_id${productCount}" required>
                                <option selected disabled value="">-- กรุณาเลือก สินค้า --</option>
                                ${productOptions}
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label" for="product_trip_plan_id">เเพ็คสินค้า</label>
                            <select class="form-select" id="product_trip_plan_id${productCount}" required>
                                <option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>
                            </select>
                        </div>
                        <div class="col-md-2 align-self-center">
                            <button class="btn btn-danger remove-item-product" type="button">ลบ</button>
                        </div>
                    </div>
                    <div class="invalid-feedback">
                        <div class="text-danger">กรุณาเลือกสินค้าและกรอกจำนวนและราคา</div>
                    </div>
                `;

                document.getElementById('modelproduct').appendChild(newProductDiv);
                updateProductLabelsAndIds();
                addProductSelectEventListener(`product_trip_id${productCount}`);
                $(`#product_trip_id${productCount}`).select2();
                $(`#product_trip_plan_id${productCount}`).select2();
            });

            // Function to update labels and IDs for product items
            function updateProductLabelsAndIds() {
                const productItems = document.querySelectorAll('#modelproduct .product-item');
                productItems.forEach((item, index) => {
                    item.querySelector('label').textContent = `สินค้า ${index + 1}`;
                    item.querySelector('select.product-select').id = `product_trip_id${index + 1}`;
                    item.querySelector('select[id^="product_trip_plan_id"]').id =
                        `product_trip_plan_id${index + 1}`;
                    addProductSelectEventListener(`product_trip_id${index + 1}`);
                });
            }

            // Function to add event listener to product select elements to fetch plans
            function addProductSelectEventListener(selectId, preselectedPlanId = null) {
                const selectElement = document.getElementById(selectId);
                if (selectElement) {
                    $(selectElement).select2();

                    // Use jQuery's "on" method to listen for changes on dynamically added Select2 elements
                    $(selectElement).on('change', function() {
                        const productId = this.value;
                        if (!productId) return;

                        const productPlanSelect = document.getElementById(
                            `product_trip_plan_id${selectId.replace('product_trip_id', '')}`);
                        const url = `{{ route('getproductplan', ['id' => '__PRODUCT_ID__']) }}`.replace(
                            '__PRODUCT_ID__', productId);
                        fetch(url)
                            .then(response => response.json())
                            .then(data => {
                                productPlanSelect.innerHTML =
                                    '<option selected disabled value="">-- กรุณาเลือก เเพ็คสินค้า --</option>';
                                data.forEach(plan => {
                                    const option = document.createElement('option');
                                    option.value = plan.products_plans_id;
                                    option.textContent = plan.nameplan;
                                    $(productPlanSelect).select2();


                                    // Check if the plan ID matches the preselectedPlanId and mark it as selected
                                    if (preselectedPlanId && plan.products_plans_id ==
                                        preselectedPlanId) {
                                        option.selected = true;
                                    }

                                    productPlanSelect.appendChild(option);

                                });
                            })
                            .catch(error => console.error('Error fetching product plans:', error));
                    });

                    // Trigger the change event to load the plans immediately if there's a preselected plan
                    if (preselectedPlanId) {
                        selectElement.dispatchEvent(new Event('change'));
                    }
                }
            }

            // Initialize event listeners for existing product selects
            document.querySelectorAll('.product-select').forEach(select => {
                addProductSelectEventListener(select.id);
            });

            // Event listener for removing product items
            document.addEventListener('click', function(event) {
                if (event.target.classList.contains('remove-item-product')) {
                    const productDiv = event.target.closest('.product-item');
                    productDiv.remove();
                    updateProductLabelsAndIds(); // Update the labels and IDs after removing an item
                }
            });

            // Initialize the number of days based on the initial value
            updateDays();
        });
    </script>
    <script>

document.addEventListener('DOMContentLoaded', function () {
    let recommendedProductCount = 0;

    // Function to add a new recommended product item
    function addRecommendedProductItem(preselectedProductId = null, preselectedPlanId = null) {
        recommendedProductCount++;
        const recommendedProductDiv = document.createElement('div');
        recommendedProductDiv.classList.add('mb-3', 'recommended-product-item');
        recommendedProductDiv.innerHTML = `
            <div class="row align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="recommended_product_trip_id${recommendedProductCount}">สินค้าแนะนำ ${recommendedProductCount}</label>
                    <select class="form-select" id="recommended_product_trip_id${recommendedProductCount}" required>
                        <option selected disabled value="">-- กรุณาเลือกสินค้า --</option>
                        @foreach ($product_trip as $item)
                            <option value="{{ $item->products_id }}">{{ $item->product_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="recommended_product_plan_id${recommendedProductCount}">แพ็คสินค้า</label>
                    <select class="form-select" id="recommended_product_plan_id${recommendedProductCount}" required>
                        <option selected disabled value="">-- กรุณาเลือกแพ็คสินค้า --</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-danger remove-recommended-product" type="button">ลบ</button>
                </div>
            </div>
        `;

        document.getElementById('recommendedProductsContainer').appendChild(recommendedProductDiv);

        // Initialize Select2
        $(`#recommended_product_trip_id${recommendedProductCount}`).select2();
        $(`#recommended_product_plan_id${recommendedProductCount}`).select2();

        // Add event listener for product selection
        addRecommendedProductSelectEventListener(`recommended_product_trip_id${recommendedProductCount}`, preselectedPlanId);

        // Preselect product if provided
        if (preselectedProductId) {
            const selectElement = document.getElementById(`recommended_product_trip_id${recommendedProductCount}`);
            selectElement.value = preselectedProductId;
            $(selectElement).trigger('change'); // Trigger change event to load plans
        }
    }

    // Function to fetch plans based on selected product
    function addRecommendedProductSelectEventListener(selectId, preselectedPlanId = null) {
        const selectElement = document.getElementById(selectId);
        if (selectElement) {
            $(selectElement).on('change', function () {
                const productId = this.value;
                const planSelectId = `recommended_product_plan_id${selectId.replace('recommended_product_trip_id', '')}`;
                const planSelect = document.getElementById(planSelectId);

                if (!productId) return;

                const url = `{{ route('getproductplan', ['id' => '__PRODUCT_ID__']) }}`.replace('__PRODUCT_ID__', productId);

                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        planSelect.innerHTML = '<option selected disabled value="">-- กรุณาเลือกแพ็คสินค้า --</option>';
                        data.forEach(plan => {
                            const option = document.createElement('option');
                            option.value = plan.products_plans_id;
                            option.textContent = plan.nameplan;

                            // Preselect plan if provided
                            if (preselectedPlanId && plan.products_plans_id == preselectedPlanId) {
                                option.selected = true;
                            }

                            planSelect.appendChild(option);
                        });

                        $(planSelect).select2();
                    })
                    .catch(error => console.error('Error fetching product plans:', error));
            });

            // Trigger the change event to load the plans immediately if there's a preselected plan
            if (preselectedPlanId) {
                selectElement.dispatchEvent(new Event('change'));
            }
        }
    }

    // Event listener for adding a new recommended product
    document.getElementById('addRecommendedProductBtn').addEventListener('click', function () {
        addRecommendedProductItem();
    });

    // Event listener for removing a recommended product
    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-recommended-product')) {
            const productDiv = event.target.closest('.recommended-product-item');
            productDiv.remove();
        }
    });

    // Load initial data from model_trip_planner_popular_product
    const model_trip_planner_popular_product = @json($model_trip_planner_popular_product);

    model_trip_planner_popular_product.forEach(product => {
        addRecommendedProductItem(product.products_id, product.products_plans_id);
    });
});
        </script>
@endsection
