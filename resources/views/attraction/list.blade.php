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
                    <h4 class="card-title mb-0">รายการสินค้า</h4>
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
                                <th>ชื่อสินค้า</th>
                                <th>รายละเอียด</th>
                                <th>ราคา</th>
                                <th>ผู้สร้าง</th>
                                <th>created_at</th>
                                <th>updated_at</th>

                                <th></th>
                            </tr>
                        </thead>
                        @foreach ($attraction_list as $item)
                        <tr>
                            <td>{{ $attraction_list->firstItem() + $loop->index }}</td>

                            <td class="text-truncate">{{ $item->attraction_list_name }}</td>
                            

                            <td class="text-truncate">{{ $item->attraction_list_detail }}</td>
                            <td class="text-truncate">{{ $item->attraction_list_price }}</td>
                            <td class="text-truncate">{{ $item->user_attraction_id }}</td>

                            <td class="text-truncate">{{ $item->created_at }}</td>
                            <td class="text-truncate">{{ $item->updated_at }}</td>



                           
                        </tr> 
                        @endforeach
                       
                    </table>

                </div>
                <div class="card-body">
                    <nav aria-label="...">
                        <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                            @if ($attraction_list->currentPage() != 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $attraction_list->url(1) }}">First</a>
                            </li>
                            @endif
                            @if ($attraction_list->currentPage() > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $attraction_list->previousPageUrl() }}" tabindex="-1">Previous</a>
                            </li>
                            @endif
                            @php
                            $start = max($attraction_list->currentPage() - 1, 1);
                            $end = min($attraction_list->currentPage() + 1, $attraction_list->lastPage());
                            @endphp
                            @for ($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $attraction_list->currentPage() === $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ $attraction_list->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor
                                @if ($attraction_list->currentPage() < $attraction_list->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $attraction_list->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif
                                    @if ($attraction_list->currentPage() != $attraction_list->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $attraction_list->url($attraction_list->lastPage()) }}">Last</a>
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
