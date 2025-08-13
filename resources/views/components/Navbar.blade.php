@php
    $HomeController = new \App\Http\Controllers\HomeController();
    $auth = $HomeController->get_auth();

  @endphp

<div class="nav-right col-xxl-8 col-xl-6 col-md-7 col-8 pull-right right-header p-0 ms-auto">
    <ul class="nav-menus">
        <li class="cart-nav onhover-dropdown">
            <div class="cart-box">
                <svg>
                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-ecommerce') }}"></use>
                </svg>
            </div>
        </li>
        <li class="profile-nav onhover-dropdown px-0 py-0">
            <div class="d-flex profile-media align-items-center">
                @if ($auth->profile_image)
                    <img id="image-preview"
                        src="{{ $auth->profile_image ? url($auth->profile_image) : asset('assets/images/dashboard/profile.png') }}"
                        alt="Profile Image" class="img-fluid"
                        style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;" />
                    </td>
                @else
                    <img class="img-30" src="{{ asset('assets/images/dashboard/profile.png') }}" alt="">
                @endif
                <div class="flex-grow-1"><span><span class="me-2">{{ $auth->firstname }} {{ $auth->lastname }}</span> <i class="fa fa-angle-down"></i></span>
                    <p class="mb-0 font-outfit">
                        {{ $auth->role }}
                    </p>
                </div>
            </div>
            <ul class="profile-dropdown onhover-show-div" style="width:200px;">
                <li><a href="/User/edituser/{{$auth->id }}"><span>Edit my profile</span></a></li>
                <!-- <li>
                    <span class="deleteUser d-flex align-items-center"
                        data-user-id="{{ $auth->id }}">
                        DELETE MY ACCOUNT
                    </span>
                </li> -->
                <li><a href="{{ route('logout') }}"><i data-feather="log-in"> </i><span>Log Out</span></a></li>
            </ul>
        </li>
    </ul>
</div>
<script>
    const deleteButtons = document.querySelectorAll('.deleteUser');
    deleteButtons.forEach(button => {
        button.addEventListener('click', () => {
            // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
            const userId = button.getAttribute('data-user-id');
            Swal.fire({
                text: 'คุณต้องการลบบัญชีนี้หรือไม่',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ตกลง',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    const url = "{{ route('delete_user', ['id' => ':userId']) }}".replace(
                        ':userId', userId);
                    axios.delete(url)
                        .then(response => {
                            console.log(response);
                            Swal.fire({
                                title: response.data.message,
                                icon: 'success',
                                showConfirmButton: false,
                                showCancelButton: false,
                            });
                            setTimeout(() => {
                                location
                                    .reload(); // Reload the page after a certain delay
                            }, 1000);
                        })
                        .catch(error => {
                            // จัดการข้อผิดพลาดที่เกิดขึ้น
                            console.log(error);
                            Swal.fire({
                                title: '{{ __('company.error') }}',
                                text: error.response.data
                                    .message, // Display the error message in the Swal alert
                                icon: 'error',
                                showConfirmButton: false,
                                showCancelButton: false,
                            });
                        });
                }
            })


        });
    });
</script>