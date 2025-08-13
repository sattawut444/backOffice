@extends('layouts')

<style>
    .form-with-border {
        border: 1px dashed gray;
        padding: 15px;
        border-radius: 5px;
    }

    .modal-body img,
    .modal-body video {
        width: 100%;
        max-height: 400px;
        object-fit: contain;
    }
    .tr-draggable {
        cursor: grab;
    }
    .tr-draggable:active {
        cursor: grabbing;
    }
</style>

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-end">
                        <h4 class="card-title mb-0">รายการหน้าแรก (Home Page)</h4>
                        <a href="{{route('home_page_dashboard')}}">ย้อนกลับ</a>
                        </div>
                        <div class="card-options">
                            <a class="card-options-collapse" href="#" data-bs-toggle="card-collapse">
                                <i class="fe fe-chevron-up"></i>
                            </a>
                            <a class="card-options-remove" href="#" data-bs-toggle="card-remove">
                                <i class="fe fe-x"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-with-border mb-4">
                            <h4>แบนเนอร์หลัก ลำดับที่1</h4>
                            <!-- Button to Open Modal -->
                            <button class="btn btn-primary my-4" data-bs-toggle="modal"
                                data-bs-target="#addIframeModal">
                                เพิ่ม C2B iframe
                            </button>

                            <div class="mb-4">
                                <div class="table-responsive border">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Preview</th>
                                                <th>Preview Mobile</th>
                                                <th>C2B Iframe</th>
                                                <th>C2B Iframe Mobile</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="sortableBannerList">
                                        @if (count($banner_c2b) > 0)
                                                @foreach ($banner_c2b->sortBy('id')  as $index => $item)
                                                @php
                                                    $iframeStyled = str_replace(
                                                        '<iframe',
                                                        '<iframe style="max-width: 100%; max-height: 100px; width: 100%; height: 100%; border: none;"',
                                                        $item->c2b_image
                                                    );

                                                    $iframeStyledMobile = str_replace(
                                                        '<iframe',
                                                        '<iframe style="max-width: 100px; max-height: 100px; width: 100%; height: 100%; border: none;"',
                                                        $item->c2b_image_mobile
                                                    );
                                                @endphp
                                                    <tr data-id="{{ $item->id }}" class="tr-draggable">
                                                        <td>{{ $index + 1 }}</td>
                                                        <td style="max-width: 300px; max-height: 200px; overflow: hidden;">
                                                            {!! $iframeStyled !!}
                                                        </td>
                                                        <td style="max-width: 300px; max-height: 200px; overflow: hidden;">
                                                            {!! $iframeStyledMobile !!}
                                                        </td>
                                                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->c2b_image }}</td>
                                                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->c2b_image_mobile }}</td>
                                                        <td>
                                                            <button class="btn btn-info" data-bs-toggle="modal"
                                                                data-bs-target="#editIframeModal" data-id="{{ $item->id }}"
                                                                data-c2b_image="{{ $item->c2b_image }}"
                                                                data-c2b_image_mobile="{{ $item->c2b_image_mobile }}">
                                                                แก้ไข
                                                            </button>

                                                            <button class="btn btn-danger"
                                                                onclick="deleteBanner({{ $item->id }})">
                                                                ลบ
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="4" class="text-center py-4">ไม่พบมีข้อมูล</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Adding C2B Iframe -->
<div class="modal fade" id="addIframeModal" tabindex="-1" aria-labelledby="addIframeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addIframeModalLabel">เพิ่ม C2B Iframe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addIframeForm">
                    <div class="mb-3">
                        <label for="iframe" class="form-label">C2B Iframe <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="iframe-banner" name="iframe" required>
                    </div>
                    <div class="mb-3">
                        <label for="iframeMobile" class="form-label">C2B Iframe Mobile <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="iframe-mobile-banner" name="iframeMobile" required>
                    </div>
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-primary" onclick="submitIframeBanner()">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal for Editing C2B Iframe -->
<div class="modal fade" id="editIframeModal" tabindex="-1" aria-labelledby="editIframeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editIframeModalLabel">แก้ไข C2B Iframe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editIframeForm">
                    <!-- Hidden field to store the ID -->
                    <input type="hidden" id="edit-id">

                    <!-- Field for C2B Iframe -->
                    <div class="mb-3">
                        <label for="editIframe" class="form-label">C2B Iframe <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit-iframe-banner" name="iframe" required>
                    </div>

                    <!-- Field for C2B Iframe Mobile -->
                    <div class="mb-3">
                        <label for="editIframeMobile" class="form-label">C2B Iframe Mobile <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit-iframe-mobile-banner" name="iframeMobile"
                            required>
                    </div>

                    <!-- Save button -->
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-primary"
                            onclick="submitEditIframeBanner()">บันทึกการแก้ไข</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    // Add
    const submitIframeBanner = () => {
        var iframe_banner = document.getElementById('iframe-banner').value;
        var iframe_mobile_banner = document.getElementById('iframe-mobile-banner').value;

        if (!iframe_banner || !iframe_mobile_banner) {
            alert("กรุณากรอกข้อมูลให้ครบถ้วน");
            return;
        }

        var data = {
            c2b_image: iframe_banner,
            c2b_image_mobile: iframe_mobile_banner,
            name: "homepage-banner-1"
        };

        axios.post('{{ route('add_banner_c2b') }}', data)
            .then(result => {
                Swal.fire({
                    title: 'บันทึกข้อมูลสำเร็จ',
                    icon: 'success',
                    showConfirmButton: false,
                    showCancelButton: false,
                })
                setTimeout(()=>{
                    window.location.reload();
                },1500)
            })
            .catch(error => {
                console.error("Error:", error);
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    icon: 'error',
                })
            });

        var modal = bootstrap.Modal.getInstance(document.getElementById('addIframeModal'));
        modal.hide();
    }

    // Edit
    $('#editIframeModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var id = button.data('id');
        var c2b_image = button.data('c2b_image');
        var c2b_image_mobile = button.data('c2b_image_mobile');

        // Populate the modal fields with the data attributes
        $('#edit-id').val(id); // Hidden field to store the id of the selected banner
        $('#edit-iframe-banner').val(c2b_image); // Text input for C2B Iframe
        $('#edit-iframe-mobile-banner').val(c2b_image_mobile); // Text input for C2B Iframe Mobile
    });

    const submitEditIframeBanner = () => {
        var id = document.getElementById('edit-id').value;
        var iframe_banner1 = document.getElementById('edit-iframe-banner').value; // Corrected ID
        var iframe_mobile_banner1 = document.getElementById('edit-iframe-mobile-banner').value; // Corrected ID

        // Check if both fields have values
        if (!iframe_banner1 || !iframe_mobile_banner1) {
            alert("กรุณากรอกข้อมูลให้ครบถ้วน");
            return;
        }

        var data = {
            id: id,
            c2b_image: iframe_banner1,
            c2b_image_mobile: iframe_mobile_banner1
        };

        axios.put('{{ route('update_banner_c2b') }}', data)
            .then(result => {
                // Display success message
                Swal.fire({
                    title: 'บันทึกการแก้ไขสำเร็จ',
                    icon: 'success',
                    showConfirmButton: false,
                    showCancelButton: false,
                })
                setTimeout(()=>{
                        window.location.reload();
                },1500)
            })
            .catch(error => {
                console.error("Error:", error);
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    icon: 'error',
                });
            });

        var modal = bootstrap.Modal.getInstance(document.getElementById('editIframeModal'));
        modal.hide();
    }

    // Delete
    function deleteBanner(id) {
        Swal.fire({
            title: 'แน่ใจใช่มั้ย?',
            text: 'คุณจะไม่สามารถกู้ข้อมูลกลับคืนมา!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'โอเค ลบเลย!',
            cancelButtonText: 'ไม่ เก็บไว้ก่อน'
        }).then((result) => {
            if (result.isConfirmed) {
                const url = "{{ route('delete_banner_c2b', ['id' => ':id']) }}".replace(
                    ':id', id);
                axios.delete(url)
                    .then(response => {
                        Swal.fire({
                            title: 'ข้อมูลถูกลบแล้ว!',
                            text: 'ข้อมูลได้ถูกลบเรียบร้อยแล้ว',
                            icon: 'success',
                            showConfirmButton: false,
                            showCancelButton: false,
                        })
                        setTimeout(()=>{
                            window.location.reload();
                        },1500)
                    })
                    .catch(error => {
                        Swal.fire({
                            title: 'Error!',
                            text: 'There was a problem deleting the banner.',
                            icon: 'error',
                        });
                    });
            }
        });
    }
</script>
<script>
    const sortable = new Sortable(document.getElementById('sortableBannerList'), {
        animation: 150,
        onEnd: function () {
            let orderedIds = Array.from(document.querySelectorAll('#sortableBannerList tr'))
                .map((row, i) => ({
                    current_id: row.dataset.id,
                    new_id: 1000 + i // Give a temp range to prevent conflicts
                }));

            axios.post('{{ route('reorder_banner_by_id') }}', { banners: orderedIds })
                .then(() => window.location.reload())
                .catch(err => console.error('Reorder failed', err));
        }
    });
</script>
@endsection