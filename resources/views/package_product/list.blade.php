@php
    $GlobalModel = new \App\Models\GlobalModel();
    use Carbon\Carbon;
@endphp
@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการ แพ็คเกจสินค้า</h4>
                        <div class="card-options">
                            <a class="card-options-collapse" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                            <a class="card-options-remove" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a>
                        </div>
                    </div>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <a class="icon" href="{{ route('package_product_dashboard') }}"></a>
                        <a class="btn btn-primary btn-sm" href="{{ route('package_product_dashboard') }}">
                            กลับ
                        </a>
                    </div>

                    <!-- ตารางแสดงสินค้า -->
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Product</th>
                                    <th>Product Plan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($package_product_list as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $GlobalModel->get_name_product($item->products_id) }}</td>
                                        <td>{{ $GlobalModel->get_name_product_plan($item->products_plans_id) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Links -->
                    {{ $package_product_list->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
