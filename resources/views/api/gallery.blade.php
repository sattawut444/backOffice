<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<div class="gallery">
    @foreach($paginatedImages as $image)
        <img src="{{ $image }}" alt="image" style="width:100px; height:100px; margin: 5px;" onclick="selectImage('{{ $image }}')">
    @endforeach
</div>

<!-- Pagination Links -->
<div class="card-body">
    <nav aria-label="...">
        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
            <!-- First Page Link -->
            @if ($paginatedImages->currentPage() != 1)
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $paginatedImages->url(1) }}{{ strpos($paginatedImages->url(1), '?') ? '&' : '?' }}CKEditor={{ request()->CKEditor }}&CKEditorFuncNum={{ request()->CKEditorFuncNum }}&langCode={{ request()->langCode }}">First</a>
                </li>
            @endif

            <!-- Previous Page Link -->
            @if ($paginatedImages->currentPage() > 1)
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $paginatedImages->previousPageUrl() }}{{ strpos($paginatedImages->previousPageUrl(), '?') ? '&' : '?' }}CKEditor={{ request()->CKEditor }}&CKEditorFuncNum={{ request()->CKEditorFuncNum }}&langCode={{ request()->langCode }}"
                        tabindex="-1">Previous</a>
                </li>
            @endif

            <!-- Pagination Elements -->
            @php
                // Calculate the range of pages to show
                $start = max($paginatedImages->currentPage() - 1, 1);
                $end = min($paginatedImages->currentPage() + 1, $paginatedImages->lastPage());
            @endphp

            @for ($i = $start; $i <= $end; $i++)
                <li class="page-item {{ $paginatedImages->currentPage() === $i ? 'active' : '' }}">
                    <a class="page-link"
                        href="{{ $paginatedImages->url($i) }}{{ strpos($paginatedImages->url($i), '?') ? '&' : '?' }}CKEditor={{ request()->CKEditor }}&CKEditorFuncNum={{ request()->CKEditorFuncNum }}&langCode={{ request()->langCode }}">{{ $i }}</a>
                </li>
            @endfor

            <!-- Next Page Link -->
            @if ($paginatedImages->currentPage() < $paginatedImages->lastPage())
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $paginatedImages->nextPageUrl() }}{{ strpos($paginatedImages->nextPageUrl(), '?') ? '&' : '?' }}CKEditor={{ request()->CKEditor }}&CKEditorFuncNum={{ request()->CKEditorFuncNum }}&langCode={{ request()->langCode }}">Next</a>
                </li>
            @endif

            <!-- Last Page Link -->
            @if ($paginatedImages->currentPage() != $paginatedImages->lastPage())
                <li class="page-item">
                    <a class="page-link"
                        href="{{ $paginatedImages->url($paginatedImages->lastPage()) }}{{ strpos($paginatedImages->url($paginatedImages->lastPage()), '?') ? '&' : '?' }}CKEditor={{ request()->CKEditor }}&CKEditorFuncNum={{ request()->CKEditorFuncNum }}&langCode={{ request()->langCode }}">Last</a>
                </li>
            @endif
        </ul>
    </nav>
</div>


<!-- CKEditor Image Selection -->
<script>
    function selectImage(url) {
        window.opener.CKEDITOR.tools.callFunction({{ request()->CKEditorFuncNum }}, url);
        window.close();
    }
</script>
