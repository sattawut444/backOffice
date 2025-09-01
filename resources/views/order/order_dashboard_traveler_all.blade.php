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
                            <div>
                            @if($order->status_mail == 0)
                            <button disabled class="btn btn-primary btn-sm" onclick="handleResendEmail('{{ $order->number_order }}')">กำลังส่งอีเมล ... (จำนวนที่ส่งอีกครั้งไปแล้ว {{$send_mail_count}})</button>
                            @else
                            <button class="btn btn-primary btn-sm" onclick="handleResendEmail('{{ $order->number_order }}')">ส่งเมลอีกครั้ง (จำนวนที่ส่งอีกครั้งไปแล้ว {{$send_mail_count}})</button>
                            @endif
                            <a class="btn btn-light btn-sm" href="{{ url()->previous() }}">กลับ</a>
                            </div>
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
                                        <th>เวลาเช็คอิน</th>
                                        <th>เวลาเช็คเอ้าท์</th>
                                        <th>วันที่ออกเดินทาง</th>
                                        <th>Outbound Flight</th>
                                        <th>เวลาที่เครื่องบินออกเดินทาง</th>
                                        <th>เวลาที่เครื่องบินถึงปลายทาง</th>
                                        <th>สถานะการใช้คูปอง NTA</th>
                                        <th style="min-width: 250px;">อัพโหลดตั๋ว Limon</th>
                                        <th style="min-width: 220px;">Tracking Number</th>
                                        <th>ไฟล์ตั๋ว</th>
                                        <th>ไฟล์ตั๋ว2</th>
                                        <th>Link ตั๋ว1 JTR (กรณีที่ไฟล์ตั๋วเปิดไม่ได้)</th>
                                        <th>Link ตั๋ว2 JTR (กรณีที่ไฟล์ตั๋วเปิดไม่ได้)</th>
                                        <th>สถานะการชำระเงิน</th>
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
                                            @if($item->check_in)
                                            <td>{{ $item->check_In }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if($item->check_out)
                                            <td>{{ $item->check_out }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if($item->day_departure)
                                            <td>{{ Carbon::parse($item->day_departure)->format('d-m-Y') }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if($item->outbound_flight)
                                            <td>{{ $item->outbound_flight }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if($item->time_start_flight)
                                            <td>{{ $item->time_start_flight }}</td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if($item->time_end_flight)
                                            <td>{{ $item->time_end_flight}}</td>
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
                                            @if($GlobalModel->get_source_product($item->products_id) === "customize" || $GlobalModel->get_source_product($item->products_id) === "hotel_hakuto")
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
                                            <td style="min-width: 200px;">
                                                <form class="tracking-form" data-order-traveler-id="{{ $item->order_traveler_id }}">
                                                    @csrf
                                                    <div class="d-block gap-2">
                                                        <input type="text" name="tracking_number" class="form-control tracking-input mb-2" value="{{ $item->tracking_number }}" placeholder="ใส่ tracking number (อย่างน้อย 3 ตัว)" style="min-width: 180px;" maxlength="50" autocomplete="off">
                                                        <small class="text-muted character-count">0/50 ตัวอักษร</small>
                                                        <button type="submit" class="btn btn-primary btn-sm">บันทึก</button>
                                                    </div>
                                                </form>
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
                                            @if ($item->jtr_url_file)
                                                <td>
                                                    <a class="text-truncate" style="max-width: 600px;"
                                                        href="{{ $item->jtr_url_file }}">Link</a>
                                                </td>
                                            @else
                                                <td>-</td>
                                            @endif
                                            @if ($item->jtr_url_file2)
                                                <td>
                                                    <a class="text-truncate" style="max-width: 600px;"
                                                        href="{{ $item->jtr_url_file2 }}">Link</a>
                                                </td>
                                            @else
                                                <td>-</td>
                                            @endif
                                            <td>
                                                @if($item->Installment_payment > 0)
                                                    <span class="text-primary fw-bold">ชำระเงินแบบมัดจำ</span>
                                                @else
                                                    <span class="text-success fw-bold">ชำระเงินเต็มจำนวน</span>
                                                @endif
                                            </td>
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
                                    $allHasVoucher = true;
                                @endphp
                                @if ($hasCustomize)
                                @if ($allHasVoucher)
                                    @if ($order->status_mail_custom >= 1)
                                        @if($order->status_mail_custom >= 1 && $order->status_mail_custom < 3)
                                        <button class="btn btn-success" onClick="sendEmailLimon('{{ $order->number_order }}')">
                                            ส่งอีเมลตั๋ว Limon อีกครั้ง
                                        </button>
                                        @endif
                                    @else
                                        <button class="btn btn-primary" onClick="sendEmailLimon('{{ $order->number_order }}')">
                                            ส่งอีเมลตั๋ว Limon
                                        </button>
                                    @endif
                                @else
                                    <button class="btn btn-primary" disabled>ส่งอีเมลตั๋ว Limon</button>
                                @endif
                                @endif

                            @if ($order->status_mail_custom >= 1)
                                <span class="text-success">ส่งอีเมลไปแล้ว {{$order->status_mail_custom}} ครั้ง</span>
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
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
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
<script>
    async function handleResendEmail(number_order) {
    Swal.fire({
        title: 'ยืนยันหรือไม่?',
        text: "คุณต้องการส่งอีเมลอีกครั้งหรือไม่?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'ส่งอีเมล',
        cancelButtonText: 'ยกเลิก',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            axios.post("{{ route('resend_email') }}", {
                number_order: number_order
            }).then(res => {
                const data = res.data;

                if (data.success) {
                    Swal.fire('สำเร็จ', data.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('ผิดพลาด', data.message, 'error');
                }
            }).catch(err => {
                Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถส่งอีเมลได้', 'error');
                console.error(err);
            });
        }
    });
}
</script>
<script>
    // Handle tracking number form submission
    document.addEventListener('DOMContentLoaded', function() {
        // Check if dependencies are loaded
        if (typeof axios === 'undefined') {
            console.error('Axios is not loaded!');
            return;
        }
        
        if (typeof Swal === 'undefined') {
            console.error('SweetAlert is not loaded!');
            return;
        }
        
        console.log('DOM loaded, looking for tracking forms...');
        const trackingForms = document.querySelectorAll('.tracking-form');
        console.log('Found tracking forms:', trackingForms.length);
        
        if (trackingForms.length === 0) {
            console.warn('No tracking forms found on the page');
            return;
        }
        
        trackingForms.forEach((form, index) => {
            console.log(`Setting up form ${index + 1}`);
            
            // Check if form has required elements
            const orderTravelerId = form.getAttribute('data-order-traveler-id');
            const trackingInput = form.querySelector('.tracking-input');
            const characterCount = form.querySelector('.character-count');
            
            if (!orderTravelerId) {
                console.error(`Form ${index + 1} missing data-order-traveler-id`);
                return;
            }
            
            if (!trackingInput) {
                console.error(`Form ${index + 1} missing tracking input`);
                return;
            }
            
            // Set up character counter
            if (characterCount) {
                const updateCharacterCount = () => {
                    const length = trackingInput.value.length;
                    characterCount.textContent = `${length}/50 ตัวอักษร`;
                    
                    // Change color based on length
                    if (length < 3) {
                        characterCount.className = 'text-danger character-count';
                    } else if (length >= 3 && length <= 12) {
                        characterCount.className = 'text-success character-count';
                    } else {
                        characterCount.className = 'text-muted character-count';
                    }
                };
                
                // Initialize counter
                updateCharacterCount();
                
                // Add event listener for real-time counting
                trackingInput.addEventListener('input', updateCharacterCount);
            }
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form submitted');
                
                const trackingNumber = trackingInput.value;
                
                console.log('Order Traveler ID:', orderTravelerId);
                console.log('Tracking Number:', trackingNumber);
                
                // Validate tracking number length
                if (trackingNumber && trackingNumber.length < 3) {
                    Swal.fire({
                        title: 'คำเตือน',
                        text: 'Tracking number ควรมีความยาวอย่างน้อย 3 ตัวอักษร',
                        icon: 'warning',
                        confirmButtonText: 'ตกลง'
                    });
                    return;
                }
                
                Swal.fire({
                    title: 'ยืนยันการบันทึก',
                    html: `
                        <p>คุณต้องการบันทึก tracking number นี้หรือไม่?</p>
                        <div class="alert alert-info">
                            <strong>Tracking Number:</strong> <span class="text-primary">${trackingNumber || '(ไม่ระบุ)'}</span>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'บันทึก',
                    cancelButtonText: 'ยกเลิก',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        console.log('User confirmed, sending request...');
                        
                        // Show loading
                        Swal.fire({
                            title: 'กำลังบันทึก...',
                            text: 'กรุณารอสักครู่',
                            icon: 'info',
                            buttons: false,
                            closeOnClickOutside: false,
                            closeOnEsc: false,
                        });
                        
                        // Send AJAX request
                        const requestData = {
                            order_traveler_id: orderTravelerId,
                            tracking_number: trackingNumber,
                            _token: '{{ csrf_token() }}'
                        };
                        
                        console.log('Sending request with data:', requestData);
                        
                        axios.post('{{ route("update_tracking_number_traveler") }}', requestData)
                        .then(response => {
                            console.log('Response received:', response);
                            if (response.data.success) {
                                Swal.fire({
                                    title: 'สำเร็จ',
                                    html: `
                                        <p>บันทึก tracking number เรียบร้อยแล้ว</p>
                                        <div class="alert alert-success">
                                            <strong>Tracking Number:</strong> <span class="text-success">${trackingNumber || '(ไม่ระบุ)'}</span>
                                        </div>
                                    `,
                                    icon: 'success',
                                    confirmButtonText: 'ตกลง'
                                });
                            } else {
                                Swal.fire({
                                    title: 'ผิดพลาด',
                                    text: response.data.message || 'เกิดข้อผิดพลาดในการบันทึก',
                                    icon: 'error',
                                    confirmButtonText: 'ตกลง'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error details:', error);
                            console.error('Error response:', error.response);
                            
                            let errorMessage = 'ไม่สามารถบันทึกข้อมูลได้';
                            if (error.response && error.response.data && error.response.data.message) {
                                errorMessage = error.response.data.message;
                            } else if (error.message) {
                                errorMessage = error.message;
                            }
                            
                            Swal.fire({
                                title: 'เกิดข้อผิดพลาด',
                                text: errorMessage,
                                icon: 'error',
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    }
                });
            });
        });
    });
</script>
@endsection

