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
                        <h4 class="card-title mb-0">รายการ Order ทั้งหมด</h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <form id="form_search" action="{{ route('order_dashboard_all') }}" method="GET" class="w-100">
                            @csrf
                            <div class="row align-items-center w-100">
                                <div class="col ml-auto"></div>
                                <div class="col-auto">
                                    <a class="btn btn-light d-flex align-items-center justify-content-center"
                                        style="min-height: 37.6px; padding: 0 10px;"
                                        href="{{ route('order_dashboard_all', ['status_eticket' => 1]) }}">
                                        E-Ticket
                                    </a>
                                </div>
                                <div class="col-auto">
                                    <a class="btn btn-light d-flex align-items-center justify-content-center"
                                        style="min-height: 37.6px; padding: 0 10px;"
                                        href="{{ route('order_dashboard_all', ['status_voucher' => 1]) }}">
                                        Vocher
                                    </a>
                                </div>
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
                                <div class="me-3">
                                    <label for="status_1" class="form-label">Status:</label>
                                    <select class="form-control" id="status_1" name="status_true" onchange="document.getElementById('form_search').submit()">
                                        <option value="" {{ request('status_true') === null ? 'selected' : '' }}>-- เลือกสถานะ --</option>
                                        <option value=0 {{ request('status_true') === "0" ? 'selected' : '' }}>ยังไม่ได้ชำระ</option>
                                        <option value=1 {{ request('status_true') === "1" ? 'selected' : '' }}>ชำระสินค้าแล้ว</option>
                                        <option value=2 {{ request('status_true') === "2" ? 'selected' : '' }}>ยืนยันคำสั่งซื้อ</option>
                                        <option value=3 {{ request('status_true') === "3" ? 'selected' : '' }}>ซื้อสินค้าสำเร็จ</option>
                                        <option value=4 {{ request('status_true') === "4" ? 'selected' : '' }}>สร้างใบเสร็จสำเร็จ</option>
                                        <option value=5 {{ request('status_true') === "5" ? 'selected' : '' }}>รอส่งเลข Tracking</option>
                                        <option value=6 {{ request('status_true') === "6" ? 'selected' : '' }}>ส่งสินค้าสำเร็จ</option>
                                    </select>
                                </div>
                                <div class="me-3">
                                    <label for="status_1" class="form-label">Partner In Order:</label>
                                    <select class="form-control" id="partner_name" name="partner_name" onchange="document.getElementById('form_search').submit()">
                                        <option value="" {{ request('partner_name') === null ? 'selected' : '' }}>-- เลือก Partner --</option>
                                        <option value="customize" {{ request('partner_name') === "customize" ? 'selected' : '' }}>customize</option>
                                        <option value="linktivity" {{ request('partner_name') === "linktivity" ? 'selected' : '' }}>linktivity</option>
                                        <option value="nta" {{ request('partner_name') === "nta" ? 'selected' : '' }}>nta</option>
                                        <option value="vacay" {{ request('partner_name') === "vacay" ? 'selected' : '' }}>vacay</option>
                                        <option value="comboJTR" {{ request('partner_name') === "comboJTR" ? 'selected' : '' }}>comboJTR</option>
                                        <option value="airalo" {{ request('partner_name') === "airalo" ? 'selected' : '' }}>airalo</option>
                                        <option value="jtr" {{ request('partner_name') === "jtr" ? 'selected' : '' }}>jtr</option>
                                        <option value="hotel_hokuto" {{ request('partner_name') === "hotel_hokuto" ? 'selected' : '' }}>hotel hokuto</option>
                                        <option value="attraction" {{ request('partner_name') === "attraction" ? 'selected' : '' }}>attraction</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="col-auto d-flex align-items-center"><br>
                            <button type="button" class="btn btn-success me-3" onclick="exportExcel()">Export Excel</button>
                            <button type="button" class="btn btn-secondary me-3" onclick="submitDownloadPDF()">Download Receipt</button>
                            <button type="button" class="btn btn-warning" onclick="SendMailInstallment()">Send Mail (ใบเสร็จมัดจำ)</button>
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
                                        รหัสใบสั่งซื้อ</th>
                                    <th>ชื่อผู้สั่งซื้อ</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>วันที่สั่งซื้อ</th>
                                    <th>เวลาสั่งซื้อ</th>
                                    <th>ที่อยู่</th>
                                    <th>ยอดซื้อ</th>
                                    <th>วิธีชำระ</th>
                                    <th>ใบเสร็จ</th>
                                    <th>ใบเสร็จ VAT</th>
                                    <th>ใบเสร็จ ชำระเงินส่วนที่เหลือ</th>
                                    <th>ใบสั่งซื้อ</th>
                                    <th>Tracking Number</th>
                                    <th>สถานะ</th>
                                    <th>รูปแบบการชำระเงิน</th>
                                    <th>สถานะการส่งเมล</th>
                                    <th>สถานะการส่งเมล Limon/Custom</th>
                                    <th>แก้ไขข้อมูล</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order as $item)
                                <tr>
                                    <td style="position: sticky; left: 0; background-color: white; z-index: 11; text-align: center; width: 60px;">
                                        <input type="checkbox" class="itemCheckbox" name="order_ids[]" value="{{ $item->order_id }}">
                                    </td>
                                    <td style="position: sticky; left: 65px; background-color: white; z-index: 10; width: 100px;">
                                        {{ $order->firstItem() + $loop->index }}
                                    </td>
                                    <td style="position: sticky; left: 112px; background-color: white; z-index: 9; width: 150px;">
                                        <a href="{{ route('order_dashboard_traveler_all', ['id' => $item->order_id]) }}"
                                            target="_blank">
                                            {{ $item->number_order }} </a>
                                    </td>
                                    <td class="text-truncate" style="max-width: 600px;">
                                        {{ $GlobalModel->get_prefix($item->prefix) }}
                                        {{ $item->firstname }} {{ $item->lastname }}
                                    </td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->phone_number }}</td>
                                    <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                    <td>{{ $item->created_at->format('H:i') }} น.</td>
                                    <td style="max-width: 500px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ \Illuminate\Support\Str::limit($GlobalModel->get_address_order($item->order_id), 45, '...') }}
                                        @php
                                        $address = $GlobalModel->get_address_order($item->order_id);
                                        @endphp
                                        @if (mb_strlen($address) > 45)
                                        <button type="button" class="btn btn-link"
                                            data-full-text="{{ htmlspecialchars($address) }}"
                                            onclick="showFullText(this)">ดูเพิ่มเติม</button>
                                        @endif
                                    </td>

                                    <td>{{ number_format($item->sum_price, 2) }}</td>
                                    @if ($item->channel_code === 'CC')
                                    <td>บัตรเครดิต</td>
                                    @elseif($item->channel_code === 'MobileBanking')
                                    <td>MobileBanking</td>
                                    @elseif($item->channel_code === 'QR' || $item->channel_code === 'PPQR')
                                    <td>QR Code</td>
                                    @else
                                    <td>-</td>
                                    @endif
                                    @php
                                    $url = Str::replaceFirst('fileall/', '', $item->url_receipt_no_vat);
                                    $urlVat = Str::replaceFirst('fileall/', '', $item->url_receipt_vat);
                                    $urlInstallment = Str::replaceFirst('fileall/', '', $item->url_receipt_Installment_vat);
                                    @endphp

                                    <td style="text-align: center; vertical-align: middle;">
                                        @if ($url)
                                        <a href="{{ config('app.file_api_url') }}/fileApi/{{ $url }}" target="_blank">Link</a>
                                        @else
                                        -
                                        @endif
                                    </td>

                                    <td style="text-align: center; vertical-align: middle;">
                                        @if ($urlVat)
                                        <a href="{{ config('app.file_api_url') }}/fileApi/{{ $urlVat }}"
                                            target="_blank">Link</a>
                                        @else
                                        -
                                        @endif
                                    </td>

                                    <td style="text-align: center; vertical-align: middle;">
                                        @if ($urlInstallment)
                                        <a href="{{ config('app.file_api_url') }}/fileApi/{{ $urlInstallment }}"
                                            target="_blank">Link</a>
                                        @else
                                        -
                                        @endif
                                    </td>
    
                                    <td><a href="{{ config('app.file_api_url') }}/api/order/orderpdf/{{ $item->number_order }}"
                                            target="_blank">Link</a></td>

                                            <td style="min-width: 200px;">
                                                <form class="tracking-form" data-order-id="{{ $item->order_id }}">
                                                    @csrf
                                                    <div class="d-block gap-2">
                                                        <input type="text" name="tracking_number" class="form-control tracking-input mb-2" value="{{ $item->tracking_number }}" placeholder="ใส่ tracking number (อย่างน้อย 3 ตัว)" style="min-width: 180px;" maxlength="50" autocomplete="off">
                                                        <small class="text-muted character-count">0/50 ตัวอักษร</small>
                                                        <button type="submit" class="btn btn-primary btn-sm">บันทึก</button>
                                                    </div>
                                                </form>
                                            </td>

                                    <td>{!! $GlobalModel->get_status_text(
                                        $item->status,
                                        $item->status_mail,
                                        $item->status_voucher,
                                        $item->count_voucher_sendmail,
                                        ) !!}
                                    </td>

                                    <td>
                                        @if ($item->Installment_payment === 1)
                                            <span class="text-success fw-bold">ชำระแบบมัดจำ</span>
                                        @else
                                            <span class="text-success fw-bold">ชำระแบบเต็มจำนวน</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($item->status_mail === 1)
                                            <span class="text-success fw-bold">ส่งเมลสำเร็จ</span>
                                        @elseif($item->status_mail === 0 && $item->status === 4)
                                            <span class="text-warning fw-bold">กำลังส่งเมล</span>
                                        @else
                                            <span class="text-danger fw-bold">ยังไม่ได้ส่งเมล</span>
                                        @endif
                                    </td>
                                    

                                    @if($item->has_customize_ticket)
                                        @if($item->status_mail_custom >= 1)
                                            <td><span class="text-success fw-bold">ส่งเมลสำเร็จ</span></td>
                                        @else
                                            <td><span class="text-danger fw-bold">ยังไม่ได้ส่งเมล</span></td>
                                        @endif
                                    @else
                                        <td>-</td>
                                    @endif
                                    
                                    <td>
                                        <a href="{{ route('editOrder', ['id' => $item->order_id]) }}"
                                            class="btn btn-primary btn-sm rounded-pill">
                                            <i class="fa fa-pencil">Edit</i>
                                        </a>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Modal สำหรับแสดงข้อความทั้งหมด -->

                        <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailModalLabel">รายละเอียดทั้งหมด</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" id="fullTextContent"
                                        style="max-height: 450px; overflow-y: auto;">
                                        <!-- เนื้อหาจะถูกเติมจาก JavaScript -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- First Page Link -->
                                @if ($order->currentPage() != 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $order->url(1) }}">First</a>
                                </li>
                                @endif

                                <!-- Previous Page Link -->
                                @if ($order->currentPage() > 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $order->previousPageUrl() }}"
                                        tabindex="-1">Previous</a>
                                </li>
                                @endif

                                <!-- Pagination Elements -->
                                @php
                                // Calculate the range of pages to show
                                $start = max($order->currentPage() - 1, 1);
                                $end = min($order->currentPage() + 1, $order->lastPage());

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
                                    <li class="page-item {{ $order->currentPage() === $i ? 'active' : '' }}">
                                    @php
                                    $pageUrl = $order->url($i);
                                    if($queryString){
                                    $pageUrl = $pageUrl . (strpos($pageUrl, '?') === false ? '?' : '&') . $queryString;
                                    }
                                    @endphp
                                    <a class="page-link" href="{{ $pageUrl }}">{{ $i }}</a>
                                    </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($order->currentPage() < $order->lastPage())
                                        <li class="page-item">
                                            @php
                                            $pageUrl = $order->nextPageUrl();
                                            if($queryString){
                                            $pageUrl = $pageUrl . (strpos($pageUrl, '?') === false ? '?' : '&') . $queryString;
                                            }
                                            @endphp
                                            <a class="page-link" href="{{ $pageUrl }}">Next</a>
                                        </li>
                                        @endif

                                        <!-- Last Page Link -->
                                        @if ($order->currentPage() != $order->lastPage())
                                        <li class="page-item">
                                            @php
                                            $pageUrl = $order->url($order->lastPage());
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
        window.location.href = "{{ route('order_dashboard_all') }}";
    });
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
        // ใส่ URL สำหรับเรียกใช้ฟังก์ชันใน Backend หรือประมวลผลข้อมูลในหน้าเว็บz
        const startdate = document.getElementById('startdate').value;
        const enddate = document.getElementById('enddate').value;
        const status = document.getElementById('status_1').value;
        const url = `/order/exportExcel?start_date=${startdate}&end_date=${enddate}&status=${status}`;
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
    function SendMailInstallment() {
        const selectedCheckboxes = document.querySelectorAll('.itemCheckbox:checked');
        if (selectedCheckboxes.length === 0) {
            alert('กรุณาเลือกอย่างน้อยหนึ่งรายการเพื่อส่งเมล');
            return;
        }
        const selectedValues = [];
        selectedCheckboxes.forEach((checkbox) => {
            selectedValues.push(checkbox.value);
        });
        const NOOXS_API = "{{ env('NOOXS_API') }}";
        for(const i of selectedValues){
        Swal.fire({
        title: 'ยืนยันการส่งเมล?',
        text: "คุณต้องการส่งเมลพร้อมใบเสร็จงวดที่สองใช่หรือไม่?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ใช่',
        cancelButtonText: 'ไม่',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `${NOOXS_API}/api/order/sendmail_installment`,
                    type: 'POST',
                    data: {
                        body: i // ส่ง array ของ order_id ที่เลือกไปใน request
                    },
                    success: function(response) {
                        console.log('success:',response);
                        // แสดงผลลัพธ์หลังจากส่งอีเมลสำเร็จ
                        Swal.fire('คุณได้ส่งอีเมลพร้อมใบเสร็จเรียบร้อยแล้ว', 'success').then(() => {
                            location.reload();
                        });
                    },
                    error: function() {
                        console.log('error: ',response);
                        Swal.fire('เกิดข้อผิดพลาด', 'ไม่สามารถส่งเมลได้', 'error');
                    }
                });
            }
        });
    }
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
