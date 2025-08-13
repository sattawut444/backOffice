@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">ตัวแปรตามภาษา</h4>
                    <button class="btn btn-success" onclick="openAddPageModal()">เพิ่มหน้าใหม่</button>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach ($data as $item)
                            <a href="{{ route('view_variables_by_page', ['page' => $item['page']]) }}" class="list-group-item list-group-item-action">
                                {{ $item['page'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Adding New Page -->
<div class="modal fade" id="addPageModal" tabindex="-1" aria-labelledby="addPageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPageModalLabel">เพิ่มหน้าใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addPageForm">
                    <div class="mb-3">
                        <label for="pageName" class="form-label">ชื่อหน้า <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="pageName" name="pageName" placeholder="กรอกชื่อหน้าใหม่">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <button type="button" class="btn btn-primary" onclick="submitAddPage()">บันทึก</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
<script>
    // Function to open the Add Page modal
    function openAddPageModal() {
        const modal = new bootstrap.Modal(document.getElementById('addPageModal'));
        modal.show();
    }

    // Function to submit the new page
    function submitAddPage() {
        const pageName = document.getElementById('pageName').value;

        // Validation
        if (!pageName) {
            Swal.fire('Error!', 'กรุณากรอกชื่อหน้า', 'error');
            return;
        }

        // Send request to add the new page
        axios.post('{{ route('add_page') }}', {
            page: pageName
        })
        .then(response => {
            Swal.fire({
                title: 'บันทึกข้อมูลสำเร็จ',
                icon: 'success',
                showConfirmButton: false,
                timer: 1500
            });
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        })
        .catch(error => {
            Swal.fire('Error!', error.response.data.message, 'error');
        });
    }
</script>
@endsection
