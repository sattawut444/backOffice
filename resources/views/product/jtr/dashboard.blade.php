@extends('layouts')

@section('css')
<!-- Custom CSS -->
<style>
    /* ปรับแต่งให้ select ของ Google Translate มีสไตล์เหมือนปุ่ม */
    #google_translate_element .goog-te-combo {
        background-color: #007bff !important; /* สีพื้นหลัง */
        border: none !important;
        color: white !important;
        padding: 10px 20px !important; /* เพิ่ม padding เพื่อให้ดูเหมือนปุ่ม */
        font-size: 14px !important;
        border-radius: 20px !important; /* ขอบมน */
        cursor: pointer !important;
        width: auto !important;
        outline: none !important;
        transition: background-color 0.3s ease !important; /* เพิ่มการเปลี่ยนสีเมื่อ hover */
    }

    /* สไตล์เมื่อ hover */
    #google_translate_element .goog-te-combo:hover {
        background-color: #0056b3 !important; /* สีพื้นหลังเมื่อ hover */
    }
</style>
@endsection


@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการสินค้า JTR ทั้งหมด {{ $countjtr_all }} รายการ </h4>
                        <div class="card-options">
                            <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>
                    <form id="form_search" action="{{ route('dashboardjtr') }}" method="GET">
                        @csrf
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center search-container ms-auto">
                                <input type="text" class="form-control me-2" name="search" placeholder="ค้นหา..." value="{{ $search }}" style="flex-grow: 1;">
                                <button type="submit" class="btn btn-primary me-2">ค้นหา</button>
                                <button type="button" id="clearBtn" class="btn btn-light me-2">ล้าง</button>
                            </div>
                        </div>
                    </form>

                    <!-- Google Translate Widget -->
                    <div id="google_translate_element" class="google-translate-btn mb-3"></div> <!-- ปุ่มแปลภาษา -->

                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th scope="col">ลำดับ</th>
                                    <th scope="col">ชื่อ</th>
                                    <th scope="col">สถานะ</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jtr_all as $item)
                                    <tr>
                                        <td>{{ $jtr_all->firstItem() + $loop->index }}</td>
                                        <td class="text-truncate" style="max-width: 600px;">{{ $item->product_name }}</td>
                                        <td><span class="badge bg-success p-2">Active</span></td>
                                        <td>
                                            <a href="{{ route('addproductjtr', ['id' => $item->jtr_id , 'partner_id' => 3]) }}" class="btn btn-primary btn-sm">
                                                <i class="fa fa-pencil"></i> เพิ่มสินค้า
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- Pagination Logic -->
                                @if ($jtr_all->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $jtr_all->url(1) }}">First</a>
                                    </li>
                                @endif
                                @if ($jtr_all->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $jtr_all->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                @endif
                                @php
                                    $start = max($jtr_all->currentPage() - 2, 1);
                                    $end = min($jtr_all->currentPage() + 2, $jtr_all->lastPage());
                                    if ($end - $start < 4) {
                                        if ($start == 1) {
                                            $end = min($start + 4, $jtr_all->lastPage());
                                        } else if ($end == $jtr_all->lastPage()) {
                                            $start = max($end - 4, 1);
                                        }
                                    }
                                @endphp
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $jtr_all->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $jtr_all->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($jtr_all->currentPage() < $jtr_all->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $jtr_all->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif
                                @if ($jtr_all->currentPage() != $jtr_all->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $jtr_all->url($jtr_all->lastPage()) }}">Last</a>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script type="text/javascript">
    // Google Translate Widget Initialization
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            includedLanguages: 'en',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_translate_element');
    }

    // ฟังก์ชันเรียกใช้การแปลซ้ำ
    function reloadTranslate() {
        if (typeof google !== 'undefined' && google.translate) {
            google.translate.TranslateElement({
                includedLanguages: 'en',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            }, 'google_translate_element');
        }
    }

    // เรียกใช้การแปลซ้ำสองครั้งโดยอัตโนมัติหลังจากโหลดหน้า
    window.addEventListener('load', function () {
        // เรียกแปลครั้งแรก
        reloadTranslate();

        // เรียกแปลซ้ำอีกครั้งหลังจาก 1 วินาที
        setTimeout(reloadTranslate, 1000);

        // เรียกแปลซ้ำอีกครั้งหลังจาก 2 วินาที เพื่อความแน่ใจว่าแปลครบถ้วน
        setTimeout(reloadTranslate, 2000);
    });
</script>
<script type="text/javascript" src="https://translate.googleapis.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script>
    document.getElementById('clearBtn').addEventListener('click', function() {
        window.location.href = "{{ route('dashboardnta') }}";
    });
</script>
@endsection
