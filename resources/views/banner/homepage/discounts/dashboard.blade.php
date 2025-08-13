@extends('layouts')

<style>
    .form-with-border {
        border: 1px dashed gray;
        padding: 15px;
        border-radius: 5px;
    }
</style>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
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
                            <h4>แบนเนอร์โปรโมชั่นโค๊ดส่วนลด</h4>
                            <!-- Button to Open Modal -->
                            <!-- <button class="btn btn-primary my-4" data-bs-toggle="modal"
                                data-bs-target="#addIframeModal">
                                เพิ่ม Item
                            </button> -->
                            <form id="addIframeForm" class="my-4 d-flex gap-2 align-items-center">
                                <div class="mb-3" style="min-width: 500px;">
                                    <label for="iframe" class="form-label">เพิ่มโค้ตส่วนลด <span class="text-danger">*</span></label>
                                    <select class="form-select select2-single" id="iframe-item" name="iframe" required>
                                        <option value="" disabled selected>Select an option</option>
                                        @foreach ($discount_codes as $item)
                                            <option value="{{ $item->discount_code_id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn btn-primary" onclick="submitIframeBanner()">บันทึก</button>
                                </div>
                            </form>

                            <div class="mb-4">
                                <div class="table-responsive border">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>ชื่อ</th>
                                                <th>รูปภาพ</th>
                                                <th>ลิงค์</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (count($banner_c2b) > 0)
                                                @foreach ($banner_c2b as $index => $item)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->discount_code_name }}</td>
                                                        <td>
                                                            @if($item->image)
                                                                <img src="{{ asset($item->image) }}" alt="{{ $item->discount_code_name }}"
                                                                    width="50" height="50">
                                                            @else
                                                                No Image
                                                            @endif
                                                        </td>
                                                        <td><a href="{{ url($item->link) }}" target="_blank">Click</a></td>
                                                        <td>
                                                            <a href="{{ route('edit_home_page_dashboard_discounts', ['id' => $item->id]) }}" class="btn btn-info">
                                                                แก้ไข
                                                            </a>
                                                            <button class="btn btn-danger"
                                                                onclick="deleteBanner({{ $item->id }})">
                                                                ลบ
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="5" class="text-center py-4">ไม่พบมีข้อมูล</td>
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
@endsection

@section('javascript')
<script src="{{ asset('assets/js/vendors/select2.full.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.select2-single').select2({
            placeholder: "เลือกทริป",
            allowClear: true,
            minimumInputLength: 1  
        });
    });

    // Add
    const submitIframeBanner = () => {
        var iframe_item = document.getElementById('iframe-item').value;


        if (!iframe_item) {
            alert("กรุณากรอกข้อมูลให้ครบถ้วน");
            return;
        }

        var data = {
            item: iframe_item,
            name: "homepage-banner-discounts"
        };

        axios.post('{{ route('add_item_c2b') }}', data)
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