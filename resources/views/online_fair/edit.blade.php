@extends('layouts')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
@endsection

@section('content')
<div class="container-fluid">
    <form method="POST" action="{{ route('update_online_fair', ['id' => $onlineFair->online_fair_page_id]) }}" enctype="multipart/form-data">
        @csrf
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">แก้ไขหน้า Online Fair</h4>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">ชื่อ Fair <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required
                        value="{{$onlineFair->name}}">
                </div>

                <div class="mb-3">
                    <span for="slug" class="form-label">สลัก <span class="text-danger">*</span></span>
                    <input type="text" class="form-control" id="slug" name="slug" required autocomplete="off"
                        value="{{$onlineFair->slug}}">
                </div>

                <h5 class="mt-4 mb-2">JapanAllPass แนะนำ Head</h5>
                @for ($i = 1; $i <= 3; $i++)
                    <div class="recommended-trip-banner-{{ $i }} border p-2">
                        <div class="mb-3">
                            <label class="form-label">เลือกแบนเนอร์ {{ $i }} <span class="text-danger">*</span></label>
                            <div id="image-header-banner-preview-{{ $i }}">
                            @if ($onlineFairRecommendedJapanallpassHeader[$i-1] ->banner_image)
                                    <img src="{{ asset($onlineFairRecommendedJapanallpassHeader[$i-1] ->banner_image) }}" alt="Current Banner"
                                        class="img-thumbnail mb-2" style="max-width: 200px;">
                            @endif
                            </div>
                            <input type="file" accept=".webp" class="form-control image-header-banner-input" name="header_banner[{{$i-1}}]" data-preview="image-header-banner-preview-{{ $i }}">
                            <input type="hidden" class="form-control" name="existing_banner[{{$i-1}}]" value="{{ $onlineFairRecommendedJapanallpassHeader[$i-1] ->banner_image}}">
                        </div>
                        <div>
                            <label class="form-label">เลือกทริป (1 รายการ) <span class="text-danger">*</span></label>
                            <select required class="form-select select2-single" name="header_trips[{{$i-1}}][]">
                                @foreach ($tripplanners as $item)
                                    <option value="{{ $item->trip_planner_id }}"
                                    {{$onlineFairRecommendedJapanallpassHeader[$i-1]->trip_planner_id == $item->trip_planner_id ? 'selected' : ''}}
                                    >{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @endfor

                <div class="mb-4 mt-2">
                    <label>เลือกคูปอง</label>
                    @php
                        $selectedCoupons = [];
                        if (!empty($onlineFairCoupons) && $onlineFairCoupons->coupon_ids) {
                            $selectedCoupons = json_decode($onlineFairCoupons->coupon_ids, true) ?? [];
                        }
                    @endphp
                    <select class="js-example-basic-multiple col-sm-12 job-select2" name="group_coupons[]" multiple>
                        @foreach($coupons as $item)
                            <option value="{{ $item->coupons_id }}"
                                {{ in_array($item->coupons_id, $selectedCoupons) ? 'selected' : '' }}>
                                {{ $item->coupon_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <h5 class="mt-4 mb-2">เมืองยอดนิยม <span class="text-danger">*</span></h5>
                <div class="mb-4">
                    <button type="button" class="btn btn-sm btn-success" id="add-popular">Add</button>
                </div>
                <div id="popular-container">
                    @foreach ($onlineFairPopularCities as $index => $item_prev)
                    <div class="popular-item border p-4">
                        <div><strong>เมืองยอดนิยม #{{$index+1}}</strong></div>
                        <div class="mb-3">
                            <label class="form-label">เลือกจังหวัด <span class="text-danger">*</span></label>
                            <select required class="form-select" name="popular_city[{{$index}}]">
                                <option value="">เลือกจังหวัด</option>
                                @foreach ($provinces as $item)
                                <option value="{{ $item->province_trip_id }}" 
                                    {{ $item->province_trip_id == $item_prev->province_trip_id ? 'selected' : '' }}>
                                    {{ $item->province_trip_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                            <div>
                            <label class="form-label">เลือกแบนเนอร์ 1528 x 300 <span class="text-danger">*</span></label>
                            <div id="image-popular-banner-preview-{{$index+1}}">
                            @if ($item_prev ->banner_image)
                                    <img src="{{ asset($item_prev ->banner_image) }}" alt="Current Banner"
                                        class="img-thumbnail mb-2" style="max-width: 200px;">
                            @endif
                            </div>
                            <input type="file" accept=".webp" class="form-control image-popular-banner-input" name="popular_banner[{{$index}}]" data-preview="image-popular-banner-preview-{{$index+1}}">
                            <input type="hidden" class="form-control" name="existing_popular_banner[{{$index}}]" value="{{$item_prev -> banner_image}}">
                            </div>
                            <div>
                            <label class="form-label">เลือกแบนเนอร์ขนาดจอโทรศัพท์ 768 x 477 <span class="text-danger">*</span></label>
                            <div id="image-popular-banner-mobile-preview-{{$index+1}}">
                            @if ($item_prev ->banner_image_mobile)
                                    <img src="{{ asset($item_prev ->banner_image_mobile) }}" alt="Current Banner"
                                        class="img-thumbnail mb-2" style="max-width: 200px;">
                            @endif
                            </div>
                            <input type="file" accept=".webp" class="form-control image-popular-banner-mobile-input" name="popular_banner_mobile[]" data-preview="image-popular-banner-mobile-preview-{{$index+1}}">
                            <input type="hidden" class="form-control" name="existing_popular_banner_mobile[{{$index}}]" value="{{$item_prev -> banner_image_mobile}}">
                            </div>
                        </div>
                        <div class="mb-3">
                            @php
                                   $selectedTrips = json_decode($item_prev->trip_planner_id, true);
                                    if (!is_array($selectedTrips)) {
                                        $selectedTrips = [];
                                    }
                                    $selectedTrips = array_merge(...array_map(fn($v) => is_array($v) ? $v : [$v], $selectedTrips));
                             @endphp
                            <label class="form-label">เลือกทริป (หลายรายการ) <span class="text-danger">*</span></label>
                            <select required class="form-select select2" name="popular_trips[{{$index}}][]" multiple>
                                @foreach ($tripplanners as $trip)
                                    <option value="{{ $trip->trip_planner_id }}" 
                                        {{ in_array($trip->trip_planner_id, $selectedTrips) ? 'selected' : '' }}>
                                        {{ $trip->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @if ($index != 0)
                        <button type="button" class="btn btn-sm btn-danger remove-popular">Delete</button>
                        @endif
                    </div>                  
                    @endforeach
                </div>

                <h5 class="mt-4 mb-2">JapanAllPass แนะนำ <span class="text-danger">*</span></h5>
                <div class="mb-4">
                    <button type="button" class="btn btn-sm btn-success" id="add-recommended">Add</button>
                </div>
                <div id="recommended-container">
                @foreach ($onlineFairRecommendedJapanallpass as $index => $item_prev)
                    <div class="recommended-item border p-4">
                        <div><strong>JapanAllPass แนะนำ #{{$index+1}}</strong></div>
                        <div class="mb-3">
                            <label class="form-label">เลือกจังหวัด <span class="text-danger">*</span></label>
                            <select required class="form-select" name="recommended_city[{{$index}}]">
                                <option value="">เลือกจังหวัด</option>
                                @foreach ($provinces as $item)
                                <option value="{{ $item->province_trip_id }}" 
                                    {{ $item->province_trip_id == $item_prev->province_trip_id ? 'selected' : '' }}>
                                    {{ $item->province_trip_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                            <div>
                            <label class="form-label">เลือกแบนเนอร์ 1528 x 300 <span class="text-danger">*</span></label>
                            <div id="image-recommended-banner-preview-{{$index+1}}">
                            @if ($item_prev ->banner_image)
                                    <img src="{{ asset($item_prev ->banner_image) }}" alt="Current Banner"
                                        class="img-thumbnail mb-2" style="max-width: 200px;">
                            @endif
                            </div>
                            <input type="file" accept=".webp" class="form-control image-recommended-banner-input" name="recommended_banner[{{$index}}]" data-preview="image-recommended-banner-preview-{{$index+1}}">
                            <input type="hidden" class="form-control" name="existing_recommended_banner[{{$index}}]" value="{{$item_prev -> banner_image}}">
                            </div>
                            <div>
                            <label class="form-label">เลือกแบนเนอร์ขนาดจอโทรศัพท์ 768 x 477 <span class="text-danger">*</span></label>
                            <div id="image-recommended-banner-mobile-preview-{{$index+1}}">
                            @if ($item_prev ->banner_image)
                                    <img src="{{ asset($item_prev ->banner_image_mobile) }}" alt="Current Banner"
                                        class="img-thumbnail mb-2" style="max-width: 200px;">
                            @endif
                            </div>
                            <input type="file" accept=".webp" class="form-control image-recommended-banner-mobile-input" name="recommended_banner_mobile[{{$index}}]" data-preview="image-recommended-banner-mobile-preview-{{$index+1}}">
                            <input type="hidden" class="form-control" name="existing_recommended_banner_mobile[{{$index}}]" value="{{$item_prev -> banner_image_mobile}}">
                            </div>
                        </div>
                        <div class="mb-3">
                            @php
                                  $selectedTrips = json_decode($item_prev->trip_planner_id, true);
                                    if (!is_array($selectedTrips)) {
                                        $selectedTrips = [];
                                    }
                                    $selectedTrips = array_merge(...array_map(fn($v) => is_array($v) ? $v : [$v], $selectedTrips));
                             @endphp
                            <label class="form-label">เลือกทริป (หลายรายการ) <span class="text-danger">*</span></label>
                            <select required class="form-select select2" name="recommended_trips[{{$index}}][]" multiple>
                                @foreach ($tripplanners as $trip)
                                    <option value="{{ $trip->trip_planner_id }}" 
                                        {{ in_array($trip->trip_planner_id, $selectedTrips) ? 'selected' : '' }}>
                                        {{ $trip->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @if ($index != 0)
                        <button type="button" class="btn btn-sm btn-danger remove-recommended">Delete</button>
                        @endif
                    </div>                  
                    @endforeach
                </div>

                <h5 class="mt-4 mb-2">สินค้าแนะนำ <span class="text-danger">*</span></h5>
                <div class="mb-4">
                    <button type="button" class="btn btn-sm btn-success" id="add-recommended-product">Add</button>
                </div>
                <div id="recommended-product-container">
                @foreach ($OnlineFairRecommendedProducts as $index => $item)
                <div class="recommended-product-item border p-4">
                    <div><strong>สินค้าแนะนำ #{{$index+1}}</strong></div>
                        <div class="mb-3">
                            <label class="form-label">ชื่อ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="recommended_product_name[{{$index}}]" value="{{$item->name}}" required>
                        </div>
                        <div class="mb-3">
                             <label class="form-label">รายละเอียด <span class="text-danger">*</span></label>
                             <input type="text" class="form-control" id="recommended-product_description_{{$index}}" name="recommended_product_description[{{$index}}]" value="{{$item->description}}" required>
                        </div>
                        <div class="mb-3">
                            @php
                                  $selectedProducts = json_decode($item->products, true);
                                    if (!is_array($selectedProducts)) {
                                        $selectedProducts = [];
                                    }
                                    $selectedProducts = array_merge(...array_map(fn($v) => is_array($v) ? $v : [$v], $selectedProducts));
                             @endphp
                            <label class="form-label">เลือกสินค้า (หลายรายการ) <span class="text-danger">*</span></label>
                            <select required class="form-select select2" name="recommended_product_products[{{$index}}][]" multiple>
                                @foreach ($products as $item)
                                    <option value="{{ $item->products_id }}" 
                                        {{ in_array($item->products_id, $selectedProducts) ? 'selected' : '' }}>
                                        {{ $item->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @if ($index != 0)
                        <button type="button" class="btn btn-sm btn-danger remove-recommended-product">Delete</button>
                        @endif
                    </div>
                @endforeach
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <a href="{{ $GlobalModel->get_view_online_fair($onlineFair->slug) }}" class="btn btn-secondary me-2" target="_blank">
                หน้า Preview
                </a>
                <button type="submit" class="btn btn-primary">บันทึก</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('javascript')
    <script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/select2/select2-custom.js') }}"></script>

    <script src="{{ asset('assets/js/select2/tagify.js') }}"></script>
    <script src="{{ asset('assets/js/select2/tagify.polyfills.min.js') }}"></script>
    <script src="{{ asset('assets/js/select2/intltelinput.min.js') }}"></script>
<script>
    $(document).ready(function () {
        // Initialize select2 for the multiple select fields
        $('.select2').select2({
            placeholder: "เลือกทริป",
            allowClear: true,
            minimumInputLength: 1   // Allow typing to search
        });

        // Initialize select2 for the single select fields (JapanAllPass แนะนำ Head)
        $('.select2-single').select2({
            placeholder: "เลือกทริป",
            allowClear: true,
            maximumSelectionLength: 1, // Allow only 1 selection
            minimumInputLength: 1   // Allow typing to search
        });

         // Function to generate the dynamic HTML for each section (Popular, Recommended)
         function getDynamicHtml(type, count) {
                return `
                    <div class="${type}-item border p-4">
                        <div><strong>${type === 'popular' ? 'เมืองยอดนิยม' : 'JapanAllPass แนะนำ'} #${count}</strong></div>
                        <div class="mb-3">
                            <label class="form-label">เลือกจังหวัด <span class="text-danger">*</span></label>
                            <select required class="form-select" name="${type}_city[]">
                                <option value="">เลือกจังหวัด</option>
                                @foreach ($provinces as $item)
                                    <option value="{{ $item->province_trip_id }}">{{ $item->province_trip_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                            <div>
                            <div id="image-${type}-banner-preview-${count}"></div>
                            <label class="form-label">เลือกแบนเนอร์ 1528 x 300 <span class="text-danger">*</span></label>
                            <input required type="file" accept=".webp" class="form-control image-${type}-banner-input" name="${type}_banner[]" data-preview="image-${type}-banner-preview-${count}">
                            </div>
                            <div>
                            <div id="image-${type}-banner-mobile-preview-${count}"></div>
                            <label class="form-label">เลือกแบนเนอร์ขนาดจอโทรศัพท์ 768 x 477 <span class="text-danger">*</span></label>
                            <input required type="file" accept=".webp" class="form-control image-${type}-banner-mobile-input" name="${type}_banner_mobile[]" data-preview="image-${type}-banner-mobile-preview-${count}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">เลือกทริป (หลายรายการ) <span class="text-danger">*</span></label>
                            <select required class="form-select select2" name="${type}_trips[${count-1}][]" multiple>
                                @foreach ($tripplanners as $item)
                                    <option value="{{ $item->trip_planner_id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger remove-${type}">Delete</button>
                    </div>
                `;
            }

            function getDynamicHtml2(type, count) {
                return `
                    <div class="${type}-item border p-4">
                        <div><strong>สินค้าแนะนำ #${count}</strong></div>
                        <div class="mb-3">
                            <label class="form-label">ชื่อ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="recommended_product_name[]" required>
                        </div>
                        <div class="mb-3">
                             <label class="form-label">รายละเอียด <span class="text-danger">*</span></label>
                             <input type="text" class="form-control" id="${type}_description_${count}" name="recommended_product_description[]" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">เลือกสินค้า (หลายรายการ) <span class="text-danger">*</span></label>
                            <select required class="form-select select2" name="recommended_product_products[${count-1}][]" multiple>
                                @foreach ($products as $item)
                                    <option value="{{ $item->products_id }}">{{ $item->product_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger remove-${type}">Delete</button>
                    </div>
                `;
            }

        // Function to add dynamic sections (e.g., Popular and Recommended)
        function addDynamicSection(type) {
            let count = $(`#${type}-container .${type}-item`).length + 1;
            let newSection = $(getDynamicHtml(type, count));
            $(`#${type}-container`).append(newSection);
            newSection.find('.select2').select2(); // Initialize select2 for dynamically added selects
        }

        function addDynamicSection2(type){
                let count = $(`#${type}-container .${type}-item`).length + 1;
                let newSection = $(getDynamicHtml2(type, count));
                $(`#${type}-container`).append(newSection);
                newSection.find('.select2').select2(); // Initialize select2 for dynamically added selects
        }

        // Add more sections on button click
        $('#add-popular').click(function () { addDynamicSection('popular'); });
        $('#add-recommended').click(function () { addDynamicSection('recommended'); });
        $('#add-recommended-product').click(function() { addDynamicSection2('recommended-product'); });

        // Remove sections when delete button is clicked
        $(document).on('click', '.remove-popular', function () {
            $(this).closest('.popular-item').remove();
            updateNumbers('popular');
        });

        $(document).on('click', '.remove-recommended', function () {
            $(this).closest('.recommended-item').remove();
            updateNumbers('recommended');
        });

        $(document).on('click', '.remove-recommended-product', function() {
                $(this).closest('.recommended-product-item').remove();
                updateNumbers('recommended-product');
        });

        // Update section numbering when adding/removing
        function updateNumbers(type) {
            let index = 1;
            $(`#${type}-container .${type}-item`).each(function () {
                $(this).find('div:first').html(`<strong>${type === 'popular' ? 'เมืองยอดนิยม' : 'JapanAllPass แนะนำ'} #${index}</strong>`);
                index++;
            });
        }
    });

</script>
    @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function () {
            if (@json($errors->any())) {
                let errorSet = new Set(); // Use Set to remove duplicates

                @foreach ($errors->all() as $error)
                    switch (@json($error)) {
                        case "The popular city field is required.":
                        case "The popular trips field is required.":
                            errorSet.add("โปรดเพิ่มเมืองยอดนิยมอย่างน้อย 1 รายการ");
                            break;

                        case "The recommended city field is required.":
                        case "The recommended trips field is required.":
                            errorSet.add("โปรดเพิ่ม JapanAllPass แนะนำอย่างน้อย 1 รายการ");
                            break;

                        case "The recommended product name field is required.":
                        case "The recommended product products field is required.":
                            errorSet.add("โปรดเพิ่มสินค้าแนะนำอย่างน้อย 1 รายการ");
                            break;

                        default:
                            errorSet.add(@json($error)); // Keep default message if not handled above
                    }
                @endforeach

                let errorMessages = Array.from(errorSet).join("\n"); // Convert Set to string

                Swal.fire({
                    icon: 'error',
                    title: 'พบข้อผิดพลาด',
                    html: `<ul style='text-align:left;'>${errorMessages.split("\n").map(msg => `<li>${msg}</li>`).join('')}</ul>`,
                    confirmButtonText: 'ตกลง'
                });
            }
        });
        </script>
    @endif

    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: @json(session('success')), 
                }).then(() => {
                    setTimeout(() => {
                        window.scrollTo({ top: document.documentElement.scrollHeight, behavior: "smooth" });
                    }, 500);
                });
            });
        </script>
    @endif

    <script>
            // Header
            document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".image-header-banner-input").forEach(input => {
                input.addEventListener("change", function(event) {
                    const previewId = this.getAttribute("data-preview");
                    const previewDiv = document.getElementById(previewId);
                    const file = this.files[0];

                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            previewDiv.innerHTML = `<img src="${e.target.result}" class="img-thumbnail mb-2" style="max-width: 200px;">`;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        previewDiv.innerHTML = "";
                    }
                });
            });
        });

        // Popular
        document.addEventListener("change", function(event) {
        if (event.target.matches(".image-popular-banner-input, .image-popular-banner-mobile-input")) {
            const previewId = event.target.getAttribute("data-preview");
            const previewDiv = document.getElementById(previewId);
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewDiv.innerHTML = `<img src="${e.target.result}" class="img-thumbnail mb-2" style="max-width: 200px;">`;
                };
                reader.readAsDataURL(file);
            } else {
                previewDiv.innerHTML = "";
            }
        }
        });

        // Recommended JR pass
        document.addEventListener("change", function(event) {
        if (event.target.matches(".image-recommended-banner-input, .image-recommended-banner-mobile-input")) {
            const previewId = event.target.getAttribute("data-preview");
            const previewDiv = document.getElementById(previewId);
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewDiv.innerHTML = `<img src="${e.target.result}" class="img-thumbnail mb-2" style="max-width: 200px;">`;
                };
                reader.readAsDataURL(file);
            } else {
                previewDiv.innerHTML = "";
            }
        }
        });
    </script>
@endsection