@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">รายการ Sales Report Product </h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>

                    <div class="card-header">

                        <a class="icon" href="{{ route('sales_report_product_add') }}"></a>
                        <a class="btn btn-primary btn-sm" href="{{ route('sales_report_product_add') }}">
                            <i class="icon-plus"></i> เพิ่มแพ็คเกจ
                        </a>

                    </div>

                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>detail</th>
                                    <th>created_at</th>
                                    <th>updated_at</th>


                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sales_report_product as $item)
                                    <tr>
                                        <td>{{ $sales_report_product->firstItem() + $loop->index }}</td>

                                        <!-- ตรวจสอบให้ใช้ id ที่ถูกต้อง -->
                                        <td>
                                            <a href="{{ route('sales_report_product_list', ['id' =>  $item->sales_report_product_id]) }}">
                                                {{ $item->detail }}</a>
                                        </td>
                                        <td>{{ $item->created_at }}</td>
                                        <td>{{ $item->updated_at }}</td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>
                    </div>

                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                @if ($sales_report_product->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sales_report_product->url(1) }}">First</a>
                                    </li>
                                @endif
                                @if ($sales_report_product->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sales_report_product->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                @endif
                                @php
                                    $start = max($sales_report_product->currentPage() - 1, 1);
                                    $end = min($sales_report_product->currentPage() + 1, $sales_report_product->lastPage());
                                @endphp
                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $sales_report_product->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $sales_report_product->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor
                                @if ($sales_report_product->currentPage() < $sales_report_product->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sales_report_product->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif
                                @if ($sales_report_product->currentPage() != $sales_report_product->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sales_report_product->url($sales_report_product->lastPage()) }}">Last</a>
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


