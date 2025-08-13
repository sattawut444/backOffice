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
        max-height: 50vh; /* จำกัดความสูงของ Modal */
        overflow-y: auto; /* เพิ่มการเลื่อนในแนวตั้ง */
        overflow-x: hidden; /* ซ่อนการเลื่อนในแนวนอน */
        white-space: normal; /* อนุญาตให้ขึ้นบรรทัดใหม่ได้ */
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
                            <h4 class="card-title mb-0">Category ที่ใช้งานระบบทั้งหมด</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <form id="form_search" action="{{ route('dashboard_category') }}" method="GET">
                            @csrf
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center search-container ms-auto">
                                    <input type="text" class="form-control me-2" name="search" placeholder="ค้นหา..."
                                        value="{{ $search }}" style="flex-grow: 1;">
                                    <button type="submit" class="btn btn-primary me-2">ค้นหา</button>
                                    <button type="button" id="clearBtn" class="btn btn-light me-2 mt-0">ล้าง</button>
                                </div>
                            </div>
                        </form>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ route('add_category') }}"></a><a class="btn btn-primary btn-sm "
                                href="{{ route('add_category') }}"><i class="icon-plus"></i> Add</a>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th style="text-align: center; vertical-align: middle;">ลำดับ</th>
                                        <th style="text-align: center; vertical-align: middle;">Category_ID</th>
                                        <th style="text-align: center; vertical-align: middle;">Name</th>
                                        <th style="text-align: center; vertical-align: middle;">Detail</th>
                                        <th style="text-align: center; vertical-align: middle;">วันที่สร้าง</th>
                                        <th style="text-align: center; vertical-align: middle;">สถานะ</th>
                                        <th style="text-align: center; vertical-align: middle;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($CouponsCategory as $item)
                                        <tr>
                                            <td style="text-align: center; vertical-align: middle;">{{ $CouponsCategory->firstItem() + $loop->index }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ $item->id }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ $item->name }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ $item->detail }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ $item->created_at->format('d/m/Y') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">
                                                <button
                                                    class="btn btn-pill {{ $item->status == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}"
                                                    onclick="togglePopup({{ $item->id }})">
                                                    {{ $item->status == 1 ? 'Online' : 'Offline' }}
                                                </button>
                                            </td>
                                            <td> <a style="text-align: center; vertical-align: middle;" class="icon"
                                                    href="{{ route('edit_category', ['id' => $item->id]) }}"></a>
                                                <a style="text-align: center; vertical-align: middle;" class="btn btn-primary btn-sm"
                                                    href="{{ route('edit_category', ['id' => $item->id]) }}">
                                                    <i class="fa fa-pencil"></i> Edit</a>
                                                <a style="text-align: center; vertical-align: middle;" class="icon"
                                                    href="{{ route('edit_category', ['id' => $item->id]) }}"></a>

                                                <button class="btn btn-danger btn-sm deleteCategory"
                                                    data-category-id="{{ $item->id }}"><i class="fa fa-trash"></i> Delete
                                                </button>

                                                <script>
                                                    function confirmDelete() {
                                                        return confirm('คุณแน่ใจหรือว่าต้องการลบ?'); // แสดงกล่องยืนยัน
                                                    }
                                                </script>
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
                                <h1>สถานะ Category</h1>
                                <br>

                                <div class="row" id="statusButtonsContainer"></div>

                            </div>
                        </div>

                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- Previous Page Link -->
                                    @if ($CouponsCategory->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $CouponsCategory->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @for ($i = 1; $i <= $CouponsCategory->lastPage(); $i++)
                                        <li class="page-item {{ $CouponsCategory->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ $CouponsCategory->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($CouponsCategory->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $CouponsCategory->nextPageUrl() }}">Next</a>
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
        document.getElementById('clearBtn').addEventListener('click', function() {
            window.location.href = "{{ route('dashboard_category') }}";
        });
    </script>

    <script>
        function togglePopup(productId = null) {
            console.log("productId: ",productId)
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
        function setStatus(productId, status) {
            // Define the URL to which you want to send the POST request.
            const url = "{{ route('post_update_category_status') }}";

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
// -----------------------------------------
        const deleteButtons = document.querySelectorAll('.deleteCategory');

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const categoryID = button.getAttribute('data-category-id');
                Swal.fire({
                    title: 'คุณต้องการลบ Category นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = "{{ route('delete_category', ['id' => ':categoryID']) }}".replace(
                            ':categoryID', categoryID);
                        axios.get(url)
                            .then(response => {
                                console.log(response);
                                Swal.fire({
                                    title: response.data.message,
                                    icon: 'success',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                                setTimeout(() => {
                                    location
                                        .reload(); // Reload the page after a certain delay
                                }, 1000);
                            })
                            .catch(error => {
                                // จัดการข้อผิดพลาดที่เกิดขึ้น
                                console.log(error);
                                Swal.fire({
                                    title: '{{ __('company.error') }}',
                                    text: error.response.data
                                        .message, // Display the error message in the Swal alert
                                    icon: 'error',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                            });
                    }
                })


            });
        });
    </script>
@endsection
