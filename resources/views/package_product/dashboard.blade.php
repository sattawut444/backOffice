@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')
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
</style>
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">รายการ แพ็คเกจสินค้า</h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header d-flex justify-content-between align-items-center">
                    <form id="form_search" action="{{ route('package_product_dashboard') }}" method="GET" class="w-100">
                        @csrf
                        <div class="row align-items-center w-100">
                            <div class="col ml-auto"></div>
                            <div class="col-auto">
                                <input type="text" class="form-control" name="search" placeholder="ค้นหา..." value="{{ $search }}" style="width: auto; min-width: 200px;">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">ค้นหา</button>
                            </div>
                            <div class="col-auto">
                                <button type="button" id="clearBtn" class="btn btn-light">ล้าง</button>
                            </div>
                        </div>
                    </form>
                    <div class="d-flex align-items-center ml-2" style="gap: 10px;">
                        <a class="btn btn-primary btn-sm" href="{{ route('package_product_add') }}">
                            <i class="icon-plus"></i> เพิ่มแพ็คเกจ
                        </a>
                        <!-- <a class="btn btn-primary btn-sm" href="{{ route('group_detail_edit') }}">
                                <i class="icon-plus"></i> รวมสินค้า
                            </a> -->
                    </div>
                </div>

                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ชื่อแพ็คเกจสินค้า</th>
                                <th>ราคา</th>
                                <th scope="col">สถานะ</th>
                                @if ($user->type == 2)
                                <th scope="col">สถานะ master</th>
                                @endif
                                <th>ชื่อผู้สร้าง</th>
                                <th>ชื่อผู้เเก้ไขล่าสุด</th>
                                <th></th>
                            </tr>
                        </thead>
                        @foreach ($package_product as $item)
                        <tr>
                            <td>{{ $package_product->firstItem() + $loop->index }}</td>

                            <td><a href="{{ route('package_product_list', ['id' => $item->package_product_id]) }}">
                                    {{ $item->name }} </a></td>

                            <td class="text-truncate">{{ $item->price }}</td>
                            <td>
                                <button class="btn btn-pill {{ $item->status == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}" onclick="togglePopup({{ $item->package_product_id }})">
                                    {{ $item->status == 1 ? 'Online' : 'Offline' }}
                                </button>
                            </td>
                            @if ($user->type == 2)
                            <td>
                                <button
                                    class="btn btn-pill {{ $item->status_confirm == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}"
                                    onclick="togglePopuptomaster({{ $item->package_product_id }})">
                                    {{ $item->status_confirm == 1 ? 'Online' : 'Offline' }}
                                </button>
                            </td>
                            @endif


                            <td class="text-truncate"> {{ $GlobalModel->get_full_name_user($item->user_id) }}</td>
                            <td class="text-truncate"> {{ $GlobalModel->get_full_name_user($item->user_id_edit) }}</td>
                            <td>
                                <a href="{{ $GlobalModel->get_view_package($item->package_product_params) }}" class="btn btn-secondary btn-sm" target="_blank">
                                    Preview สินค้า
                                </a>
                            </td>


                            <td class="text-end">
                                <a class="icon" href="{{ route('package_product_edit', ['id' => $item->package_product_id]) }}"></a>
                                <a class="btn btn-primary btn-sm" href="{{ route('package_product_edit', ['id' => $item->package_product_id]) }}">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                                <a class="icon"></a>

                                <button class="btn btn-danger btn-sm delete_package_product" data-package-product-id="{{ $item->package_product_id }}"><i class="fa fa-trash"></i> Delete</button>
                            </td>
                        </tr>
                        @endforeach
                        <tbody>
                        <tfoot>
                            <!-- <tr>
                                <td colspan="2"><strong>รวมทั้งหมด:</strong></td>
                                <td><strong>{{ number_format($total_price, 2) }} บาท</strong></td>
                                <td colspan="3"></td>
                            </tr> -->
                        </tfoot>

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
                                <div class="modal-body" id="fullTextContent">
                                    <!-- เนื้อหาจะถูกเติมจาก JavaScript -->
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Popup Structure Outside the Loop -->
                    <div id="statusPopup" class="popup" style="display:none;">
                        <div class="popup-content">
                            <span class="close-btn" onclick="togglePopup()">&times;</span>
                            <br>
                            <h1>สถานะสินค้า</h1>
                            <br>
                            <div class="row" id="statusButtonsContainer"></div>

                        </div>
                    </div>

                    <!-- Popup Structure Outside the Loop -->
                    <div id="statusPopuptomaster" class="popup" style="display:none;">
                        <div class="popup-content">
                            <span class="close-btn" onclick="togglePopuptomaster()">&times;</span>
                            <br>
                            <h1>สถานะ master</h1>
                            <br>
                            <div class="row" id="statusButtonsContainertomaster"></div>
                        </div>
                    </div>

                </div>
                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @if ($package_product->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $package_product->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($package_product->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $package_product->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($package_product->currentPage() - 1, 1);
                            $end = min($package_product->currentPage() + 1, $package_product->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $package_product->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $package_product->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($package_product->currentPage() < $package_product->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $package_product->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($package_product->currentPage() != $package_product->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $package_product->url($package_product->lastPage()) }}">Last</a>
                                    </li>
                                    @endif
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    function togglePopup(package_productId = null) {
        var popup = document.getElementById("statusPopup");
        var container = document.getElementById("statusButtonsContainer");
        container.innerHTML = '';

        if (package_productId !== null) {
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-success-gradien" onclick="setStatus(${package_productId}, 'Online')">Online</button></div>`;
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-danger-gradien" onclick="setStatus(${package_productId}, 'Offline')">Offline</button></div>`;
        }

        popup.style.display = popup.style.display === "block" ? "none" : "block";
    }


    function togglePopuptomaster(package_productId = null) {
        var popup = document.getElementById("statusPopuptomaster");
        var container = document.getElementById("statusButtonsContainertomaster");
        container.innerHTML = '';

        if (package_productId !== null) {
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-success-gradien" onclick="setStatustomaster(${package_productId}, 'Online')">Online</button></div>`;
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-danger-gradien" onclick="setStatustomaster(${package_productId}, 'Offline')">Offline</button></div>`;
        }

        popup.style.display = popup.style.display === "block" ? "none" : "block";
    }

    function setStatus(package_productId, status) {
        // Define the URL to which you want to send the POST request.
        const url = "{{ route('post_update_package_status') }}";

        // Prepare the data to be sent.
        const data = {
            package_productId: package_productId,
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

    function setStatustomaster(package_productId, status) {
        // Define the URL to which you want to send the POST request.
        const url = "{{ route('post_update_package_statustomaster') }}";

        // Prepare the data to be sent.
        const data = {
            package_productId: package_productId,
            status: status,
            // Include CSRF token if your Laravel setup requires it for POST requests
            _token: "{{ csrf_token() }}"
        };

        // Make the POST request using Axios.
        axios.post(url, data)
            .then(function(response) {
                window.location.reload();
                togglePopup();
            })
            .catch(function(error) {
                console.error('Error updating status:', error);
            });
    }
</script>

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
    document.addEventListener('DOMContentLoaded', () => {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const deleteButtons = document.querySelectorAll('.delete_package_product');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                const packageProductId = button.getAttribute('data-package-product-id');
                Swal.fire({
                    title: 'คุณต้องการลบรายการนี้หรือไม่?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = "{{ route('delete_package_product', ['id' => ':package_product_id']) }}"
                            .replace(':package_product_id', packageProductId);
                        console.log('URL:', url); // ตรวจสอบ URL

                        axios.delete(url)
                            .then(response => {
                                console.log('Success:', response.data);
                                Swal.fire({
                                    title: response.data.message,
                                    icon: 'success',
                                    showConfirmButton: false
                                });
                                setTimeout(() => location.reload(), 1000);
                            })
                            .catch(error => {
                                console.log('Error:', error.response);
                                Swal.fire({
                                    title: 'เกิดข้อผิดพลาด',
                                    text: error.response?.data?.message || 'ไม่สามารถลบได้',
                                    icon: 'error',
                                    showConfirmButton: false
                                });
                            });
                    }
                });
            });
        });
    });
</script>
@endsection
