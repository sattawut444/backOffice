@extends('layouts')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/tagify.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" href="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.css">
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
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เพิ่มแพ็กเกจ</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="package_name">ชื่อแพ็กเกจ</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอกแพ็กเกจ" id="package_name"
                                    required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกแพ็กเกจ</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3">
                                <label class="form-label" for="package_name">รูปสินค้า (รูปเเรกสุด) (1920 * 1080): <span
                                        class="font-danger">*</span></label>
                                <input class="form-control" type="file" id="coverfileupload" name="cover[]" multiple
                                    accept=".webp" required>
                                <div id="coverImagePreview"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>
                                    <h5><b>รูปแบบฟอร์มสินค้า:<span class="font-danger">*</span></b></h5>
                                </label>
                                <select class="form-select btn-pill digits" id="type_form" required>
                                    <option disabled value="">-- กรุณาเลือกรูปแบบฟอร์มสินค้า --</option>
                                    @foreach ($type_form as $item)
                                        <option value="{{ $item->form_product_id }}"
                                            @if ($item->form_product_id == 22) selected @endif>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">กรุณาเลือกรูปแบบฟอร์มสินค้า</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <label class="form-label" for="package_description">รายละเอียดแพ็กเกจ</label>
                                <textarea class="form-control" id="package_description" placeholder="กรุณากรอกรายละเอียดแพ็กเกจ" rows="4"
                                    required></textarea>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกรายละเอียดแพ็กเกจ</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="package_price">ราคาของแพ็กเกจ (บาท)</label>
                                <input class="form-control" type="number" id="package_price"
                                    placeholder="กรุณากรอกราคาแพ็กเกจ" min="0" step="0.01" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกราคาแพ็กเกจ</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="package_duration">ระยะเวลาแพ็กเกจ (วัน)</label>
                                <select class="form-control" id="package_duration" required>
                                    <option value="" disabled selected>เลือกระยะเวลา</option>
                                    <option value="30">30 วัน</option>
                                    <option value="90">90 วัน</option>
                                    <option value="180">180 วัน</option>
                                    <option value="365">365 วัน</option>
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกระยะเวลาแพ็กเกจ</div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('package_chat_dachboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script src="{{ asset('assets/js/editor/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('assets/js/editor/ckeditor/adapters/jquery.js') }}"></script>
    <script>
        CKEDITOR.replace('package_description', {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });


        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("formmaincategories");
            const fileInput = document.getElementById("coverfileupload");
            const previewContainer = document.getElementById("coverImagePreview");
            let imageArray = [];

            // 📌 อัปโหลดและแสดงตัวอย่างรูป
            fileInput.addEventListener("change", function() {
                handleFileUpload();
            });

            function handleFileUpload() {
                previewContainer.innerHTML = ""; // ล้างภาพพรีวิวเก่าออก
                const files = fileInput.files;
                const dt = new DataTransfer(); // ใช้ DataTransfer เพื่อจัดการไฟล์ใหม่

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];

                    if (file.type === "image/webp") {
                        imageArray.push(file);
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            const imgContainer = document.createElement("div");
                            imgContainer.classList.add("image-container");

                            const imgElement = document.createElement("img");
                            imgElement.src = event.target.result;
                            imgElement.classList.add("preview-image");
                            imgContainer.appendChild(imgElement);

                            // ปุ่มลบรูปภาพ
                            const deleteButton = document.createElement("button");
                            deleteButton.textContent = "ลบ";
                            deleteButton.classList.add("delete-button");
                            deleteButton.onclick = () => {
                                imgContainer.remove();
                                imageArray = imageArray.filter((f) => f !== file);
                                updateFileList();
                            };

                            imgContainer.appendChild(deleteButton);
                            previewContainer.appendChild(imgContainer);
                        };
                        reader.readAsDataURL(file);
                    } else {
                        alert("อัปโหลดได้เฉพาะไฟล์ .webp เท่านั้น!");
                    }
                }

                // อัปเดตไฟล์ input ใหม่
                updateFileList();
            }

            function updateFileList() {
                const dt = new DataTransfer();
                imageArray.forEach(file => dt.items.add(file));
                fileInput.files = dt.files;
            }

            // 📌 ส่งข้อมูลฟอร์มไปที่ Backend Laravel
            form.addEventListener("submit", async function(event) {
                event.preventDefault(); // ป้องกันการโหลดหน้าใหม่
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    return;
                }

                let formData = new FormData();
                formData.append("package_name", document.getElementById("package_name").value);
                formData.append("type_form", document.getElementById("type_form").value);

                formData.append("package_description", CKEDITOR.instances.package_description.getData());
                formData.append("package_price", document.getElementById("package_price").value);
                formData.append("package_duration", document.getElementById("package_duration").value);

                // 📌 เพิ่มไฟล์รูปภาพที่อัปโหลด
                for (let i = 0; i < fileInput.files.length; i++) {
                    formData.append("cover[]", fileInput.files[i]);
                }


            const url = "{{ route('post_add_package_chat') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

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
                        var url = "{{ route('add_package_chat') }}";

                        window.location.replace(url);
                    }, 2000);

                })
                .catch(function(error) {
                    // Handle error
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data
                        .message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: true,
                    });
                });
            });
        });
    </script>
@endsection
