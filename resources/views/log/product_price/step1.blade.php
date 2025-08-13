@extends('layouts')

<style>

</style>

@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>เลือก ปี เเละ เดือน</h4>
                            <p class="f-m-light mt-1">กรุณาเลือก ปี เดือน ที่ต้องการ</p>
                        </div>
                        <div class="card-body">
                            <form id="search-form" class="card-body needs-validation" novalidate>

                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="card-wrapper border rounded-3 light-card checkbox-checked">
                                            <h6 class="sub-title">ปี</h6>
                                            <div class="col-12">
                                                <select class="form-control" id="year-selection" name="year" required>
                                                    <option value="" selected disabled>-- กรุณาเลือกปี --</option>
                                                    <!-- Year options will be added by JavaScript -->
                                                </select>
                                                <div class="invalid-feedback">
                                                    <div class="text-danger">กรุณาเลือกปี</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="card-wrapper border rounded-3 light-card checkbox-checked">
                                            <h6 class="sub-title">เดือน</h6>
                                            <div class="col-12">
                                                <select class="form-control" id="month-selection" name="month" required>
                                                    <option value="" selected disabled>-- เลือกเดือน --</option>
                                                    <!-- Month options will be added here -->
                                                </select>
                                                <div class="invalid-feedback">
                                                    <div class="text-danger">กรุณาเลือกเดือน</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var yearSelect = document.getElementById('year-selection');
            var monthSelect = document.getElementById('month-selection');
            var forms = document.querySelectorAll('.needs-validation');

            // Dynamically add options to year and month selects
            // Year options
            var currentYear = new Date().getFullYear();
            for (var year = currentYear; year > currentYear - 11; year--) {
                var yearOption = document.createElement('option');
                yearOption.value = year;
                yearOption.textContent = year;
                yearSelect.appendChild(yearOption);
            }
            // Month options in Thai
            var monthsInThai = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 'กรกฎาคม',
                'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
            ];
            monthsInThai.forEach(function(month, index) {
                var option = document.createElement('option');
                option.value = (index + 1).toString().padStart(2, '0'); // Two-digit month number
                option.textContent = month;
                monthSelect.appendChild(option);
            });

            // Form validation and submission
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    // Prevent the default form submission behavior in all cases
                    event.preventDefault();

                    if (!form.checkValidity()) {
                        event.stopPropagation();
                    } else {
                        var url = "{{ route('dashboard_price_product_step2') }}";
                        var redirectUrl =
                            `${url}?year=${yearSelect.value}&month=${monthSelect.value}`;
                        window.location.href = redirectUrl; // Use href for redirection
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        });
    </script>
@endsection
