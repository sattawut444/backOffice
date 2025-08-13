@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="add-profile">
            <div class="row">
                <div class="col-md-12">
                    <form class="card needs-validation" id="userProfileForm" novalidate>
                        <!-- แก้ไข id ของ input hidden เพื่อให้สอดคล้องกับ Primary Key -->
                        <input type="hidden" id="rate_point_id" name="rate_point_id" value="{{ $rate_point->rate_point_id }}">

                        <div class="card-header">
                            <h4 class="card-title mb-0">Edit Rate Point</h4>
                            <div class="card-options">
                                <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                                        class="fe fe-chevron-up"></i></a>
                                <a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Rate Price</label>
                                        <input class="form-control" type="text" placeholder="rate price" id="rate_point_rate_price"
                                            value="{{ $rate_point->rate_price }}" required>
                                        <div class="invalid-feedback">Please enter rate price</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Mini Withdrawal</label>
                                        <input class="form-control" type="text" placeholder="mini_withdrawal" id="rate_point_mini_withdrawal"
                                            value="{{ $rate_point->mini_withdrawal }}" required>
                                        <div class="invalid-feedback">Please enter mini_withdrawal</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">

                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Max Withdrawal</label>
                                        <input class="form-control" type="text" placeholder="max_withdrawal" id="rate_point_max_withdrawal"
                                            value="{{ $rate_point->max_withdrawal }}" required>
                                        <div class="invalid-feedback">Please enter max_withdrawal</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">

                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Rate To Baht</label>
                                        <input class="form-control" type="text" placeholder="rate_to_baht" id="rate_point_rate_to_baht"
                                            value="{{ $rate_point->rate_to_baht }}" required>
                                        <div class="invalid-feedback">Please enter rate to baht</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-end">
                            <button class="btn btn-primary" type="submit">Update</button>
                            <a href="{{ route('rate_point_dashboard') }}" class="btn btn-dark">กลับ</a>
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
                formData.append('rate_point_id', document.getElementById('rate_point_id').value);
                formData.append('rate_point_rate_price', document.getElementById('rate_point_rate_price').value);
                formData.append('rate_point_mini_withdrawal', document.getElementById('rate_point_mini_withdrawal').value);
                formData.append('rate_point_max_withdrawal', document.getElementById('rate_point_max_withdrawal').value);
                formData.append('rate_point_rate_to_baht', document.getElementById('rate_point_rate_to_baht').value);

                const url = "{{ route('update_rate_point') }}";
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
                        location.reload();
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
@endsection
