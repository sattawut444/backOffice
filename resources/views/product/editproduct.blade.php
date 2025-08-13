@php
    $GlobalModel = new \App\Models\GlobalModel();
    $previewUrl = $GlobalModel->get_view($products->product_params);
@endphp
@extends('layouts')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/quill.snow.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" href="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.css" rel="stylesheet" type="text/css" />


    <style>
        .image-container {
            display: inline-block;
            text-align: center;
            margin: 10px;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin: 5px;
        }

        .delete-button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 5px;
        }

        .delete-button:hover {
            background-color: #d32f2f;
        }

        .swal2-modal-loading .swal2-popup {
            padding: 0;
        }

        .swal2-modal-loading .swal2-title {
            display: none;
        }

        .bordered-textarea {
            border: 2px solid #000;
            padding: 10px;
            border-radius: 5px;
        }

        /* Popup styles */
        .popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .popup-content {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 24px;
            cursor: pointer;
        }

        .popup-content h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-with-border {
            border: 1px solid black;
            padding: 15px;
            border-radius: 5px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Edit Product</h4>
                    </div>
                    <div class="card-body add-post">
                        <form class="row needs-validation" novalidate="">
                            <input type="hidden" id="products_id" value="{{ $products->products_id }}">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label for="product_name">
                                        <h5><b>ชื่อสินค้า:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control" id="product_name" type="text"
                                        value="{{ $products->product_name }}" required="">
                                    <div class="invalid-feedback">กรุณากรอกชื่อสินค้า</div>
                                </div>
                                <div class="row">
                                    <div class=" mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ภูมิภาค: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2" id="group_product[]"
                                            multiple>
                                            @foreach ($main_categories as $item)
                                                <option value="{{ $item->main_categories_id }}" @if (in_array($item->main_categories_id, $products_main_categories)) selected
                                                @endif>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกภูมิภาคของสินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทของสินค้า: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories1[]" multiple
                                            onchange="checkSelectedCategories()">
                                            @foreach ($main_sub_categories1 as $item)
                                                <option value="{{ $item->main_sub_categories1_id }}" @if (in_array($item->main_sub_categories1_id, $products_main_sub_categories1))
                                                selected @endif>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทของสินค้า</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="japan-train-category" style="display: none;">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>การเดินทางประเภทรถไฟญี่ปุ่น: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories2[]" multiple>
                                            @foreach ($main_sub_categories2 as $item)
                                                <option value="{{ $item->main_sub_categories2_id }}" @if (in_array($item->main_sub_categories2_id, $products_main_sub_categories2))
                                                selected @endif>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทรถไฟญี่ปุ่น</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="train-ticket-category" style="display: none;">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>การเดินทางประเภทบัตรโดยสารรถไฟ: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories3[]" multiple>
                                            @foreach ($main_sub_categories3 as $item)
                                                <option value="{{ $item->main_sub_categories3_id }}" @if (in_array($item->main_sub_categories3_id, $products_main_sub_categories3))
                                                selected @endif>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกบัตรโดยสารรถไฟ</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="japan-bus-category">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>การเดินทางประเภทรถบัส: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories5[]" multiple>
                                            @foreach ($main_sub_categories5 as $item)
                                                <option value="{{ $item->main_sub_categories5_id }}" @if (in_array($item->main_sub_categories5_id, $products_main_sub_categories5))
                                                selected @endif>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทรถบัส</div>
                                        </div>
                                    </div>
                                </div>


                                <div class="row" id="tourist-category" style="display: none;">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทของสถานที่ท่องเที่ยว: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2"
                                            id="product_main_sub_categories4[]" multiple>
                                            @foreach ($main_sub_categories4 as $item)
                                                <option value="{{ $item->main_sub_categories4_id }}" @if (in_array($item->main_sub_categories4_id, $products_main_sub_categories4))
                                                selected @endif>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกหมวดหมู่หลักสินค้า</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทสินค้า: <span class="font-danger">*</span></b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" id="product_type_name" required="">
                                            <option selected disabled value="">-- กรุณาเลือก ประเภทสินค้า --</option>
                                            @foreach ($product_type as $item)
                                                <option value="{{ $item->product_type_id }}" @if ($item->product_type_id == $products->product_type_id) selected @endif>
                                                    {{ $item->name_type }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทสินค้า</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="type_form">
                                            <h5><b>รูปเเบบ ฟอร์มสินค้า: <span class="font-danger">*</b></h5>
                                        </label>
                                        @if ($products->type_form_linktivity === 20)
                                            <select class="form-select btn-pill digits" id="type_form" required="">
                                                <option selected disabled value="">-- กรุณาเลือก รูปเเบบ ฟอร์มสินค้า --
                                                </option>
                                                @foreach ($type_form as $item)
                                                    <option disabled value="{{ $item->form_product_id }}" @if ($item->form_product_id == $products->type_form_linktivity) selected @endif>
                                                        {{ $item->name }}
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                <div class="text-danger">กรุณาเลือกฟอร์มสินค้า</div>
                                            </div>
                                        @else
                                            <select class="form-select btn-pill digits" id="type_form" required="">
                                                <option selected disabled value="">-- กรุณาเลือก รูปเเบบ ฟอร์มสินค้า --
                                                </option>
                                                @foreach ($type_form as $item)
                                                    <option value="{{ $item->form_product_id }}" @if ($item->form_product_id == $products->type_form_linktivity) selected @endif>
                                                        {{ $item->name }}
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">
                                                <div class="text-danger">กรุณาเลือกฟอร์มสินค้า</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="col-form-label">
                                        <h5><b>รูปสินค้า (รูปเเรกสุด) (1920 * 1080): </b></h5>
                                        <input class="form-control" type="file" id="coverfileupload" name="cover[]" multiple
                                            accept=".webp">
                                        <div id="coverImagePreview" class="description-images">
                                            @foreach ($product_cover_img as $item)
                                            <?php
                                                $count = 1;                                                                                                                                 ?>
                                            <div class="image-container" data-id="{{ $item->product_cover_img_id }}">
                                                <img class="preview-image" src="{{ asset($item->url_img) }}" />
                                                <div class="image-actions">
                                                    <!-- Radio Button -->
                                                    <label>
                                                        <input type="radio" name="selected_image"
                                                            value="{{ $item->product_cover_img_id }}" @if ($item->status_home == 1) checked @endif
                                                            onclick="updateSelectedImage({{ $item->product_cover_img_id }})" />
                                                    </label>
                                                    <!-- Delete Button -->
                                                    <button class="delete-button" data-section="cover"
                                                        data-id="{{ $item->product_cover_img_id }}">Delete</button>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                @if ($products->source === 'jtr')
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <button type="button" class="btn btn-danger"
                                                onclick="togglePopup()">จัดการราคาตามช่วงวัน</button>
                                        </div>
                                    </div>
                                @endif

                                @if ($products->type_form_linktivity === 20)
                                    <br>
                                    <div class="text-end mb-3">
                                        <button type="button" class="btn btn-success" id="addAttribute">
                                            <i class="fas fa-plus"></i> เพิ่ม Select
                                        </button>
                                    </div>
                                    @if($products->type_form_linktivity === 20)
                                    @php
                                        $list = $GlobalModel->get_json_select($products->json_select);
                                    @endphp
                                        @php $count = 1; @endphp
                                        <ul id="attributesList" class="list-group mb-3">
                                            @foreach ($list as $item)
                                                <li class="list-group-item mb-2">
                                                    <div class="form-group mb-3">
                                                        <label for="attributeName{{ $count }}">ชื่อ Select:</label>
                                                        <input type="text" class="form-control attribute-name"
                                                            id="attributeName{{ $count }}" name="attribute_name_{{ $count }}"
                                                            value="{{ $item['head'] }}" placeholder="e.g. length or weight"
                                                            required>
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label for="attributeValue{{ $count }}">ค่า Select:</label>
                                                        <textarea class="form-control attribute-value"
                                                            id="attributeValue{{ $count }}" name="attribute_value_{{ $count }}"
                                                            placeholder="Enter values (use '|' to separate)" rows="2"
                                                            required>{{ $item['value'] }}</textarea>
                                                        <input type="hidden" />
                                                    </div>
                                                    <div class="d-flex justify-content-end">
                                                        <button type="button" class="btn btn-danger remove-attribute">ลบ</button>
                                                    </div>
                                                </li>
                                                @php $count++; @endphp
                                            @endforeach
                                        </ul>

                                    <div class="row" id="promotion-selection-container">
                                        <div class="col-md-6 mb-3">
                                            <label for="promotion_start_date">
                                                <h5><b>วัน - เวลา เริ่มต้นที่จัดโปรโมชั่น (Flash sale):</b></h5>
                                            </label>
                                            <div class="row"> <!-- Start row for inputs -->
                                                <div class="col-6"> <!-- First half of the space -->
                                                    <input class="form-control" id="promotion_start_date" type="date"
                                                        value="{{ $products->promotion_start_date }}">
                                                </div>
                                                <div class="col-6"> <!-- Second half of the space -->
                                                    <input class="form-control" id="promotion_start_time" type="time"
                                                        value="{{ $products->promotion_start_time }}">
                                                </div>
                                            </div> <!-- End row for inputs -->
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="promotion_start_date">
                                                <h5><b>วัน - เวลา สิ้นสุดที่จัดโปรโมชั่น (Flash sale):</b></h5>
                                            </label>
                                            <div class="row"> <!-- Start row for inputs -->
                                                <div class="col-6"> <!-- First half of the space -->
                                                    <input class="form-control" id="promotion_end_date" type="date"
                                                        value="{{ $products->promotion_end_date }}">
                                                </div>
                                                <div class="col-6"> <!-- Second half of the space -->
                                                    <input class="form-control" id="promotion_end_time" type="time"
                                                        value="{{ $products->promotion_end_time }}">
                                                </div>
                                            </div> <!-- End row for inputs -->
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="promotion_type">
                                                <h5><b>ประเภทโปรโมชั่น:</b></h5>
                                            </label>
                                            <select class="form-control" id="promotion_type">
                                                <option value="none" {{ $products->promotion_type == 'none' ? 'selected' : '' }}>ไม่มีโปรโมชั่น</option>
                                                <option value="buy1get1" {{ $products->promotion_type == 'buy1get1' ? 'selected' : '' }}>ซื้อ 1 แถม 1</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-end">
                                            <button type="button" class="btn btn-warning"
                                                onclick="resetPromotionFields()">ล้างค่า</button>
                                        </div>
                                    </div>
                                    </div>
                                    <!-- Container for Select and Probability -->
                                    <div class="container">
                                        <div id="probabilityListContainer" class="mt-4">
                                        </div>
                                    </div>
                                    <br>
                                    @endif
                                @endif

                                @if($products->type_form_linktivity !== 20)
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="promotion_start_date">
                                                <h5><b>วัน - เวลา เริ่มต้นที่จัดโปรโมชั่น (Flash sale):</b></h5>
                                            </label>
                                            <div class="row"> <!-- Start row for inputs -->
                                                <div class="col-6"> <!-- First half of the space -->
                                                    <input class="form-control" id="promotion_start_date" type="date"
                                                        value="{{ $products->promotion_start_date }}">
                                                </div>
                                                <div class="col-6"> <!-- Second half of the space -->
                                                    <input class="form-control" id="promotion_start_time" type="time"
                                                        value="{{ $products->promotion_start_time }}">
                                                </div>
                                            </div> <!-- End row for inputs -->
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="promotion_start_date">
                                                <h5><b>วัน - เวลา สิ้นสุดที่จัดโปรโมชั่น (Flash sale):</b></h5>
                                            </label>
                                            <div class="row"> <!-- Start row for inputs -->
                                                <div class="col-6"> <!-- First half of the space -->
                                                    <input class="form-control" id="promotion_end_date" type="date"
                                                        value="{{ $products->promotion_end_date }}">
                                                </div>
                                                <div class="col-6"> <!-- Second half of the space -->
                                                    <input class="form-control" id="promotion_end_time" type="time"
                                                        value="{{ $products->promotion_end_time }}">
                                                </div>
                                            </div> <!-- End row for inputs -->
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="promotion_type">
                                                <h5><b>ประเภทโปรโมชั่น:</b></h5>
                                            </label>
                                            <select class="form-control" id="promotion_type">
                                                <option value="none" {{ $products->promotion_type == 'none' ? 'selected' : '' }}>ไม่มีโปรโมชั่น</option>
                                                <option value="buy1get1" {{ $products->promotion_type == 'buy1get1' ? 'selected' : '' }}>ซื้อ 1 แถม 1</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-end">
                                            <button type="button" class="btn btn-warning"
                                                onclick="resetPromotionFields()">ล้างค่า</button>
                                        </div>
                                    </div>

                                    @php $count = 1; @endphp
                                    <div class="row">
                                        @foreach ($products_plans as $item)
                                            <input type="hidden" id="plan_id{{ $count }}" value="{{ $item->products_plans_id }}">
                                            <div class="col-md-2 mb-3" id="plan_promotion_type_{{ $count }}">
                                                <div>
                                                    <label class="form-label">ประเภทโปรโมชั่น ที่ {{ $loop->iteration }}:</label>
                                                    <select class="form-control" id="promotion_type{{ $count }}" {{ $products->promotion_type == 'buy1get1' ? 'disabled' : '' }}>
                                                        <option value="none" {{ $item->promotion_type == 'none' ? 'selected' : '' }}>ไม่มีโปรโมชั่น</option>
                                                        <option value="buy1get1" {{ $item->promotion_type == 'buy1get1' ? 'selected' : '' }}>ซื้อ 1 แถม 1</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-2 mb-3">
                                                <div>
                                                    <label class="form-label">รายละเอียด plans ที่
                                                        {{ $loop->iteration }}:</label>
                                                    <input class="form-control" type="text" id="plans{{ $count }}"
                                                        value="{{ $item->day }}">
                                                </div>
                                            </div>
                                            @if ($products->source === 'vacay' || $products->source === 'airalo')
                                            <input type="hidden" id="plans_type{{ $count }}" value="sim">
                                                <div class="col-md-2 mb-3">
                                                    <div>
                                                        <label class="form-label">Category: (หมวดหมู่)
                                                            {{ $loop->iteration }}:</label>
                                                        <input class="form-control" type="text" id="category{{ $count }}"
                                                            value="{{ $item->category }}">
                                                    </div>
                                                </div>
                                            @else
                                                <div class="col-md-2 mb-3">
                                                    <div>
                                                        <label class="form-label">ประเภท plans ที่
                                                            {{ $loop->iteration }}:</label>
                                                        <input class="form-control" type="text" id="plans_type{{ $count }}"
                                                            value="{{ $item->name }}" disabled>
                                                    </div>
                                                </div>
                                            @endif
                                            <input type="hidden" id="original_amount{{ $count }}"
                                                value="{{ $item->original_amount }}">
                                            <input type="hidden" id="initial_price{{ $count }}" value="{{ $item->initial_price }}">

                                            <div class="col-md-2 mb-3">
                                                <div>
                                                    <label class="form-label">ราคาตั้งต้น:</label>
                                                    <input class="form-control" type="text"
                                                        value="{{ number_format($item->initial_price, 2, '.', ',') }}" disabled>
                                                </div>
                                            </div>

                                            <div class="col-md-2 mb-3">
                                                <div>
                                                    <label class="form-label">ราคาโปร:</label>
                                                    <input class="form-control" id="price{{ $count }}" type="text"
                                                        value="{{ $item->price }}">
                                                </div>
                                            </div>

                                            <div class="col-md-2 mb-3">
                                                <div>
                                                    <label class="form-label">ราคา Flash_sale: </label>
                                                    <input class="form-control flash_sale_price" id="flash_sale_price{{ $count }}"
                                                        disabled type="text" value="{{ $item->flash_sale_price }}">
                                                </div>
                                            </div>

                                            @php $count++; @endphp
                                        @endforeach
                                    </div>

                                @endif
                            </div>

                            @php $count = 1; @endphp

                            <div class="mb-3 form-with-border">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="desciption_name_title"
                                            value="{{ $products->desciption_name_title }}" data-bs-toggle="collapse"
                                            href="#desciptionCollapse" role="button" aria-expanded="false"
                                            aria-controls="desciptionCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="desciptionCollapse">
                                    <textarea class="form-control border p-2 rounded" name="desciption"
                                        id="desciption">{{ $products->desciption_name }}</textarea>
                                    <br>
                                    <input type="file" id="desciptionfileupload" name="desciptionfiles[]" multiple
                                        accept=".webp">
                                    <div id="DesciptionImagePreview" class="description-images">
                                        @foreach ($products_desciptionimg as $item)
                                            <div class="image-container" data-id="{{ $item->products_desciptionimg_id }}">
                                                <img class="preview-image" id="imgdesciption{{ $loop->iteration }}"
                                                    src="{{ asset($item->url_img) }}" />
                                                <button class="delete-button" data-section="description"
                                                    data-id="{{ $item->products_desciptionimg_id }}">Delete</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 form-with-border"
                                style="{{ ($products->source ?? '') != 'airalo' && ($products->source ?? '') != 'vacay' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="highlight_name_title"
                                            value="{{ $products->highlight_name_title }}" data-bs-toggle="collapse"
                                            href="#highlightCollapse" role="button" aria-expanded="false"
                                            aria-controls="highlightCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="highlightCollapse">
                                    <textarea name="highlight" id="highlight"
                                        class="form-control">{{ $products->highlight_name }}</textarea>
                                    <br>
                                    <input type="file" id="highlightfileupload" name="highlight[]" multiple accept=".webp">
                                    <div id="highlightImagePreview" class="description-images">
                                        @foreach ($products_highlightimg as $item)
                                            <div class="image-container" data-id="{{ $item->products_highlightimg_id }}">
                                                <img class="preview-image" id="imghighlight{{ $loop->iteration }}"
                                                    src="{{ asset($item->url_img) }}" />
                                                <button class="delete-button" data-section="highlight"
                                                    data-id="{{ $item->products_highlightimg_id }}">Delete</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 form-with-border"
                                style="{{ ($products->source ?? '') != 'airalo' && ($products->source ?? '') != 'vacay' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="about_us_name_title"
                                            value="{{ $products->about_us_name_title }}" data-bs-toggle="collapse"
                                            href="#aboutUsCollapse" role="button" aria-expanded="false"
                                            aria-controls="aboutUsCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="aboutUsCollapse">
                                    <textarea name="about_us" id="about_us"
                                        class="form-control">{{ $products->about_us_name }}</textarea>
                                    <br>
                                    <input type="file" id="about_usfileupload" name="about_us[]" multiple accept=".webp">
                                    <div id="aboutUsImagePreview" class="description-images">
                                        @foreach ($products_about_us as $item)
                                            <div class="image-container" data-id="{{ $item->products_about_us_id }}">
                                                <img class="preview-image" id="imgaboutus{{ $loop->iteration }}"
                                                    src="{{ asset($item->url_img) }}" />
                                                <button class="delete-button" data-section="aboutus"
                                                    data-id="{{ $item->products_about_us_id }}">Delete</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border"
                                style="{{ ($products->source ?? '') != 'airalo' && ($products->source ?? '') != 'vacay' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="special_offer_name_title"
                                            value="{{ $products->special_offer_name_title }}" data-bs-toggle="collapse"
                                            href="#specialOfferCollapse" role="button" aria-expanded="false"
                                            aria-controls="specialOfferCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="specialOfferCollapse">
                                    <textarea name="special_offer" id="special_offer"
                                        class="form-control">{{ $products->special_offer_name }}</textarea>
                                    <br>
                                    <input type="file" id="special_offerfileupload" name="special_offer[]" multiple
                                        accept=".webp">
                                    <div id="specialOfferImagePreview" class="description-images">
                                        @foreach ($products_special_offer as $item)
                                            <div class="image-container" data-id="{{ $item->products_special_offer_id }}">
                                                <img class="preview-image" id="imgspecial{{ $loop->iteration }}"
                                                    src="{{ asset($item->url_img) }}" />
                                                <button class="delete-button" data-section="specialOffer"
                                                    data-id="{{ $item->products_special_offer_id }}">Delete</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 form-with-border"
                                style="{{ ($products->source ?? '') != 'airalo' && ($products->source ?? '') != 'vacay' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="voucher_note_name_title"
                                            value="{{ $products->voucher_note_name_title }}" data-bs-toggle="collapse"
                                            href="#voucherNoteCollapse" role="button" aria-expanded="false"
                                            aria-controls="voucherNoteCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="voucherNoteCollapse">
                                    <textarea name="voucher_note" id="voucher_note"
                                        class="form-control">{{ $products->voucher_note_name }}</textarea>
                                    <br>
                                    <input type="file" id="voucher_notefileupload" name="voucher_note[]" multiple
                                        accept=".webp">
                                    <div id="voucherNoteImagePreview" class="description-images">
                                        @foreach ($products_voucher_note as $item)
                                        <?php
                                            $count = $loop->iteration; // Automatically increments with each iteration
                                                                                                                                    ?>
                                            <div class="image-container" data-id="{{ $item->products_voucher_note_id }}">
                                                <img class="preview-image" id="imgvoucher{{ $count }}"
                                                    src="{{ asset($item->url_img) }}" />
                                                <button class="delete-button" data-section="voucherNote"
                                                    data-id="{{ $item->products_voucher_note_id }}">Delete</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border"
                                style="{{ ($products->source ?? '') != 'airalo' && ($products->source ?? '') != 'vacay' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="contact_name_title"
                                            value="{{ $products->contact_name_title }}" data-bs-toggle="collapse"
                                            href="#contactCollapse" role="button" aria-expanded="false"
                                            aria-controls="contactCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="contactCollapse">
                                    <textarea name="contact" id="contact"
                                        class="form-control">{{ $products->contact_name }}</textarea>
                                    <br>
                                    <input type="file" id="contactfileupload" name="contact[]" multiple accept=".webp">
                                    <div id="contactImagePreview" class="description-images">
                                        @foreach ($products_contact as $item)
                                                                            <?php
                                            $count = $loop->iteration; // Automatically increments with each iteration
                                                                                                                                    ?>
                                            <div class="image-container" data-id="{{ $item->products_contact_id }}">
                                                <img class="preview-image" id="imgcontact{{ $count }}"
                                                    src="{{ asset($item->url_img) }}" />
                                                <button class="delete-button" data-section="contact"
                                                    data-id="{{ $item->products_contact_id }}">Delete</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 form-with-border dropdown"
                                style="{{ ($products->source ?? '') != 'airalo' && ($products->source ?? '') != 'vacay' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="product_return_name_title"
                                            value="{{ $products->product_return_name_title }}" data-bs-toggle="collapse"
                                            href="#productReturnCollapse" role="button" aria-expanded="false"
                                            aria-controls="productReturnCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="productReturnCollapse">
                                    <div class="mt-2">
                                        <textarea name="product_return_name" id="product_return_name"
                                            class="form-control">{{ $products->product_return_name }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 form-with-border dropdown"
                                style="{{ ($products->source ?? '') != 'airalo' && ($products->source ?? '') != 'vacay' ? '' : 'display: none;' }}">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input class="form-control" id="product_return_policy_name_title"
                                            value="{{ $products->product_return_policy_name_title }}"
                                            data-bs-toggle="collapse" href="#productReturnPolicyCollapse" role="button"
                                            aria-expanded="false" aria-controls="productReturnPolicyCollapse">
                                    </div>
                                </div>
                                <div class="collapse" id="productReturnPolicyCollapse">
                                    <div class="mt-2">
                                        <textarea name="product_return_policy_name" id="product_return_policy_name"
                                            class="form-control">{{ $products->product_return_policy_name }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- Tags -->
                            <div class="col-md-12">
                                <label class="form-label" for="tags">Tags</label>
                                <input name="tags" id="tags" placeholder="#tags"
                                    value="{{ implode(',', $products_tage->toArray()) }}">

                            </div>

                            <!-- Company Tags -->
                            <div class="col-md-12">
                                <label class="form-label" for="company">บริษัทที่เกี่ยวข้อง (สามารถกรอกได้มากกว่า 1 บริษัท)</label>
                                <input name="company" id="company" placeholder="กรอกชื่อบริษัท เช่น JR Pass, Tokyo Metro, Keisei"
                                    value="{{ isset($products->company) && $products->company ? implode(',', json_decode($products->company, true) ?? []) : '' }}">
                            </div>

                    </div>

                    <div class="btn-showcase text-end">

                        @php
                            $previewUrl = $GlobalModel->get_view($products->product_params);
                        @endphp

                        @if ($previewUrl)
                            <!-- ปุ่ม Preview สินค้า -->
                            <a href="{{ $previewUrl }}" class="btn btn-secondary btn-sm" target="_blank">
                                Preview สินค้า
                            </a>
                        @else
                            <!-- ข้อความแจ้งเตือนในกรณีที่ไม่สามารถสร้าง URL ได้ -->
                            <span class="text-danger">ไม่สามารถแสดง Preview สินค้าได้</span>
                        @endif


                        <button class="btn btn-primary" id="addProductBtn" type="submit">อัพเดตข้อมูลสินค้า</button>
                    </div><br>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Popup structure -->
    <div id="Popup" class="popup" style="display:none;">
        <div class="popup-content">
            <span class="close-btn" onclick="togglePopup()">&times;</span>
            <h1>จัดการราคาตามช่วงวัน</h1>
            <form id="lengthdateForm" class="row needs-validation" novalidate>
                <div class="row g-3">
                    <div class="col-4">
                        <label class="form-label">ระยะ วัน เดือน ปี เริ่มต้น</label>
                        <input class="form-control" id="length_start_date" type="date" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกวันที่เริ่มต้น</div>
                    </div>
                    <div class="col-4">
                        <label class="form-label">ระยะ วัน เดือน ปี สิ้นสุด</label>
                        <input class="form-control" id="length_end_date" type="date" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกวันที่สิ้นสุด</div>
                    </div>
                    <div class="col-4">
                        <label class="form-label">ราคาโปร</label>
                        <input class="form-control" id="length_price" type="text" value="0.00" required>
                        <div class="invalid-feedback text-danger">กรุณากรอกราคาโปร</div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col text-center">
                        <button type="button" class="btn btn-success" onclick="submitlengthdateForm()">บันทึก</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
    const products_plans = @json($products_plans);
    </script>
    <script src="{{ asset('js/product/customize/edit.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.min.js"></script>
    <!-- Plugins JS start-->
    <script src="{{ asset('assets/js/editor/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('assets/js/editor/ckeditor/adapters/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/slick/slick.min.js') }}"></script>
    <script src="{{ asset('../assets/js/slick/slick.js') }}"></script>
    <script src="{{ asset('../assets/js/header-slick.js') }}"></script>
    <!-- calendar js-->
    <script src="{{ asset('../assets/js/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('../assets/js/dropzone/dropzone-script.js') }}"></script>
    <script src="{{ asset('../assets/js/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('../assets/js/select2/select2-custom.js') }}"></script>
    <script src="{{ asset('../assets/js/email-app.js') }}"></script>
    <script src="{{ asset('../assets/js/form-validation-custom.js') }}"></script>
    <!-- Plugins JS Ends-->

    <!-- calendar js-->
    <script src="{{ asset('assets/js/flat-pickr/flatpickr.js') }}"></script>
    <script src="{{ asset('assets/js/flat-pickr/custom-flatpickr.js') }}"></script>
    <script src="{{ asset('assets/js/select2/tagify.js') }}"></script>
    <script src="{{ asset('assets/js/select2/tagify.polyfills.min.js') }}"></script>
    <script src="{{ asset('assets/js/select2/intltelinput.min.js') }}"></script>
    <script src="{{ asset('assets/js/add-product/select4-custom.js') }}"></script>
    <script src="{{ asset('assets/js/editors/quill.js') }}"></script>
    <script src="{{ asset('assets/js/custom-add-product.js') }}"></script>
    <script src="{{ asset('assets/js/height-equal.js') }}"></script>
    <script src="{{ asset('assets/js/tooltip-init.js') }}"></script>
    <!-- Plugins JS Ends-->
    <!-- Theme js-->

    <script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>

    <script>
        // Initialize CKEditor for all textarea fields
        CKEDITOR.replace('desciption', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('highlight', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('about_us', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('special_offer', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('voucher_note', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('contact', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('product_return_name', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('product_return_policy_name', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });

        // Initialize Tagify
        var input = document.querySelector('#tags');
        var tagify = new Tagify(input, {
            enforceWhitelist: false,
            transformTag: function (tagData) {
                if (!tagData.value.startsWith("#")) {
                    tagData.value = "#" + tagData.value;
                }
            },
            pattern: /^#[\wก-๙]+$/,
        });

        // Initialize Tagify for company
        var companyInput = document.querySelector('#company');
        var companyTagify = new Tagify(companyInput, {
            enforceWhitelist: false,
            delimiters: ",", // Separate tags with a comma
            pattern: /^[\wก-๙\s]+$/, // Allow company names with spaces and Thai characters
        });

        function togglePopup() {
            var popup = document.getElementById('Popup');
            popup.style.display = (popup.style.display === 'none' || popup.style.display === '') ? 'block' : 'none';
            setMinDate();
        }
    </script>

    <script>
        function resetPromotionFields() {
            // ล้างวันที่เริ่มต้นและเวลาที่เริ่มต้น
            document.getElementById('promotion_start_date').value = '';
            document.getElementById('promotion_start_time').value = '';

            // ล้างวันที่สิ้นสุดและเวลาสิ้นสุด
            document.getElementById('promotion_end_date').value = '';
            document.getElementById('promotion_end_time').value = '';

            // ล้างประเภทโปรโมชั่น
            document.getElementById('promotion_type').value = 'none';

            // ล้างค่าในช่องราคา Flash Sale
            document.querySelectorAll('.flash_sale_price').forEach(function (input) {
                input.value = 0; // ตั้งค่า Flash Sale เป็น 0
                input.disabled = true;
            });

            document.querySelectorAll('.input-flashsale').forEach(function (input) {
                input.value = 0; // ตั้งค่า Flash Sale เป็น 0
                input.disabled = true;
            });

            // เรียกใช้ฟังก์ชันเพื่อจัดการการแสดง/ซ่อนฟิลด์ promotion_type ในแต่ละ plan
            togglePlanPromotionFields();
            togglePlanPromotionFields2();

            // เปิดใช้งานฟิลด์ promotion_type ในแต่ละ plan หลังจากล้างค่า
            const planCount = {{ $products_plans->count() }};
            for (let i = 1; i <= planCount; i++) {
                const planPromotionSelect = document.getElementById('promotion_type' + i);
                if (planPromotionSelect) {
                    planPromotionSelect.disabled = false;
                }
            }

        }

        // ฟังก์ชันสำหรับจัดการการแสดง/ซ่อนฟิลด์ promotion_type ในแต่ละ plan
        function togglePlanPromotionFields() {
            const mainPromotionType = document.getElementById('promotion_type').value;
            const planCount = {{ $products_plans->count() }};

            for (let i = 1; i <= planCount; i++) {
                const planPromotionField = document.getElementById('plan_promotion_type_' + i);
                const planPromotionSelect = document.getElementById('promotion_type' + i);

                if (planPromotionField && planPromotionSelect) {
                    if (mainPromotionType === 'buy1get1') {
                        planPromotionField.style.display = 'block';
                        planPromotionSelect.value = 'none';
                        planPromotionSelect.disabled = true;
                    } else {
                        planPromotionField.style.display = 'block';
                        planPromotionSelect.disabled = false;
                    }
                }
            }
        }

        // ฟังก์ชันสำหรับจัดการการแสดง/ซ่อนฟิลด์ promotion_type ในแต่ละ plan (สำหรับฟิลด์ที่สอง)
        function togglePlanPromotionFields2() {
            const mainPromotionType = document.getElementById('promotion_type').value;
            const planCount = {{ $products_plans->count() }};

            for (let i = 1; i <= planCount; i++) {
                const planPromotionField = document.getElementById('plan_promotion_type_' + i);
                const planPromotionSelect = document.getElementById('promotion_type' + i);

                if (planPromotionField && planPromotionSelect) {
                    if (mainPromotionType === 'buy1get1') {
                        planPromotionField.style.display = 'block';
                        planPromotionSelect.value = 'none';
                        planPromotionSelect.disabled = true;
                    } else {
                        planPromotionField.style.display = 'block';
                        planPromotionSelect.disabled = false;
                    }
                }
            }
        }

        // เพิ่ม event listener สำหรับฟิลด์ promotion_type หลัก
        document.addEventListener('DOMContentLoaded', function() {
            const mainPromotionType = document.getElementById('promotion_type');
            if (mainPromotionType) {
                mainPromotionType.addEventListener('change', function() {
                    togglePlanPromotionFields();
                    togglePlanPromotionFields2();
                    // Update plan promotion types for type_form 20
                    if (typeof updatePlanPromotionTypes === 'function') {
                        updatePlanPromotionTypes();
                    }
                });
                // เรียกใช้ฟังก์ชันครั้งแรกเพื่อตั้งค่าตามค่าเริ่มต้น
                togglePlanPromotionFields();
                togglePlanPromotionFields2();
                // Initialize plan promotion types for type_form 20
                if (typeof updatePlanPromotionTypes === 'function') {
                    updatePlanPromotionTypes();
                }
            }
        });

        function handleFileUpload(inputId, previewId, imageArray) {
            const input = document.getElementById(inputId);
            const files = input.files;
            const preview = document.getElementById(previewId);

            // Read and display newly added files
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                // Validate file type
                if (file.type === 'image/webp') {
                    const reader = new FileReader();
                    reader.onload = function (event) {
                        // Create a preview container for each file
                        const imgContainer = document.createElement('div');
                        imgContainer.classList.add('image-container');

                        const imgElement = document.createElement('img');
                        imgElement.src = event.target.result;
                        imgElement.classList.add('preview-image');
                        imgContainer.appendChild(imgElement);

                        // Unique ID for the file in the array
                        const fileId = Date.now() + i;
                        file.fileId = fileId; // Assign an ID to the file object
                        imageArray.push(file); // Add the file to the array

                        // Create a delete button
                        const deleteButton = document.createElement('button');
                        deleteButton.textContent = 'Delete';
                        deleteButton.classList.add('delete-button');
                        deleteButton.onclick = () => {
                            // Find and remove the file from the array
                            const index = imageArray.findIndex(x => x.fileId === fileId);
                            if (index !== -1) imageArray.splice(index, 1);
                            imgContainer.remove(); // Remove the preview container
                        };
                        imgContainer.appendChild(deleteButton);

                        preview.appendChild(imgContainer);
                    };
                    reader.readAsDataURL(file);
                } else {
                    swal("Error", "Only .webp images are allowed!", "error");
                    input.value = ''; // Reset the input
                }
            }
        }

        const coverimg = [];
        document.getElementById('coverfileupload').addEventListener('change', function () {
            handleFileUpload('coverfileupload', 'coverImagePreview', coverimg);
        });

        // Arrays to store uploaded files
        const desciptionimg = [];
        document.getElementById('desciptionfileupload').addEventListener('change', function () {
            handleFileUpload('desciptionfileupload', 'DesciptionImagePreview', desciptionimg);
        });

        const highlightimg = [];
        document.getElementById('highlightfileupload').addEventListener('change', function () {
            handleFileUpload('highlightfileupload', 'highlightImagePreview', highlightimg);
        });

        const about_us = [];
        document.getElementById('about_usfileupload').addEventListener('change', function () {
            handleFileUpload('about_usfileupload', 'aboutUsImagePreview', about_us);
        });

        const special_offer = [];
        document.getElementById('special_offerfileupload').addEventListener('change', function () {
            handleFileUpload('special_offerfileupload', 'specialOfferImagePreview', special_offer);
        });

        const voucher_note = [];
        document.getElementById('voucher_notefileupload').addEventListener('change', function () {
            handleFileUpload('voucher_notefileupload', 'voucherNoteImagePreview', voucher_note);
        });

        const contact = [];
        document.getElementById('contactfileupload').addEventListener('change', function () {
            handleFileUpload('contactfileupload', 'contactImagePreview', contact);
        });
    </script>

    <script>
        var forms = document.querySelectorAll('.needs-validation');
        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        submit_form();
                    }

                    form.classList.add('was-validated');
                }, false);
            });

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

        function submit_form() {
            event.preventDefault();
            let selectArray = [];
            var products_id = document.getElementById('products_id').value;
            var product_name = document.getElementById('product_name').value;
            var product_type_name = document.getElementById('product_type_name').value;
            var type_form = document.getElementById('type_form').value;
            var promotion_start_date = document.getElementById('promotion_start_date').value;
            var promotion_start_time = document.getElementById('promotion_start_time').value;
            var promotion_end_date = document.getElementById('promotion_end_date').value;
            var promotion_end_time = document.getElementById('promotion_end_time').value;
            const group_product = getSelectValues(document.getElementById('group_product[]'));
            const product_main_sub_categories1 = getSelectValues(document.getElementById('product_main_sub_categories1[]'));
            const product_main_sub_categories2 = getSelectValues(document.getElementById('product_main_sub_categories2[]'));
            const product_main_sub_categories3 = getSelectValues(document.getElementById('product_main_sub_categories3[]'));
            const product_main_sub_categories4 = getSelectValues(document.getElementById('product_main_sub_categories4[]'));
            const product_main_sub_categories5 = getSelectValues(document.getElementById('product_main_sub_categories5[]'));

            var desciption_text = CKEDITOR.instances.desciption.getData();
            var highlight_text = CKEDITOR.instances.highlight.getData();
            var about_us_text = CKEDITOR.instances.about_us.getData();
            var special_offer_text = CKEDITOR.instances.special_offer.getData();
            var voucher_note_text = CKEDITOR.instances.voucher_note.getData();
            var contact_text = CKEDITOR.instances.contact.getData();
            var product_return_name = CKEDITOR.instances.product_return_name.getData();
            var product_return_policy_name = CKEDITOR.instances.product_return_policy_name.getData();
            var tags = Array.from(tagify.value).map(tag => tag.value); // Get tags value as array
            var company = Array.from(companyTagify.value).map(tag => tag.value); // Get company value as array

            var planData = []; // Initialize an empty array to store the plan data

            // console.log('type_form:', type_form);

            if (type_form != 20) {
                @foreach ($products_plans as $item)
                    var plan_idValue = document.getElementById('plan_id{{ $loop->index + 1 }}').value;
                    var planValue = document.getElementById('plans{{ $loop->index + 1 }}')
                        .value; // Get the value of the plan input field

                    var planTypeValue = document.getElementById('plans_type{{ $loop->index + 1 }}')
                        ? document.getElementById('plans_type{{ $loop->index + 1 }}').value || null
                        : null; // If no value, set to null

                    var categoryValue = document.getElementById('category{{ $loop->index + 1 }}')
                        ? document.getElementById('category{{ $loop->index + 1 }}').value || null
                        : null; // If no value, set to null
                    var priceValue = document.getElementById('price{{ $loop->index + 1 }}')
                        .value; // Get the value of the price input field
                    var originalAmountValue = document.getElementById('original_amount{{ $loop->index + 1 }}')
                        .value; // Get the value of the original amount input field
                    var initialPriceValue = document.getElementById('initial_price{{ $loop->index + 1 }}')
                        .value; // Get the value of the initial price input field
                    var flash_sale_priceValue = document.getElementById('flash_sale_price{{ $loop->index + 1 }}').value;
                    var promotion_typeValue = document.getElementById('promotion_type{{ $loop->index + 1 }}').value;

                    // Create an object with the captured values
                    var planObject = {
                        plans_id: plan_idValue,
                        plans: planValue,
                        planTypes: planTypeValue,
                        categoryValue: categoryValue,
                        prices: priceValue,
                        flash_sale_price: flash_sale_priceValue,
                        originalAmount: originalAmountValue,
                        initialPrice: initialPriceValue,
                        promotion_type: promotion_typeValue
                    };
                    console.log("planObject: ",planObject)

                    // Push the object containing plan data to the planData array
                    planData.push(planObject);
                @endforeach

                            var formData = new FormData();
                formData.append('products_id', products_id);
                formData.append('product_name', product_name);
                formData.append('product_type_name', product_type_name);
                formData.append('type_form', type_form);
                formData.append('promotion_start_date', promotion_start_date);
                formData.append('promotion_start_time', promotion_start_time);
                formData.append('promotion_end_date', promotion_end_date);
                formData.append('promotion_end_time', promotion_end_time);
                formData.append('promotion_type', document.getElementById('promotion_type').value);
                formData.append('desciption_text', desciption_text);
                formData.append('highlight_text', highlight_text);
                formData.append('about_us_text', about_us_text);
                formData.append('special_offer_text', special_offer_text);
                formData.append('voucher_note_text', voucher_note_text);
                formData.append('contact_text', contact_text);
                formData.append('product_return_name', product_return_name);
                formData.append('product_return_policy_name', product_return_policy_name);

                formData.append('desciption_name_title', document.getElementById('desciption_name_title').value);
                formData.append('highlight_name_title', document.getElementById('highlight_name_title').value);
                formData.append('about_us_name_title', document.getElementById('about_us_name_title').value);
                formData.append('special_offer_name_title', document.getElementById('special_offer_name_title').value);
                formData.append('voucher_note_name_title', document.getElementById('voucher_note_name_title').value);
                formData.append('contact_name_title', document.getElementById('contact_name_title').value);
                formData.append('product_return_name_title', document.getElementById('product_return_name_title').value);
                formData.append('product_return_policy_name_title', document.getElementById(
                    'product_return_policy_name_title')
                    .value);
                formData.append('tags', JSON.stringify(tags)); // Append tags to formData
                formData.append('company', JSON.stringify(company)); // Append company to formData

                formData.append('plans', JSON.stringify(planData));
                group_product.forEach(group_product => formData.append('group_product[]', group_product));
                product_main_sub_categories1.forEach(product_main_sub_categories1 => formData.append(
                    'product_main_sub_categories1[]', product_main_sub_categories1));
                product_main_sub_categories2.forEach(product_main_sub_categories2 => formData.append(
                    'product_main_sub_categories2[]', product_main_sub_categories2));
                product_main_sub_categories3.forEach(product_main_sub_categories3 => formData.append(
                    'product_main_sub_categories3[]', product_main_sub_categories3));
                product_main_sub_categories4.forEach(product_main_sub_categories4 => formData.append(
                    'product_main_sub_categories4[]', product_main_sub_categories4));
                product_main_sub_categories5.forEach(product_main_sub_categories5 => formData.append(
                    'product_main_sub_categories5[]', product_main_sub_categories5));

                for (var i = 0; i < coverimg.length; i++) {
                    formData.append('coverimg[]', coverimg[i]);
                }
                for (var i = 0; i < desciptionimg.length; i++) {
                    formData.append('desciptionimg[]', desciptionimg[i]);
                }

                for (var i = 0; i < highlightimg.length; i++) {
                    formData.append('highlightimg[]', highlightimg[i]);
                }

                for (var i = 0; i < about_us.length; i++) {
                    formData.append('about_us[]', about_us[i]);
                }

                for (var i = 0; i < special_offer.length; i++) {
                    formData.append('special_offer[]', special_offer[i]);
                }

                for (var i = 0; i < voucher_note.length; i++) {
                    formData.append('voucher_note[]', voucher_note[i]);
                }

                for (var i = 0; i < contact.length; i++) {
                    formData.append('contact[]', contact[i]);
                }

                for (var i = 0; i < deletedCoverImageIds.length; i++) {
                    formData.append('deletedCoverImageIds[]', deletedCoverImageIds[i]);
                }

                for (var i = 0; i < deletedDescriptionImageIds.length; i++) {
                    formData.append('deletedDescriptionImageIds[]', deletedDescriptionImageIds[i]);
                }

                for (var i = 0; i < deletedHighlightImageIds.length; i++) {
                    formData.append('deletedHighlightImageIds[]', deletedHighlightImageIds[i]);
                }

                for (var i = 0; i < deletedAboutUsImageIds.length; i++) {
                    formData.append('deletedAboutUsImageIds[]', deletedAboutUsImageIds[i]);
                }

                for (var i = 0; i < deletedSpecialOfferImageIds.length; i++) {
                    formData.append('deletedSpecialOfferImageIds[]', deletedSpecialOfferImageIds[i]);
                }

                for (var i = 0; i < deletedVoucherNoteImageIds.length; i++) {
                    formData.append('deletedVoucherNoteImageIds[]', deletedVoucherNoteImageIds[i]);
                }

                for (var i = 0; i < deletedContactImageIds.length; i++) {
                    formData.append('deletedContactImageIds[]', deletedContactImageIds[i]);
                }
            } else {

                const List = document.getElementById("attributesList");
                if (!List) {
                    console.error("attributesList ไม่พบใน DOM");
                    return;
                }

                const probabilityListContainer = document.getElementById("probabilityListContainer");
                if (!probabilityListContainer) {
                    console.error("probabilityListContainer ไม่พบใน DOM");
                    return;
                }

                // Process attributesList items
                const items = List.querySelectorAll(".list-group-item");
                items.forEach((item) => {
                    const nameElement = item.querySelector(".attribute-name");
                    const valueElement = item.querySelector(".attribute-value");

                    if (nameElement && valueElement) {
                        const name = nameElement.value.trim();
                        const value = valueElement.value.trim();

                        if (name && value) {
                            const valuesArray = value.split("|").map(v => v.trim()).filter(v =>
                                v); // Split and clean values
                            if (valuesArray.length > 0) {
                                selectArray.push({
                                    [name]: valuesArray
                                });
                            }
                        }
                    }
                });

                if (selectArray.length === 0) {
                    Swal.fire({
                        title: 'คำเตือน',
                        text: 'กรุณาเพิ่ม Attribute อย่างน้อย 1 รายการ',
                        icon: 'warning',
                        confirmButtonText: 'ตกลง'
                    });
                    return; // หยุดการดำเนินการต่อ
                }

                if(planArray.filter((e)=>(e.yen > 0)).length === 0){
                Swal.fire({
                    title: 'คำเตือน',
                    text: 'กรุณาระบุราคาเยน อย่างน้อย 1 ตัวเลือก',
                    icon: 'warning',
                    confirmButtonText: 'ตกลง'
                });
                return;
                }

                // Validate that all plans have promotion type
                const plansWithoutPromotionType = planArray.filter((e) => !e.promotion_type);
                if (plansWithoutPromotionType.length > 0) {
                    Swal.fire({
                        title: 'คำเตือน',
                        text: 'กรุณาเลือกประเภทโปรโมชั่นสำหรับทุกตัวเลือก',
                        icon: 'warning',
                        confirmButtonText: 'ตกลง'
                    });
                    return;
                }

                const selectArrayJson = JSON.stringify(selectArray);
                const planArrayJson = JSON.stringify(planArray);

                var formData = new FormData();
                formData.append('selectArray', selectArrayJson);
                formData.append('planArray', planArrayJson);
                formData.append('products_id', products_id);
                formData.append('product_name', product_name);
                formData.append('product_type_name', product_type_name);
                formData.append('type_form', type_form);
                formData.append('promotion_start_date', promotion_start_date);
                formData.append('promotion_start_time', promotion_start_time);
                formData.append('promotion_end_date', promotion_end_date);
                formData.append('promotion_end_time', promotion_end_time);
                formData.append('promotion_type', document.getElementById('promotion_type').value);
                formData.append('desciption_text', desciption_text);
                formData.append('highlight_text', highlight_text);
                formData.append('about_us_text', about_us_text);
                formData.append('special_offer_text', special_offer_text);
                formData.append('voucher_note_text', voucher_note_text);
                formData.append('contact_text', contact_text);
                formData.append('product_return_name', product_return_name);
                formData.append('product_return_policy_name', product_return_policy_name);

                formData.append('desciption_name_title', document.getElementById('desciption_name_title').value);
                formData.append('highlight_name_title', document.getElementById('highlight_name_title').value);
                formData.append('about_us_name_title', document.getElementById('about_us_name_title').value);
                formData.append('special_offer_name_title', document.getElementById('special_offer_name_title').value);
                formData.append('voucher_note_name_title', document.getElementById('voucher_note_name_title').value);
                formData.append('contact_name_title', document.getElementById('contact_name_title').value);
                formData.append('product_return_name_title', document.getElementById('product_return_name_title').value);
                formData.append('product_return_policy_name_title', document.getElementById(
                    'product_return_policy_name_title')
                    .value);
                formData.append('tags', JSON.stringify(tags)); // Append tags to formData
                formData.append('company', JSON.stringify(company)); // Append company to formData

                group_product.forEach(group_product => formData.append('group_product[]', group_product));
                product_main_sub_categories1.forEach(product_main_sub_categories1 => formData.append(
                    'product_main_sub_categories1[]', product_main_sub_categories1));
                product_main_sub_categories2.forEach(product_main_sub_categories2 => formData.append(
                    'product_main_sub_categories2[]', product_main_sub_categories2));
                product_main_sub_categories3.forEach(product_main_sub_categories3 => formData.append(
                    'product_main_sub_categories3[]', product_main_sub_categories3));
                product_main_sub_categories4.forEach(product_main_sub_categories4 => formData.append(
                    'product_main_sub_categories4[]', product_main_sub_categories4));
                product_main_sub_categories5.forEach(product_main_sub_categories5 => formData.append(
                    'product_main_sub_categories5[]', product_main_sub_categories5));

                for (var i = 0; i < coverimg.length; i++) {
                    formData.append('coverimg[]', coverimg[i]);
                }
                for (var i = 0; i < desciptionimg.length; i++) {
                    formData.append('desciptionimg[]', desciptionimg[i]);
                }

                for (var i = 0; i < highlightimg.length; i++) {
                    formData.append('highlightimg[]', highlightimg[i]);
                }

                for (var i = 0; i < about_us.length; i++) {
                    formData.append('about_us[]', about_us[i]);
                }

                for (var i = 0; i < special_offer.length; i++) {
                    formData.append('special_offer[]', special_offer[i]);
                }

                for (var i = 0; i < voucher_note.length; i++) {
                    formData.append('voucher_note[]', voucher_note[i]);
                }

                for (var i = 0; i < contact.length; i++) {
                    formData.append('contact[]', contact[i]);
                }

                for (var i = 0; i < deletedCoverImageIds.length; i++) {
                    formData.append('deletedCoverImageIds[]', deletedCoverImageIds[i]);
                }

                for (var i = 0; i < deletedDescriptionImageIds.length; i++) {
                    formData.append('deletedDescriptionImageIds[]', deletedDescriptionImageIds[i]);
                }

                for (var i = 0; i < deletedHighlightImageIds.length; i++) {
                    formData.append('deletedHighlightImageIds[]', deletedHighlightImageIds[i]);
                }

                for (var i = 0; i < deletedAboutUsImageIds.length; i++) {
                    formData.append('deletedAboutUsImageIds[]', deletedAboutUsImageIds[i]);
                }

                for (var i = 0; i < deletedSpecialOfferImageIds.length; i++) {
                    formData.append('deletedSpecialOfferImageIds[]', deletedSpecialOfferImageIds[i]);
                }

                for (var i = 0; i < deletedVoucherNoteImageIds.length; i++) {
                    formData.append('deletedVoucherNoteImageIds[]', deletedVoucherNoteImageIds[i]);
                }

                for (var i = 0; i < deletedContactImageIds.length; i++) {
                    formData.append('deletedContactImageIds[]', deletedContactImageIds[i]);
                }

            }
            // Loop through each input field generated by the Blade template

            const url = "{{ route('post_editproduct') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Show loading message
            Swal.fire({
                title: 'กำลังบันทึกข้อมูล',
                html: '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>',
                showConfirmButton: false,
                allowOutsideClick: false, // Prevent clicking outside the modal
                customClass: {
                    popup: 'swal2-modal-loading' // Apply custom CSS class for styling
                }
            });
            // Send AJAX request
            axios.post(url, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                    'X-CSRF-TOKEN': csrfToken,
                },
            })
                .then(function (response) {
                    // Handle success
                    Swal.fire({
                        title: 'บันทึกข้อมูลสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500, // Close after 1.5 seconds
                    });
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                })
                .catch(function (error) {
                    // Handle error
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data.message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: true,
                    });
                });
        }
    </script>

    <script>
        let deletedCoverImageIds = [];
        let deletedDescriptionImageIds = [];
        let deletedHighlightImageIds = [];
        let deletedAboutUsImageIds = [];
        let deletedSpecialOfferImageIds = [];
        let deletedVoucherNoteImageIds = [];
        let deletedContactImageIds = [];

        document.addEventListener('DOMContentLoaded', function () {
            document.body.addEventListener('click', function (e) {
                if (e.target && e.target.matches('.delete-button[data-section="cover"]')) {
                    const imageContainer = e.target.closest('.image-container');
                    if (imageContainer) {
                        const imageId = imageContainer.getAttribute('data-id');
                        if (imageId) {
                            deletedCoverImageIds.push(imageId);
                        }
                        imageContainer.remove();
                    }
                }
            });
            document.body.addEventListener('click', function (e) {
                if (e.target && e.target.matches('.delete-button[data-section="description"]')) {
                    const imageContainer = e.target.closest('.image-container');
                    if (imageContainer) {
                        const imageId = imageContainer.getAttribute('data-id');
                        if (imageId) {
                            deletedDescriptionImageIds.push(imageId);
                        }
                        imageContainer.remove();
                    }
                }
            });

            document.body.addEventListener('click', function (e) {
                if (e.target && e.target.matches('.delete-button[data-section="highlight"]')) {
                    const imageContainer = e.target.closest('.image-container');
                    if (imageContainer) {
                        const imageId = imageContainer.getAttribute('data-id');
                        if (imageId) {
                            deletedHighlightImageIds.push(imageId);
                        }
                        imageContainer.remove();
                    }
                }
            });

            document.body.addEventListener('click', function (e) {
                if (e.target && e.target.matches('.delete-button[data-section="aboutus"]')) {
                    const imageContainer = e.target.closest('.image-container');
                    if (imageContainer) {
                        const imageId = imageContainer.getAttribute('data-id');
                        if (imageId) {
                            deletedAboutUsImageIds.push(imageId);
                        }
                        imageContainer.remove();
                    }
                }
            });

            document.body.addEventListener('click', function (e) {
                if (e.target && e.target.matches('.delete-button[data-section="specialOffer"]')) {
                    const imageContainer = e.target.closest('.image-container');
                    if (imageContainer) {
                        const imageId = imageContainer.getAttribute('data-id');
                        if (imageId) {
                            deletedSpecialOfferImageIds.push(imageId);
                        }
                        imageContainer.remove();
                    }
                }
            });

            document.body.addEventListener('click', function (e) {
                if (e.target && e.target.matches('.delete-button[data-section="voucherNote"]')) {
                    const imageContainer = e.target.closest('.image-container');
                    if (imageContainer) {
                        const imageId = imageContainer.getAttribute('data-id');
                        if (imageId) {
                            deletedVoucherNoteImageIds.push(imageId);
                        }
                        imageContainer.remove();
                    }
                }
            });

            document.body.addEventListener('click', function (e) {
                if (e.target && e.target.matches('.delete-button[data-section="contact"]')) {
                    const imageContainer = e.target.closest('.image-container');
                    if (imageContainer) {
                        const imageId = imageContainer.getAttribute('data-id');
                        if (imageId) {
                            deletedContactImageIds.push(imageId);
                        }
                        imageContainer.remove();
                    }
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const startDateInput = document.getElementById('promotion_start_date');
            const startTimeInput = document.getElementById('promotion_start_time');
            const endDateInput = document.getElementById('promotion_end_date');
            const endTimeInput = document.getElementById('promotion_end_time');

            function checkDatesAndTimes() {
                if (startDateInput.value && startTimeInput.value && endDateInput.value && endTimeInput.value) {
                    document.querySelectorAll('.flash_sale_price').forEach(function (input) {
                        input.disabled = false;
                    });
                } else {
                    document.querySelectorAll('.flash_sale_price').forEach(function (input) {
                        input.disabled = true;
                    });
                }
            }

            checkDatesAndTimes();

            [startDateInput, startTimeInput, endDateInput, endTimeInput].forEach(input => {
                input.addEventListener('change', checkDatesAndTimes);
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            setMinDate(); // Set the min date on page load

            // Update the min date for end date when start date changes
            document.getElementById('length_start_date').addEventListener('change', function () {
                var startDate = this.value;
                document.getElementById('length_end_date').setAttribute('min', startDate);
            });
        });

        function setMinDate() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('length_start_date').setAttribute('min', today);
            document.getElementById('length_end_date').setAttribute('min', today);
        }

        function getDatesBetween(startDate, endDate) {
            const dateArray = [];
            let currentDate = new Date(startDate);

            while (currentDate <= new Date(endDate)) {
                dateArray.push(new Date(currentDate).toISOString().split('T')[0]);
                currentDate.setDate(currentDate.getDate() + 1);
            }

            return dateArray;
        }

        function submitlengthdateForm() {
            var form = document.getElementById('lengthdateForm');
            if (form.checkValidity() === false) {
                form.classList.add('was-validated');
            } else {
                var products_id = document.getElementById('products_id').value;
                var length_start_date = document.getElementById('length_start_date').value;
                var length_end_date = document.getElementById('length_end_date').value;
                var length_price = document.getElementById('length_price').value;

                const dateArray = getDatesBetween(length_start_date, length_end_date);

                var formData = new FormData()
                formData.append('products_id', products_id);
                formData.append('length_price', length_price);
                formData.append('dateArray', JSON.stringify(dateArray));

                const url = "{{ route('post_updatelengthpricejtr') }}";
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                axios.post(url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                    .then(function (response) {
                        // Handle success
                        Swal.fire({
                            title: 'อัพเดตข้อมูลสำเร็จ',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500, // Close after 1.5 seconds
                        });
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    })
                    .catch(function (error) {
                        // Handle error
                        console.log(error);
                        Swal.fire({
                            title: 'เกิดข้อผิดพลาด',
                            text: error.response.data.message, // Display the error message in the Swal alert
                            icon: 'error',
                            showConfirmButton: true,
                        });
                    });
            }
        }
        // Initializing Tagify
        var input = document.querySelector('#tags');
        var tagify = new Tagify(input, {
            delimiters: ",", // Separate tags with a comma
            pattern: /#[\w\u0E00-\u0E7F]+/, // Allow hashtags including Thai characters
        });

        console.log(tagify.value); // ตรวจสอบค่า Tags ที่ถูกนำมาใช้

        function getSelectValues(select) {
            const result = [];
            const options = select && select.options;
            for (let i = 0, len = options.length; i < len; i++) {
                if (options[i].selected) {
                    result.push(parseInt(options[i].value, 10));
                }
            }
            return result;
        }
    </script>
    <script>
        function getSelectValues(select) {
            const result = [];
            const options = select && select.options;
            for (let i = 0, len = options.length; i < len; i++) {
                if (options[i].selected) {
                    result.push(parseInt(options[i].value, 10));
                }
            }
            return result;
        }

        function checkSelectedCategories() {
            const product_main_sub_categories1 = getSelectValues(document.getElementById('product_main_sub_categories1[]'));

            // Show/hide based on category ID presence
            document.getElementById('japan-train-category').style.display = product_main_sub_categories1.includes(1) ?
                'block' : 'none';
            document.getElementById('train-ticket-category').style.display = product_main_sub_categories1.includes(1) ?
                'block' : 'none';
            document.getElementById('japan-bus-category').style.display = product_main_sub_categories1.includes(1) ?
                'block' : 'none';
            document.getElementById('tourist-category').style.display = product_main_sub_categories1.includes(2) ? 'block' :
                'none';
        }

        // Initial check on page load
        document.addEventListener("DOMContentLoaded", checkSelectedCategories);
    </script>
    <script>
        function updateSelectedImage(selectedImageId) {
            // URL ของ API
            const apiUrl = '{{ route('post_status_home') }}';

            // ส่งคำขอด้วย fetch
            fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content') // สำหรับ Laravel
                },
                body: JSON.stringify({
                    selected_image_id: selectedImageId
                })
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('API Response:', data);
                    // alert('Image selection updated successfully!');
                })
                .catch(error => {
                    console.error('Error updating selected image:', error);
                    // alert('Failed to update image selection.');
                });
        }
    </script>

    <!-- <script>
        @if($products->type_form_linktivity === 20)
            let count = {{ $count }}; // ใช้ตัวนับจาก PHP

        // ฟังก์ชันสำหรับเพิ่มฟิลด์ใหม่
        document.getElementById('addAttribute').addEventListener('click', function () {
            const container = document.getElementById('attributeContainer');
            const newAttribute = document.createElement('div');

            newAttribute.className = 'container mt-3 attribute-group';
            newAttribute.innerHTML = `
                        <div class="row">
                            <div class="col-md-12 border rounded p-4 shadow-sm mb-3">
                                <div class="mb-3">
                                    <label for="attributeName${count}" class="form-label">ชื่อ Select :</label>
                                    <input type="text" id="attributeName${count}" class="form-control" placeholder="ชื่อ Select" required>
                                </div>
                                <div class="mb-3">
                                    <label for="attributeValue${count}" class="form-label">ค่า Select :</label>
                                    <textarea id="attributeValue${count}" class="form-control" rows="3" placeholder="ค่า Select" required></textarea>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-danger removeAttribute">ลบ</button>
                                </div>
                            </div>
                        </div>
                    `;
            container.appendChild(newAttribute);
            count++; // เพิ่มตัวนับสำหรับฟิลด์ถัดไป
        });

        // ฟังก์ชันสำหรับลบฟิลด์
        document.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('removeAttribute')) {
                const attributeGroup = e.target.closest('.attribute-group');
                if (attributeGroup) {
                    attributeGroup.remove();
                }
            }
        });
        @endif
    </script> -->
    <script>
        const rate_yen = {{ $GlobalModel->get_thb_price_by_yen() }};
    </script>
    <script>
         @if($products->type_form_linktivity === 20)
        function handleChangeValue(event, inputName, namePrefix) {
            const inputElement = document.querySelector(`[name="${inputName}"]`);
            const inputNormal = document.querySelector(`[name="${namePrefix}_normal"]`);

            if (inputElement) {
                inputElement.value = parseFloat(event.target.value);
                if(inputName.includes("yen")){
                inputNormal.value = parseFloat((parseFloat(event.target.value) * rate_yen).toFixed(2));
                }
            }
            const planIndex = planArray.findIndex(plan => {
                return plan.namePrefix === namePrefix
            });
            if (planIndex !== -1) {
                if (inputName.includes("yen")) {
                    planArray[planIndex].yen = parseFloat(event.target.value);
                    planArray[planIndex].normal = parseFloat(event.target.value)*rate_yen;
                } else if (inputName.includes("normal")) {
                    planArray[planIndex].normal = parseFloat(event.target.value);
                } else if (inputName.includes("promo")) {
                    planArray[planIndex].promo = parseFloat(event.target.value);
                } else if (inputName.includes("flashsale")) {
                    planArray[planIndex].flashsale = parseFloat(event.target.value);
                }
            }
        }

        function handlePromotionTypeChange(event, namePrefix) {
            const planIndex = planArray.findIndex(plan => {
                return plan.namePrefix === namePrefix
            });
            if (planIndex !== -1) {
                planArray[planIndex].promotion_type = event.target.value;
            }
        }

        function updatePlanPromotionTypes() {
            const mainPromotionType = document.getElementById('promotion_type');
            if (!mainPromotionType) return;

            const isBuy1Get1 = mainPromotionType.value === 'buy1get1';

            // Update all plan promotion type dropdowns
            planArray.forEach(plan => {
                const promotionTypeSelect = document.querySelector(`[name="${plan.namePrefix}_promotion_type"]`);
                if (promotionTypeSelect) {
                    if (isBuy1Get1) {
                        promotionTypeSelect.disabled = true;
                        promotionTypeSelect.value = 'none';
                        plan.promotion_type = 'none';
                    } else {
                        promotionTypeSelect.disabled = false;
                    }
                }
            });
        }
        @endif
    </script>
@endsection
