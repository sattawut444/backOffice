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
                        <h4 class="card-title mb-0">Stamp Check </h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>name</th>
                                    <th>eki_id</th>
                                    <th>รูปภาพ</th>
                                    <th>status verification</th>
                                    <th scope="col">ชื่อผู้สร้าง</th>
                                    <th scope="col">ชื่อผู้เเก้ไขล่าสุด</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eki_stamp_verification as $item)
                                <tr>
                                    <td>{{ $eki_stamp_verification->firstItem() + $loop->index }}</td>
                                    <td>{{ $GlobalModel->get_name_users_applications($item->users_applications_id) }}</td>

                                    <td>{{ $GlobalModel->get_name_eki_location($item->eki_id) }}</td>
                                    <td>{{ $item->url_img }}</td>
                                    <td>{{ $item->status_verification }}</td>
                                   
                            
                                    <td>{{ $GlobalModel->get_full_name_user($item->user_id_created) }}
                                    </td>
                                    <td>{{ $GlobalModel->get_full_name_user($item->user_id_updated) }}
                                    </td>
                                    
                                    <td class="text-end">
                                        <a class="btn btn-primary btn-sm" href="{{ route('stamp_check_edit', ['id' => $item->eki_stamp_verification_id]) }}">
                                            <i class="fa fa-pencil"></i> Edit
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
                                <!-- Previous Page Link -->
                                @if ($eki_stamp_verification->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Previous</span>
                                </li>
                                @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $eki_stamp_verification->previousPageUrl() }}"
                                        tabindex="-1">Previous</a>
                                </li>
                                @endif

                                <!-- Pagination Elements -->
                                @for ($i = 1; $i <= $eki_stamp_verification->lastPage(); $i++)
                                    <li class="page-item {{ $eki_stamp_verification->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link"
                                            href="{{ $eki_stamp_verification->url($i) }}">{{ $i }}</a>
                                    </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($eki_stamp_verification->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $eki_stamp_verification->nextPageUrl() }}">Next</a>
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

@endsection
