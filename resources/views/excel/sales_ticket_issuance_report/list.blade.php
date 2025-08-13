@php
    $GlobalModel = new \App\Models\GlobalModel();
    use Carbon\Carbon;
@endphp
@extends('layouts')
@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายละเอียดรายการ {{ $order->number_order }}</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>

                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ url()->previous() }}"></a>
                            <a class="btn btn-light btn-sm" href="{{ url()->previous() }}">กลับ</a>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>partner</th>
                                        <th>รหัสสินค้า</th>
                                        <th>product</th>
                                        <th>product plans</th>
                                        <th>ราคาก่อนเเปลง</th>
                                        <th>ราคา</th>
                                        <th>ประเภท</th>
                                        <th>ชื่อผู้เดินทาง</th>
                                        <th>passport</th>
                                        <th>วันใช้งานจริง</th>
                                        <th>เวลาที่ใช้งานจริง</th>
                                        <th>วันที่ออกเดินทาง</th>
                                        <th>สถานะการใช้คูปอง NTA</th>
                                        <th style="min-width: 250px;">อัพโหลดตั๋ว Limon</th>
                                        <th>ไฟล์ตั๋ว</th>
                                        <th>ไฟล์ตั๋ว2</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order_traveler as $item)
                                        <tr>
                                            <td>{{ $order_traveler->firstItem() + $loop->index }}</td>
                                            <td>{{ $item->source }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">
                                                {{ $item->code_products_plans }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">
                                                {{ $GlobalModel->get_name_product($item->products_id) }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">
                                                {{ $GlobalModel->get_name_product_plan($item->products_plans_id) }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">
                                                {{ $GlobalModel->get_price_product_plan($item->products_plans_id) }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">
                                                {{ number_format($item->price, 0, '.', ',') }}
                                            </td>
                                            <td>{{ $item->type }}</td>
                                            @if ($item->firstname || $item->lastname)
                                            <td class="text-truncate" style="max-width: 600px;">
                                                {{ $GlobalModel->get_prefix($item->prefix) }}
                                                {{ $item->firstname }} {{ $item->lastname }}
                                            </td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if ($item->passport)
                                            <td>{{ $item->passport }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if($item->day_use)
                                            <td>{{ Carbon::parse($item->day_use)->format('d-m-Y') }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if($item->time_use)
                                            <td>{{ $item->time_use }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if($item->day_departure)
                                            <td>{{ Carbon::parse($item->day_departure)->format('d-m-Y') }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if ($item->source == 'nta' && $item->status_download == 1)
                                                <td>{{ $GlobalModel->get_change_status($item->nta_ticket_no) }}</td>
                                                {{-- <td>555</td> --}}
                                            @else
                                                <td>ไม่ระบุ</td>
                                            @endif
                                            <td>
                                            @if($GlobalModel->get_source_product($item->products_id) === "customize")
                                            <form action="{{ route('upload_customize_ticket_pdf') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <label for="pdf">Choose PDF:</label>
                                                <div class="d-flex flex-column gap-2 align-items-center">
                                                <input type="file" name="pdf" accept="application/pdf" class="form-control" required>
                                                <button type="submit" class="btn btn-success w-full">Upload</button>
                                                <input type="hidden" name="order_traveler_id" value="{{ $item->order_traveler_id }}">
                                                </div>
                                            </form>
                                            @else
                                                <div>ไม่ใช่สินค้า Limon/Custom</div>
                                            @endif
                                            </td>
                                            @if ($item->path_vouher)
                                                <td>
                                                    <a class="text-truncate" style="max-width: 600px;"
                                                        href="{{ $GlobalModel->get_url_voucher($item->path_vouher) }}">Link</a>
                                                </td>
                                            @else
                                                <td>-</td>
                                            @endif
                                            @if ($item->path_vouher2)
                                                <td>
                                                    <a class="text-truncate" style="max-width: 600px;"
                                                        href="{{ $GlobalModel->get_url_voucher($item->path_vouher2) }}">Link</a>
                                                </td>
                                            @else
                                                <td>-</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-body">
                            <nav aria-label="...">
                                @php
                                    $hasCustomize = $order_traveler->contains(function ($item) {
                                        return $item->source === 'customize';
                                    });
                                    
                                    $allHasVoucher = $order_traveler->every(function ($item) {
                                        return !empty($item->path_vouher);
                                    });
                                @endphp
                                @if ($hasCustomize)
                                @if ($allHasVoucher)
                                    @if ($order->status_mail_custom === 1)
                                        <button class="btn btn-success" onClick="sendEmailLimon('{{ $order->number_order }}')">
                                            ส่งอีเมลตั๋ว Limon อีกครั้ง
                                        </button>
                                    @else
                                        <button class="btn btn-primary" onClick="sendEmailLimon('{{ $order->number_order }}')">
                                            ส่งอีเมลตั๋ว Limon
                                        </button>
                                    @endif
                                @else
                                    <button class="btn btn-primary" disabled>ส่งอีเมลตั๋ว Limon</button>
                                @endif
                            @endif

                            @if ($order->status_mail_custom === 1)
                                <span class="text-success">ส่งอีเมลไปแล้ว</span>
                            @endif
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- First Page Link -->
                                    @if ($order_traveler->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order_traveler->url(1) }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($order_traveler->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order_traveler->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($order_traveler->currentPage() - 1, 1);
                                        $end = min($order_traveler->currentPage() + 1, $order_traveler->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $order_traveler->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ $order_traveler->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($order_traveler->currentPage() < $order_traveler->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order_traveler->nextPageUrl() }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($order_traveler->currentPage() != $order_traveler->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $order_traveler->url($order_traveler->lastPage()) }}">Last</a>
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
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if ($errors->any())
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
@endsection
@section("javascript")
<script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>
<script>
    const sendEmailLimon = (number_order) => {
    Swal.fire({
        title: 'ยืนยันหรือไม่?',
        text: "คุณต้องการส่งอีเมลตั๋ว Limon หรือไม่?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'ส่งอีเมล',
        cancelButtonText: 'ยกเลิก',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            const url = "{{ route('send_email_customize_ticket_pdf') }}";

            axios.post(url, {
                number_order: number_order,
            })
            .then(res => {
                const data = res.data;

                if (data.success) {
                    Swal.fire({
                        title: 'สำเร็จ',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'ตกลง'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'ผิดพลาด',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: 'ตกลง'
                    });
                }
            })
            .catch(err => {
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถส่งอีเมลได้',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
                console.error(err);
            });
        }
    });
}
</script>
@endsection

