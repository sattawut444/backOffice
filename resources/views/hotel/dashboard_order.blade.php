@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')
@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการ Orders Hotels ทั้งหมด</h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <form id="form_search" action="{{ route('order_hotels') }}" method="GET" class="w-100">
                            <div class="row align-items-center w-100">
                                <div class="col ml-auto"></div>
                                <div class="col-auto">
                                    <input type="text" class="form-control" name="search" placeholder="ค้นหา..."
                                        value="{{ $search }}" style="width: auto; min-width: 200px;">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                                </div>
                                <div class="col-auto">
                                    <button type="button" id="clearBtn" class="btn btn-light">ล้าง</button>
                                </div>
                            </div>
                            <div class="col-auto d-flex align-items-center gap-3">
                                <div class="me-3">
                                    <label for="startdate" class="form-label">Start-Order:</label>
                                    <input type="date" class="form-control" id="startdate" name="start_date"
                                        value="{{ request('start_date') }}"
                                        onchange="document.getElementById('form_search').submit()">
                                </div>
                                <div class="me-3">
                                    <label for="enddate" class="form-label">End-Order:</label>
                                    <input type="date" class="form-control" id="enddate" name="end_date"
                                        value="{{ request('end_date') }}"
                                        onchange="document.getElementById('form_search').submit()">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="col-auto d-flex align-items-center"><br>
                            <button type="button" class="btn btn-success me-3" onclick="exportExcel()">Export Excel</button>
                        </div>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead style="position: sticky; top: 0; background-color: white; z-index: 10;">
                                <tr>
                                    <th style="position: sticky; left: 0; background-color: white; z-index: 11; text-align: center; width: 60px;">
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <input class="form-check-input" type="checkbox" id="selectAll" onclick="toggleSelectAll(this)">
                                            <label class="form-check-label m-0 fw-bold" for="selectAll">All</label>
                                        </div>
                                    </th>
                                    <th style="position: sticky; left: 65px; background-color: white; z-index: 10;">
                                        No.</th>
                                    <th style="position: sticky; left: 112px; background-color: white; z-index: 9; width: 150px;">
                                        number_order</th>
                                    <th>Hotel Name</th>
                                    <th>Room Coed</th>
                                    <th>Customer Name</th>
                                    <th>Room Name</th>
                                    <th>Category</th>
                                    <th>Email</th>
                                    <th>Phone Number</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Payment</th>
                                    <th>created_at</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                <tr>
                                    <td style="position: sticky; left: 0; background-color: white; z-index: 11; text-align: center; width: 60px;">
                                        <input type="checkbox" class="itemCheckbox" name="order_ids[]" value="{{ $item->id }}">
                                    </td>
                                    <td style="position: sticky; left: 65px; background-color: white; z-index: 10; width: 100px;">
                                        {{ $data->firstItem() + $loop->index }}
                                    </td>
                                    <td style="position: sticky; left: 112px; background-color: white; z-index: 9; width: 150px;">
                                        <a href="{{ route('order_hotels_roomlist', ['order_id' => $item->order_id]) }}"
                                            target="_blank">
                                            {{ $item->number_order }} </a>
                                    </td>
                                    <td class="text-truncate" style="max-width: 600px;">
                                        {{ $item->hotel_name }}
                                    </td>
                                    <td class="text-truncate" style="max-width: 600px;">
                                        {{ $item->room_code }}
                                    </td>
                                    <td>{{ $item->customer_name }}</td>
                                    <td>{{ $item->room_name }}</td>
                                    <td>{{ $item->category }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->phone_number }}</td>
                                    <td>{{ $item->check_in }}</td>
                                    <td>{{ $item->check_out }}</td>
                                    <td>{!! $GlobalModel->get_payment_hotel(
                                        $item->Installment_payment,
                                        ) !!}
                                    </td>
                                    <td>{{ $item->created_at }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- First Page Link -->
                                @if ($data->currentPage() != 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $order->url(1) }}">First</a>
                                </li>
                                @endif

                                <!-- Previous Page Link -->
                                @if ($data->currentPage() > 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $order->previousPageUrl() }}"
                                        tabindex="-1">Previous</a>
                                </li>
                                @endif

                                <!-- Pagination Elements -->
                                @php
                                // Calculate the range of pages to show
                                $start = max($data->currentPage() - 1, 1);
                                $end = min($data->currentPage() + 1, $data->lastPage());

                                // ดึง Query String ปัจจุบัน
                                $queryParams = [];

                                // สร้าง Query String (ตรวจสอบว่ามีค่าวันที่หรือไม่)
                                if (request()->filled('start_date')) {
                                $queryParams['start_date'] = request()->input('start_date');
                                }
                                if (request()->filled('end_date')) {
                                $queryParams['end_date'] = request()->input('end_date');
                                }
                                if (request()->filled('status_true')) {
                                $queryParams['status_true'] = request()->input('status_true');
                                }
                                if (request()->filled('partner_name')) {
                                $queryParams['partner_name'] = request()->input('partner_name');
                                }
                                $queryString = http_build_query($queryParams);
                                @endphp

                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $data->currentPage() === $i ? 'active' : '' }}">
                                    @php
                                    $pageUrl = $data->url($i);
                                    if($queryString){
                                    $pageUrl = $pageUrl . (strpos($pageUrl, '?') === false ? '?' : '&') . $queryString;
                                    }
                                    @endphp
                                    <a class="page-link" href="{{ $pageUrl }}">{{ $i }}</a>
                                    </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($data->currentPage() < $data->lastPage())
                                        <li class="page-item">
                                            @php
                                            $pageUrl = $data->nextPageUrl();
                                            if($queryString){
                                            $pageUrl = $pageUrl . (strpos($pageUrl, '?') === false ? '?' : '&') . $queryString;
                                            }
                                            @endphp
                                            <a class="page-link" href="{{ $pageUrl }}">Next</a>
                                        </li>
                                        @endif

                                        <!-- Last Page Link -->
                                        @if ($data->currentPage() != $data->lastPage())
                                        <li class="page-item">
                                            @php
                                            $pageUrl = $data->url($data->lastPage());
                                            if($queryString){
                                            $pageUrl = $pageUrl . (strpos($pageUrl, '?') === false ? '?' : '&') . $queryString;
                                            }
                                            @endphp
                                            <a class="page-link" href="{{ $pageUrl }}">Last</a>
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
<script>
    document.getElementById('clearBtn').addEventListener('click', function() {
        window.location.href = "{{ route('order_hotels') }}";
    });
</script>


{{-- แจ้งเตือน --}}
<script>
function cancelBooking(id) {
    Swal.fire({
        title: 'ยืนยันการยกเลิก?',
        text: "คุณต้องการยกเลิกการจองใช่หรือไม่?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ใช่, ยกเลิก',
        cancelButtonText: 'ไม่',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("cancel_booking", ":id") }}'.replace(':id', id),
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire('ยกเลิกแล้ว!', '', 'success').then(() => {
                        location.reload();
                    });
                },
                error: function() {
                    Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถยกเลิกได้', 'error');
                }
            });
        }
    });
}
</script>


{{-- กรองข้อความ --}}
<script>
    function showFullText(button) {
        // ดึงข้อความจาก data-full-text
        const fullText = button.getAttribute('data-full-text');
        // กำหนดข้อความทั้งหมดไปที่ Modal
        document.getElementById('fullTextContent').innerText = fullText;
        // เปิด Modal
        const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
        detailModal.show();
    }
</script>
<script>
    function exportExcel() {
    // เก็บค่า id ที่ถูกติ๊กไว้
    const checkboxes = document.querySelectorAll('.itemCheckbox:checked');
    const selectedIds = Array.from(checkboxes).map(cb => cb.value);

    if (selectedIds.length === 0) {
        alert("กรุณาเลือกข้อมูลอย่างน้อย 1 แถว");
        return;
    }

    const baseUrl = `{{ route('order_hotel.exportExcel') }}`;
    const url = `${baseUrl}?ids=${selectedIds.join(',')}`;

    window.location.href = url;
}
</script>

<script>
    function toggleSelectAll(source) {
        const checkboxes = document.querySelectorAll('.itemCheckbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = source.checked;
        });
    }
</script>
<script>
    function submitDownloadPDF() {
        const selectedCheckboxes = document.querySelectorAll('.itemCheckbox:checked');
        if (selectedCheckboxes.length === 0) {
            alert('กรุณาเลือกอย่างน้อยหนึ่งรายการเพื่อดาวน์โหลด');
            return;
        }
        const selectedValues = [];
        selectedCheckboxes.forEach((checkbox) => {
            selectedValues.push(checkbox.value);
        });
        fetch('/order/exportReceipt', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    order_ids: selectedValues
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.blob();
            })
            .then(blob => {
                const url = window.URL.createObjectURL(new Blob([blob]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', 'Order_Receipts.zip'); // ชื่อไฟล์ ZIP ที่จะดาวน์โหลด
                document.body.appendChild(link);
                link.click();
                link.parentNode.removeChild(link);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('มีข้อผิดพลาดในการดาวน์โหลดไฟล์');
            });
    }
</script>
<script>
    function updateEndDate() {
        let startDate = document.getElementById("startdate").value;
        let endDate = document.getElementById("enddate");

        // กำหนดให้ End-Order ต้องไม่น้อยกว่า Start-Order
        endDate.min = startDate;

        // ถ้าวันที่ End-Order น้อยกว่าที่เลือกใน Start-Order ให้รีเซ็ตค่า
        if (endDate.value && endDate.value < startDate) {
            endDate.value = startDate;
        }
    }

    // ตรวจสอบเมื่อโหลดหน้าเว็บว่าต้องตั้งค่า min ของ End-Order หรือไม่
    document.addEventListener("DOMContentLoaded", function() {
        updateEndDate();
    });
</script>
<script>
    // Handle tracking number form submission
    document.addEventListener('DOMContentLoaded', function() {
        // ... (โค้ดส่วนบนสุดเหมือนเดิม) ...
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

            // ... (โค้ดส่วนการหา element และ character counter เหมือนเดิม) ...
            const orderId = form.getAttribute('data-order-id');
            const trackingInput = form.querySelector('.tracking-input');
            const characterCount = form.querySelector('.character-count');

            if (!orderId) {
                console.error(`Form ${index + 1} missing data-order-id`);
                return;
            }

            if (!trackingInput) {
                console.error(`Form ${index + 1} missing tracking input`);
                return;
            }

            if (characterCount) {
                const updateCharacterCount = () => {
                    const length = trackingInput.value.length;
                    characterCount.textContent = `${length}/50 ตัวอักษร`;
                    if (length < 3) {
                        characterCount.className = 'text-danger character-count';
                    } else if (length >= 3 && length <= 12) {
                        characterCount.className = 'text-success character-count';
                    } else {
                        characterCount.className = 'text-muted character-count';
                    }
                };
                updateCharacterCount();
                trackingInput.addEventListener('input', updateCharacterCount);
            }

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form submitted');

                const trackingNumber = trackingInput.value;

                console.log('Order ID:', orderId);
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
                            text: 'กำลังบันทึก Tracking Number และดำเนินการส่งอีเมล กรุณารอสักครู่', // เปลี่ยนข้อความแจ้ง
                            icon: 'info',
                            buttons: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                        });

                        // ส่ง AJAX request เพื่อ update tracking number
                        // Backend จะจัดการการส่งอีเมลเองหลังจากบันทึกสำเร็จ
                        const requestData = {
                            order_id: orderId,
                            tracking_number: trackingNumber,
                            _token: '{{ csrf_token() }}'
                        };

                        console.log('Sending request to update_tracking_number with data:', requestData);

                        axios.post('{{ route("update_tracking_number") }}', requestData)
                        .then(response => {
                            console.log('Response from update_tracking_number:', response);
                            if (response.data.success) {
                                Swal.fire({
                                    title: 'สำเร็จ',
                                    html: `
                                        <p>บันทึก tracking number เรียบร้อยแล้ว</p>
                                        <p>${response.data.message}</p> <div class="alert alert-success">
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
