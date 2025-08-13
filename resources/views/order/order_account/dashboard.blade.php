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
                            <h4 class="card-title mb-0">รายการ สรุปOrder </h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        {{-- <div class="card-header d-flex justify-content-between align-items-center">
                            <form id="form_search" action="{{ route('order_dashboard') }}" method="GET" class="w-100">
                                @csrf
                                <div class="row align-items-center w-100">

                                    <div class="col ml-auto"></div>
                                    <div class="col-auto">
                                        <input type="text" class="form-control" name="search" placeholder="ค้นหา..."
                                            value="{{ $search }}" style="width: auto; min-width: 200px;">
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary">ค้นหา</button>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" id="clearBtn" class="btn btn-light">ล้าง</button>
                                    </div>
                                </div>
                            </form>
                        </div> --}}

                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>วันที่</th>
                                        <th>จำนวนรายการสั่งซื้อ</th>
                                        <th>ยอดรวม</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order as $item)
                                        <tr>
                                            <td>{{ $order->firstItem() + $loop->index }}</td>
                                            <td>{{ $item->date }}</td>
                                            <td>{{ $item->total_orders }}</td>
                                            <td>{{ $item->total_price }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- First Page Link -->
                                    @if ($order->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order->url(1) }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($order->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($order->currentPage() - 1, 1);
                                        $end = min($order->currentPage() + 1, $order->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $order->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $order->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($order->currentPage() < $order->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order->nextPageUrl() }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($order->currentPage() != $order->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order->url($order->lastPage()) }}">Last</a>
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
