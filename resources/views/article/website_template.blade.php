@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp

@extends('layouts')

@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
<form class="card" onSubmit="handleSubmit(event)">
    <div class="bg-white card-body" style="padding:50px;">
        <!-- ชื่อเรื่อง -->
        <div class="py-4 border-bottom">
            <h1>ทำ Layout หน้าแรกของบทความ</h1>
        </div>
        <!-- หมายเหตุ -->
        <div class="mt-2">
            <h6 class="text-danger">หมายเหตุ: คุณจำเป็นที่จะต้องสร้างหัวข้ออย่างน้อย 3 หัวข้อก่อนบันทึก</h6>
        </div>
        <!-- หัวข้อที่ 1 -->
        <div style="margin-bottom:64px; margin-top:48px;">
            <h3 class="mb-2">หัวข้อที่ 1 <span class="text-danger">*</span></h3>
            <select class="form-select tag-filter mb-4" data-section="1" required>
                <option value="">📌 เลือกแท็ก</option>
                @foreach($article_tags as $tag)
                    <option value="{{ $tag }}" {{count($articleWebsiteIndexSection) > 0 && $articleWebsiteIndexSection[0]->tag && $articleWebsiteIndexSection[0]->tag == $tag ? 'selected' : ''}}>{{ $tag }}
                    </option>
                @endforeach
            </select>

            @for ($i = 1; $i <= 5; $i++)
            @php
                $decodedArticles = json_decode($articleWebsiteIndexSection[0]->articles);
            @endphp
            <div class="d-flex gap-2 align-items-center mb-2">
                <span>{{ $i }}</span>
                <select class="form-select article-select" data-section="1" 
                {{ count($articleWebsiteIndexSection) > 0 && $decodedArticles[$i-1] ? "" : "disabled" }}
                required>
                    <option disabled value="">เลือกบทความ</option>
                    @if(count($articleWebsiteIndexSection) > 0)
                    @php
                        $selectedTag = $articleWebsiteIndexSection[0]->tag;
                        $articles_within_selected_tag = $articles->filter(function($article) use ($selectedTag) {
                            $tags = $article->tags->pluck('tag')->toArray(); // Extract tag values as an array
                            return in_array($selectedTag, $tags); // Check if the selected tag exists in the array
                        });
                        $articles_select_in_array = json_decode($articleWebsiteIndexSection[0]->articles)
                    @endphp
                    @foreach($articles_within_selected_tag as $index => $article)
                    <option value="{{ $article->article_id }}" 
                    @if(isset($articles_select_in_array[$i-1]) && (int)$article->article_id === (int)$articles_select_in_array[$i-1]) selected @endif 
                    data-title="{{ $article->title }}" data-image="{{ $article->cover_image }}">
                        {{ $article->title }}
                    </option>
                    @endforeach
                    @endif
                </select>
            </div>
            @endfor
        </div>

        <!-- หัวข้อที่ 2 -->
        <div style="margin-bottom:64px">
            <h3 class="mb-2">หัวข้อที่ 2 <span class="text-danger">*</span></h3>
            <select class="form-select tag-filter mb-4" data-section="2" required>
                <option value="">📌 เลือกแท็ก</option>
                @foreach($article_tags as $tag)
                    <option value="{{ $tag }}"
                    {{count($articleWebsiteIndexSection) > 1 && $articleWebsiteIndexSection[1]->tag && $articleWebsiteIndexSection[1]->tag == $tag ? 'selected' : ''}}
                    >{{ $tag }}</option>
                @endforeach
            </select>

            @for ($i = 1; $i <= 5; $i++)
                @php
                    $decodedArticles = json_decode($articleWebsiteIndexSection[1]->articles);
                @endphp
                <div class="d-flex gap-2 align-items-center mb-2">
                    <span>{{ $i }}</span>
                    <select class="form-select article-select" data-section="2" 
                    {{ count($articleWebsiteIndexSection) > 0 && $decodedArticles[$i-1] ? "" : "disabled" }}
                    required>
                        <option disabled value="">เลือกบทความ</option>
                        @if(count($articleWebsiteIndexSection) > 1)
                        @php
                            $selectedTag = $articleWebsiteIndexSection[1]->tag;
                            $articles_within_selected_tag = $articles->filter(function($article) use ($selectedTag) {
                                $tags = $article->tags->pluck('tag')->toArray(); // Extract tag values as an array
                                return in_array($selectedTag, $tags); // Check if the selected tag exists in the array
                            });
                            $articles_select_in_array = json_decode($articleWebsiteIndexSection[1]->articles)
                         @endphp
                        @foreach($articles_within_selected_tag as $article)
                        <option value="{{ $article->article_id }}" 
                        @if(isset($articles_select_in_array[$i-1]) && (int)$article->article_id === (int)$articles_select_in_array[$i-1]) selected @endif 
                        data-title="{{ $article->title }}" data-image="{{ $article->cover_image }}">
                            {{ $article->title }}
                        </option>
                        @endforeach
                        @endif
                    </select>
                </div>
            @endfor
        </div>

        <!-- Dynamic Sections (หัวข้อที่ 3+) -->
        <div id="dynamic-sections">
            @if(count($articleWebsiteIndexSection) > 2)
            @foreach(array_slice(collect($articleWebsiteIndexSection)->toArray(), 2) as $index => $section)
                @php
                    $decodedArticles = json_decode($articleWebsiteIndexSection[0]->articles);
                @endphp
                <div style="margin-bottom:64px" id="section-{{ $index+3 }}">
                    <h3 class="mb-2">หัวข้อที่ {{ $index+3 }} <span class="text-danger">*</span></h3>
                    <select class="form-select tag-filter mb-4" data-section="{{ $index+3 }}" required>
                        <option value="">📌 เลือกแท็ก</option>
                        @foreach($article_tags as $tag)
                        <option value="{{ $tag }}"
                            @if(isset($articleWebsiteIndexSection[$index+2]) && $articleWebsiteIndexSection[$index+2]->tag == $tag)
                                selected
                            @endif
                        >{{ $tag }}</option>
                        @endforeach
                    </select>

                    <select class="form-select article-select select2" data-section="{{ $index+3 }}" multiple 
                    required>
                        @if(count($articleWebsiteIndexSection) > 1)
                        @php
                            $selectedTag = $articleWebsiteIndexSection[$index+2]->tag;
                            $articles_within_selected_tag = $articles->filter(function($article) use ($selectedTag) {
                                $tags = $article->tags->pluck('tag')->toArray(); // Extract tag values as an array
                                return in_array($selectedTag, $tags); // Check if the selected tag exists in the array
                            });
                         @endphp
                        @foreach($articles_within_selected_tag as $article)
                        <option value="{{ $article->article_id }}" @if(count($articleWebsiteIndexSection) > 1 && isset($articleWebsiteIndexSection[$index+2]) && in_array($article->article_id, json_decode($articleWebsiteIndexSection[$index+2]->articles))) selected
                            @endif data-title="{{ $article->title }}" data-image="{{ $article->cover_image }}">
                            {{ $article->title }}
                        </option>
                        @endforeach
                        @endif
                    </select>

                    <button class="btn btn-danger btn-sm mt-2 delete-section" data-section="{{ $index+3 }}">ลบ</button>
                </div>
            @endforeach
            @endif
        </div>

        <!-- Buttons -->
        <div class="text-center mt-4">
            <button type="button" id="add-section" class="btn btn-primary">+ เพิ่มหัวข้อ</button>
            <button type="button" id="preview-button" class="btn btn-success"
                style="position:fixed; z-index: 1; bottom: 64px; right: 16px;" data-bs-toggle="modal"
                data-bs-target="#previewModal">👀
                ดูตัวอย่าง Template/Layout หน้าบทความ</button>
        </div>
    </div>
    <div class="d-flex justify-content-end border-top p-4">
        <button type="submit" class="btn btn-primary">บันทึก</button>
    </div>
</form>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">🔍 ตัวอย่าง Template/Layout หน้าบทความ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="preview-container" class="row">
                    <!-- Articles will be displayed here -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            $(".select2").select2();
            let allArticles = @json($articles);

            // Filter articles based on selected tag
            $(document).on("change", ".tag-filter", function () {
                let selectedTag = $(this).val();
                let section = $(this).data("section");
                let articleSelects = $(`.article-select[data-section="${section}"]`);

                if (!selectedTag) {
                    articleSelects.prop("disabled", true).html('<option value="">เลือกบทความ</option>');
                    return;
                }

                articleSelects.prop("disabled", false);
                articleSelects.each(function () {
                    let dropdown = $(this);
                    dropdown.html(""); // Clears dropdown without adding "เลือกบทความ"


                    allArticles.forEach(article => {
                        let articleTags = article.tags.map(t => t.tag);
                        if (articleTags.includes(selectedTag)) {
                            dropdown.append(`<option value="${article.article_id}" data-title="${article.title}" data-image="${article.cover_image}">${article.title}</option>`);
                        }
                    });
                });
            });

            // Function to reindex sections
            function reindexSections() {
                let sections = $("#dynamic-sections .form-select.tag-filter");  // All tag filters
                sections.each(function (index) {
                    $(this).closest("div").find("h3").html(`หัวข้อที่ ${index + 3} <span class="text-danger">*</span>`);
                    $(this).attr("data-section", index + 3);
                    $(this).closest("div").find(".article-select").attr("data-section", index + 3);
                });
            }


            // Add new section dynamically
            let sectionCount = {{ count($articleWebsiteIndexSection) > 2 ? count($articleWebsiteIndexSection) : 2}};
            $("#add-section").click(function () {
            sectionCount++;
            let newSection = `
                <div style="margin-bottom:64px" id="section-${sectionCount}">
                    <h3 class="mb-2">หัวข้อที่ ${sectionCount} <span class="text-danger">*</span></h3>
                    <select class="form-select tag-filter mb-4" data-section="${sectionCount}" required>
                        <option value="">📌 เลือกแท็ก</option>
                        @foreach($article_tags as $tag)
                            <option value="{{ $tag }}">{{ $tag }}</option>
                        @endforeach
                    </select>

                    <select class="form-select article-select select2" data-section="${sectionCount}" multiple disabled required>
                    </select>

                    <button class="btn btn-danger btn-sm mt-2 delete-section" data-section="${sectionCount}">ลบ</button>
                </div>
            `;
            $("#dynamic-sections").append(newSection);
            $(".select2").select2();

            // Re-index all sections after adding
            reindexSections();
            });

            // Delete section and reindex
            $(document).on("click", ".delete-section", function () {
                let sectionId = $(this).data("section");
                $("#section-" + sectionId).remove();  // Remove the section from the DOM

                // Re-index all sections after deleting
                reindexSections();
            });


            // Preview selected articles in modal
            $("#preview-button").click(function () {
                let previewContainer = $("#preview-container");
                previewContainer.empty();
                const baseAssetUrl = "{{ asset('') }}"; // Ensure correct asset path

                let sections = {}; // Store sections to ensure title appears once

                // 🔹 Group all articles by section BEFORE processing
                $(".tag-filter").each(function () {
                    let section = $(this).data("section");
                    let selectedTag = $(this).val();
                    if (!selectedTag) return; // Skip sections without selected tag

                    let sectionTitle = selectedTag.replace("#", ""); // Remove `#`
                    let articles = [];

                    // Collect all articles in the same section
                    $(`.article-select[data-section="${section}"] option:selected`).each(function () {
                        articles.push({
                            id: $(this).val(),
                            title: $(this).data("title"),
                            image: $(this).data("image")
                        });
                    });

                    if (articles.length === 0) return; // Skip empty sections

                    // Ensure each section title appears only once
                    sections[section] = `<div class="mb-4"><h3 class="fw-bold mb-4">${sectionTitle}</h3><div class="row g-3">`;

                    let sectionHtml = "";

                    if (section == 1) {
                        // ✅ Fixed Layout for หัวข้อที่ 1 (Big Left + 3 Small Right)
                        let mainArticle = articles.length > 0 ? articles[0] : null;
                        let smallArticles = articles.slice(1, 5);

                        sectionHtml += `
                            <div class="row">
                                <div class="col-md-6">
                                    ${mainArticle ? `
                                        <div class="position-relative">
                                            <img src="${baseAssetUrl}${mainArticle.image}" class="img-fluid rounded w-100">
                                            <h5 class="position-absolute bottom-0 start-0 bg-dark text-white p-2 m-0 w-100">${mainArticle.title}</h5>
                                        </div>
                                    ` : `<p class="text-muted text-center">ไม่มีบทความ</p>`}
                                </div>
                                <div class="col-md-6">
                                    <div class="row g-2">
                                        ${smallArticles.map(article => `
                                            <div class="col-md-6">
                                                <div class="position-relative">
                                                    <img src="${baseAssetUrl}${article.image}" class="img-fluid rounded w-100">
                                                    <h6 class="position-absolute bottom-0 start-0 bg-dark text-white p-1 m-0 w-100">${article.title}</h6>
                                                </div>
                                            </div>
                                        `).join('') || `<p class="text-muted text-center">ไม่มีบทความเพิ่มเติม</p>`}
                                    </div>
                                </div>
                            </div>
                        `;
                    } else if (section == 2) {
                        // ✅ Fixed Layout for หัวข้อที่ 2 (Big Left + List Right)
                        let mainArticle = articles.length > 0 ? articles[0] : null;
                        let listArticles = articles.slice(1);

                        sectionHtml += `
                            <div class="row">
                                <div class="col-md-6">
                                    ${mainArticle ? `
                                        <div class="position-relative">
                                            <img src="${baseAssetUrl}${mainArticle.image}" class="img-fluid rounded w-100">
                                            <h5 class="position-absolute bottom-0 start-0 bg-dark text-white p-2 m-0 w-100">${mainArticle.title}</h5>
                                        </div>
                                    ` : `<p class="text-muted text-center">ไม่มีบทความ</p>`}
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        ${listArticles.map(article => `
                                            <li class="mb-2 d-flex align-items-center">
                                                <img src="${baseAssetUrl}${article.image}" class="img-thumbnail me-2" width="80">
                                                <span>${article.title}</span>
                                            </li>
                                        `).join('') || `<p class="text-muted text-center">ไม่มีบทความเพิ่มเติม</p>`}
                                    </ul>
                                </div>
                            </div>
                        `;
                    } else {
                        // ✅ Fixed Layout for หัวข้อที่ 3+ (Grid Layout)
                        sectionHtml += `
                            <div class="row">
                                ${articles.map(article => `
                                    <div class="col-md-3">
                                        <div class="position-relative">
                                            <img src="${baseAssetUrl}${article.image}" class="img-fluid rounded w-100">
                                            <h6 class="position-absolute bottom-0 start-0 bg-dark text-white p-1 m-0 text-center w-100">${article.title}</h6>
                                        </div>
                                    </div>
                                `).join('') || `<p class="text-muted text-center">ไม่มีบทความในหมวดนี้</p>`}
                            </div>
                        `;
                    }

                    sections[section] += sectionHtml;
                });

                // Append all sections in correct order
                Object.values(sections).forEach(sectionHtml => {
                    previewContainer.append(sectionHtml + `</div></div>`); // Ensure proper closing divs
                });
            });

        });

        function handleSubmit(event) {
            event.preventDefault();
            let sections = []; // Store sections for API submission

            $(".tag-filter").each(function () {
                let section = $(this).data("section");
                let selectedTag = $(this).val();
                if (!selectedTag) return; // Skip sections without selected tag

                let sectionTitle = selectedTag.replace("#", ""); // Remove `#`
                let articles = [];

                // Collect all selected articles for the section
                $(`.article-select[data-section="${section}"] option:selected`).each(function () {
                    articles.push($(this).val());
                });

                if (articles.length === 0) return; // Skip empty sections

                // Store section data for API submission
                sections.push({
                    section_no: section,
                    tag: selectedTag,
                    articles: articles
                });
            });

            // ✅ Validate Sections Before Sending API Request
            if (sections.length < 3) {
                Swal.fire({
                    icon: "warning",
                    title: "ข้อผิดพลาด!",
                    text: "ต้องมีหัวข้ออย่างน้อย 3 หัวข้อ พร้อมทั้งใส่ค่าทั้งหมด!",
                });
                return;
            }

            // ✅ Send API Request Using Axios
            axios.post('{{ route('store_article_website_index_section') }}', { sections: sections })
                .then(function (response) {
                    Swal.fire({
                        icon: "success",
                        title: "บันทึกข้อมูลสำเร็จ!",
                        text: "ข้อมูลของคุณถูกบันทึกเรียบร้อยแล้ว",
                        showConfirmButton: false, 
                        timer: 1500,
                    }).then(() => {
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    });

                })
                .catch(function (error) {
                    let errorMessage = "เกิดข้อผิดพลาด: กรุณาลองใหม่!";
                    if (error.response && error.response.data.error) {
                        errorMessage = JSON.stringify(error.response.data.error);
                    }
                    console.log(error);
                    Swal.fire({
                        icon: "error",
                        title: "เกิดข้อผิดพลาด!",
                        text: errorMessage,
                        confirmButtonText: "ตกลง"
                    });
                });
        }
    </script>
@endsection