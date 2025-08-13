@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <!-- หัวข้อ -->
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายการบทความทั้งหมด {{ $count }} รายการ</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-body">
                            <!-- เพิ่มบทความ -->
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <a href="{{ route('add_article') }}" class="btn btn-success me-2">เพิ่ม +</a>
                                </div>
                                <form id="form_search" action="{{ route('article_dashboard') }}" method="GET"
                                    class="d-flex align-items-center search-container ms-auto">
                                    <input type="text" class="form-control me-2" name="search" placeholder="ค้นหาจากชื่อ"
                                        value="{{ $search }}" style="flex-grow: 1;">
                                    <button type="submit" class="btn btn-primary me-2">ค้นหา</button>
                                </form>
                            </div>
                            <!-- เนื่อหา -->
                            <div class="table-responsive add-project">
                                <table class="table card-table table-vcenter text-nowrap">
                                    <thead>
                                        <tr>
                                            <th scope="col">ลำดับ</th>
                                            <th scope="col">ชื่อ</th>
                                            <th scope="col">สถานะ</th>
                                            <th scope="col">ผู้สร้าง</th>
                                            <th scope="col">ประวัติการแก้ไข</th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($articles as $index => $item)
                                            <tr>
                                                <td>{{(($articles->currentPage() - 1) * 10) + ($index + 1) }}</td>
                                                <td
                                                    style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                    {{ $item->title }}</td>
                                                <td>
                                                    @if ($item->status == 1)
                                                        <button onclick="handleChangeStatus({{ $item->article_id }}, 0)"
                                                            class="badge bg-success p-2 outline-none border border-success">
                                                            Active
                                                        </button>
                                                    @else
                                                        <button onclick="handleChangeStatus({{ $item->article_id }}, 1)"
                                                            class="badge bg-danger p-2 outline-none border border-danger">
                                                            Offline
                                                        </button>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (!empty($item->user))
                                                        <div class="d-flex align-items-center gap-2">
                                                            <img id="image-preview"
                                                                src="{{ $item->user["profile_image"] ? url($item->user["profile_image"]) : asset('assets/images/dashboard/profile.png') }}"
                                                                alt="Profile Image" class="img-fluid"
                                                                style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;" />
                                                            <span
                                                                style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                                {{$item->user["firstname"]}} {{$item->user["lastname"]}}
                                                            </span>
                                                        </div>
                                                    @else
                                                        <p>ไม่ระบุ</p>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button class="edit-log-btn btn btn-warning"
                                                        data-editlogs='{{ json_encode($item->edit_logs) }}'>
                                                        ดูประวัติการแก้ไข
                                                    </button>
                                                </td>
                                                <td>
                                                    <a href="{{ $GlobalModel->get_view_article($item->slug) }}"
                                                        class="btn btn-secondary btn-sm" target="_blank">
                                                        หน้า Preview
                                                    </a>
                                                    <a href="{{route("edit_article", ['id' => $item->article_id])}}"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fa fa-pencil"></i> แก้ไขหน้า
                                                    </a>
                                                    <button onclick="handleDelete({{ $item->article_id }})"
                                                        class="px-5 py-1 bg-danger border-white rounded">ลบ</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- First Page Link -->
                                    @if ($articles->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $articles->url(1) }}{{ strpos($articles->url(1), '?') ? '&' : '?' }}search={{ $search }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($articles->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $articles->previousPageUrl() }}{{ strpos($articles->previousPageUrl(), '?') ? '&' : '?' }}search={{ $search }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($articles->currentPage() - 1, 1);
                                        $end = min($articles->currentPage() + 1, $articles->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $articles->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ $articles->url($i) }}{{ strpos($articles->url($i), '?') ? '&' : '?' }}search={{ $search }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($articles->currentPage() < $articles->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $articles->nextPageUrl() }}{{ strpos($articles->nextPageUrl(), '?') ? '&' : '?' }}search={{ $search }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($articles->currentPage() != $articles->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $articles->url($articles->lastPage()) }}{{ strpos($articles->url($articles->lastPage()), '?') ? '&' : '?' }}search={{ $search }}">Last</a>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Structure -->
        <div class="modal fade" id="editLogsModal" tabindex="-1" aria-labelledby="editLogsModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editLogsModalLabel">ประวัติการแก้ไข</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>ผู้แก้ไข</th>
                                    <th>วันที่แก้ไข</th>
                                </tr>
                            </thead>
                            <tbody id="editLogsTableBody">
                                <!-- Log entries will be inserted here dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script>
        const handleChangeStatus = (id, status) => {
            Swal.fire({
                title: 'คุณแน่ใจใช่ไหม?',
                text: `คุณต้องการแก้ไขสถานะเป็น ${status == 1 ? "Online" : "Ofline"} ใช่ไหม?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ใช่!',
            }).then((result) => {
                if (result.isConfirmed) {
                    // If confirmed, make the API request to change status
                    axios.post('{{ route('update_article_status') }}', {
                        id: id,
                        status: status,
                    })
                        .then(function (response) {
                            // Handle the success response
                            if (response.data.success) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: `สถานะได้เปลี่ยนเป็น ${status == 1 ? "Online" : "Ofline"}`,
                                    icon: 'success',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                                setTimeout(() => {
                                    window.location.reload();
                                }, 800)
                            }
                        })
                        .catch(function (error) {
                            // Handle the error response
                            Swal.fire(
                                'Error!',
                                'There was an error changing the status.',
                                'error'
                            );
                            console.error('Error:', error.response);
                        });
                }
            });
        }

        document.querySelectorAll(".edit-log-btn").forEach(button => {
            button.addEventListener("click", function () {
                let editLogs = JSON.parse(this.getAttribute("data-editlogs"));
                handleShowEditLogs(editLogs);
            });
        });

        // ✅ Function to Convert UTC Time to Bangkok Time and Format as "YYYY-MM-DD HH:mm:ss"
        function formatDateTime(dateString) {
            let date = new Date(dateString);

            // Format correctly as "DD/MM/YYYY HH:mm:ss" in Bangkok Time
            return date.toLocaleString("en-GB", {
                timeZone: "Asia/Bangkok",
                day: "2-digit",
                month: "2-digit",
                year: "numeric",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit",
                hour12: false
            }).replace(",", ""); // Removes comma for consistency
        }

        function handleShowEditLogs(logs) {
            let tableBody = document.getElementById("editLogsTableBody");
            tableBody.innerHTML = ""; // Clear previous data

            if (logs.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="3" class="text-center py-4">ยังไม่มีประวัติการแก้ไข</td></tr>`;
            } else {
                logs.forEach((log, index) => {
                    let row = `<tr>
                                            <td>${index + 1}</td>
                                            <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${log.firstname} ${log.lastname}</td>
                                            <td>${formatDateTime(log.created_at)}</td>
                                        </tr>`;
                    tableBody.innerHTML += row;
                });
            }

            // Show the modal (Bootstrap)
            let editLogsModal = new bootstrap.Modal(document.getElementById("editLogsModal"));
            editLogsModal.show();
        }

        const handleDelete = (id) => {
            Swal.fire({
                title: 'คุณแน่ใจใช่ไหม?',
                text: 'คุณต้องการที่จะลบบทความนี้ใช่หรือไม่?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ใช่!',
            }).then((result) => {
                if (result.isConfirmed) {
                    const url = "{{ route('delete_article', ['id' => ':id']) }}".replace(
                        ':id', id);
                    axios.delete(url)
                        .then(function (response) {
                            if (response.data.success) {
                                Swal.fire({
                                    title: 'สำเร็จ!',
                                    text: 'บทความได้ถูกลบแล้ว',
                                    icon: 'success',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                                setTimeout(() => {
                                    window.location.reload();
                                }, 800)
                            }
                        })
                        .catch(function (error) {
                            Swal.fire(
                                'Error!',
                                'There was an error deleting the fair page.',
                                'error'
                            );
                            console.error('Error:', error.response);
                        });
                }
            });
        }
    </script>
@endsection