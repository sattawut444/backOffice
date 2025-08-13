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
                        <h4 class="card-title mb-0">รายการสั่งซื้อ E-SIME ( vacay ) ทั้งหมด {{ $count }} รายการ</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>
                    <form id="form_search" action="{{ route('OrderVacay') }}" method="GET">
                        @csrf
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center search-container ms-auto">
                                <input type="text" class="form-control me-2" name="search" placeholder="ค้นหา ICCID....."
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
                                    <th>ลำดับ</th>
                                    <th>Number Orders</th>
                                    <th>Name Products</th>
                                    <th>OrderID</th>
                                    <th>ICCID</th>
                                    <th>Internet</th>
                                    <th>Usage</th>
                                    <th>Remaining</th>
                                    <th>Call</th>
                                    <th>Texts</th>
                                    <th>Days</th>
                                    <th>QRcode</th>
                                    <th>Status</th>
                                    <th>Created_at</th>
                                    <th>ActiveTime</th>
                                    <th>Expired_at</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td>{{ $data->firstItem() + $loop->index }}</td>
                                        <td class="text-truncate">{{ $item->number_order }}</td>
                                        <td class="text-truncate">{{ $item->product_name }}</td>
                                        <td class="text-truncate">{{ $item->orderId }}</td>
                                        <td class="text-truncate">{{ $item->iccid }}</td>
                                        <td class="text-truncate">{{ $item->totalGB }} GB</td>
                                        <td class="text-truncate">{{ $item->usage }} MB</td>
                                        <td class="text-truncate">{{ $item->remaining }} GB</td>
                                        <td class="text-truncate">{{ $item->voice }}</td>
                                        <td class="text-truncate">{{ $item->text }}</td>
                                        <td class="text-truncate">{{ $item->validity_date }} Days</td>
                                        <td class="text-truncate"><a href="{{ $item->url }}" target="_blank">Link QRcode</a></td>
                                        <td class="text-truncate"><span class="{{ $item->status == 1 ? 'text-success' : 'text-danger' }}">
                                            {{ $item->status == 1 ? 'Active' : 'Inactive' }}</span></td>
                                        <td class="text-truncate">{{ $item->created_at }}</td>
                                        <td class="text-truncate">{{ $item->activeTime }}</td>
                                        <td class="text-truncate">{{ $item->expired_at }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body">
                        <nav aria-label="...">
                            <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                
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
        document.getElementById('clearBtn').addEventListener('click', function() {
            window.location.href = "{{ route('OrderVacay') }}";
        });
    </script>
@endsection
