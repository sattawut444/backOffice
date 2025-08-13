@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')
@section('css')
<style>
    .popup {
        position: fixed;
        z-index: 1;
        padding-top: 100px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgb(0, 0, 0);
        background-color: rgba(0, 0, 0, 0.4);
    }

    .popup-content {
        display: flex;
        flex-direction: column;
        /* Stack children vertically */
        align-items: center;
        /* Center children horizontally, affects all children except those positioned absolutely */
        justify-content: center;
        /* Center children vertically */
        position: relative;
        /* Allows absolute positioning relative to this container */
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 30%;
        /* Adjust based on your preference */
    }

    .btn+.btn {
        margin-top: 10px;
        /* Adds space between buttons if they are stacked */
    }

    .close-btn {
        position: absolute;
        top: 0;
        right: 0;
        font-size: 24px;
        /* Adjust size as needed */
        cursor: pointer;
    }

    .close-btn:hover,
    .close-btn:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    .modal-body {
        max-height: 50vh;
        /* จำกัดความสูงของ Modal */
        overflow-y: auto;
        /* เพิ่มการเลื่อนในแนวตั้ง */
        overflow-x: hidden;
        /* ซ่อนการเลื่อนในแนวนอน */
        white-space: normal;
        /* อนุญาตให้ขึ้นบรรทัดใหม่ได้ */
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
                        <h4 class="card-title mb-0">คูปองที่ใช้งานระบบทั้งหมด</h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <form id="form_search" action="{{ route('dashboard_coupon') }}" method="GET">
                        @csrf
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center search-container ms-auto">
                                <input type="text" class="form-control me-2" name="search" placeholder="ค้นหา..."
                                    value="{{ $search }}" style="flex-grow: 1;">
                                <select name="search2" class="form-control me-2">
                                    <option value="">ประเภทคูปอง...</option>
                                    <option value="1">Coupon</option>
                                    <option value="2">Special Coupon</option>
                                </select>
                                <button type="submit" class="btn btn-primary me-2">ค้นหา</button>
                                <button type="button" id="clearBtn" class="btn btn-light me-2 mt-0">ล้าง</button>
                            </div>
                        </div>
                    </form>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <a class="icon" href="{{ route('add_coupon') }}"></a><a class="btn btn-primary btn-sm "
                            href="{{ route('add_coupon') }}"><i class="icon-plus"></i> Add</a>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>รหัสคูปอง</th>
                                    <th>ประเภทส่วนลด</th>
                                    <th>มูลค่าส่วนลด</th>
                                    <th>มูลค่าส่วนลดสูงสุด</th>
                                    <th>คูปองทั้งหมด</th>
                                    <th>คูปองที่เก็บไป</th>
                                    <th>คูปองที่ใช้ไปเเล้ว</th>
                                    <th>คูปองที่เหลือ</th>
                                    <th>วัน - เวลา เริ่มต้นใช่คูปอง</th>
                                    <th>วัน - เวลา สิ้นสุดใช่คูปอง</th>
                                    <th>สินค้า</th>
                                    <th>สินค้าไม่รวมรายการ</th>
                                    <th>รายละเอียด</th>
                                    <th>วันที่สร้าง</th>
                                    <th>QRcode</th>
                                    <th>ประเภทคูปอง</th>
                                    <th>สถานะคูปอง</th>
                                    <th>สถานะคูปองหน้า Home</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($coupons as $item)
                                <tr>
                                    <td>{{ $coupons->firstItem() + $loop->index }}</td>
                                    <td>{{ $item->coupon_name }}</td>
                                    <td>{{ $DiscountType->firstWhere('id', $item->discount_type)->name ?? 'ไม่พบข้อมูล' }}</td>
                                    <td>{{ $item->discount_amount }}</td>
                                    <td>{{ $item->max_discount }}</td>
                                    <td>{{ $item->limit_per_coupon }}</td>
                                    <td>{{ $sum = $item->limit_per_coupon - $item->remaining_coupons }}</td>
                                    <td>{{ $GlobalModel->couponusedcount($item->coupons_id) }}</td>
                                    <td>{{ $item->remaining_coupons }}</td>
                                    <td>{{ (new DateTime($item->coupon_start_date))->format('d/m/Y') }}
                                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $item->coupon_start_time)->format('H:i') }}
                                    </td>
                                    <td>{{ (new DateTime($item->coupon_end_date))->format('d/m/Y') }}
                                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $item->coupon_end_time)->format('H:i') }}
                                    </td>
                                    <td>{!! nl2br(e($GlobalModel->get_code_for_coupons_products($item->coupons_id))) !!}</td>
                                    <td>{!! nl2br(e($GlobalModel->get_code_for_coupons_products_no($item->coupons_id))) !!}</td>
                                    <td>
                                        {{ Str::limit($item->detail, 50) }}
                                        @if(!empty($item->detail))
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#detailModal{{ $coupons->firstItem() + $loop->index }}">ดูเพิ่มเติม</a>
                                        @endif

                                        <!-- Modal -->
                                        @if(!empty($item->detail))
                                        <div class="modal fade" id="detailModal{{ $coupons->firstItem() + $loop->index }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">รายละเอียด</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ $item->detail }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </td>
                                    <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                    <td><a href="{{ route('getQrCodeCoupon', ['id' => $item->coupons_id]) }}">Link</a></td>
                                    <td>
                                        @if($item->special_coupon == 2)
                                        Special Coupon
                                        @elseif($item->special_coupon == 1)
                                        Coupon
                                        @endif
                                    </td>
                                    <td>
                                        <button
                                            class="btn btn-pill {{ $item->status == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}"
                                            onclick="togglePopup('{{ $item->coupons_id }}')">
                                            {{ $item->status == 1 ? 'Online' : 'Offline' }}
                                        </button>
                                    </td>
                                    <td>
                                        <button
                                            class="btn btn-pill {{ $item->status_to_home == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}"
                                            onclick="togglePopupHome('{{ $item->coupons_id }}')">
                                            {{ $item->status_to_home == 1 ? 'Online' : 'Offline' }}
                                        </button>
                                    </td>
                                    <td>
                                        <a class="icon"
                                            href="{{ route('edit_coupon', ['id' => $item->coupons_id]) }}"></a>
                                        <a class="btn btn-primary btn-sm"
                                            href="{{ route('edit_coupon', ['id' => $item->coupons_id]) }}">
                                            <i class="fa fa-pencil"></i> Edit</a>
                                        <a class="icon"
                                            href="{{ route('edit_coupon', ['id' => $item->coupons_id]) }}"></a>

                                        <button class="btn btn-danger btn-sm deleteCoupon"
                                            data-coupons-id="{{ $item->coupons_id }}"
                                            onclick="confirmDelete('{{ $item->coupons_id }}')">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Popup Structure Outside the Loop -->
                    <div id="statusPopup" class="popup" style="display:none;">
                        <div class="popup-content">
                            <span class="close-btn" onclick="togglePopup()">&times;</span>
                            <br>
                            <h1>สถานะคูปอง</h1>
                            <br>

                            <div class="row" id="statusButtonsContainer"></div>

                        </div>
                    </div>

                    <div id="statusHome" class="popup" style="display:none;">
                        <div class="popup-content">
                            <span class="close-btn" onclick="togglePopupHome()">&times;</span>
                            <br>
                            <h1>สถานะคูปองหน้า Home</h1>
                            <br>

                            <div class="row" id="statusButtonsContainerHome"></div>

                        </div>
                    </div>

                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- Previous Page Link -->
                                @if ($coupons->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Previous</span>
                                </li>
                                @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $coupons->previousPageUrl() }}"
                                        tabindex="-1">Previous</a>
                                </li>
                                @endif

                                <!-- Pagination Elements -->
                                @for ($i = 1; $i <= $coupons->lastPage(); $i++)
                                    <li class="page-item {{ $coupons->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link"
                                            href="{{ $coupons->url($i) }}">{{ $i }}</a>
                                    </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($coupons->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $coupons->nextPageUrl() }}">Next</a>
                                    </li>
                                    @else
                                    <li class="page-item disabled">
                                        <span class="page-link">Next</span>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('clearBtn').addEventListener('click', function() {
        window.location.href = "{{ route('dashboard_coupon') }}";
    });
</script>

<script>
    function togglePopup(productId = null) {
        console.log("kkkkkkkkk")
        var popup = document.getElementById("statusPopup");
        var container = document.getElementById("statusButtonsContainer");
        // Clear previous buttons
        container.innerHTML = '';

        if (productId !== null) {
            // Add dynamic buttons for the specific product
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-success-gradien" onclick="setStatus(${productId}, 'Online')">Online</button></div>`;
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-danger-gradien" onclick="setStatus(${productId}, 'Offline')">Offline</button></div>`;
        }

        popup.style.display = popup.style.display === "block" ? "none" : "block";
    }

    function togglePopupHome(productId = null) {
        console.log("productId", productId)
        var popup = document.getElementById("statusHome");
        var container = document.getElementById("statusButtonsContainerHome");
        // Clear previous buttons
        container.innerHTML = '';

        if (productId !== null) {
            // Add dynamic buttons for the specific product
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-success-gradien" onclick="setStatusHome(${productId}, 'Online')">Online</button></div>`;
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-danger-gradien" onclick="setStatusHome(${productId}, 'Offline')">Offline</button></div>`;
        }

        popup.style.display = popup.style.display === "block" ? "none" : "block";
    }

    function setStatus(productId, status) {
        // Define the URL to which you want to send the POST request.
        const url = "{{ route('post_update_coupons_status') }}";

        // Prepare the data to be sent.
        const data = {
            productId: productId,
            status: status,
            // Include CSRF token if your Laravel setup requires it for POST requests
            _token: "{{ csrf_token() }}"
        };

        // Make the POST request using Axios.
        axios.post(url, data)
            .then(function(response) {
                // Handle success
                console.log(response.data);
                window.location.reload();
                // Optionally, you could refresh parts of your page or display a success message here.
                togglePopup(); // Close the popup after successful operation
            })
            .catch(function(error) {
                // Handle error
                console.error('Error updating status:', error);
                // Optionally, display an error message to the user.
            });
    }

    function setStatusHome(productId, status) {
        // Define the URL to which you want to send the POST request.
        const url = "{{ route('post_update_coupons_status_home') }}";

        // Prepare the data to be sent.
        const data = {
            productId: productId,
            status: status,
            // Include CSRF token if your Laravel setup requires it for POST requests
            _token: "{{ csrf_token() }}"
        };

        // Make the POST request using Axios.
        axios.post(url, data)
            .then(function(response) {
                // Handle success
                console.log(response.data);
                window.location.reload();
                // Optionally, you could refresh parts of your page or display a success message here.
                togglePopup(); // Close the popup after successful operation
            })
            .catch(function(error) {
                // Handle error
                console.error('Error updating status:', error);
                // Optionally, display an error message to the user.
            });
    }
</script>
<script>
    function confirmDelete() {
        const deleteButtons = document.querySelectorAll('.deleteCoupon');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                const coupons_id = button.getAttribute('data-coupons-id');

                // ใช้ SweetAlert แทน confirm
                Swal.fire({
                    title: 'คุณแน่ใจหรือว่าต้องการลบ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // ลบข้อมูลโดยใช้ URL ที่คุณกำหนดdelete_coupon
                        const url = `{{ route('delete_coupon', ['id' => ':coupons_id']) }}`.replace(':coupons_id', coupons_id);

                        // เพิ่ม CSRF Token เพื่อให้การทำงานกับ Laravel ถูกต้อง
                        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                        // ส่งคำขอ DELETE ไปยังเซิร์ฟเวอร์
                        axios.post(url)
                        // axios.delete(url)
                            .then(response => {
                                Swal.fire({
                                    title: response.data.message,
                                    icon: 'success',
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    location.reload(); // รีโหลดหน้าหลังจากลบเสร็จ
                                });
                            })
                            .catch(error => {
                                // จัดการข้อผิดพลาด
                                Swal.fire({
                                    title: 'เกิดข้อผิดพลาด',
                                    text: error.response?.data?.message || 'ไม่สามารถลบข้อมูลได้',
                                    icon: 'error',
                                    showConfirmButton: true,
                                    confirmButtonText: 'ตกลง'
                                });
                            });
                    }
                });
            });
        });
    }
</script>



@endsection
