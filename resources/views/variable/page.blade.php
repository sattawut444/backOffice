<!-- resources/views/variable/page.blade.php -->
@extends('layouts')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">ตัวแปรสำหรับหน้า: {{ $page }}</h4>
                    <button class="btn btn-success" onclick="handleAddVarSpecificPage('{{ $page }}')">
                        <i class="fe fe-plus"></i> เพิ่มตัวแปร
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>ชื่อตัวแปร</th>
                                    <th>คำภาษาไทย</th>
                                    <th>คำภาษาอังกฤษ</th>
                                    <th>คำภาษาจีน</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($variables as $index => $variable)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $variable->variable }}</td>
                                        <td>{{ $variable->value_th ?? '-' }}</td>
                                        <td>{{ $variable->value_en ?? '-' }}</td>
                                        <td>{{ $variable->value_zh_cn ?? '-' }}</td>
                                        <td class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-primary btn-sm" onclick="handleEditVar('{{ $variable->language_values_id }}', '{{ $variable->variable }}', '{{ $variable->value_th }}', '{{ $variable->value_en }}', '{{ $variable->value_zh_cn }}')">
                                                <i class="fe fe-edit"></i> แก้ไข
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="handleDeleteVar('{{ $variable->language_values_id }}')">
                                                <i class="fe fe-trash"></i> ลบ
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Adding Variable -->
<div class="modal fade" id="addOverallVarModal" tabindex="-1" aria-labelledby="addOverallVarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addOverallVarModalLabel">เพิ่มตัวแปรใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addVarForm">
                    <input type="hidden" id="page">
                    <div class="mb-3">
                        <label for="varName" class="form-label">ชื่อตัวแปร <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="varName" name="varName" required>
                    </div>
                    <div class="mb-3">
                        <label for="thaiWord" class="form-label">คำภาษาไทย <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="thaiWord" name="thaiWord" required>
                    </div>
                    <div class="mb-3">
                        <label for="englishWord" class="form-label">คำภาษาอังกฤษ</label>
                        <input type="text" class="form-control" id="englishWord" name="englishWord">
                    </div>
                    <div class="mb-3">
                        <label for="chineseWord" class="form-label">คำภาษาจีน</label>
                        <input type="text" class="form-control" id="chineseWord" name="chineseWord">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <button type="button" class="btn btn-primary" onclick="submitAddVar()">บันทึก</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Editing Variable -->
<div class="modal fade" id="editVarModal" tabindex="-1" aria-labelledby="editVarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editVarModalLabel">แก้ไขตัวแปร</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editVarForm">
                    <input type="hidden" id="editVarId">
                    <div class="mb-3">
                        <label for="editVarName" class="form-label">ชื่อตัวแปร <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editVarName" required>
                    </div>
                    <div class="mb-3">
                        <label for="editThaiWord" class="form-label">คำภาษาไทย <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editThaiWord" required>
                    </div>
                    <div class="mb-3">
                        <label for="editEnglishWord" class="form-label">คำภาษาอังกฤษ</label>
                        <input type="text" class="form-control" id="editEnglishWord">
                    </div>
                    <div class="mb-3">
                        <label for="editChineseWord" class="form-label">คำภาษาจีน</label>
                        <input type="text" class="form-control" id="editChineseWord">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <button type="button" class="btn btn-primary" onclick="submitEditVar()">บันทึก</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    // Function to show Add Variable Modal
    function handleAddVarSpecificPage(page) {
        document.getElementById('page').value = page;
        const modal = new bootstrap.Modal(document.getElementById('addOverallVarModal'));
        modal.show();
    }

    // Function to submit the Add Variable form
    function submitAddVar() {
        const page = document.getElementById('page').value;
        const varName = document.getElementById('varName').value;
        const thaiWord = document.getElementById('thaiWord').value;
        const englishWord = document.getElementById('englishWord').value;
        const chineseWord = document.getElementById('chineseWord').value;

        Swal.fire({
            text: "คุณแน่ใจว่าจะเพิ่มตัวแปรนี้?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'เพิ่ม',
            cancelButtonText: 'ยกเลิก',
        }).then((result) => {
            if (result.isConfirmed) {
                axios.post('{{ route('add_variable') }}', {
                    page,
                    varName,
                    thaiWord,
                    englishWord,
                    chineseWord,
                })
                .then(response => {
                    Swal.fire({
                        title: 'บันทึกข้อมูลสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                    });
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                })
                .catch(error => {
                    Swal.fire('Error!', error.response.data.message, 'error');
                });
            }
        });
    }

    // Function to show Edit Variable Modal
    function handleEditVar(id, variable, thaiWord, englishWord, chineseWord) {
        document.getElementById('editVarId').value = id;
        document.getElementById('editVarName').value = variable;
        document.getElementById('editThaiWord').value = thaiWord;
        document.getElementById('editEnglishWord').value = englishWord;
        document.getElementById('editChineseWord').value = chineseWord;

        const modal = new bootstrap.Modal(document.getElementById('editVarModal'));
        modal.show();
    }

    // Function to submit the Edit Variable form
    function submitEditVar() {
        const id = document.getElementById('editVarId').value;
        const varName = document.getElementById('editVarName').value;
        const thaiWord = document.getElementById('editThaiWord').value;
        const englishWord = document.getElementById('editEnglishWord').value;
        const chineseWord = document.getElementById('editChineseWord').value;

        Swal.fire({
            text: "คุณแน่ใจว่าจะบันทึกการเปลี่ยนแปลงนี้?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'บันทึก',
            cancelButtonText: 'ยกเลิก',
        }).then((result) => {
            if (result.isConfirmed) {
                axios.post('{{ route('edit_variable') }}', {
                    language_values_id: id,
                    varName,
                    thaiWord,
                    englishWord,
                    chineseWord,
                })
                .then(response => {
                    Swal.fire({
                        title: 'บันทึกข้อมูลสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                    });
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                })
                .catch(error => {
                    Swal.fire('Error!', error.response.data.message, 'error');
                });
            }
        });
    }

    // Function to delete a variable
    function handleDeleteVar(id) {
        Swal.fire({
            text: "คุณแน่ใจหรือไม่ที่จะลบตัวแปรนี้?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'ลบ',
            cancelButtonText: 'ยกเลิก',
        }).then((result) => {
            if (result.isConfirmed) {
                const url = "{{ route('delete_variable', ['id' => ':varId']) }}".replace(':varId', id);
                axios.delete(url)
                .then(response => {
                    Swal.fire({
                        title: 'ลบข้อมูลสำเร็จ',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                    });
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                })
                .catch(error => {
                    Swal.fire('Error!', error.response.data.message, 'error');
                });
            }
        });
    }
</script>
@endsection
