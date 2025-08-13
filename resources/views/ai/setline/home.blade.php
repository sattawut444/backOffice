@extends('layouts')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">ตั้งค่า line chatbot</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="channel_data">Channel Data</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอก Channel Data" value="{{ $setline->channel_data ?? '' }}"
                                    id="channel_data" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก Channel Data</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="channel_access_token">Channel access token</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอก Channel access token" value="{{ $setline->channel_access_token ?? '' }}"
                                    id="channel_access_token" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอก Channel access token</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <label class="form-label" for="content_data">Content Data</label>
                                <textarea class="form-control border p-2 rounded" name="content_data" id="content_data"
                                    placeholder="กรุณากรอก Content Data" rows="10">{{ $setline->content_data ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">SAVE</button>
                        <a href="{{ route('package_chat_dachboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('formmaincategories');

            // Pass the setline data from PHP to JavaScript
            var setline = @json($setline);

            form.addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent default form submission
                if (form.checkValidity() === false) {
                    event.stopPropagation(); // Stop form submission if validation fails
                } else {
                    submit_form(); // Call the custom submit function
                }
                form.classList.add('was-validated'); // Show validation feedback
            });

            function submit_form() {
                var channel_data = document.getElementById('channel_data').value;
                var channel_access_token = document.getElementById('channel_access_token').value;
                var content_data = document.getElementById('content_data').value;

                var set_line_id = setline ? setline.set_line_id : 0; // Set the ID if $setline is available


                const formData = new FormData();
                formData.append('channel_data', channel_data);
                formData.append('channel_access_token', channel_access_token);
                formData.append('content_data', content_data);
                formData.append('set_line_id', set_line_id);

                const url = "{{ route('post_add_setline') }}";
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
                        text: error.response.data.message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });
            }
        });
    </script>
@endsection
