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
                            <h4 class="card-title mb-0">รายการ Order สินค้าที่รอการอนุมัติทั้งหมด</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <form id="form_search" action="{{ route('order_dashboard') }}" method="GET" class="w-100">
                                @csrf
                                <div class="row align-items-center w-100">

                                    <div class="col ml-auto"></div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-primary" onclick="submitDownload()">ดาวน์โหลดใบเสร็จ</button>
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
                            </form>
                        </div>

                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th style="position: sticky; left: 0; background-color: white; z-index: 2; width: 50px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">
                                            <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)">
                                            <label for="selectAll">All</label>
                                        </th>
                                        <th style="position: sticky; left: 50px; background-color: white; z-index: 2; width: 50px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">No.</th>
                                        <th style="position: sticky; left: 100px; background-color: white; z-index: 2; width: 150px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">รหัสใบสั่งซื้อ</th>
                                        <th>ชื่อผู้สั่งซื้อ</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>วันที่สั่งซื้อ</th>
                                        <th>เวลาสั่งซื้อ</th>
                                        <th>ที่อยู่</th>
                                        <th>ใบเสร็จ</th>
                                        <th>ใบเสร็จ VAT</th>
                                        <th>ใบสั่งซื้อ</th>
                                        <th>ยอดซื้อ</th>
                                        <th>วิธีชำระ</th>
                                        <th>ยืนยันการชำระเงินด้วยเงิดสด</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($order as $item)
                                        <tr>
                                            <td style="position: sticky; left: 0; background-color: white; z-index: 2; width: 50px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">
                                                <input type="checkbox" class="itemCheckbox" name="order_ids[]" value="{{ $item->order_id }}">
                                            </td>
                                            <td style="position: sticky; left: 50px; background-color: white; z-index: 2; width: 50px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">
                                                {{ $order->firstItem() + $loop->index }}
                                            </td>
                                            <td style="position: sticky; left: 100px; background-color: white; z-index: 2; width: 150px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">
                                                <a href="{{ route('order_dashboard_traveler', ['id' => $item->order_id]) }}" target="_blank">
                                                    {{ $item->number_order }}
                                                </a>
                                            </td>

                                            <td class="text-truncate" style="max-width: 600px;">
                                                {{ $GlobalModel->get_prefix($item->prefix) }} {{ $item->firstname }}
                                                {{ $item->lastname }}
                                            </td>
                                            <td class="email-cell" data-order-id="{{ $item->order_id }}"
                                                data-email="{{ $item->email }}">{{ $item->email }}</td>
                                            <td>{{ $item->phone_number }}</td>
                                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                            <td>{{ $item->created_at->format('H:i') }} น.</td>
                                            <td style="max-width: 500px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                {{ \Illuminate\Support\Str::limit($GlobalModel->get_address_order($item->order_id), 45, '...') }}
                                                @php
                                                    $address = $GlobalModel->get_address_order($item->order_id);
                                                @endphp
                                                @if (mb_strlen($address) > 45)
                                                    <button type="button" class="btn btn-link" onclick="showFullText('{{ addslashes($address) }}')">ดูเพิ่มเติม</button>
                                                @endif
                                            </td>
                                            @php
                                                $url = Str::replaceFirst('fileall/', '', $item->url_receipt_no_vat);
                                                $urlVat = Str::replaceFirst('fileall/', '', $item->url_receipt_vat);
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
                                                    <a href="{{ config('app.file_api_url') }}/fileApi/{{ $urlVat }}" target="_blank">Link</a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td><a href="{{ config('app.file_api_url') }}/api/order/orderpdf/{{ $item->number_order }}" target="_blank">Link</a></td>
                                            <td>{{ number_format($item->sum_price, 2) }}</td>
                                            @if ($item->channel_code === 'CC')
                                                <td>บัตรเครดิต</td>
                                            @elseif($item->channel_code === 'MobileBanking')
                                                <td>MobileBanking</td>
                                            @elseif($item->channel_code === 'Cash')
                                                <td>เงินสด</td>
                                            @elseif($item->channel_code === 'QR'|| $item->channel_code === 'PPQR')
                                                <td>QR Code</td>
                                            @else
                                                <td>-</td>
                                            @endif
                                            @if ($item->channel_code === 'Cash' && $item->status === 0)
                                                <td>
                                                    <button class="btn btn-success btn-sm"
                                                        onclick="get_cash({{ $item->order_id }})">ยืนยันการชำระเงินสด</button>
                                                </td>
                                            @else
                                                <td style="text-align: center; vertical-align: middle;">-</td>
                                            @endif
                                            <td>
                                                <button class="btn btn-primary btn-sm"
                                                    onclick="get_order({{ $item->order_id }})">ยืนยันคำสั่งซื้อ</button>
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
                                        <div class="modal-body" id="fullTextContent" style="max-height: 400px; overflow-y: auto;">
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
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $order->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $order->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($order->currentPage() < $order->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order->nextPageUrl() }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($order->currentPage() != $order->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order->url($order->lastPage()) }}">Last</a>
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

    <!-- Edit Email Modal -->
    <div class="modal fade" id="editEmailModal" tabindex="-1" role="dialog" aria-labelledby="editEmailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editEmailModalLabel">แก้ไข Email</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editEmailForm">
                        @csrf
                        <input type="hidden" name="order_id" id="editOrderId">
                        <div class="form-group">
                            <label for="editEmail">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">บันทึก</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="{{ asset('assets/js/sweet-alert/sweetalert.min.js') }}"></script>

    {{-- กรองข้อความ --}}
    <script>
        function showFullText(fullText) {
                // กำหนดข้อความทั้งหมดไปที่ Modal
                document.getElementById('fullTextContent').innerText = fullText;
                // เปิด Modal
                var detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
                detailModal.show();
            }
    </script>

    <script>
        document.getElementById('clearBtn').addEventListener('click', function() {
            window.location.href = "{{ route('order_dashboard') }}";
        });

        document.addEventListener('DOMContentLoaded', function() {
            const editEmailModal = new bootstrap.Modal(document.getElementById('editEmailModal'));
            const editEmailForm = document.getElementById('editEmailForm');

            document.querySelectorAll('td.email-cell').forEach(cell => {
                cell.addEventListener('click', function() {
                    const orderId = this.dataset.orderId;
                    const email = this.dataset.email;

                    document.getElementById('editOrderId').value = orderId;
                    document.getElementById('editEmail').value = email;

                    editEmailModal.show();
                });
            });

            editEmailForm.addEventListener('submit', function(event) {
                event.preventDefault();

                swal({
                        title: "ยืนยันการแก้ไข Email?",
                        text: "คุณแน่ใจหรือไม่ว่าต้องการแก้ไข Email นี้?",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willConfirm) => {
                        if (willConfirm) {
                            const formData = new FormData(editEmailForm);
                            const orderId = formData.get('order_id');

                            swal({
                                title: "กำลังโหลด...",
                                text: "กรุณารอสักครู่",
                                icon: "info",
                                buttons: false,
                                closeOnClickOutside: false,
                                closeOnEsc: false,
                            });

                            axios.post('{{ route('update_order_email') }}', formData)
                                .then(function(response) {
                                    swal("อัพเดต Email สำเร็จ!", {
                                        icon: "success",
                                    });
                                    editEmailModal.hide();
                                    setTimeout(() => {
                                        location
                                    .reload(); // Reload the page after a certain delay
                                    }, 2000);
                                })
                                .catch(function(error) {
                                    swal("เกิดข้อผิดพลาดในการอัพเดต Email!", {
                                        icon: "error",
                                    });
                                });
                        }
                    });
            });
        });

        function get_cash(order_id) {
            swal({
                    title: "ยืนยันการชำระเงินสด?",
                    text: "คุณแน่ใจหรือไม่ว่าต้องการยืนยันการชำระเงิน คำสั่งซื้อหมายเลข " + order_id + "?",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willConfirm) => {
                    if (willConfirm) {
                        swal({
                            title: "กำลังโหลด...",
                            text: "กรุณารอสักครู่",
                            icon: "info",
                            buttons: false,
                            closeOnClickOutside: false,
                            closeOnEsc: false,
                        });

                        axios.post('{{ route('get_order') }}', {
                                order_id: order_id
                            })
                            .then(function(response) {
                                swal("ยืนยันการชำระเงินเรียบร้อย!", {
                                    icon: "success",
                                });
                                setTimeout(() => {
                                    location.reload(); // Reload the page after a certain delay
                                }, 2000);
                                // Optionally, you can reload the page or update the UI
                            })
                            .catch(function(error) {
                                swal("เกิดข้อผิดพลาดในการยืนยันการชำระเงิน!", {
                                    icon: "error",
                                });
                            });
                    }
                });
        }
        function get_order(order_id) {
            swal({
                    title: "ยืนยันคำสั่งซื้อ?",
                    text: "คุณแน่ใจหรือไม่ว่าต้องการยืนยันคำสั่งซื้อหมายเลข " + order_id + "?",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willConfirm) => {
                    if (willConfirm) {
                        swal({
                            title: "กำลังโหลด...",
                            text: "กรุณารอสักครู่",
                            icon: "info",
                            buttons: false,
                            closeOnClickOutside: false,
                            closeOnEsc: false,
                        });

                        axios.post('{{ route('get_order') }}', {
                                order_id: order_id
                            })
                            .then(function(response) {
                                swal("ยืนยันคำสั่งซื้อเรียบร้อย!", {
                                    icon: "success",
                                });
                                setTimeout(() => {
                                    location.reload(); // Reload the page after a certain delay
                                }, 2000);
                                // Optionally, you can reload the page or update the UI
                            })
                            .catch(function(error) {
                                swal("เกิดข้อผิดพลาดในการยืนยันคำสั่งซื้อ!", {
                                    icon: "error",
                                });
                            });
                    }
                });
        }
        function toggleSelectAll(source) {
            const checkboxes = document.querySelectorAll('.itemCheckbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = source.checked;
            });
        }
        // function submitDownload() {
        //     const selectedCheckboxes = document.querySelectorAll('.itemCheckbox:checked');
        //     if (selectedCheckboxes.length === 0) {
        //         alert('กรุณาเลือกอย่างน้อยหนึ่งรายการเพื่อดาวน์โหลด');
        //         return;
        //     }
        //     // เก็บค่า value ของ checkbox ที่เลือกทั้งหมดในอาร์เรย์
        //     const selectedValues = [];
        //     selectedCheckboxes.forEach((checkbox) => {
        //         selectedValues.push(checkbox.value);
        //     });
        //     console.log("Selected Values Array:", selectedValues);
        //     // ส่งฟอร์มหรือใช้อาร์เรย์ selectedValues ต่อในที่ต้องการ
        //     document.getElementById('downloadForm').submit();
        // }
        function submitDownload() {
    const selectedCheckboxes = document.querySelectorAll('.itemCheckbox:checked');
    if (selectedCheckboxes.length === 0) {
        alert('กรุณาเลือกอย่างน้อยหนึ่งรายการเพื่อดาวน์โหลด');
        return;
    }

    const selectedValues = [];
    selectedCheckboxes.forEach((checkbox) => {
        selectedValues.push(checkbox.value);
    });

    fetch('/api/download_order_voucher', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ order_ids: selectedValues })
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
@endsection
