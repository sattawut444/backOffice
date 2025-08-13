@php
    $GlobalModel = new \App\Models\GlobalModel();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Datatables</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <style>
        #fixedHeaderTable th:nth-child(2) {
            position: sticky;
            left: 0;
            background-color: white;
            z-index: 2;
        }

        .aaa {
            overflow-x: auto;
        }

        table {
            width: 1920px !important;
        }

        thead tr th,
        tbody tr td {
            vertical-align: middle
        }

        tbody tr td {
            text-align: center
        }

        /* tbody tr:nth-child(odd) td:nth-child(2){
            background: #f2f2f2;
            z-index: 10;
            left: 0;
            position: sticky;
        }
        tbody tr:nth-child(even) td:nth-child(2){
            background: #ffffff;
            z-index: 10;
            left: 0;
            position: sticky;
        } */
        tbody tr.success {
            background: #cbe29b;
        }

        td {
            border-color: #333333;
        }

        .table-bordered>:not(caption)>*>* {
            border-width: 1px;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <h1>Order Datatables</h1>
        <div class="row py-5">
            <div class="col-12 mx-auto">
                <div class="card rounded shadow border-0">
                    <div class="card-body p-5 bg-white rounded">

                        <form id="form_search" action="{{ route('order') }}" method="GET">
                            <div class="input-group mb-3">
                                <input type="text" id="search" name="search" class="form-control"
                                    placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                        <div class="d-flex justify-content-end"><button class="btn btn-primary mb-3" id="btn_save"
                                type="button">บันทึก
                            </button></div>

                        <div class="aaa">
                            <table class="table  table-bordered" id="fixedHeaderTable">
                                <!-- Table header -->
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="checkboxall" value="all" /></th>
                                        <th scope="col" class="text-center py-2 px-4">No.</th>
                                        <th scope="col" class="text-center py-2 px-4">ID_Order</th>
                                        <th scope="col" class="text-center py-2 px-4">ชื่อผู้สั่งซื้อ</th>
                                        <th scope="col" class="text-center py-2 px-4">Email</th>
                                        <th scope="col" class="text-center py-2 px-4">Phone</th>
                                        <th scope="col" class="text-center py-2 px-4">วันที่สั่งซื้อ</th>
                                        <th scope="col" class="text-center py-2 px-4">เวลาส่งซื้อ</th>
                                        <th scope="col" class="text-center py-2 px-4">ที่อยู่</th>
                                        <th scope="col" class="text-center py-2 px-4">รายการสินค้า</th>
                                        <th scope="col" class="text-center py-2 px-4">ราคาสินค้า</th>
                                        <th scope="col" class="text-center py-2 px-4">วิธีชำระ</th>
                                        <th scope="col" class="text-center py-2 px-4">ยกเลิก</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table body -->
                                    @foreach ($orderstep1 as $item)
                                        <tr @if ($item->status_save != 0) class="success" @endif>
                                            @if ($item->status_save != 0)
                                                <td><input type="checkbox" value="{{ $item->order_step1_id }}" checked
                                                        disabled /></td>
                                            @else
                                                <td><input type="checkbox" value="{{ $item->order_step1_id }}" /></td>
                                            @endif
                                            <td>{{ $orderstep1->firstItem() + $loop->index }}</td>
                                            <td><a
                                                    href="{{ route('orderstep2', ['id' => $item->order_step1_id, 'no_job_order' => $item->no_job_order]) }}">{{ $item->no_job_order }}</a>
                                            </td>
                                            <td>{{ $item->prefix }}. {{ $item->firstname }} {{ $item->lastname }}</td>
                                            <td>{{ $item->email }}</td>
                                            <td>{{ $item->telephone }}</td>
                                            <td>{{ $item->created_at->format('Y-m-d') }}</td>
                                            <td>{{ $item->created_at->format('H:i') }}</td>
                                            <td>{{ $item->address }}</td>
                                            <td>{{ $GlobalModel->get_name_product_linktivity_plan_adults($item->order_step1_id, $item->product_linktivity_plan_id) }},
                                                <br>
                                                {{ $GlobalModel->get_name_product_linktivity_plan_childs($item->order_step1_id, $item->product_linktivity_plan_id) }}
                                            </td>
                                            @if ($item->amount != null)
                                                <td>{{ number_format($item->amount) }}</td>
                                            @else
                                                <td>-</td>
                                            @endif
                                            @if ($item->channel_code === 'CC')
                                                <td>บัตรเครคิต</td>
                                            @elseif($item->channel_code === 'QR')
                                                <td>QR Code</td>
                                            @else
                                                <td>-</td>
                                            @endif
                                            <td>
                                                @if ($item->status_save != 0)
                                                    <button class="btn btn-danger" type="button"
                                                        data-order-step1-id="{{ $item->order_step1_id }}">ยกเลิก</button>
                                                @else
                                                    <button class="btn btn-secondary" type="button"
                                                        disabled>ยกเลิก</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center justy-items-center mt-3 RoleListPage">
                            <!-- Pagination Links -->
                            {{ $orderstep1->appends([])->links('pagination::bootstrap-4') }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>


    <script>
        $(document).ready(function() {
            // Add scroll event listener to the table
            $('#fixedHeaderTable').on('scroll', function() {
                var scroll = $(this).scrollLeft();
                // Adjust the left position of the fixed column
                $('#fixedHeaderTable th:nth-child(2)').css('left', scroll);
            });
        });

        var checkboxAll = document.getElementById('checkboxall');

        // เมื่อ checkboxAll ถูกเปลี่ยนแปลง
        checkboxAll.addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('#fixedHeaderTable tbody input[type="checkbox"]');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = checkboxAll
                    .checked; // กำหนดค่าการเลือกของ checkbox แต่ละตัวให้เท่ากับ checkboxAll
            });
        });

        var btnSave = document.getElementById('btn_save');
        btnSave.addEventListener('click', function() {
            var checkboxes = document.querySelectorAll('input[type="checkbox"]');
            var checkedValues = [];
            checkboxes.forEach(function(checkbox) {
                // Check if the checkbox is checked
                if (checkbox.checked) {
                    // If checked, push the value of the checkbox to the checkedValues array
                    checkedValues.push(checkbox.value);
                }
            });
            console.log(checkedValues);

            const formData = new FormData();
            formData.append('order_id_list', JSON.stringify(checkedValues));

            const url = "{{ route('post_order') }}";

            axios.post(url, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            }).then(function(response) {
                console.log(response.data);
                Swal.fire({
                    title: 'บันทึกสำเร็จ',
                    icon: 'success',
                    showConfirmButton: false,
                    showCancelButton: false,
                });
                setTimeout(() => {
                    location.reload();
                }, 2000);


            }).catch(function(error) {
                console.log(error);
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: error.response.data
                        .message, // Display the error message in the Swal alert
                    icon: 'error',
                    showConfirmButton: false,
                    showCancelButton: false,
                });
            });
        });


        var cancelButtons = document.querySelectorAll('.btn-danger');

        // Loop through each cancel button
        cancelButtons.forEach(function(cancelButton) {
            // Add a click event listener to each cancel button
            cancelButton.addEventListener('click', function() {
                // Retrieve the value of the 'data-order-step1-id' attribute
                var orderStep1Id = this.getAttribute('data-order-step1-id');

                const formData = new FormData();
                formData.append('orderStep1Id', orderStep1Id);

                const url = "{{ route('post_order_cl') }}";

                axios.post(url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                    },
                }).then(function(response) {
                    console.log(response.data);
                    location.reload();
                }).catch(function(error) {
                    console.log(error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: error.response.data
                            .message, // Display the error message in the Swal alert
                        icon: 'error',
                        showConfirmButton: false,
                        showCancelButton: false,
                    });
                });

                // Output the value to the console or perform any other action
                console.log(orderStep1Id);
            });
        });
    </script>
</body>

</html>
