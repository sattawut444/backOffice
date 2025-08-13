@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0 text-sm">Log รายการราคาสินค้า เดือน {{ $month }} ปี {{ $year }}
                    </h4>
                    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#"
                            data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                </div>

                <form id="form_search" action="{{ route('dashboard_price_product_step2') }}" method="GET"
                    class="card-header d-flex justify-content-between align-items-center">
                    @csrf
                    <input type="hidden" id="year" name="year" value="{{ $year }}">
                    <input type="hidden" id="month" name="month" value="{{ $month }}">
                    <div class="me-4">
                        <label for="startDaySelect" class="form-label text-sm">วันเริ่มต้น</label>
                        <select class="form-select form-select-sm" id="startDaySelect" name="start_day">
                            <option value="" selected>กรูณาเลือก วันเริ่มต้น</option>
                            @for ($day = 1; $day <= 31; $day++)
                                <option value="{{ str_pad($day, 2, '0', STR_PAD_LEFT) }}"
                                    @if ($start_day == str_pad($day, 2, '0', STR_PAD_LEFT)) selected @endif>{{ $day }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="me-4">
                        <label for="endDaySelect" class="form-label text-sm">วันสิ้นสุด</label>
                        <select class="form-select form-select-sm" id="endDaySelect" name="end_day">
                            <option value="" selected>กรูณาเลือก วันสิ้นสุด</option>
                            @for ($day = 1; $day <= 31; $day++)
                                <option value="{{ str_pad($day, 2, '0', STR_PAD_LEFT) }}"
                                    @if ($end_day == str_pad($day, 2, '0', STR_PAD_LEFT)) selected @endif>{{ $day }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="me-4">
                        <label for="search_name" class="form-label text-sm">ค้นหาชื่อ product หรือ product plan</label>
                        <input type="text" class="form-control form-control-sm me-2" name="search_name"
                            placeholder="ค้นหา...ชื่อ Product หรือ Product Plan" value="{{ $search_name }}">
                    </div>
                    <div class="me-4">
                        <label for="search_price" class="form-label text-sm">ค้นหา original_amount หรือ initial_price และ
                            price</label>
                        <input type="text" class="form-control form-control-sm me-2" name="search_price"
                            placeholder="ค้นหา...original_amount หรือ initial_price และ price" value="{{ $search_price }}">
                    </div>
                    <div class="d-flex align-items-center search-container ms-auto">
                        <button type="submit" class="btn btn-primary btn-sm me-2">ค้นหา</button>
                        <a href="{{ route('dashboard_price_product_step2', ['year' => $year, 'month' => $month]) }}" class="btn btn-light btn-sm me-2">ล้าง</a>
                    </div>
                </form>
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center search-container ms-auto">

                        <form action="{{ route('export_excel') }}" method="POST">
                            @csrf
                            <input type="hidden" name="year" value="{{ $year }}">
                            <input type="hidden" name="month" value="{{ $month }}">
                            <input type="hidden" name="start_day" value="{{ $start_day }}">
                            <input type="hidden" name="end_day" value="{{ $end_day }}">
                            <input type="hidden" name="search_name" value="{{ $search_name }}">
                            <input type="hidden" name="search_price" value="{{ $search_price }}">
                            <button type="submit" class="btn btn-success me-2">Export</button>
                        </form>
                    </div>
                </div>

                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead class="text-xs">
                            <tr>
                                <th>No</th>
                                <th>product</th>
                                <th>product plan</th>
                                <th>original_amount</th>
                                <th>initial_price</th>
                                <th>price</th>
                                <th>created_at</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs"> <!-- Changed from text-sm to text-xs -->
                            @foreach ($logs as $item)
                                <tr>
                                    <td>{{ $logs->firstItem() + $loop->index }}</td>
                                    <td class="text-truncate" style="max-width: 600px;">{{ $item->product_name }}</td>
                                    <td class="text-truncate" style="max-width: 600px;">{{ $item->day }} {{ $item->name }}</td>
                                    <td>{{ number_format($item->original_amount, 0, '.', ',') }} JPY</td>
                                    <td>{{ number_format($item->initial_price, 2, '.', ',') }} THB</td>
                                    <td>{{ number_format($item->price, 2, '.', ',') }} THB</td>
                                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                

                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @php
                                $paginationParams = [
                                    'year' => $year,
                                    'month' => $month,
                                    'start_day' => $start_day,
                                    'end_day' => $end_day,
                                    'search_name' => $search_name,
                                    'search_price' => $search_price
                                ];
                            @endphp
                
                            <!-- First Page Link -->
                            @if ($logs->currentPage() != 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $logs->appends($paginationParams)->url(1) }}">First</a>
                                </li>
                            @endif
                
                            <!-- Previous Page Link -->
                            @if ($logs->currentPage() > 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $logs->appends($paginationParams)->previousPageUrl() }}" tabindex="-1">Previous</a>
                                </li>
                            @endif
                
                            <!-- Pagination Elements -->
                            @php
                                $start = max($logs->currentPage() - 1, 1);
                                $end = min($logs->currentPage() + 1, $logs->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $logs->currentPage() === $i ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $logs->appends($paginationParams)->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor
                
                            <!-- Next Page Link -->
                            @if ($logs->currentPage() < $logs->lastPage())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $logs->appends($paginationParams)->nextPageUrl() }}">Next</a>
                                </li>
                            @endif
                
                            <!-- Last Page Link -->
                            @if ($logs->currentPage() != $logs->lastPage())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $logs->appends($paginationParams)->url($logs->lastPage()) }}">Last</a>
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
