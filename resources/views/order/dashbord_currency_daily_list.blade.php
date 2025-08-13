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
                            <h4 class="card-title mb-0">ตารางเปรียบเทียบค่าเงิน</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        {{-- <div class="card-header d-flex justify-content-between align-items-center">
                            <form id="form_search" action="{{ route('currency_daily_list') }}" method="GET" class="w-100">
                                @csrf
                                <div class="row w-100 align-items-center">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="start_date">
                                                <h5><b>วันที่เริ่มต้น:</b></h5>
                                            </label>
                                            <input class="form-control" id="start_date" type="date"  value="{{ $start_date }}">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="end_date">
                                                <h5><b>วันที่สิ้นสุด:</b></h5>
                                            </label>
                                            <input class="form-control" id="end_date" type="date" value="{{ $end_date }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex justify-content-end align-items-center">
                                        <button type="submit" class="btn btn-primary mr-3">ค้นหา</button>
                                    </div>
                                </div>
                            </form>
                        </div> --}}

                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th style="position: sticky; left: 0; background-color: white; z-index: 2; width: 50px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">No.</th>
                                        <th>วันที่</th>
                                        <th>ราคาค่าเงิน JPY ต่อบาท</th>
                                        <th>ราคาค่าเงิน USD ต่อบาท</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($currency_daily_list as $item)
                                        <tr>
                                            <td style="position: sticky; left: 0; background-color: white; z-index: 2; width: 50px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);">{{ $currency_daily_list->firstItem() + $loop->index }}</td>
                                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                            <td>{{ $item->price	 }}</td>
                                            <td>{{ $item->price_usd	 }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>


                        </div>
                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- First Page Link -->
                                    @if ($currency_daily_list->currentPage() != 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $currency_daily_list->url(1) }}">First</a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($currency_daily_list->currentPage() > 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $currency_daily_list->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                        // Calculate the range of pages to show
                                        $start = max($currency_daily_list->currentPage() - 1, 1);
                                        $end = min($currency_daily_list->currentPage() + 1, $currency_daily_list->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                        <li class="page-item {{ $currency_daily_list->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $currency_daily_list->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($currency_daily_list->currentPage() < $currency_daily_list->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $currency_daily_list->nextPageUrl() }}">Next</a>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($currency_daily_list->currentPage() != $currency_daily_list->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $currency_daily_list->url($currency_daily_list->lastPage()) }}">Last</a>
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
