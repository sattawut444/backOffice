@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="add-profile">
            <div class="row">
                <div class="col-md-12">
                    <form class="card needs-validation" id="userProfileForm" novalidate>
                        <div class="card-header">
                            <h4 class="card-title mb-0">เพิ่มผู้ประกอบการ</h4>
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
                                            required>
                                        <div class="invalid-feedback">Please enter First Name</div>
                                    </div>
                                </div>
                                <!-- Lastname -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input class="form-control" type="text" placeholder="Last Name" id="users_company_lastname"
                                            required>
                                        <div class="invalid-feedback">Please enter Last Name</div>
                                    </div>
                                </div>
                                <!-- Username -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input class="form-control" type="text" placeholder="Username" id="users_company_username"
                                        autocomplete="off",required>
                                        <div class="invalid-feedback">Please enter Username</div>
                                    </div>
                                </div>
                                <!-- Company Name -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Company name</label>
                                        <input class="form-control" type="text" placeholder="Company name" id="users_company_company_name"
                                            required>
                                        <div class="invalid-feedback">Please enter Company name</div>
                                    </div>
                                </div>
                                <!-- Email -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email address</label>
                                        <input class="form-control" type="email" placeholder="Email" id="users_company_email"
                                            required>
                                        <div class="invalid-feedback">Please enter a valid Email</div>
                                    </div>
                                </div>
                                <!-- Phone -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input class="form-control" type="tel" placeholder="Phone" id="users_company_phone" required>
                                        <div class="invalid-feedback">Please enter a valid phone number</div>
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input class="form-control" type="password" placeholder="Password" id="users_company_password"
                                            required>
                                        <div class="invalid-feedback">Please enter Password</div>
                                    </div>
                                </div>
                                <!-- Confirm Password -->
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Confirm Password</label>
                                        <input class="form-control" type="password" placeholder="Confirm Password"
                                            id="confirm_password" required>
                                        <div class="invalid-feedback">Please confirm Password</div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button class="btn btn-primary" type="submit">SAVE</button>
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
            formData.append('users_company_firstname', document.getElementById('users_company_firstname').value);
            formData.append('users_company_lastname', document.getElementById('users_company_lastname').value);
            formData.append('users_company_username', document.getElementById('users_company_username').value);
            formData.append('users_company_company_name', document.getElementById('users_company_company_name').value);
            formData.append('users_company_email', document.getElementById('users_company_email').value);
            formData.append('users_company_phone', document.getElementById('users_company_phone').value);
            formData.append('users_company_password', document.getElementById('users_company_password').value);
            formData.append('confirm_password', document.getElementById('confirm_password').value);

            const url = "{{ route('post_users_company_add') }}";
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
