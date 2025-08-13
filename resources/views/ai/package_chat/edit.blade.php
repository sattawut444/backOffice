@extends('layouts')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/tagify.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.css">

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
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formEditPackage" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">แก้ไขแพ็กเกจ</h4>
                    </div>
                    <div class="card-body">
                        <input type="hidden" id="package_id" value="{{ $package->products_id }}">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="package_name">ชื่อแพ็กเกจ</label>
                                <input class="form-control" type="text" id="package_name"
                                    value="{{ $package->product_name }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="mb-3">
                                <label class="form-label">รูปสินค้า (รูปเเรกสุด) (1920 * 1080):</label>
                                <input class="form-control" type="file" id="coverfileupload" name="cover[]" multiple
                                    accept=".webp">
                                <div id="coverImagePreview">
                                    @foreach ($product_cover_img as $image)
                                        <div class="image-container">
                                            <img src="{{ asset($image->url_img) }}" class="preview-image">
                                            <button class="delete-button"
                                                onclick="removeImage('{{ $image->product_cover_img_id }}', '{{ asset($image->url_img) }}', this)">ลบ</button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">รูปแบบฟอร์มสินค้า:</label>
                                <select class="form-select" id="type_form" required>
                                    <option disabled value="">-- กรุณาเลือกรูปแบบฟอร์มสินค้า --</option>
                                    @foreach ($type_form as $item)
                                        <option value="{{ $item->form_product_id }}"
                                            {{ $package->type_form_linktivity == $item->form_product_id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <label class="form-label" for="package_description">รายละเอียดแพ็กเกจ</label>
                                <textarea class="form-control border p-2 rounded" name="package_description" id="package_description">{{ $package->desciption_name }}</textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="package_price">ราคาของแพ็กเกจ (บาท)</label>
                                @if ($product_plan->isNotEmpty())
                                    <input class="form-control" type="number" id="package_price"
                                        value="{{ $product_plan[0]->initial_price }}" required>
                                @else
                                    <input class="form-control" type="number" id="package_price" value="0" required>
                                    <!-- ถ้าไม่มีข้อมูลให้ค่าเริ่มต้นเป็น 0 -->
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="package_duration">ระยะเวลาแพ็กเกจ (วัน)</label>
                                <select class="form-control" id="package_duration" name="package_duration" required>
                                    <option value="" disabled {{ is_null($product_plan[0]->day) ? 'selected' : '' }}>
                                        เลือกระยะเวลา</option>
                                    <option value="30" {{ $product_plan[0]->day == 30 ? 'selected' : '' }}>30 วัน
                                    </option>
                                    <option value="90" {{ $product_plan[0]->day == 90 ? 'selected' : '' }}>90 วัน
                                    </option>
                                    <option value="180" {{ $product_plan[0]->day == 180 ? 'selected' : '' }}>180 วัน
                                    </option>
                                    <option value="365" {{ $product_plan[0]->day == 365 ? 'selected' : '' }}>365 วัน
                                    </option>
                                </select>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณาเลือกระยะเวลาแพ็กเกจ</div>
                                </div>
                            </div>
                        </div>


                        <div class="card-footer text-end">
                            <button class="btn btn-primary" type="submit">อัปเดต</button>
                            <a href="{{ route('city_trip_dashboard') }}" class="btn btn-dark">กลับ</a>
                        </div>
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

        function removeImage(product_cover_img_id, imagePath, buttonElement) {
            // ส่งคำขอไปยัง Controller เพื่อทำการลบรูปภาพ
            axios.post("{{ route('remove_package_chat_image') }}", {
                    product_cover_img_id: product_cover_img_id,
                    image_path: imagePath,
                    _token: "{{ csrf_token() }}"
                })
                .then(function(response) {
                    // ลบไฟล์ในหน้า
                    buttonElement.parentElement.remove(); // ลบปุ่มและรูปจาก DOM

                    // แจ้งเตือนหลังจากลบสำเร็จ
                    Swal.fire({
                        title: 'ลบรูปภาพสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        // รีโหลดหน้าเมื่อเสร็จ
                        window.location.reload();
                    });
                })
                .catch(function(error) {
                    // แจ้งข้อผิดพลาด
                    console.error("Error deleting image:", error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: "ไม่สามารถลบรูปภาพได้",
                        icon: 'error',
                        showConfirmButton: true
                    });
                });
        }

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
        });



        document.getElementById("formEditPackage").addEventListener("submit", function(event) {
            event.preventDefault();

            let formData = new FormData();
            formData.append("package_id", document.getElementById("package_id").value);
            formData.append("package_name", document.getElementById("package_name").value);
            formData.append("type_form", document.getElementById("type_form").value);
            formData.append("package_description", CKEDITOR.instances.package_description.getData());
            formData.append("package_price", document.getElementById("package_price").value);

            const fileInput = document.getElementById("coverfileupload");
            for (let i = 0; i < fileInput.files.length; i++) {
                formData.append("cover[]", fileInput.files[i]); // ส่งไฟล์ที่อัปโหลด
            }

            axios.post("{{ route('post_edit_package_chat') }}", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                })
                .then(function(response) {
                    Swal.fire({
                        title: 'ลบรูปภาพสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        // รีโหลดหน้าเมื่อเสร็จ
                        window.location.reload();
                    });
                })
                .catch(function(error) {
                    Swal.fire({
                        title: "เกิดข้อผิดพลาด",
                        text: error.response.data.message,
                        icon: "error",
                        showConfirmButton: true
                    });
                });
        });
    </script>
@endsection
