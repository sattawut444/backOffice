@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        รายการ Model Trip Planner eSim ทั้งหมด {{ $tripPlannerData->total() }} รายการ
                    </h4>
                    <div class="card-options">
                        <a class="card-options-collapse" data-bs-toggle="card-collapse">
                            <i class="fe fe-chevron-up"></i>
                        </a>
                        <a class="card-options-remove" data-bs-toggle="card-remove">
                            <i class="fe fe-x"></i>
                        </a>
                    </div>
                </div>
                <div class="card-header d-flex justify-content-between align-items-center">
                    <a class="btn btn-primary btn-sm" href="{{ route('trip_planner_model_esim_add') }}">
                        <i class="icon-plus"></i> Add
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                            <tr>
                                <th>ลำดับ</th>
                                <th>จำนวนวัน</th>
                                <th>ชื่อ eSim</th>
                                <th>แพ็กสินค้า</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tripPlannerData as $item)
                            <tr>
                                <td>{{ $item->model_trip_planner_product_other_id }}</td>
                                <td>{{ $item->day }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->plan_day }} {{ $item->plan_name }}</td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                        href="{{ route('trip_planner_model_esim_edit', ['id' => $item->model_trip_planner_product_other_id]) }}">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                    <button class="btn btn-danger btn-sm deletemodeltripplanner" data-user-id="{{ $item->model_trip_planner_product_other_id }}">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <nav>
                        {{ $tripPlannerData->links('pagination::bootstrap-4') }}
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
  document.querySelectorAll('.deletemodeltripplanner').forEach(button => {
    button.addEventListener('click', function () {
        const userId = this.getAttribute('data-user-id');
        
        Swal.fire({
            title: 'คุณต้องการลบ eSIM นี้หรือไม่?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'ตกลง',
            cancelButtonText: 'ยกเลิก',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                const url =
                "{{ route('trip_planner_model_esim_delete', ['id' => ':userId']) }}"
                .replace(
                    ':userId', userId);
                axios.delete(url)
                .then(response => {
                    if (response.data.message) {
                        Swal.fire({
                            title: 'ลบสำเร็จ',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        setTimeout(() => location.reload(), 1500);
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response?.data?.message || 'ไม่สามารถลบข้อมูลได้',
                        icon: 'error',
                        confirmButtonText: 'ตกลง'
                    });
                });
            }
        });
    });
});
</script>
@endsection
