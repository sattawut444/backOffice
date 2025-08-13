@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการสินค้า NTA ทั้งหมด {{ $countnta }} รายการ </h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <form id="form_search" action="{{ route('dashboardnta') }}" method="GET">
                        @csrf
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center search-container ms-auto">
                                <input type="text" class="form-control me-2" name="search" placeholder="ค้นหา..."
                                    value="{{ $search }}" style="flex-grow: 1;">
                                <button type="submit" class="btn btn-primary me-2">ค้นหา</button>
                                <button type="button" id="clearBtn" class="btn btn-light me-2">ล้าง</button>
                            </div>
                        </div>
                    </form>


                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th scope="col">ลำดับ</th>
                                    <th scope="col">ชื่อ</th>
                                    <th scope="col">สถานะ</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($nta as $item)
                                    <tr>
                                        <td>{{ $nta->firstItem() + $loop->index }}</td>
                                        <td class="text-truncate" style="max-width: 600px;">{{ $item->name }}</td>
                                        <td><span class="badge bg-success p-2">Active</span></td>
                                        <td>
                                            <a href="{{ route('addproductnta', ['id' => $item->id_index, 'partner_id' => 2]) }}"
                                                class="btn btn-primary btn-sm">
                                                <i class="fa fa-pencil"></i> เพิ่มสินค้า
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
                                <!-- First Page Link -->
                                @if ($nta->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $nta->url(1) }}">First</a>
                                    </li>
                                @endif

                                <!-- Previous Page Link -->
                                @if ($nta->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $nta->previousPageUrl() }}"
                                            tabindex="-1">Previous</a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @php
                                    // Calculate the range of pages to show
                                    $start = max($nta->currentPage() - 1, 1);
                                    $end = min($nta->currentPage() + 1, $nta->lastPage());
                                @endphp

                                @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $nta->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $nta->url($i) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                <!-- Next Page Link -->
                                @if ($nta->currentPage() < $nta->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $nta->nextPageUrl() }}">Next</a>
                                    </li>
                                @endif

                                <!-- Last Page Link -->
                                @if ($nta->currentPage() != $nta->lastPage())
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="{{ $nta->url($nta->lastPage()) }}">Last</a>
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
    <script>
        document.getElementById('clearBtn').addEventListener('click', function() {
            window.location.href = "{{ route('dashboardnta') }}";
        });
    </script>
@endsection