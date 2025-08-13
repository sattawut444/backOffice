@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="add-profile">
            <div class="row">
                <div class="col-md-12">
                    <form class="card needs-validation" id="userProfileForm" novalidate>
                        <div class="card-header">
                            <h4 class="card-title mb-0">Add User Profile ( Backoffice Japan )</h4>
                            <div class="card-options">
                                <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                                        class="fe fe-chevron-up"></i></a>
                                <a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div
                                    class="col-sm-12 my-4 d-flex flex-column justify-content-center align-items-center py-3">
                                    <div class="mb-3">
                                        <img id="image-preview-add" src="{{ asset('assets/images/dashboard/profile.png') }}"
                                            alt="Image Preview" class="img-fluid"
                                            style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;" />
                                    </div>
                                    <div>
                                        <label class="form-label">Profile image</label>
                                        <input class="form-control" type="file" name="profile_image" id="profile_image" />
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Hotel Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" placeholder="Hotel Name" id="hotelname"
                                            required>
                                        <div class="invalid-feedback">Please enter First Name</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">First Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" placeholder="First Name" id="firstname"
                                            required>
                                        <div class="invalid-feedback">Please enter First Name</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" placeholder="Last Name" id="lastname"
                                            required>
                                        <div class="invalid-feedback">Please enter Last Name</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Username <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" placeholder="Username" id="username"
                                            required>
                                        <div class="invalid-feedback">Please enter Username</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email address <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" placeholder="Email" id="email" required>
                                        <div class="invalid-feedback">Please enter a valid Email</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <input class="form-control" type="password" placeholder="Password" id="password"
                                            required>
                                        <div class="invalid-feedback">Please enter Password</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Confirm Password <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="password" placeholder="Confirm Password"
                                            id="confirm_password" required>
                                        <div class="invalid-feedback">Please confirm Password</div>
                                    </div>
                                </div>
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="validationTooltip04">Role <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="validationTooltip04" required>
                                        <option selected="" disabled="" value="">-- Please select Role --
                                        </option>
                                        @foreach ($role as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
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
        document.addEventListener("DOMContentLoaded", function () {
            var roleSelect = document.getElementById("validationTooltip04");
            console.log(";;;;;");
            var extraFields = document.getElementById("extra-fields");

            // Function to toggle visibility based on selected role
            function toggleFields() {
                if (roleSelect.value === "4") {
                    extraFields.style.display = "block";
                } else {
                    extraFields.style.display = "none";
                }
            }

            // Run on page load (in case the form is prefilled)
            toggleFields();

            // Listen for changes in role selection
            roleSelect.addEventListener("change", toggleFields);
        });


        //Preview image before the submission
        document.getElementById('profile_image').addEventListener('change', function (event) {
            var imagePreview = document.getElementById('image-preview-add');
            var file = event.target.files[0];

            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                // ✅ Restore the default image if no file is selected
                imagePreview.src = "{{ asset('assets/images/dashboard/profile.png') }}";
            }
        });


        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation');

        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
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

            var hotelname = document.getElementById('hotelname').value;
            var firstname = document.getElementById('firstname').value;
            var lastname = document.getElementById('lastname').value;
            var username = document.getElementById('username').value;
            var email = document.getElementById('email').value;
            var roleSelect = document.getElementById('validationTooltip04').value;
            var password = document.getElementById('password').value.trim();
            console.log(password);
            var confirm_password = document.getElementById('confirm_password').value.trim();
            var profile_image = document.getElementById('profile_image').files[0];

            if (password !== confirm_password) {
                Swal.fire({
                    icon: "error",
                    title: "กรุณากรอก password เเละ confirm_password ให้ตรงกัน",
                    showConfirmButton: false
                });
            }


            var formData = new FormData();
            formData.append('hotelname', hotelname);
            formData.append('firstname', firstname);
            formData.append('lastname', lastname);
            formData.append('username', username);
            formData.append('email', email);
            formData.append('password', password);
            formData.append('role', roleSelect);

            if (profile_image) {
                formData.append('profile_image', profile_image);
            }

            const url = "{{ route('post_addhoteluser') }}";

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            axios.post(url, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                    'X-CSRF-TOKEN': csrfToken,
                },
            })
                .then(function (response) {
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
                .catch(function (error) {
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