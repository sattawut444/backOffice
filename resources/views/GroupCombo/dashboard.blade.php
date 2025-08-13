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
    <div class="edit-profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายชื่อคอมโบสินค้าทั้งหมด </h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <a class="icon" href="{{ route('products_group_combo_add') }}"></a><a class="btn btn-primary btn-sm "
                            href="{{ route('products_group_combo_add') }}"><i class="icon-plus"></i> Add</a>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>name</th>
                                    <th scope="col">สถานะ</th>
                                    @if ($user->type == 2)
                                    <th scope="col">สถานะ master</th>
                                    @endif
                                    <th scope="col">ชื่อผู้สร้าง</th>
                                    <th scope="col">ชื่อผู้เเก้ไขล่าสุด</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $item)
                                <tr>
                                    <td>{{ $products->firstItem() + $loop->index }}</td>
                                    <td class="text-truncate">
                                        <a href="{{ route('products_group_combo_list', ['id' => $item->products_id]) }}">
                                            {{ $item->product_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <button class="btn btn-pill {{ $item->status == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}" onclick="togglePopup({{ $item->products_id }})">
                                            {{ $item->status == 1 ? 'Online' : 'Offline' }}
                                        </button>
                                    </td>
                                    @if ($user->type == 2)
                                    <td>
                                        <button
                                            class="btn btn-pill {{ $item->status_confirm == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}"
                                            onclick="togglePopuptomaster({{ $item->products_id }})">
                                            {{ $item->status_confirm == 1 ? 'Online' : 'Offline' }}
                                        </button>
                                    </td>
                                    @endif
                                    <td>{{ $GlobalModel->get_full_name_user($item->user_id_created) }}
                                    </td>
                                    <td>{{ $GlobalModel->get_full_name_user($item->user_id_update) }}
                                    </td>
                                    <td>
                                        <a href="{{ $GlobalModel->get_view_combo($item->product_params) }}" class="btn btn-secondary btn-sm" target="_blank">
                                            Preview สินค้า
                                        </a>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-primary btn-sm" href="{{ route('products_group_combo_edit', ['id' => $item->products_id]) }}">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                        <a class=""></a>
                                        <button class="btn btn-danger btn-sm delete_products_group_combo" data-products-group-combo-id="{{ $item->products_id }}"><i class="fa fa-trash"></i> Delete</button>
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


                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- Previous Page Link -->
                                @if ($products->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Previous</span>
                                </li>
                                @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $products->previousPageUrl() }}"
                                        tabindex="-1">Previous</a>
                                </li>
                                @endif

                                <!-- Pagination Elements -->
                                @for ($i = 1; $i <= $products->lastPage(); $i++)
                                    <li class="page-item {{ $products->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link"
                                            href="{{ $products->url($i) }}">{{ $i }}</a>
                                    </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($products->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->nextPageUrl() }}">Next</a>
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
<script>
    function togglePopup(productId = null) {
        var popup = document.getElementById("statusPopup");
        var container = document.getElementById("statusButtonsContainer");
        container.innerHTML = '';

        if (productId !== null) {
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-success-gradien" onclick="setStatus(${productId}, 'Online')">Online</button></div>`;
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-danger-gradien" onclick="setStatus(${productId}, 'Offline')">Offline</button></div>`;
        }

        popup.style.display = popup.style.display === "block" ? "none" : "block";
    }


    function togglePopuptomaster(productId = null) {
        var popup = document.getElementById("statusPopuptomaster");
        var container = document.getElementById("statusButtonsContainertomaster");
        container.innerHTML = '';

        if (productId !== null) {
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-success-gradien" onclick="setStatustomaster(${productId}, 'Online')">Online</button></div>`;
            container.innerHTML +=
                `<div class="col-md-6 mb-3"><button class="btn btn-pill btn-danger-gradien" onclick="setStatustomaster(${productId}, 'Offline')">Offline</button></div>`;
        }

        popup.style.display = popup.style.display === "block" ? "none" : "block";
    }



    function setStatus(productId, status) {
        // Define the URL to which you want to send the POST request.
        const url = "{{ route('post_update_status') }}";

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

    function setStatustomaster(productId, status) {
        // Define the URL to which you want to send the POST request.
        const url = "{{ route('post_update_statustomaster') }}";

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
                window.location.reload();
                togglePopup();
            })
            .catch(function(error) {
                console.error('Error updating status:', error);
            });
    }
</script>

<script>
    document.addEventListener('click', (event) => {
        const deleteButton = event.target.closest('.delete_products_group_combo');
        console.log('DeleteButton:', deleteButton); // ตรวจสอบว่าจับปุ่มได้ไหม
        if (deleteButton) {
            const productsGroupComboId = deleteButton.getAttribute('data-products-group-combo-id');
            console.log('ID:', productsGroupComboId); // ตรวจสอบ ID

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
                    const url = "{{ route('delete_products_group_combo', ['id' => ':id']) }}"
                        .replace(':id', productsGroupComboId);
                    console.log('URL:', url); // ตรวจสอบ URL

                    axios.delete(url, {
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}"
                            }
                        })
                        .then(response => {
                            Swal.fire({
                                title: response.data.message,
                                icon: 'success',
                                showConfirmButton: false,
                            });
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        })
                        .catch(error => {
                            console.error('Error:', error.response);
                            Swal.fire({
                                title: 'เกิดข้อผิดพลาด',
                                text: error.response?.data?.message || 'ไม่สามารถลบได้',
                                icon: 'error',
                                showConfirmButton: false,
                            });
                        });
                }
            });
        } else {
            console.log('No delete button found'); // ถ้าไม่เจอปุ่ม
        }
    });
</script>

@endsection
