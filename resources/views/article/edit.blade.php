@extends('layouts')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/dropzone.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/quill.snow.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/intltelinput.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.css" rel="stylesheet" type="text/css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
    <div class="container-fluid">
        <form id="articleForm">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">แก้ไขบทความ</h4>
                </div>
                <div class="card-body">
                    <!-- ข้อมูลหลัก -->
                    <div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label><strong>ชื่อบทความ </strong></label>
                                <input type="text" name="title" class="form-control" placeholder="ชื่อบทความ"
                                    value="{{$my_article->title}}">
                                <small class="text-danger d-none" id="titleError"></small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label><strong>Seo Description</strong></label>
                                <input type="text" name="seo_description" class="form-control" placeholder="Seo description"
                                    value="{{$my_article->description}}">
                                <small class="text-danger d-none" id="seoDescriptionError"></small>
                            </div>
                        </div>
                        <!-- อัปโหลดรูปภาพ + Preview -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label><strong>รูปบทความ (เฉพาะ .webp | 1200 * 500):</strong></label>
                                <div>
                                    @if ($my_article->cover_image)
                                        <img id="imagePreview" src="{{ asset($my_article->cover_image) }}" alt="Preview"
                                            class="img-thumbnail mb-4" style="max-width: 300px;">
                                    @else
                                        <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail mb-4"
                                            style="max-width: 300px; display: none;">
                                    @endif
                                </div>
                                <input type="file" name="article_image" id="articleImage" class="form-control"
                                    accept=".webp">
                                <input type="hidden" name="old_cover_image" id="old_cover_image" class="old_cover_image"
                                    placeholder="old_cover_image" value={{$my_article->cover_image}}>
                                <small class="text-danger d-none" id="fileError"></small>
                            </div>
                        </div>
                        <!-- รายละเอียดบทความ -->
                        <div class="col-md-12 mb-4">
                            <label><strong>รายละเอียดบทความหลัก</strong></label>
                            <div class="border">
                                <textarea name="article_detail" id="article_detail"
                                    class="form-control">{{$my_article->detail}}</textarea>
                            </div>
                            <small class="text-danger d-none" id="articleDetailError"></small>
                        </div>
                    </div>

                    <!-- ปุ่มเพิ่มสารบัญ -->
                    <div class="mb-3">
                        <button type="button" class="btn btn-success" id="addSection">+ เพิ่มสารบัญและเนื้อหา</button>
                        <small class="text-danger d-none" id="contentError"></small>
                    </div>

                    <!-- รายการสารบัญและเนื้อหาจะเพิ่มตรงนี้ -->
                    <div id="contentSections">
                        @foreach ($articleContent as $index => $content)
                                            @php
                                                $sectionNumber = $index + 1; // Ensure proper numbering
                                                $editorId = "editor_{$sectionNumber}"; // Unique ID for each editor
                                            @endphp

                                            <div class="card mt-3 content-section" id="content_section_{{ $sectionNumber }}">
                                                <div class="card-body my-3 border">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label><strong>สารบัญที่ <span
                                                                        class="section-number">{{ $sectionNumber }}</span></strong></label>
                                                            <input type="text" name="content_titles[]" class="form-control"
                                                                value="{{ $content->name }}">
                                                        </div>
                                                        <div class="col-md-6 text-end">
                                                            <button type="button" class="btn btn-danger remove-section"
                                                                data-section="{{ $sectionNumber }}">ลบ</button>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label><strong>เนื้อหา</strong></label>
                                                            <textarea name="content_details[]" id="{{ $editorId }}"
                                                                class="form-control">{{ $content->detail }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                        @endforeach
                    </div>


                    <!-- บทความแนะนำให้อ่าน -->
                    <div class="col-md-12 mb-2">
                        @php
                            if ($recommendedArticle != null) {
                                $selectRecommendedArticles = json_decode($recommendedArticle->related_article_ids, true);
                                if (!is_array($selectRecommendedArticles)) {
                                    $selectRecommendedArticles = [];
                                }
                                $selectRecommendedArticles = array_merge(...array_map(fn($v) => is_array($v) ? $v : [$v], $selectRecommendedArticles));
                            } else {
                                $selectRecommendedArticles = [];
                            }
                        @endphp
                        <label><strong>บทความแนะนำให้อ่าน</strong></label>
                        <select class="form-control select2" name="recommended_articles[]" multiple="multiple">
                            @foreach($articles as $article)
                                <option value="{{ $article->article_id }}" {{ in_array($article->article_id, $selectRecommendedArticles) ? 'selected' : '' }}>{{ $article->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- บทความใกล้เคียง -->
                    <div class="col-md-12 mb-2">
                        @php
                            if ($relatedArticle != null) {
                                $selectRelatedArticles = json_decode($relatedArticle->related_article_ids, true);
                                if (!is_array($selectRelatedArticles)) {
                                    $selectRelatedArticles = [];
                                }
                                $selectRelatedArticles = array_merge(...array_map(fn($v) => is_array($v) ? $v : [$v], $selectRelatedArticles));
                            } else {
                                $selectRelatedArticles = [];
                            }
                        @endphp
                        <label><strong>บทความใกล้เคียง</strong></label>
                        <select class="form-control select2" name="related_articles[]" multiple="multiple">
                            @foreach($articles as $article)
                                <option value="{{ $article->article_id }}" {{ in_array($article->article_id, $selectRelatedArticles) ? 'selected' : '' }}>{{ $article->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tags Input -->
                    @php
                        $tags = $articleTag->pluck('tag')->toArray();
                        $tagString = implode(', ', $tags);
                    @endphp
                    <div class="col-md-12 my-4">
                        <label class="form-label" for="tags"><strong>แท็ก (Tags)</strong></label>
                        <input name="tags" id="tags" class="form-control" placeholder="ใส่แท็ก, คั่นด้วยคอมม่า"
                            value="{{ $tagString }}">
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <button type="button" class="btn btn-primary"
                        onclick="handleUpdateSubmitArticle({{$my_article->article_id}})">บันทึก</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/4.9.2/tagify.min.js"></script>
    <script src="{{ asset('assets/js/editor/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('assets/js/select2/select2.full.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>CKEDITOR.replace("article_detail", {
            filebrowserImageBrowseUrl: '{{ route('gallery') }}'
        });</script>
    <script>
        // Function to initialize CKEditor for all existing textareas
        function initializeEditors() {
            document.querySelectorAll("textarea[name='content_details[]']").forEach((textarea, index) => {
                if (!CKEDITOR.instances[textarea.id]) {
                    CKEDITOR.replace(textarea.id, {
                        filebrowserImageBrowseUrl: '{{ route('gallery') }}'
                    });
                }
            });
        }
        // Run CKEditor on page load for existing sections
        document.addEventListener("DOMContentLoaded", function () {
            initializeEditors();
        });
    </script>
    <script>
        // Image Preview & Validation for WebP Only
        document.getElementById("articleImage").addEventListener("change", function (event) {
            const file = event.target.files[0];
            const errorText = document.getElementById("fileError");
            const preview = document.getElementById("imagePreview");

            if (file && file.type === "image/webp") {
                errorText.style.display = "none";
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = "block";
                };
                reader.readAsDataURL(file);
            } else {
                errorText.style.display = "block";
                preview.style.display = "none";
                event.target.value = ""; // Clear invalid file
            }
        });
    </script>
    <script>
        $(document).ready(function () {
            $('.select2').select2({
                placeholder: "เลือกบทความ",
                allowClear: true
            });
        });

        // Initialize Tagify
        var input = document.querySelector('input[name="tags"]');
        var tagify = new Tagify(input, {
            enforceWhitelist: false,
            transformTag: function (tagData) {
                if (!tagData.value.startsWith("#")) {
                    tagData.value = "#" + tagData.value;
                }
            },
            pattern: /^#[\wก-๙]+$/,
        });

        let sectionCount = document.querySelectorAll('.content-section').length; // Get current number of sections

        document.getElementById('addSection').addEventListener('click', function () {
            sectionCount++;
            const sectionId = `content_section_${sectionCount}`;
            const editorId = `editor_${sectionCount}`;

            const sectionHtml = `
                                <div class="card mt-3 content-section" id="${sectionId}">
                                    <div class="card-body my-3 border">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label><strong>สารบัญที่ <span class="section-number">${sectionCount}</span></strong></label>
                                                <input type="text" name="content_titles[]" class="form-control" placeholder="หัวข้อเนื้อหา">
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <button type="button" class="btn btn-danger remove-section" data-section="${sectionCount}">
                                                    ลบ
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label><strong>เนื้อหา</strong></label>
                                                <textarea name="content_details[]" id="${editorId}" class="form-control"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;

            document.getElementById('contentSections').insertAdjacentHTML('beforeend', sectionHtml);
            CKEDITOR.replace(editorId, {
                filebrowserImageBrowseUrl: '{{ route('gallery') }}'
            }); // Initialize CKEditor for new section
        });

        document.getElementById('contentSections').addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-section')) {
                const sectionId = event.target.getAttribute('data-section');
                document.getElementById(`content_section_${sectionId}`).remove();

                // Re-number all remaining sections
                document.querySelectorAll('.content-section').forEach((section, index) => {
                    section.id = `content_section_${index + 1}`;
                    section.querySelector('.section-number').textContent = index + 1;
                    section.querySelector('.remove-section').setAttribute('data-section', index + 1);
                });

                sectionCount--; // Decrease count when a section is removed
            }
        });

        function getSelectValues(selectElement) {
            return $(selectElement).val(); // This will return an array of selected values
        }

        // Submit form using Fetch API
        // Submit form using Fetch API
        const handleUpdateSubmitArticle = (article_id) => {
            let form = document.getElementById("articleForm");
            let formData = new FormData();

            let title = form.querySelector("input[name='title']").value.trim();
            let seoDescription = form.querySelector("input[name='seo_description']").value.trim();
            let fileInput = document.querySelector('input[name="article_image"]');
            let old_cover_image = document.getElementById('old_cover_image').value;
            let contentSections = document.querySelectorAll("input[name='content_titles[]']");
            let contentDetails = [];
            let recommended_articles = form.querySelector('select[name="recommended_articles[]"]');
            let related_articles = form.querySelector('select[name="related_articles[]"]');
            let tags = Array.from(tagify.value).map(tag => tag.value);

            let errors = false;

            // Function to show error messages safely
            function showError(id, message) {
                let errorElement = document.getElementById(id);
                if (errorElement) {
                    errorElement.innerText = message;
                    errorElement.classList.remove("d-none");
                }
            }

            // Function to hide error messages safely
            function hideError(id) {
                let errorElement = document.getElementById(id);
                if (errorElement) {
                    errorElement.classList.add("d-none");
                }
            }

            // Reset previous errors
            hideError("titleError");
            hideError("seoDescriptionError");
            hideError("fileError");
            hideError("contentError");
            hideError("articleDetailError");

            // Validation rules for title
            if (title === "") {
                showError("titleError", "กรุณากรอกชื่อบทความ");
                errors = true;
            }

            // Validation rules for SEO Description
            if (seoDescription === "") {
                showError("seoDescriptionError", "กรุณากรอก SEO Description");
                errors = true;
            }

            // Validation for content sections (Ensure at least one content section exists)
            // if (contentSections.length === 0) {
            //     showError("contentError", "กรุณาเพิ่มอย่างน้อย 1 สารบัญและเนื้อหา");
            //     errors = true;
            // }

            // Validation for article details (CKEditor)
            let articleDetail = CKEDITOR.instances["article_detail"].getData().trim();
            if (articleDetail === "") {
                showError("articleDetailError", "กรุณากรอกรายละเอียดบทความหลัก");
                errors = true;
            }

            // Get content details from CKEditor instances for dynamically added content sections
            document.querySelectorAll("textarea[name='content_details[]']").forEach((textarea) => {
                let editor = CKEDITOR.instances[textarea.id];
                if (editor) {
                    let content = editor.getData().trim();
                    // Push only non-empty content
                    if (content !== "") {
                        contentDetails.push(content);
                    }
                }
            });

            // Validate if content sections have content
            // if (contentDetails.length === 0) {
            //     showError("contentError", "กรุณากรอกเนื้อหาของสารบัญ");
            //     errors = true;
            // }

            if (errors) return; // Stop submission if errors exist

            formData.append("title", title);
            formData.append("description", seoDescription);
            formData.append("detail", articleDetail);
            formData.append("old_cover_image", old_cover_image);
            let file = fileInput.files[0];
            if (file) {
                formData.append("cover_image", file); // Append image to FormData
            }
            if (recommended_articles) {
                let recommendedValues = Array.from(recommended_articles.selectedOptions).map(option => option.value);
                formData.append("recommended_articles", JSON.stringify(recommendedValues)); // Convert to string
            }
            if (related_articles) {
                let relatedValues = Array.from(related_articles.selectedOptions).map(option => option.value);
                formData.append("related_articles", JSON.stringify(relatedValues)); // Convert to string
            }
            contentSections.forEach((section) => {
                formData.append("content_titles[]", section.value); // Append each content title to FormData
            });
            tags.forEach((tag) => {
                formData.append("tags[]", tag); // Append each tag to FormData
            });
            contentDetails.forEach((content, index) => {
                formData.append("content_details[]", content); // Add content details to formData
            });

            //Send form data to the API using Axios
            const url = "{{ route('update_article', ['id' => ':id']) }}".replace(
                ':id', article_id);
            axios.post(url, formData, {
                headers: {
                    "Content-Type": "multipart/form-data"
                }
            })
                .then(response => {
                    Swal.fire({
                        title: "สำเร็จ!",
                        text: "บันทึกบทความเรียบร้อย!",
                        icon: "success",
                        showConfirmButton: false,
                        timer: 1000
                    });
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                })
                .catch(error => {
                    console.log(error);
                    Swal.fire("เกิดข้อผิดพลาด!", "ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์", "error");
                });

        };
    </script>
@endsection