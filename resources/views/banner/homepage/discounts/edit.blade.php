@extends('layouts')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Edit Banner - Home Page</h4>
                    </div>
                    <div class="card-body">
                        <div>
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="my-4">
                                        <form id="editIframeForm">
                                            <!-- Hidden field to store the ID -->
                                            <input type="hidden" id="edit-id">

                                            <!-- Field for C2B Iframe -->
                                            <div class="mb-3">
                                                <label for="editIframe" class="form-label">เลือกโค้ดส่วนลด<span
                                                        class="text-danger">*</span></label>
                                                <select class="form-select select2-single" id="edit-iframe-item"
                                                    name="iframe" required>
                                                    @foreach ($discount_codes as $item)
                                                        <option 
                                                        {{ $banner_c2b[0]->item === $item->discount_code_id ? 'selected' : ''}}
                                                        value="{{ $item->discount_code_id }}"
                                                        >{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- Save button -->
                                            <div class="d-flex justify-content-center my-4">
                                                <button type="button" class="btn btn-primary"
                                                    onclick="submitEditIframeBanner()">บันทึกการแก้ไข</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="{{ asset('assets/js/vendors/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.select2-single').select2({
                placeholder: "เลือกส่วนลด",
                allowClear: true,
                minimumInputLength: 1
            });
        });
    </script>
    <script>
        const submitEditIframeBanner = () => {
            var id = {{ $banner_c2b[0]->id }};
            var iframe_item = document.getElementById('edit-iframe-item').value; // Corrected ID

            // Check if both fields have values
            if (!iframe_item) {
                alert("กรุณากรอกข้อมูลให้ครบถ้วน");
                return;
            }

            var data = {
                id: id,
                item: iframe_item,
            };

            axios.put('{{ route('update_item_c2b') }}', data)
                .then(result => {
                    // Display success message
                    Swal.fire({
                        title: 'บันทึกการแก้ไขสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        showCancelButton: false,
                    })
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500)
                })
                .catch(error => {
                    console.error("Error:", error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        icon: 'error',
                    });
                });

        }
    </script>
@endsection