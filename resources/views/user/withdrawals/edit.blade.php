{{-- @extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="add-profile">
            <div class="row">
                <div class="col-md-12">
                    <form class="card needs-validation" id="userProfileForm" novalidate>
                        <!-- แก้ไข id ของ input hidden เพื่อให้สอดคล้องกับ Primary Key -->
                        <input type="hidden" id="withdrawals_id" name="withdrawals_id" value="{{ $withdrawals->withdrawals_id }}">

                        <div class="card-header">
                            <h4 class="card-title mb-0">Edit status</h4>
                            <div class="card-options">
                                <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                                        class="fe fe-chevron-up"></i></a>
                                <a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="status">Status</label>
                                    <select class="form-select btn-pill digits" id="status" name="status" required>
                                        <option selected disabled value="">-- กรุณาเลือก Status --</option>
                                        <option value="1" {{ $withdrawals->status == 1 ? 'selected' : '' }}>Complete</option>
                                        <option value="2" {{ $withdrawals->status == 2 ? 'selected' : '' }}>Pending</option>
                                        <option value="3" {{ $withdrawals->status == 3 ? 'selected' : '' }}>Failing</option>
                                    </select>

                                    <div class="invalid-feedback">
                                        <div class="text-danger">กรุณาเลือก Status</div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="card-footer text-end">
                            <button class="btn btn-primary" type="submit">Update</button>
                            <a href="{{ route('withdrawals_dashboard') }}" class="btn btn-dark">กลับ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms)
            .forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        submit_form();
                    }

                    form.classList.add('was-validated');
                }, false);
            });

            function submit_form() {
                event.preventDefault();

                var formData = new FormData();
                formData.append('withdrawals_id', document.getElementById('withdrawals_id').value);
                formData.append('status', document.getElementById('status').value);

                const url = "{{ route('update_withdrawals') }}"; // เปลี่ยน route ให้ตรงกับการอัปเดต
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                axios.post(url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then(function(response) {
                    Swal.fire({
                        title: 'บันทึกข้อมูลสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                    });
                    setTimeout(() => {
                        window.location.href = "{{ route('withdrawals_dashboard') }}"; // กลับไปที่หน้า dashboard
                    }, 2000);
                })
                .catch(function(error) {
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data.message,
                        icon: 'error',
                        showConfirmButton: false,
                    });
                });
            }

    </script>
@endsection --}}
