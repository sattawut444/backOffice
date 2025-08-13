@extends('layouts')

<style>
    .form-with-border {
        border: 1px solid black; /* กำหนดกรอบสีดำ */
        padding: 15px; /* เพิ่ม padding ภายในฟอร์ม */
        border-radius: 5px; /* ให้กรอบมีความโค้งมน */
    }
    .fixed-size-image {
        width: 100%; /* กำหนดให้ภาพเต็มความกว้างของ container */
        height: 200px; /* ความสูงคงที่ของภาพ */
        object-fit: cover; /* ครอบรูปภาพให้เต็มขนาดที่กำหนดโดยไม่บิดเบี้ยว */
    }
</style>

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการ Gallery ทั้งหมด</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- ฟอร์มสำหรับอัปโหลดรูปภาพ -->
                        <form class="form-with-border" action="{{ route('gallery.upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="images">เลือกรูปภาพที่จะอัปโหลด (.webp เท่านั้น) ขนาดรูปไม่เกิน (1920 * 1080):</label>
                                <input type="file" class="form-control" name="images[]" id="images" multiple accept=".webp" onchange="previewImages()">
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">อัปโหลดรูปภาพ</button>
                        </form>
                        <!-- แสดงข้อความแจ้งเตือนเมื่อสำเร็จหรือล้มเหลว -->
                        @if(session('success'))
                            <div class="alert alert-success mt-3">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger mt-3">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- แสดงรายการรูปภาพที่ผู้ใช้เลือกอัปโหลด -->
                        <div class="mt-5 form-with-border">
                            <h5>ตัวอย่างรูปภาพที่จะอัปโหลด</h5>
                            <div class="row" id="preview-container">
                                <!-- ตัวอย่างรูปภาพจะแสดงที่นี่ -->
                            </div>
                        </div>

                        <br>
                        <form class="form-with-border" action="{{ route('gallery.index') }}" method="GET">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="search_name">ค้นหาตามชื่อรูปภาพ:</label>
                                        <input type="text" name="search_name" class="form-control" placeholder="ชื่อรูปภาพ">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="search_date">ค้นหาตามวัน:</label>
                                        <input type="date" name="search_date" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="search_month">ค้นหาตามเดือน:</label>
                                        <input type="month" name="search_month" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="search_year">ค้นหาตามปี:</label>
                                        <input type="text" name="search_year" class="form-control" placeholder="เช่น 2024">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12 text-end">
                                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                                </div>
                            </div>
                        </form>

                        <!-- แสดงรายการรูปภาพทั้งหมดพร้อม pagination -->
                        <div class="mt-5 form-with-border">
                            <h5>รูปภาพใน Gallery</h5>
                            <div class="row">
                                @if (!empty($paginatedImages) && count($paginatedImages) > 0)
                                    @foreach ($paginatedImages as $image)
                                        <div class="col-md-3 mb-3">
                                            <div class="card">
                                                <img src="{{ $image }}" class="card-img-top img-thumbnail" alt="Gallery Image">
                                                <p class="text-center">{{ basename($image) }}</p>
                                                <div class="card-body text-center">
                                                    <form action="{{ route('gallery.delete', basename($image)) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">ลบรูปภาพ</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-center">ไม่มีรูปภาพในแกลเลอรี</p>
                                @endif
                            </div>
                            
                            <!-- แสดง pagination links -->
                          
                            <div class="card-body">
                                <nav aria-label="...">
                                    <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                        <!-- First Page Link -->
                                        @if ($paginatedImages->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $paginatedImages->url(1) }}">First</a>
                                        </li>
                                        @endif
                            
                                        <!-- Previous Page Link -->
                                        @if ($paginatedImages->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $paginatedImages->previousPageUrl() }}" tabindex="-1">Previous</a>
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
                                            <a class="page-link" href="{{ $paginatedImages->url($i) }}">{{ $i }}</a>
                                        </li>
                                        @endfor
                            
                                        <!-- Next Page Link -->
                                        @if ($paginatedImages->currentPage() < $paginatedImages->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $paginatedImages->nextPageUrl() }}">Next</a>
                                        </li>
                                        @endif
                            
                                        <!-- Last Page Link -->
                                        @if ($paginatedImages->currentPage() != $paginatedImages->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $paginatedImages->url($paginatedImages->lastPage()) }}">Last</a>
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
    </div>
@endsection

@section('javascript')
    <!-- JavaScript สำหรับแสดงตัวอย่างรูปภาพที่อัปโหลด -->
    <script>
        function previewImages() {
            var previewContainer = document.getElementById('preview-container');
            previewContainer.innerHTML = ''; // ล้างรูปภาพก่อนหน้า

            var files = document.getElementById('images').files;
            if (files) {
                for (let i = 0; i < files.length; i++) {
                    let reader = new FileReader();
                    reader.onload = function (e) {
                        let col = document.createElement('div');
                        col.classList.add('col-md-3', 'mb-3');
                        
                        let card = document.createElement('div');
                        card.classList.add('card');
                        
                        let img = document.createElement('img');
                        img.src = e.target.result;
                        img.classList.add('card-img-top', 'img-thumbnail');
                        img.style.height = '200px'; // ตั้งขนาดของรูปภาพตามความเหมาะสม
                        img.alt = 'Preview Image';
                        
                        card.appendChild(img);
                        col.appendChild(card);
                        previewContainer.appendChild(col);
                    };
                    reader.readAsDataURL(files[i]);
                }
            }
        }
    </script>
@endsection
