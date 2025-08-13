@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <form class="card needs-validation" id="formmaincategories" novalidate>
                    <div class="card-header">
                        <h4 class="card-title mb-0">เพิ่ม excel Sale report by customer</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="groupName">รายละเอียด</label>
                                <input class="form-control" type="text" placeholder="กรุณากรอกรายละเอียด" id="detail" required>
                                <div class="invalid-feedback">
                                    <div class="text-danger">กรุณากรอกรายละเอียด</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <input type="file" id="fileInput" class="form-control" accept=".xlsx, .xls" onchange="handleFileUpload(event)" required>
                                <small class="text-muted">รองรับไฟล์ Excel (.xlsx, .xls)</small>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer text-end">
                        <button type="button" onclick="submitData()" class="btn btn-primary">SAVE</button>
                        <a href="{{ route('sales_report_customer_dashboard') }}" class="btn btn-dark">กลับ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    let jsonData = []; // เก็บข้อมูล JSON ที่อ่านจากไฟล์

    function handleFileUpload(event) {
        const file = event.target.files[0];
        if (file) {
            console.log('File selected:', file);

            const reader = new FileReader();
            reader.onload = function(e) {
                const data = new Uint8Array(e.target.result);
                const workbook = XLSX.read(data, { type: 'array' });
                jsonData = [];

                workbook.SheetNames.forEach(sheetName => {
                    const worksheet = workbook.Sheets[sheetName];
                    jsonData = XLSX.utils.sheet_to_json(worksheet); // เก็บข้อมูลในตัวแปร jsonData
                    console.log(`Data from sheet: ${sheetName}`, jsonData);
                });


            };

            reader.readAsArrayBuffer(file);
        } else {
            console.log('No file selected.');
        }
    }



    // ใช้ SweetAlert2 แจ้งเตือนและ axios แทน fetch
function submitData() {
    const detail = document.getElementById('detail').value;

    if (!detail) {
        Swal.fire("กรุณากรอกรายละเอียด!", "", "error");
        return;
    }

    if (jsonData.length === 0) {
        Swal.fire("กรุณาเลือกไฟล์ก่อน!", "", "warning");
        return;
    }

    axios.post('http://127.0.0.1:8000/excel/post_sales_report_customer', {
        data: jsonData,
        detail: detail
    }, {
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        Swal.fire("อัปโหลดข้อมูลสำเร็จ!", "", "success");
        console.log("Server response:", response.data);
    })
    .catch(error => {
        Swal.fire("เกิดข้อผิดพลาด", "การอัปโหลดล้มเหลว กรุณาลองใหม่อีกครั้ง", "error");
        console.error("Error:", error);
    });
}






</script>
@endsection
