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
                    <h4 class="card-title mb-0">รายการ Attractionแพ็คเกจสินค้า</h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header d-flex justify-content-between align-items-center">
                    <form id="form_search" action="{{ route('attraction_dashboard') }}" method="GET" class="w-100">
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
                        <a class="btn btn-primary btn-sm" href="{{ route('attraction_add') }}">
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
                                <th>ราคาก่อนลด</th>
                               
                                <th>ชื่อผู้สร้าง</th>
                                <th>ชื่อผู้เเก้ไขล่าสุด</th>
                                <th></th>
                            </tr>
                        </thead>
                        @foreach ($attraction as $item)
                        <tr>
                            <td>{{ $attraction->firstItem() + $loop->index }}</td>

                            <td><a href="{{ route('attraction_list', ['id' => $item->attraction_id]) }}">
                                    {{ $item->attraction_name }} </a></td>

                            <td class="text-truncate">{{ $item->attraction_price }}</td>
                            <td class="text-truncate">{{ $item->attraction_original_price }}</td>
                           
                            


                            <td class="text-truncate"> {{ $GlobalModel->get_full_name_user($item->user_id) }}</td>
                            <td class="text-truncate"> {{ $GlobalModel->get_full_name_user($item->user_id_updated) }}</td>
                            <td class="text-end">
                                        <a class="btn btn-primary btn-sm" href="{{ route('attraction_edit', ['id' => $item->attraction_id]) }}">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                        <a class=""></a>
                                        <button class="btn btn-danger btn-sm delete_attraction" data-attraction-id="{{ $item->attraction_id }}"><i class="fa fa-trash"></i> Delete</button>
                                    </td>

                        </tr>
                        @endforeach
                        <tbody>
                        <tfoot>
                        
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
                            @if ($attraction->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $attraction->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($attraction->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $attraction->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($attraction->currentPage() - 1, 1);
                            $end = min($attraction->currentPage() + 1, $attraction->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $attraction->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $attraction->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($attraction->currentPage() < $attraction->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $attraction->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($attraction->currentPage() != $attraction->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $attraction->url($attraction->lastPage()) }}">Last</a>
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
$(document).ready(function() {
    // Handle delete attraction
    $('.delete_attraction').on('click', function() {
        const attractionId = $(this).data('attraction-id');
        const attractionName = $(this).closest('tr').find('td:nth-child(2) a').text().trim();
        
        // Show confirmation dialog with better UI
        if (confirm(`คุณต้องการลบแพ็คเกจ "${attractionName}" ใช่หรือไม่?\n\n⚠️ การลบนี้จะไม่สามารถกู้คืนได้\n\nข้อมูลที่จะถูกลบ:\n• ข้อมูลแพ็คเกจ\n• รูปภาพทั้งหมด\n• รายการสินค้าภายในแพ็คเกจ`)) {
            // Show loading state
            const button = $(this);
            const originalText = button.html();
            button.html('<i class="fa fa-spinner fa-spin"></i> กำลังลบ...');
            button.prop('disabled', true);
            
            // Send delete request
            $.ajax({
                url: `/hotel_hokuto/attraction_delete/${attractionId}`,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        alert('✅ ลบแพ็คเกจสำเร็จ\n\nแพ็คเกจ "' + attractionName + '" ลบออกจากระบบแล้ว');
                        // Reload the page to update the table
                        location.reload();
                    } else {
                        alert('❌ เกิดข้อผิดพลาด: ' + response.message);
                        // Reset button state
                        button.html(originalText);
                        button.prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    let errorMessage = 'เกิดข้อผิดพลาดในการลบแพ็คเกจ';
                    
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    alert('❌ ' + errorMessage + '\n\nกรุณาลองใหม่อีกครั้ง');
                    // Reset button state
                    button.html(originalText);
                    button.prop('disabled', false);
                }
            });
        }
    });
    
    // Handle clear search
    $('#clearBtn').on('click', function() {
        $('input[name="search"]').val('');
        $('#form_search').submit();
    });
});
</script>
@endsection
