@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="add-profile">
            <div class="row">
                <div class="col-md-12">
                    <form class="card needs-validation" id="userProfileForm" novalidate>
                        <div class="card-header">
                            <h4 class="card-title mb-0">Add User Profile</h4>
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
                                        <label class="form-label">First Name</label>
                                        <input class="form-control" type="text" placeholder="First Name" id="firstname"
                                            required>
                                        <div class="invalid-feedback">Please enter First Name</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input class="form-control" type="text" placeholder="Last Name" id="lastname"
                                            required>
                                        <div class="invalid-feedback">Please enter Last Name</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input class="form-control" type="text" placeholder="Username" id="username"
                                            required>
                                        <div class="invalid-feedback">Please enter Username</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email address</label>
                                        <input class="form-control" type="email" placeholder="Email" id="email"
                                            required>
                                        <div class="invalid-feedback">Please enter a valid Email</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input class="form-control" type="password" placeholder="Password" id="password"
                                            required>
                                        <div class="invalid-feedback">Please enter Password</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Confirm Password</label>
                                        <input class="form-control" type="password" placeholder="Confirm Password"
                                            id="confirm_password" required>
                                        <div class="invalid-feedback">Please confirm Password</div>
                                    </div>
                                </div>
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="validationTooltip04">Role</label>
                                    <select class="form-select" id="validationTooltip04" required>
                                        <option selected="" disabled="" value="">-- Please select Role --
                                        </option>
                                        @foreach ($role as $item)
                                            <option value="{{ $item->role_id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Please select a Role</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button class="btn btn-primary" type="submit">SAVE</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation');

        // Loop over them and prevent submission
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

            var firstname = document.getElementById('firstname').value;
            var lastname = document.getElementById('lastname').value;
            var username = document.getElementById('username').value;
            var email = document.getElementById('email').value;
            var roleSelect = document.getElementById('validationTooltip04').value;
            var password = document.getElementById('password').value.trim();
            var confirm_password = document.getElementById('confirm_password').value.trim();

            if (password !== confirm_password) {
                Swal.fire({
                    icon: "error",
                    title: "กรุณากรอก password เเละ confirm_password ให้ตรงกัน",
                    showConfirmButton: false
                });
            }


            var formData = new FormData();
            formData.append('firstname', firstname);
            formData.append('lastname', lastname);
            formData.append('username', username);
            formData.append('email', email);
            formData.append('password', password);
            formData.append('role', roleSelect);

            const url = "{{ route('post_adduser') }}";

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
                        showCancelButton: false,
                    });
                    setTimeout(() => {
                        location.reload(); // Reload the page after a certain delay
                    }, 2000);
                })
                .catch(function(error) {
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data
                            .message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });



        }
    </script>
@endsection
