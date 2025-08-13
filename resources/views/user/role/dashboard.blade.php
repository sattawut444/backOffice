@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Role ที่ใช้งานระบบทั้งหมด</h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <a class="icon" href="{{ route('role_custom', ['status' => 'add']) }}"></a><a
                            class="btn btn-primary btn-sm " href="{{ route('role_custom', ['status' => 'add']) }}"><i
                                class="icon-plus"></i> Add</a>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($role as $item)
                                    <tr>
                                        <td>{{ $role->firstItem() + $loop->index }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td> <button
                                                class="btn btn-pill {{ $item->status == 1 ? 'btn-success-gradien' : 'btn-danger-gradien' }}"
                                                onclick="togglePopup({{ $item->role_id }}, '{{ $item->name }}', {{ $item->status }})">
                                                {{ $item->status == 1 ? 'Online' : 'Offline' }}
                                         </button></td>
                                         <td class="text-end">
                                            <a class="icon"
                                                href="{{ route('role_custom', ['status' => "edit" ,'role_id' => $item->role_id ]) }}"></a><a
                                                class="btn btn-primary btn-sm"
                                                href="{{ route('role_custom', ['status' => "edit" ,'role_id' => $item->role_id ]) }}"><i
                                                    class="fa fa-pencil"></i> Edit</a><a class="icon"
                                                href="{{ route('role_custom', ['status' => "edit" ,'role_id' => $item->role_id ]) }}"></a>
                                         </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                <!-- Previous Page Link -->
                                @if ($role->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">Previous</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $role->previousPageUrl() }}"
                                            tabindex="-1">Previous</a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @for ($i = 1; $i <= $role->lastPage(); $i++)
                                    <li class="page-item {{ $role->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $role->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <!-- Next Page Link -->
                                @if ($role->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $role->nextPageUrl() }}">Next</a>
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

    <!-- Modal for status toggle -->
    <div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">Change Status</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="statusForm" method="POST" action="{{ route('update_rolestatus') }}">
                        @csrf
                        <input type="hidden" name="role_id" id="role_id">
                        <input type="hidden" name="status" id="status">
                        <p>ต้องการเปลี่ยน Status เป็น <strong id="newStatus"></strong>?</p>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('statusForm').submit();">บันทึก</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePopup(roleId, roleName, currentStatus) {
            const newStatus = currentStatus === 1 ? 0 : 1;
            const statusText = newStatus === 1 ? 'Online' : 'Offline';

            document.getElementById('role_id').value = roleId;
            document.getElementById('status').value = newStatus;
            document.getElementById('newStatus').textContent = statusText;

            const statusModal = new bootstrap.Modal(document.getElementById('statusModal'), {});
            statusModal.show();
        }
    </script>
@endsection
