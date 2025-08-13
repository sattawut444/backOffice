@php
    $GlobalModel = new \App\Models\GlobalModel();
    use Carbon\Carbon;
@endphp
@extends('layouts')
@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายละเอียดรายการ {{ $order->number_order }}</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>

                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ url()->previous() }}"></a>
                            <a class="btn btn-light btn-sm" href="{{ url()->previous() }}">กลับ</a>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>partner</th>
                                        <th>รหัสสินค้า</th>
                                        <th>product</th>
                                        <th>product plans</th>
                                        <th>ราคาก่อนเเปลง</th>
                                        <th>ราคา</th>
                                        <th>ประเภท</th>
                                        <th>ชื่อผู้เดินทาง</th>
                                        <th>passport</th>
                                        <th>วันใช้งานจริง</th>
                                        <th>สถานะการใช้คูปอง NTA</th>
                                        <th>ไฟล์ตั๋ว</th>
                                        <th>ไฟล์ตั๋ว2</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order_traveler as $item)
                                        @if ($item->type_form_linktivity == 10)
                                            <tr>
                                                <td>{{ $order_traveler->firstItem() + $loop->index }}</td>
                                                <td>{{ $item->source }}</td>
                                                <td class="text-truncate" style="max-width: 600px;">
                                                    {{ $item->code_products }}</td>
                                                <td class="text-truncate" style="max-width: 600px;">
                                                    {{ $GlobalModel->get_name_product($item->products_id) }}</td>
                                                <td class="text-truncate" style="max-width: 600px;">
                                                    {{ $GlobalModel->get_name_product_plan($item->products_plans_id) }}</td>
                                                <td class="text-truncate" style="max-width: 600px;">
                                                    {{ $GlobalModel->get_price_product_plan($item->products_plans_id) }}
                                                </td>
                                                <td class="text-truncate" style="max-width: 600px;">
                                                    {{ number_format($item->price, 0, '.', ',') }}
                                                </td>
                                                <td>{{ $item->type }}</td>
                                                <td class="text-truncate" style="max-width: 600px;">
                                                    {{ $GlobalModel->get_prefix($item->prefix) }}
                                                    {{ $item->firstname }} {{ $item->lastname }}
                                                </td>
                                                <td>{{ $item->passport }}</td>
                                                <td>{{ Carbon::parse($item->day_use)->format('d-m-Y') }}</td>
                                                <td>{{ $item->source }}</td>
                                                @if ($item->source == 'nta' && $item->status_download == 1)
                                                    <td>{{ $GlobalModel->get_change_status($item->nta_ticket_no) }}</td>
                                                    {{-- <td>555</td> --}}
                                                @else
                                                    <td>ไม่ระบุ</td>
                                                @endif

                                                @if ($item->path_vouher)
                                                    <td>
                                                        <a class="text-truncate" style="max-width: 600px;"
                                                            href="{{ $GlobalModel->get_url_voucher($item->path_vouher) }}">Link</a>
                                                    </td>
                                                @else
                                                    <td>-</td>
                                                @endif
                                                @if ($item->path_vouher2)
                                                    <td>
                                                        <a class="text-truncate" style="max-width: 600px;"
                                                            href="{{ $GlobalModel->get_url_voucher($item->path_vouher2) }}">Link</a>
                                                    </td>
                                                @else
                                                    <td>-</td>
                                                @endif
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- First Page Link -->
                                    @if ($order_traveler->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order_traveler->url(1) }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($order_traveler->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order_traveler->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($order_traveler->currentPage() - 1, 1);
                                        $end = min($order_traveler->currentPage() + 1, $order_traveler->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $order_traveler->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link"
                                                href="{{ $order_traveler->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($order_traveler->currentPage() < $order_traveler->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $order_traveler->nextPageUrl() }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($order_traveler->currentPage() != $order_traveler->lastPage())
                                        <li class="page-item">
                                            <a class="page-link"
                                                href="{{ $order_traveler->url($order_traveler->lastPage()) }}">Last</a>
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
