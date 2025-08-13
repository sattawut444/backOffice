@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="add-profile">
            <div class="row">
                <div class="col-md-12">
                    <form class="card needs-validation" id="userProfileForm" novalidate>
                        <!-- แก้ไข id ของ input hidden เพื่อให้สอดคล้องกับ Primary Key -->
                        <input type="hidden" id="users_company_id" name="users_company_id" value="{{ $users_company->users_company_id }}">

                        <div class="card-header">
                            <h4 class="card-title mb-0">Edit User Profile</h4>
                            <div class="card-options">
                                <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                                        class="fe fe-chevron-up"></i></a>
                                <a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <!-- Firstname -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">First Name</label>
                                        <input class="form-control" type="text" placeholder="First Name" id="users_company_firstname"
                                            value="{{ $users_company->firstname }}" required>
                                        <div class="invalid-feedback">Please enter First Name</div>
                                    </div>
                                </div>
                                <!-- Lastname -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input class="form-control" type="text" placeholder="Last Name" id="users_company_lastname"
                                            value="{{ $users_company->lastname }}" required>
                                        <div class="invalid-feedback">Please enter Last Name</div>
                                    </div>
                                </div>
                                <!-- Company Name -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Company name</label>
                                        <input class="form-control" type="text" placeholder="Company name" id="users_company_company_name"
                                            value="{{ $users_company->company_name }}" required>
                                        <div class="invalid-feedback">Please enter Company name</div>
                                    </div>
                                </div>
                                <!-- Email -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email address</label>
                                        <input class="form-control" type="email" placeholder="Email" id="users_company_email"
                                            value="{{ $users_company->email }}" required>
                                        <div class="invalid-feedback">Please enter a valid Email</div>
                                    </div>
                                </div>
                                <!-- Phone -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input class="form-control" type="tel" placeholder="Phone" id="users_company_phone"
                                            value="{{ $users_company->phone }}" required>
                                        <div class="invalid-feedback">Please enter a valid phone number</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-end">
                            <button class="btn btn-primary" type="submit">Update</button>
                            <a href="{{ route('users_company_dashboard') }}" class="btn btn-dark">กลับ</a>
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
            formData.append('users_company_id', document.getElementById('users_company_id').value);
            formData.append('users_company_firstname', document.getElementById('users_company_firstname').value);
            formData.append('users_company_lastname', document.getElementById('users_company_lastname').value);
            formData.append('users_company_company_name', document.getElementById('users_company_company_name').value);
            formData.append('users_company_email', document.getElementById('users_company_email').value);
            formData.append('users_company_phone', document.getElementById('users_company_phone').value);

            const url = "{{ route('update_users_company') }}";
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
