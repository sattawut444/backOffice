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
        .aaa{
            overflow-x: auto;
        }
        /* table{
            width: 1920px !important;
        } */
        thead tr th,tbody tr td{
            vertical-align: middle
        }
        tbody tr td{
            text-align: center
        }
        tbody tr:nth-child(odd) td:nth-child(2){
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
                            <input type="hidden" name="no_job_order" value="{{ $no_job_order }}">
                            <div class="input-group mb-3">
                                <input type="text" id="search" name="search" class="form-control"
                                    placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>

                        <div class="text-end mb-3">
                            <a href="{{ route('order') }}" class="btn btn-light">กลับ</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" id="fixedHeaderTable">
                                <!-- Table header -->
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-center py-2 px-4">No.</th>
                                        <th scope="col" class="text-center py-2 px-4">ID_Order</th>
                                        <th scope="col" class="text-center py-2 px-4">Name</th>
                                        <th scope="col" class="text-center py-2 px-4">เพศ</th>
                                        <th scope="col" class="text-center py-2 px-4">ประเภท</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orderstep2 as $item)
                                        <tr>
                                            <td>{{ $orderstep2->firstItem() + $loop->index }}</td>
                                            <td>{{ $no_job_order }}</td>
                                            <td>{{ $item->prefix }}. {{ $item->firstname }} {{ $item->lastname }}</td>
                                            <td>{{ $item->gender }}</td>
                                            @if($item->card_status )
                                                <td>ผู้ใหญ่</td>
                                            @else
                                                <td>เด็ก</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end RoleListPage">
                            <!-- Pagination Links -->
                            {{ $orderstep2->appends([])->links('pagination::bootstrap-4') }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Add scroll event listener to the table
            $('#fixedHeaderTable').on('scroll', function() {
                var scroll = $(this).scrollLeft();
                // Adjust the left position of the fixed column
                $('#fixedHeaderTable th:nth-child(2)').css('left', scroll);
            });
        });
    </script>
</body>

</html>
