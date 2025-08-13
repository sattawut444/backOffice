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
</style>

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-end">
                            <h4 class="card-title mb-0">รายการหน้าการเดินทาง (Travel Page)</h4>
                            <a href="{{route('travel_page_dashboard')}}">ย้อนกลับ</a>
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
                            <h4>แบนเนอร์ Youtube Video</h4>
                            <!-- Button to Open Modal -->
                            <button class="btn btn-primary my-4" data-bs-toggle="modal"
                                data-bs-target="#addIframeModal">
                                เพิ่ม Embed
                            </button>

                            <div class="mb-4">
                                <div class="table-responsive border">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Embed</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($banner_c2b) > 0)
                                                @foreach ($banner_c2b as $index => $item)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->youtube_embed }}</td>
                                                        <td>
                                                            <button class="btn btn-info" data-bs-toggle="modal"
                                                                data-bs-target="#editIframeModal" data-id="{{ $item->id }}"
                                                                data-youtube_embed="{{ $item->youtube_embed }}"
                                                                >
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
                <h5 class="modal-title" id="addIframeModalLabel">เพิ่ม Embed</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addIframeForm">
                    <div class="mb-3">
                        <label for="iframe" class="form-label">Embed <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="youtube_embed" name="iframe" required>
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
                <h5 class="modal-title" id="editIframeModalLabel">แก้ไข Youtube video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editIframeForm">
                    <!-- Hidden field to store the ID -->
                    <input type="hidden" id="edit-id">
                    <div class="mb-3">
                        <label for="editIframe" class="form-label">Embed <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_youtube_embed" name="iframe" required>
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
<script>
    // Add
    const submitIframeBanner = () => {
        var youtube_embed = document.getElementById('youtube_embed').value;

        if (!youtube_embed) {
            alert("กรุณากรอกข้อมูลให้ครบถ้วน");
            return;
        }

        var data = {
            youtube_embed: youtube_embed,
            name: "travelpage-banner-youtube-video"
        };

        axios.post('{{ route('add_youtube_embed_c2b') }}', data)
            .then(result => {
                Swal.fire({
                    title: 'บันทึกข้อมูลสำเร็จ',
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
                })
            });

        var modal = bootstrap.Modal.getInstance(document.getElementById('addIframeModal'));
        modal.hide();
    }

    // Edit
    $('#editIframeModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var id = button.data('id');
        var youtube_embed = button.data('youtube_embed');

        // Populate the modal fields with the data attributes
        $('#edit-id').val(id); 
        $('#edit_youtube_embed').val(youtube_embed); 
    });

    const submitEditIframeBanner = () => {
        var id = document.getElementById('edit-id').value;
        var edit_youtube_embed = document.getElementById('edit_youtube_embed').value; 

        // Check if both fields have values
        if (!edit_youtube_embed) {
            alert("กรุณากรอกข้อมูลให้ครบถ้วน");
            return;
        }

        var data = {
            id: id,
            youtube_embed: edit_youtube_embed,
        };

        axios.put('{{ route('update_youtube_embed_c2b') }}', data)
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
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500)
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
@endsection