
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
                        <h4 class="card-title mb-0">รายการ record_point</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>

                    <div class="card-header d-flex justify-content-between align-items-center">
                        {{-- <form id="form_search" action="{{ route('users_view_recordpoint') }}" method="GET" class="w-100">
                            @csrf
                            <div class="row align-items-center w-100"> --}}

                                {{-- <div class="col ml-auto"></div>
                                <div class="col-auto">
                                    <input type="text" class="form-control" name="search" placeholder="ค้นหา..."
                                        value="{{ $search }}" style="width: auto; min-width: 200px;">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                                </div>
                                <div class="col-auto">
                                    <button type="button" id="clearBtn" class="btn btn-light">ล้าง</button>
                                </div> --}}
                            {{-- </div>
                        </form> --}}
                        {{-- <a class="icon" href="{{ route('points_add') }}"></a>
                        <a class="btn btn-primary btn-sm" href="{{ route('users_company_add') }}">
                            เพิ่ม
                        </a> --}}
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>Username</th>
                                    <th>Detail</th>
                                    <th>created_at</th>
                                    <th>updated_at</th>

                                    <th></th>
                                </tr>
                            </thead>
                            @foreach ($record_point as $item)
                                <tr>
                                    <td>{{ $record_point->firstItem() + $loop->index }}</td>
                                    <td class="text-truncate">{{$GlobalModel->get_name_users_applications ($item->user_id) }}</td>
                                    <td style="max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: inline-block;">
                                        {{ \Illuminate\Support\Str::limit($item->detail, 30, '...') }}
                                        <button type="button" class="btn btn-link" onclick="showFullText('{{ $item->id }}')">ดูทั้งหมด</button>
                                    </td>
                                    <td class="text-truncate">{{ $item->created_at }}</td>
                                    <td class="text-truncate">{{ $item->updated_at }}</td>
                                    {{-- <td class="text-end">
                                        <a class="icon" href="{{ route('users_company_edit', ['id' => $item->users_company_id]) }}"></a>
                                        <a class="btn btn-primary btn-sm" href="{{ route('users_company_edit', ['id' => $item->users_company_id]) }}"><i class="fa fa-pencil"></i> Edit</a>
                                        <button class="btn btn-danger btn-sm deleteusers_company" data-user-id="{{ $item->users_company_id }}"><i class="fa fa-trash"></i> Delete</button>
                                    </td> --}}
                                </tr>
                            @endforeach
                            <tbody>

                            </tbody>
                        </table>
                        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">รายละเอียดทั้งหมด</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  {{ $item->detail }}
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                </div>
                              </div>
                            </div>
                          </div>
                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                @if ($record_point->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $record_point->url(1) }}">First</a>
                                    </li>
                                @endif
                                @if ($record_point->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $record_point->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                @endif
                                @php
                                    $start = max($record_point->currentPage() - 1, 1);
                                    $end = min($record_point->currentPage() + 1, $record_point->lastPage());
                                @endphp
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $record_point->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $record_point->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($record_point->currentPage() < $record_point->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $record_point->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif
                                @if ($record_point->currentPage() != $record_point->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $record_point->url($record_point->lastPage()) }}">Last</a>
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
          function showFullText(id) {
    var modalId = '#detailModal' + id;
    $(modalId).modal('show');
}
//         const deleteButtons = document.querySelectorAll('.deleterecord_point');

// deleteButtons.forEach(button => {
//     button.addEventListener('click', () => {
//         const userId = button.getAttribute('data-user-id');
//         Swal.fire({
//             title: 'คุณต้องการลบรายการนี้หรือไม่?',
//             icon: 'warning',
//             showCancelButton: true,
//             confirmButtonColor: '#3085d6',
//             cancelButtonColor: '#d33',
//             confirmButtonText: 'ตกลง',
//             cancelButtonText: 'ยกเลิก'
//         }).then((result) => {
//             if (result.isConfirmed) {
//                 const url = "{{ route('deleterecord_point', ['id' => ':record_point_id']) }}"
//                     .replace(':record_point_id', userId);
//                 axios.delete(url)
//                     .then(response => {
//                         Swal.fire({
//                             title: response.data.message,
//                             icon: 'success',
//                             showConfirmButton: false,
//                         });
//                         setTimeout(() => {
//                             location.reload();
//                         }, 1000);
//                     })
//                     .catch(error => {
//                         Swal.fire({
//                             title: 'เกิดข้อผิดพลาด',
//                             text: error.response.data.message,
//                             icon: 'error',
//                             showConfirmButton: false,
//                         });
//                     });
//             }
//         });
//     });
// });

    </script>
@endsection
