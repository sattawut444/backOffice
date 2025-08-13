@extends('layouts')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/select2.css') }}">
@endsection

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>🔍 Laravel Web Scraper</h4>
                    </div>
                    <div class="card-body">
                        <p>กรอก URL ที่ต้องการดึงข้อมูล (1 URL เท่านั้น ถ้ากรอกมากกว่านี้ไม่รับประกันบัคนะ !!!)</p>
                        <textarea id="urls" rows="5" class="form-control mb-3" placeholder="ใส่ URL ที่นี่..."></textarea>

                        <button onclick="scrapeData()" class="btn btn-success w-100">
                            🔍 ดึงข้อมูลจากเว็บไซต์
                        </button>

                        <p id="status" class="mt-3"></p>

                        <div id="result" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script>
    async function scrapeData() {
        let urls = document.getElementById("urls").value.split("\n").map(url => url.trim()).filter(url => url);

        if (urls.length === 0) {
            alert("⚠️ โปรดกรอก URL อย่างน้อย 1 รายการ");
            return;
        }

        document.getElementById("status").innerText = "🔄 กำลังดึงข้อมูล...";

        try {
            const response = await axios.post("{{ route('post_scrape') }}", {
                urls: urls
            }, {
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
            });

            document.getElementById("status").innerText = "✅ ดึงข้อมูลสำเร็จ!";

            let output = "<h2>ผลลัพธ์:</h2>";
            response.data.data.forEach((item, index) => {
                output += `<div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">${index + 1}. ${item.title}</h5>
                        <p><strong>คำอธิบาย:</strong> ${item.description}</p>
                        <p><strong>รายละเอียด:</strong></p>
                        <p>${item.detail.replace(/\n/g, "<br>")}</p>
                    </div>
                </div>`;
            });

            document.getElementById("result").innerHTML = output;
        } catch (error) {
            let errorMessage = error.response ? error.response.data.error : error.message;
            document.getElementById("status").innerText = `❌ เกิดข้อผิดพลาด: ${errorMessage}`;
        }
    }
</script>
@endsection
