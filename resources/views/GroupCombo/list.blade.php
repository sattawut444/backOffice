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
                    <h4 class="card-title mb-0">รายการกลุ่มคอมโบสินค้า</h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                        <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                    </div>
                </div>


                <div class="table-responsive add-project">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>รหัสสินค้า</th>
                                <th>สินค้า</th>
                                <th>tags</th>

                                <th>created_at</th>
                                <th>updated_at</th>

                                <th></th>
                            </tr>
                        </thead>
                        @foreach ($products_group_combo_list as $item)
                        <tr>
                            <td>{{ $products_group_combo_list->firstItem() + $loop->index }}</td>

                            <td class="text-truncate">{{ $item->code_products }}</td>
                            <td class="text-truncate" style="white-space: normal; word-wrap: break-word; overflow-wrap: break-word; max-width: 300px;">
                                {{ $GlobalModel->get_name_product($item->products_id) }}
                            </td>

                            <td class="text-truncate">{{ $item->tags }}</td>

                            <td class="text-truncate">{{ $item->created_at }}</td>
                            <td class="text-truncate">{{ $item->updated_at }}</td>



                            {{-- <td class="text-end">
                                        <a class="icon" href="{{ route('package_product_edit', ['id' => $item->package_product_id]) }}"></a>
                            <a class="btn btn-primary btn-sm" href="{{ route('package_product_edit', ['id' => $item->package_product_id]) }}"><i class="fa fa-pencil"></i> Edit</a>
                            <button class="btn btn-danger btn-sm deletepackage" data-user-id="{{ $item->package_product_id }}"><i class="fa fa-trash"></i> Delete</button>
                            </td>
                        </tr> --}}
                        @endforeach
                        <tbody>
                            {{-- <tfoot>
                                    <tr>
                                        <td colspan="2"><strong>รวมทั้งหมด:</strong></td>
                                        <td><strong>{{ number_format($total_price, 2) }} บาท</strong></td>
                            <td colspan="3"></td>
                            </tr>
                            </tfoot> --}}

                        </tbody>
                    </table>

                </div>
                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @if ($products_group_combo_list->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $products_group_combo_list->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($products_group_combo_list->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $products_group_combo_list->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($products_group_combo_list->currentPage() - 1, 1);
                            $end = min($products_group_combo_list->currentPage() + 1, $products_group_combo_list->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $products_group_combo_list->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $products_group_combo_list->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($products_group_combo_list->currentPage() < $products_group_combo_list->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products_group_combo_list->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($products_group_combo_list->currentPage() != $products_group_combo_list->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products_group_combo_list->url($products_group_combo_list->lastPage()) }}">Last</a>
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

</script>
@endsection
