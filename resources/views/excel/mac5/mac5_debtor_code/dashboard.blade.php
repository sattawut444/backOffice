@php
$GlobalModel = new \App\Models\GlobalModel();
// จัดกลุ่มข้อมูลตาม order_id และนับจำนวน
$shownCodes = []; // ตัวแปรเก็บ code_user ที่แสดงแล้ว
@endphp

@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">รายงานรหัสลูกหนี้</h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>

                <div class="card-header">
                    <a href="{{ route('Debtor_Code_export', [
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date'),
                            'search_term' => request('search_term'),
                            'source' => request('source')
                        ]) }}" class="btn btn-success btn-sm">
                        <i class="fe fe-download"></i> Export to Excel
                    </a>
                </div>


                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>รหัสลูกค้า</th>
                                <th>รหัสกลุ่มลูกหนี้</th>
                                <th>ชื่อลูกค้า(อังกฤษ)</th>
                                <th>ที่อยู่ไทยบรรทัด</th>
                                <th>เบอร์โทรศัพท์</th>
                                <th>อีเมล</th>
                                <th>ภาษี</th>
                                <th>สาขา</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $shownNames = []; // ตัวแปรเก็บชื่อ-นามสกุลที่แสดงแล้ว
                            @endphp
                            @foreach ($order as $item)
                            @php
                            $fullName = $item->firstname . ' ' . $item->lastname; // รวมชื่อและนามสกุล
                            @endphp
                            @if(in_array($fullName, $shownNames))
                            @continue {{-- ข้ามแถวที่มีชื่อ-นามสกุลซ้ำ --}}
                            @endif

                            <tr>
                                <td>{{ $order->firstItem() + $loop->index }}</td>
                                <td>{{ $item->code_user ?? '-' }}</td>
                                <td>02</td>
                                <td>{{ $item->firstname }} {{ $item->lastname }}</td>
                                <td>{{ $item->address ?? 0 }}</td>
                                <td>{{ $item->phone_number ?? '-' }}</td>
                                <td>{{ $item->email ?? '-' }}</td>
                                <td>7</td>
                                <td>00000</td>
                            </tr>

                            @php
                            $shownNames[] = $fullName; // เพิ่มชื่อ-นามสกุลที่แสดงแล้วเข้าไปในตัวแปร
                            @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>


                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @if ($order ->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $order ->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($order ->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $order ->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($order ->currentPage() - 1, 1);
                            $end = min($order ->currentPage() + 1, $order ->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $order ->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $order ->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($order ->currentPage() < $order ->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $order ->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($order ->currentPage() != $order ->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $order->url($order ->lastPage()) }}">Last</a>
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


@endsection