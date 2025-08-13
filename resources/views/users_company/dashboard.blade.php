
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
                        <h4 class="card-title mb-0">รายการ ผู้ประกอบการ</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <form id="form_search" action="{{ route('users_company_dashboard') }}" method="GET" class="w-100">
                            @csrf
                            <div class="row align-items-center w-100">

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
                            </div>
                        </form>
                        <a class="icon" href="{{ route('users_company_add') }}"></a>
                        <a class="btn btn-primary btn-sm" href="{{ route('users_company_add') }}">
                            เพิ่ม
                        </a>
                    </div>
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>Username</th>
                                    <th>Company name</th>
                                    <th>Full-Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>created_at</th>
                                    <th>updated_at</th>
                                    <th></th>
                                    
                                </tr>
                            </thead>
                            @foreach ($users_company as $item)
                                <tr>
                                    <td>{{ $users_company->firstItem() + $loop->index }}</td>
                                    <td class="text-truncate">{{ $item->username }}</td>
                                    <td class="text-truncate">{{ $item->company_name }}</td>
                                    <td class="text-truncate">{{ $item->firstname  }} {{ $item->lastname}}</td>
                                    <td class="text-truncate">{{ $item->phone }}</td>
                                    <td class="text-truncate">{{ $item->email }}</td>
                                    <td class="text-truncate">{{ $item->created_at }}</td>
                                    <td class="text-truncate">{{ $item->updated_at }}</td>
                                    <td class="text-end">
                                        <a class="icon" href="{{ route('users_company_edit', ['id' => $item->users_company_id]) }}"></a>
                                        <a class="btn btn-primary btn-sm" href="{{ route('users_company_edit', ['id' => $item->users_company_id]) }}"><i class="fa fa-pencil"></i> Edit</a>
                                        <button class="btn btn-danger btn-sm deleteusers_company" data-user-id="{{ $item->users_company_id }}"><i class="fa fa-trash"></i> Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                            <tbody>

                            </tbody>
                        </table>

                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                @if ($users_company->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_company->url(1) }}">First</a>
                                    </li>
                                @endif
                                @if ($users_company->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_company->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                @endif
                                @php
                                    $start = max($users_company->currentPage() - 1, 1);
                                    $end = min($users_company->currentPage() + 1, $users_company->lastPage());
                                @endphp
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $users_company->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $users_company->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($users_company->currentPage() < $users_company->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_company->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif
                                @if ($users_company->currentPage() != $users_company->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_company->url($users_company->lastPage()) }}">Last</a>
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
        const deleteButtons = document.querySelectorAll('.deleteusers_company');

deleteButtons.forEach(button => {
    button.addEventListener('click', () => {
        const userId = button.getAttribute('data-user-id');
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
                const url = "{{ route('deleteusers_company', ['id' => ':users_company_id']) }}"
                    .replace(':users_company_id', userId);
                axios.delete(url)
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
                        Swal.fire({
                            title: 'เกิดข้อผิดพลาด',
                            text: error.response.data.message,
                            icon: 'error',
                            showConfirmButton: false,
                        });
                    });
            }
        });
    });
});

    </script>
@endsection
