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
                            {{-- <h4 class="card-title mb-0">User Order{{$users_applications->firstname}}</h4> --}}
                            <h4 class="card-title mb-0">
                                User Order {{ $users_applications->first() ? $users_applications->first()->firstname : 'No Data' }}
                            </h4>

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
                                        <th>ประวัติการสั่งซื้อ</th>
                                        {{-- <th>คะแนน</th> --}}
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($users_applications as $item)
                                        <tr>
                                            <td>{{ $users_applications->firstItem() + $loop->index }}</td>

                                            <td><a href="{{ route('users_view_orderlist', ['id' => $item->order_id]) }}">
                                                {{ $item->number_order }} </a></td>
                                            {{-- <td>
                                                    <a href="{{ route('users_view_recordpoint', ['id' => $item->users_applications_id]) }}">
                                                        {{ $item->point }}
                                                    </a>
                                            </td> --}}
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    @if ($users_applications->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $users_applications->previousPageUrl() }}" tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    @for ($i = 1; $i <= $users_applications->lastPage(); $i++)
                                        <li class="page-item {{ $users_applications->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $users_applications->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    @if ($users_applications->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $users_applications->nextPageUrl() }}">Next</a>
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
