@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')
@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">User Dashboard</h4>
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
                                        <th>ชื่อ - นามสกุล</th>
                                        <th>เบอร์</th>
                                        <th>Email</th>
                                        <th>Status Email</th>
                                        <th>Status Phone</th>
                                        {{-- <th>ประวัติการสั่งซื้อ</th> --}}
                                        <th>คะแนน</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($users_applications as $item)
                                        <tr>
                                            <td>{{ $users_applications->firstItem() + $loop->index }}</td>
                                            <td>
                                                @if($item->firstname && $item->lastname)
                                                <a href="{{ route('users_view_users_order', ['id' => $item->users_applications_id]) }}">
                                                    {{ $item->firstname }} {{ $item->lastname }}
                                                </a>

                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>{{ $item->tel ?? '-' }}</td>
                                            <td>{{ $item->email }}</td>
                                            <td>
                                                @if($item->status_confirm_email == 1)
                                                    ยืนยันตัวตนแล้ว
                                                @else
                                                    ยังไม่ยืนยัน
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->status_confirm_phone == 1)
                                                    ยืนยันการใช้เบอร์มือถือ
                                                @else
                                                    ยังไม่ระบุเบอร์มือถือ
                                                @endif
                                            </td>
                                            {{-- <td><a href="{{ route('users_view_orderlist', ['id' => $item->order_id]) }}">
                                                {{ $item->number_order }} </a></td> --}}
                                            <td>
                                                    <a href="{{ route('users_view_recordpoint', ['id' => $item->users_applications_id]) }}">
                                                        {{ $item->point }}
                                                    </a>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                @if ($users_applications->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_applications->url(1) }}">First</a>
                                    </li>
                                @endif
                                @if ($users_applications->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_applications->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                @endif
                                @php
                                    $start = max($users_applications->currentPage() - 1, 1);
                                    $end = min($users_applications->currentPage() + 1, $users_applications->lastPage());
                                @endphp
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $users_applications->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $users_applications->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($users_applications->currentPage() < $users_applications->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_applications->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif
                                @if ($users_applications->currentPage() != $users_applications->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users_applications->url($users_applications->lastPage()) }}">Last</a>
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
