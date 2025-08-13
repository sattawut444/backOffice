@extends('layouts')
@section('css')
    <link rel="stylesheet" href="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/tagify.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.css" rel="stylesheet" type="text/css" />

    <!-- CSS for styling image previews -->
    <style>
        .image-container {
            display: inline-block;
            text-align: center;
            margin: 10px;
            /* ระยะห่างระหว่างรูปภาพ */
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
                        <h4>Add Product</h4>
                    </div>
                    <div class="card-body add-post">
                        <form class="row needs-validation" novalidate="">
                            <input type="hidden" id="id_api" name="id_api" value="{{ $product[0]->id_index }}">
                            <div class="col-sm-12">
                                <div class="mb-3">
                                    <label for="product_name">
                                        <h5><b>ชื่อสินค้า:<span class="font-danger">*</span> </b></h5>
                                    </label>
                                    <input class="form-control" id="product_name" type="text"
                                        value="{{ $product[0]->name }}" required="">
                                    <div class="invalid-feedback">กรุณากรอกชื่อสินค้า</div>
                                </div>
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ภูมิภาค: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2" id="group_product[]" multiple onchange="checkCategorySelections()">
                                            @foreach ($main_categories as $item)
                                                <option value="{{ $item->main_categories_id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกภูมิภาค</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="category1-section">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทของสินค้า: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2" id="product_main_sub_categories1[]" multiple onchange="checkCategorySelections()">
                                            @foreach ($main_sub_categories1 as $item)
                                                <option value="{{ $item->main_sub_categories1_id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทของสินค้า</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="category2-section" style="display: none;">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>การเดินทางประเภทรถไฟญี่ปุ่น: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2" id="product_main_sub_categories2[]" multiple>
                                            @foreach ($main_sub_categories2 as $item)
                                                <option value="{{ $item->main_sub_categories2_id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกการเดินทางประเภทรถไฟญี่ปุ่น</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="category3-section" style="display: none;">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>การเดินทางประเภทบัตรโดยสารรถไฟ: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2" id="product_main_sub_categories3[]" multiple>
                                            @foreach ($main_sub_categories3 as $item)
                                                <option value="{{ $item->main_sub_categories3_id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกการเดินทางประเภทบัตรโดยสารรถไฟ</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="category5-section" style="display: none;">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>การเดินทางประเภทรถบัส: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2" id="product_main_sub_categories5[]" multiple>
                                            @foreach ($main_sub_categories5 as $item)
                                                <option value="{{ $item->main_sub_categories5_id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกการเดินทางประเภทรถบัส</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="category4-section" style="display: none;">
                                    <div class="mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทของสถานที่ท่องเที่ยว: </b></h5>
                                        </label>
                                        <select class="js-example-basic-multiple col-sm-12 job-select2" id="product_main_sub_categories4[]" multiple>
                                            @foreach ($main_sub_categories4 as $item)
                                                <option value="{{ $item->main_sub_categories4_id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกประเภทของสถานที่ท่องเที่ยว</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="product_type_name">
                                            <h5><b>ประเภทสินค้า:<span class="font-danger">*</span> </b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" id="product_type_name" required="">
                                            <option selected disabled value="">-- กรุณาเลือก ประเภทสินค้า --</option>
                                            @foreach ($product_type as $item)
                                                <option value="{{ $item->product_type_id }}">{{ $item->name_type }}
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
                                            <h5><b>รูปเเบบ ฟอร์มสินค้า: </b></h5>
                                        </label>
                                        <select class="form-select btn-pill digits" id="type_form" required="">
                                            <option selected disabled value="">-- กรุณาเลือก รูปเเบบ ฟอร์มสินค้า --
                                            </option>
                                            @foreach ($type_form as $item)
                                                <option value="{{ $item->form_product_id }}">{{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            <div class="text-danger">กรุณาเลือกฟอร์มสินค้า</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="col-form-label">
                                        <h5><b>รูปสินค้า (รูปเเรกสุด) (1920 * 1080): <span class="font-danger">*</span></b></h5>
                                        <input class="form-control" type="file" id="coverfileupload" name="cover[]"
                                            multiple accept=".webp" required>
                                        <div id="coverImagePreview"></div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="promotion_start_date">
                                            <h5><b>วัน - เวลา เริ่มต้นที่จัดโปรโมชั่น (Flash sale):</b></h5>
                                        </label>
                                        <div class="row"> <!-- Start row for inputs -->
                                            <div class="col-6"> <!-- First half of the space -->
                                                <input class="form-control" id="promotion_start_date" type="date">
                                            </div>
                                            <div class="col-6"> <!-- Second half of the space -->
                                                <input class="form-control" id="promotion_start_time" type="time">
                                            </div>
                                        </div> <!-- End row for inputs -->
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="promotion_start_date">
                                            <h5><b>วัน - เวลา สิ้นสุดที่จัดโปรโมชั่น (Flash sale) :</b></h5>
                                        </label>
                                        <div class="row"> <!-- Start row for inputs -->
                                            <div class="col-6"> <!-- First half of the space -->
                                                <input class="form-control" id="promotion_end_date" type="date">
                                            </div>
                                            <div class="col-6"> <!-- Second half of the space -->
                                                <input class="form-control" id="promotion_end_time" type="time">
                                            </div>
                                        </div> <!-- End row for inputs -->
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
                                    @foreach ($product_plan as $item)
                                        <input type="hidden" id="ordinary_ad{{ $count }}"
                                            value="{{ $item->ordinary_ad }}">
                                        <input type="hidden" id="ordinary_ch{{ $count }}"
                                            value="{{ $item->ordinary_ch }}">
                                        <input type="hidden" id="nta_plans_id{{ $count }}"
                                            value="{{ $item->nta_plans_id }}">
                                        <div class="col-md-3 mb-3">
                                            <div>
                                                <label class="form-label">รายละเอียด plans ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text" id="plans{{ $count }}"
                                                    value="{{ $item->days }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ประเภท plans ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    id="plans_type_ad{{ $count }}" value="Adult" disabled>
                                            </div>
                                        </div>

                                        @php
                                            $sum_ad = $currency_uob->price_thb * $item->ordinary_ad;
                                            $sum_ch = $currency_uob->price_thb * $item->ordinary_ch;
                                        @endphp
                                        <input type="hidden" id="initial_price_ad{{ $count }}"
                                            value="{{ $sum_ad }}">
                                        <input type="hidden" id="initial_price_ch{{ $count }}"
                                            value="{{ $sum_ch }}">

                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคาตั้งต้น (จากคิดสูตร) ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    value="{{ number_format($sum_ad, 2, '.', ',') }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคาโปร ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control " id="price_ad{{ $count }}"
                                                    type="text" value="0">
                                                <!-- You might want to display either `original_amount` or `sum` here as per your need. The current code shows `sum` twice. -->
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคา Flash_sale ที่ {{ $loop->iteration }}:
                                                </label>
                                                <input class="form-control price-inputad"
                                                    id="flash_sale_price_ad{{ $count }}" disabled type="text"
                                                    value="0">
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div>
                                                <label class="form-label">รายละเอียด plans ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    id="plans_cd{{ $count }}" value="{{ $item->days }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ประเภท plans ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    id="plans_type_cd{{ $count }}" value="Child" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคาตั้งต้น (จากคิดสูตร) ที่
                                                    {{ $loop->iteration }}:</label>
                                                <input class="form-control" type="text"
                                                    value="{{ number_format($sum_ch, 2, '.', ',') }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคาโปร ที่ {{ $loop->iteration }}:</label>
                                                <input class="form-control price-inputch"
                                                    id="price_ch{{ $count }}" type="text" value="0">
                                                <!-- You might want to display either `original_amount` or `sum` here as per your need. The current code shows `sum` twice. -->
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <div>
                                                <label class="form-label">ราคา Flash_sale ที่ {{ $loop->iteration }}:
                                                </label>
                                                <input class="form-control price-inputch"
                                                    id="flash_sale_price_ch{{ $count }}" disabled type="text"
                                                    value="0">
                                                <!-- You might want to display either `original_amount` or `sum` here as per your need. The current code shows `sum` twice. -->
                                            </div>
                                        </div>

                                        @php $count ++ ; @endphp
                                    @endforeach
                                </div>



                                <div class="mb-3 form-with-border dropdown">
                                    <input class="form-control" id="desciption_name_title" value="รายละเอียดสินค้า"
                                        data-bs-toggle="collapse" href="#desciptionCollapse" role="button"
                                        aria-expanded="false" aria-controls="desciptionCollapse">
                                    <div class="collapse" id="desciptionCollapse">
                                        <textarea name="desciption_text" id="editor" class="form-control mt-2" placeholder="กรอกรายละเอียดสินค้า..."></textarea>
                                        <br>
                                        <input class="form-control" type="file" id="desciptionfileupload"
                                            name="desciptionfiles[]" multiple accept=".webp">
                                        <div id="DesciptionImagePreview" class="mt-2"></div>
                                    </div>
                                </div>

                                <div class="mb-3 form-with-border dropdown">
                                    <input class="form-control" id="highlight_name_title" value="เส้นทางครอบคลุม"
                                        data-bs-toggle="collapse" href="#highlightCollapse" role="button"
                                        aria-expanded="false" aria-controls="highlightCollapse">
                                    <div class="collapse" id="highlightCollapse">
                                        <textarea name="highlight_text" id="editor2" class="form-control mt-2" placeholder="กรอกเส้นทางครอบคลุม..."></textarea>
                                        <br>
                                        <input class="form-control" type="file" id="highlightfileupload"
                                            name="highlight[]" multiple accept=".webp">
                                        <div id="highlightImagePreview" class="mt-2"></div>
                                    </div>
                                </div>

                                <div class="mb-3 form-with-border dropdown">
                                    <input class="form-control" id="about_us_name_title" value="ขบวนรถไฟที่ใช้งานได้"
                                        data-bs-toggle="collapse" href="#aboutUsCollapse" role="button"
                                        aria-expanded="false" aria-controls="aboutUsCollapse">
                                    <div class="collapse" id="aboutUsCollapse">
                                        <textarea name="about_us_text" id="editor3" class="form-control mt-2" placeholder="กรอกข้อมูลขบวนรถไฟ..."></textarea>
                                        <br>
                                        <input class="form-control" type="file" id="about_usfileupload"
                                            name="about_us[]" multiple accept=".webp">
                                        <div id="aboutUsImagePreview" class="mt-2"></div>
                                    </div>
                                </div>

                                <div class="mb-3 form-with-border dropdown">
                                    <input class="form-control" id="special_offer_name_title" value="สิทธิพิเศษ"
                                        data-bs-toggle="collapse" href="#specialOfferCollapse" role="button"
                                        aria-expanded="false" aria-controls="specialOfferCollapse">
                                    <div class="collapse" id="specialOfferCollapse">
                                        <textarea name="special_offer_text" id="editor4" class="form-control mt-2" placeholder="กรอกสิทธิพิเศษ..."></textarea>
                                        <br>
                                        <input class="form-control" type="file" id="special_offerfileupload"
                                            name="special_offer[]" multiple accept=".webp">
                                        <div id="specialOfferImagePreview" class="mt-2"></div>
                                    </div>
                                </div>

                                <div class="mb-3 form-with-border dropdown">
                                    <input class="form-control" id="voucher_note_name_title" value="การแลก Voucher"
                                        data-bs-toggle="collapse" href="#voucherNoteCollapse" role="button"
                                        aria-expanded="false" aria-controls="voucherNoteCollapse">
                                    <div class="collapse" id="voucherNoteCollapse">
                                        <textarea name="voucher_note_text" id="editor5" class="form-control mt-2"
                                            placeholder="กรอกเงื่อนไขการแลก Voucher..."></textarea>
                                        <br>
                                        <input class="form-control" type="file" id="voucher_notefileupload"
                                            name="voucher_note[]" multiple accept=".webp">
                                        <div id="voucherNoteImagePreview" class="mt-2"></div>
                                    </div>
                                </div>
                                <div class="mb-3 form-with-border dropdown">
                                    <input class="form-control" id="contact_name_title"
                                        value="เงื่อนไขเป็นไปตามที่บริษัทกำหนด" data-bs-toggle="collapse"
                                        href="#contactCollapse" role="button" aria-expanded="false"
                                        aria-controls="contactCollapse">
                                    <div class="collapse" id="contactCollapse">
                                        <textarea name="contact_text" id="editor6" class="form-control mt-2"
                                            placeholder="กรอกข้อความเงื่อนไขคืนสินค้า..."></textarea>
                                        <br>
                                        <input class="form-control" type="file" id="contactfileupload"
                                            name="contact[]" multiple accept=".webp">
                                        <div id="contactImagePreview" class="mt-2"></div>
                                    </div>
                                </div>
                                <div class="mb-3 form-with-border dropdown">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-6">
                                            <input class="form-control" id="product_return_name_title"
                                                value="เงื่อนไขคืนสินค้า" data-bs-toggle="collapse"
                                                href="#productReturnCollapse" role="button" aria-expanded="false"
                                                aria-controls="productReturnCollapse">
                                        </div>
                                    </div>
                                    <div class="collapse" id="productReturnCollapse">
                                        <textarea name="product_return_name" id="editor7" class="form-control"></textarea>
                                    </div>
                                </div>

                                <div class="mb-3 form-with-border dropdown">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-6">
                                            <input class="form-control" id="product_return_policy_name_title"
                                                value="เงื่อนไขเปลี่ยนสินค้า" data-bs-toggle="collapse"
                                                href="#productReturnPolicyCollapse" role="button" aria-expanded="false"
                                                aria-controls="productReturnPolicyCollapse">
                                        </div>
                                    </div>
                                    <div class="collapse" id="productReturnPolicyCollapse">
                                        <textarea name="product_return_policy_name" id="editor8" class="form-control"></textarea>
                                    </div>
                                </div>

                                 <!-- Tags -->
                                 <div class="col-md-12">
                                    <label class="form-label" for="tags">Tags</label>
                                        <input name="tags" id="tags" placeholder="#tags"
                                        value="{{ implode(',', $products_tage->toArray()) }}">
                                </div>
                            </div>

                            <div class="btn-showcase text-end">
                                <button class="btn btn-primary" id="addProductBtn" type="submit">เพิ่มสินค้า</button>

                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.min.js"></script>
    <!-- Plugins JS start-->
    <script src="{{ asset('assets/js/editor/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('assets/js/slick/slick.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick/slick.js') }}"></script>
    <script src="{{ asset('assets/js/header-slick.js') }}"></script>
    <!-- calendar js-->
    <script src="{{ asset('assets/js/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('assets/js/dropzone/dropzone-script.js') }}"></script>
    <script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/select2/select2-custom.js') }}"></script>
    <script src="{{ asset('assets/js/email-app.js') }}"></script>
    <script src="{{ asset('assets/js/form-validation-custom.js') }}"></script>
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
        CKEDITOR.replace('editor', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor2', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor3', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor4', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor5', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor6', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor7', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });
        CKEDITOR.replace('editor8', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });

        // Initialize Tagify
        var input = document.querySelector('#tags');
        var tagify = new Tagify(input, {
            delimiters: ",", // Separate tags with a comma
            pattern: /#[\w\u0E00-\u0E7F]+/, // Allow hashtags including Thai characters
        });
    </script>

    <script>
        function resetPromotionFields() {
            // ล้างวันที่เริ่มต้นและเวลาที่เริ่มต้น
            document.getElementById('promotion_start_date').value = '';
            document.getElementById('promotion_start_time').value = '';

            // ล้างวันที่สิ้นสุดและเวลาสิ้นสุด
            document.getElementById('promotion_end_date').value = '';
            document.getElementById('promotion_end_time').value = '';

            // ล้างค่าในช่องราคา Flash Sale
            document.querySelectorAll('.flash_sale_price').forEach(function(input) {
                input.value = 0; // ตั้งค่า Flash Sale เป็น 0
                input.disabled = true;
            });


        }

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
                    reader.onload = function(event) {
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
        document.getElementById('coverfileupload').addEventListener('change', function() {
            handleFileUpload('coverfileupload', 'coverImagePreview', coverimg);
        });

        const desciptionimg = [];
        document.getElementById('desciptionfileupload').addEventListener('change', function() {
            handleFileUpload('desciptionfileupload', 'DesciptionImagePreview', desciptionimg);
        });

        const highlightimg = [];
        document.getElementById('highlightfileupload').addEventListener('change', function() {
            handleFileUpload('highlightfileupload', 'highlightImagePreview', highlightimg);
        });

        const about_us = [];
        document.getElementById('about_usfileupload').addEventListener('change', function() {
            handleFileUpload('about_usfileupload', 'aboutUsImagePreview', about_us);
        });

        const special_offer = [];
        document.getElementById('special_offerfileupload').addEventListener('change', function() {
            handleFileUpload('special_offerfileupload', 'specialOfferImagePreview', special_offer);
        });

        const voucher_note = [];
        document.getElementById('voucher_notefileupload').addEventListener('change', function() {
            handleFileUpload('voucher_notefileupload', 'voucherNoteImagePreview', voucher_note);
        });

        const contact = [];
        document.getElementById('contactfileupload').addEventListener('change', function() {
            handleFileUpload('contactfileupload', 'contactImagePreview', contact);
        });
    </script>

    <script>
        // Initialize Tagify
        var input = document.querySelector('#tags');
        var tagify = new Tagify(input, {
            delimiters: ",", // Separate tags with a comma
            pattern: /#[\w\u0E00-\u0E7F]+/, // Allow hashtags including Thai characters
        });
        var forms = document.querySelectorAll('.needs-validation');

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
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

            var tags = Array.from(tagify.value).map(tag => tag.value); // Get tags value as array
            var id_api = document.getElementById('id_api').value;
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


            var desciption_text = CKEDITOR.instances['editor'].getData();
            var highlight_text = CKEDITOR.instances['editor2'].getData();
            var about_us_text = CKEDITOR.instances['editor3'].getData();
            var special_offer_text = CKEDITOR.instances['editor4'].getData();
            var voucher_note_text = CKEDITOR.instances['editor5'].getData();
            var contact_text = CKEDITOR.instances['editor6'].getData();
            var product_return_name = CKEDITOR.instances['editor7'].getData();
            var product_return_policy_name = CKEDITOR.instances['editor8'].getData();


            var planData = []; // Initialize an empty array to store the plan data
            @foreach ($product_plan as $item)
                var ntaplansidValue = document.getElementById('nta_plans_id{{ $loop->index + 1 }}')
                    .value;
                var planValue = document.getElementById('plans{{ $loop->index + 1 }}').value;
                var planstypeadValue = document.getElementById('plans_type_ad{{ $loop->index + 1 }}').value;
                var planstypecdValue = document.getElementById('plans_type_cd{{ $loop->index + 1 }}').value;
                var ordinaryadValue = document.getElementById('ordinary_ad{{ $loop->index + 1 }}').value;
                var ordinarychValue = document.getElementById('ordinary_ch{{ $loop->index + 1 }}').value;
                var initialpriceadValue = document.getElementById('initial_price_ad{{ $loop->index + 1 }}').value;
                var initialpricechValue = document.getElementById('initial_price_ch{{ $loop->index + 1 }}').value;
                var priceadValue = document.getElementById('price_ad{{ $loop->index + 1 }}').value;
                var priceachValue = document.getElementById('price_ch{{ $loop->index + 1 }}').value;
                var flash_sale_price_ad = document.getElementById('flash_sale_price_ad{{ $loop->index + 1 }}').value;
                var flash_sale_price_ch = document.getElementById('flash_sale_price_ch{{ $loop->index + 1 }}').value;




                // Create an object with the captured values
                var planObject = {
                    plans: planValue,
                    nta_plans_id: ntaplansidValue,
                    plans_type_ad: planstypeadValue,
                    plans_type_ch: planstypecdValue,
                    ordinary_ad: ordinaryadValue,
                    ordinary_ch: ordinarychValue,
                    initial_price_ad: initialpriceadValue,
                    initial_price_ch: initialpricechValue,
                    price_ad: priceadValue,
                    price_ch: priceachValue,
                    flash_sale_price_ad: flash_sale_price_ad,
                    flash_sale_price_ch: flash_sale_price_ch,

                };

                // Push the object containing plan data to the planData array
                planData.push(planObject);
            @endforeach

            // Loop through each input field generated by the Blade template

            var formData = new FormData();
            formData.append('id_api', id_api);
            formData.append('product_name', product_name);
            formData.append('group_product', group_product);
            formData.append('product_type_name', product_type_name);
            formData.append('type_form', type_form);
            formData.append('promotion_start_date', promotion_start_date);
            formData.append('promotion_start_time', promotion_start_time);
            formData.append('promotion_end_date', promotion_end_date);
            formData.append('promotion_end_time', promotion_end_time);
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
            formData.append('product_return_policy_name_title', document.getElementById('product_return_policy_name_title').value);

            formData.append('plans', JSON.stringify(planData));
            formData.append('tags', JSON.stringify(tags)); // Append tags to formData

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

            // for (let [key, value] of formData.entries()) {
            //     console.log(`${key}: ${value}`);
            // }



            const url = "{{ route('post_addproductnta') }}";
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
                .then(function(response) {
                    // Handle success
                    Swal.fire({
                        title: 'บันทึกข้อมูลสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500, // Close after 1.5 seconds
                    });
                    setTimeout(() => {
                        var url = "{{ route('dashboardproducts') }}";

                        window.location.replace(url);
                    }, 2000);
                })
                .catch(function(error) {
                    // Handle error
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data.message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: true,
                    });
                });


            // console.log("product_name:", product_name)
            // console.log("product_type_name:", product_type_name)
            // console.log("desciption_text:", desciption_text)
            // console.log("highlight_text:", highlight_text)
            // console.log("about_us_text:", about_us_text)
            // console.log("special_offer_text:", special_offer_text)
            // console.log("voucher_note_text:", voucher_note_text)
            // console.log("contact_text:", contact_text)
            // console.log("product_img_first:", product_img_first[0])
            // console.log("desciptionimg:", desciptionimg)
            // console.log("highlightimg:", highlightimg)
            // console.log("about_us:", about_us)
            // console.log("special_offer:", special_offer)
            // console.log("voucher_note:", voucher_note)
            // console.log("contact:", contact)
            // console.log("plans : ", planData);
            // console.log("coverimg : ", coverimg);


        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select all inputs with the class 'price-input'
            const priceInputs = document.querySelectorAll('.price-input');

            // Add event listener to each input
            priceInputs.forEach(function(input) {
                input.addEventListener('input', function(e) {
                    // Allow numbers and dot, restrict to only one dot and two decimal places
                    let value = e.target.value;

                    // First, replace any characters that are not digit or dot
                    value = value.replace(/[^0-9.]/g, '');

                    // Next, ensure only one dot is present
                    value = value.replace(/(\..*)\./g, '$1');

                    // Split the string at the dot, if present
                    const parts = value.split('.');

                    // If there's a part after the dot, truncate it to two digits
                    if (parts.length > 1) {
                        parts[1] = parts[1].slice(0, 2); // Take only first two digits after the dot
                        value = parts.join('.'); // Rejoin the parts into a full string
                    }

                    e.target.value = value;
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('promotion_start_date');
            const startTimeInput = document.getElementById('promotion_start_time');
            const endDateInput = document.getElementById('promotion_end_date');
            const endTimeInput = document.getElementById('promotion_end_time');

            function checkDatesAndTimes() {
                // Check if all date and time inputs have values
                if (startDateInput.value && startTimeInput.value && endDateInput.value && endTimeInput.value) {
                    // Select all elements with the class 'price-input' and remove the 'disabled' attribute
                    document.querySelectorAll('.price-inputad').forEach(function(input) {
                        input.disabled = false; // Enable the input
                    });
                    document.querySelectorAll('.price-inputch').forEach(function(input) {
                        input.disabled = false; // Enable the input
                    });
                }
            }

            // Add event listeners to all date and time inputs
            [startDateInput, startTimeInput, endDateInput, endTimeInput].forEach(input => {
                input.addEventListener('change', checkDatesAndTimes);
            });
        });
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

        function checkCategorySelections() {
            const selectedCategory1 = getSelectValues(document.getElementById('product_main_sub_categories1[]'));

            // ตรวจสอบว่ามีการเลือก ID 1 หรือ ID 2
            const showTrainCategories = selectedCategory1.includes(1);
            const showTouristCategory = selectedCategory1.includes(2);

            // แสดงการเดินทางประเภทรถไฟญี่ปุ่นและการเดินทางประเภทบัตรโดยสารรถไฟ ถ้าเลือก ID 1
            document.getElementById('category2-section').style.display = showTrainCategories ? 'block' : 'none';
            document.getElementById('category3-section').style.display = showTrainCategories ? 'block' : 'none';
            document.getElementById('category5-section').style.display = showTrainCategories ? 'block' : 'none';

            // แสดงประเภทของสถานที่ท่องเที่ยว ถ้าเลือก ID 2
            document.getElementById('category4-section').style.display = showTouristCategory ? 'block' : 'none';
        }

        // เรียกใช้งานเมื่อโหลดหน้า
        document.addEventListener("DOMContentLoaded", checkCategorySelections);
    </script>
@endsection
