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
                            <h4 class="card-title mb-0">รายการสินค้า ทั้งหมด {{ $count }} รายการ </h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-header">
                            <a class="btn btn-success" href="{{ route('add_package_chat') }}">
                                <i class="fa fa-plus"></i> เพิ่มแพ็กเกจ
                            </a>
                        </div>

                        <form id="form_search" action="{{ route('package_chat_dachboard') }}" method="GET"
                            class="card-header">
                            @csrf

                            <div style="gap: 16px;" class="d-flex justify-content-between; flex-wrap">

                                <!-- Right-side controls -->

                                <div style="display: flex; gap: 16px;" class="flex-wrap">
                                    <div>
                                        <input type="text" class="form-control" name="search" placeholder="ค้นหา..."
                                            value="{{ $search }}"
                                            style="width: auto; flex-grow: 1; min-width: 200px;">
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-primary" style="height: 100%;">ค้นหา</button>
                                    </div>
                                    <div>
                                        <button type="button" id="clearBtn" class="btn btn-light"
                                            style="height: 100%;">ล้าง</button>
                                    </div>
                                    {{-- <a class="icon" href="{{ route('addgroupbyproduct') }}"></a>
                                <a class="btn btn-primary btn-sm" href="{{ route('addgroupbyproduct') }}">
                                    <i class="icon-plus"></i>
                                    รวมสินค้า
                                </a> --}}
                                </div>
                            </div>

                        </form>

                        <div class="table-responsive add-project">
                            <!-- 🟢 ตารางสำหรับผู้ใช้ทั่วไป -->
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th scope="col">ลำดับ</th>
                                        <th scope="col">ชื่อแพ็กเกจ</th>
                                        <th scope="col">สถานะ</th>
                                        @if ($user->type == 2)
                                            <th scope="col">สถานะ master</th>
                                        @endif
                                        <th scope="col">ชื่อผู้สร้าง</th>
                                        <th scope="col">ชื่อผู้เเก้ไขล่าสุด</th>
                                        <th scope="col"></th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($PackageChat as $item)
                                        <tr>
                                            <td>{{ $PackageChat->firstItem() + $loop->index }}</td>
                                            <td class="text-truncate" style="max-width: 600px;">{{ $item->product_name }}
                                            </td>
                                            <td>
                                                <button
                                                    class="btn btn-pill {{ $item->status == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}"
                                                    onclick="togglePopup({{ $item->products_id }})">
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
                                            <td>{{ $GlobalModel->get_full_name_user($item->user_id_created) }}</td>
                                            <td>{{ $GlobalModel->get_full_name_user($item->user_id_update) }}</td>
                                            <td>
                                                <a href="{{ route('editpackage_chat', ['id' => $item->products_id]) }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fa fa-pencil"></i> เเก้ไขข้อมูลสินค้า
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ $GlobalModel->get_view($item->product_params) }}"
                                                    class="btn btn-secondary btn-sm" target="_blank">
                                                    Preview สินค้า
                                                </a>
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
                                    <!-- First Page Link -->
                                    @if ($PackageChat->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $PackageChat->url(1) }}{{ strpos($PackageChat->url(1), '?') ? '&' : '?' }}source={{ $source }}&search={{ $search }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($PackageChat->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $PackageChat->previousPageUrl() }}{{ strpos($PackageChat->previousPageUrl(), '?') ? '&' : '?' }}source={{ $source }}&search={{ $search }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($PackageChat->currentPage() - 1, 1);
                                        $end = min($PackageChat->currentPage() + 1, $PackageChat->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $PackageChat->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ $PackageChat->url($i) }}{{ strpos($PackageChat->url($i), '?') ? '&' : '?' }}source={{ $source }}&search={{ $search }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($PackageChat->currentPage() < $PackageChat->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $PackageChat->nextPageUrl() }}{{ strpos($PackageChat->nextPageUrl(), '?') ? '&' : '?' }}source={{ $source }}&search={{ $search }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($PackageChat->currentPage() != $PackageChat->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $PackageChat->url($PackageChat->lastPage()) }}{{ strpos($PackageChat->url($PackageChat->lastPage()), '?') ? '&' : '?' }}source={{ $source }}&search={{ $search }}">Last</a>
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
            window.location.href = "{{ route('dashboardproducts') }}";
        });

        function togglePopup(productId = null) {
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

        function togglePopuptomaster(productId = null) {
            var popup = document.getElementById("statusPopuptomaster");
            var container = document.getElementById("statusButtonsContainertomaster");
            // Clear previous buttons
            container.innerHTML = '';

            if (productId !== null) {
                // Add dynamic buttons for the specific product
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

        document.getElementById('clearBtn').addEventListener('click', function() {
            window.location.href = "{{ route('dashboardproducts') }}";
        });
    </script>
@endsection
