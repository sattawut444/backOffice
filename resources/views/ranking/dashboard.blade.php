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
                        <h4 class="card-title mb-0">ระดับสมาชิก </h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <a class="icon" href="{{ route('users_ranking_add') }}"></a><a class="btn btn-primary btn-sm "
                            href="{{ route('users_ranking_add') }}"><i class="icon-plus"></i> Add</a>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>name</th>
                                    <th>redeem points</th>
                                    <th scope="col">ชื่อผู้สร้าง</th>
                                    <th scope="col">ชื่อผู้เเก้ไขล่าสุด</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users_ranking as $item)
                                <tr>
                                    <td>{{ $users_ranking->firstItem() + $loop->index }}</td>
                                    <td>{{ $item->ranking_name }}</td>
                                    <td>{{ $item->ranking_scores }}</td>
                                
                                    <td>{{ $GlobalModel->get_full_name_user($item->user_id_created) }}
                                    </td>
                                    <td>{{ $GlobalModel->get_full_name_user($item->user_id_updated) }}
                                    </td>
                                    
                                    <td class="text-end">
                                        <a class="btn btn-primary btn-sm" href="{{ route('ranking_edit', ['id' => $item->ranking_id]) }}">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                        <a class=""></a>
                                        <button class="btn btn-danger btn-sm delete_users_ranking" data-rewards-id="{{ $item->users_ranking_id }}"><i class="fa fa-trash"></i> Delete</button>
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
                                @if ($users_ranking->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Previous</span>
                                </li>
                                @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $users_ranking->previousPageUrl() }}"
                                        tabindex="-1">Previous</a>
                                </li>
                                @endif

                                <!-- Pagination Elements -->
                                @for ($i = 1; $i <= $users_ranking->lastPage(); $i++)
                                    <li class="page-item {{ $users_ranking->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link"
                                            href="{{ $users_ranking->url($i) }}">{{ $i }}</a>
                                    </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($users_ranking->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_ranking->nextPageUrl() }}">Next</a>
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
    document.addEventListener('click', (event) => {
        const deleteButton = event.target.closest('.delete_users_ranking');
        console.log('DeleteButton:', deleteButton); // ตรวจสอบว่าจับปุ่มได้ไหม
        if (deleteButton) {
            const rewardsId = deleteButton.getAttribute('data-users_ranking-id');
            console.log('ID:', users_rankingId); // ตรวจสอบ ID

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
                    const url = "{{ route('delete_users_ranking', ['id' => ':id']) }}"
                        .replace(':id', rewardsId);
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
