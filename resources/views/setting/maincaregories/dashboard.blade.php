@extends('layouts')

@section('content')
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">รายการภูมิภาค ทั้งหมด {{ $count }} รายการ </h4>
                            <div class="card-options"><a class="card-options-collapse" href="#"
                                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                        class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <a class="icon" href="{{ route('maincategories_add') }}"></a><a class="btn btn-primary btn-sm "
                                href="{{ route('maincategories_add') }}"><i class="icon-plus"></i> Add</a>
                        </div>
                        <div class="table-responsive add-project">
                            <table class="table card-table table-vcenter text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>ชื่อ หมวดหมู่ภูมิภาค</th>
                                        <th>ส่วนลด (%)</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                    @foreach ($maincategories as $item)
                                    <tr>
                                        <td>{{ $maincategories->firstItem() + $loop->index }}</td>
                                        <td class="text-truncate" style="max-width: 600px;">{{ $item->name }}</td>
                                        <td>{{ $item->discount }}</td>
                                        <td class="text-end">
                                            <button class="btn btn-success btn-sm openPopupProvince"
                                                data-user-id="{{ $item->main_categories_id  }}"
                                                data-name="{{ $item->name }}"
                                            >
                                                Provinces</button>
                                            <a class="icon" href="{{ route('maincategories_edit', ['id' => $item->main_categories_id ]) }}"></a><a
                                                class="btn btn-primary btn-sm"
                                                href="{{ route('maincategories_edit', ['id' => $item->main_categories_id ]) }}"><i
                                                    class="fa fa-pencil"></i> Edit</a><a class="icon"
                                                href="{{ route('maincategories_edit', ['id' => $item->main_categories_id ]) }}"></a>
                                            <button class="btn btn-danger btn-sm deleteUser"
                                                data-user-id="{{ $item->main_categories_id  }}"><i class="fa fa-trash"></i>
                                                Delete</button>
                                        </td>
                                    </tr>
                                    @endforeach
                                <tbody>
                                </tbody>
                            </table>
                            <!-- Bootstrap Modal Structure -->
                            <div class="modal fade" id="provinceModal" tabindex="-1" aria-labelledby="provinceModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg"> <!-- Add 'modal-lg' for larger modals -->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title topic-modal" id="provinceModalLabel"></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Input field for adding a province -->
                                            <form class="flex row g-3 align-items-end mb-3">
                                            <div class="col-auto">
                                                <label for="provinceName" class="form-label">Add New Province</label>
                                                <input type="text" class="form-control" id="provinceName" placeholder="Enter province name">
                                            </div>
                                            <div class="col-auto">
                                                <button type="button" class="btn btn-success add-province">Add Province</button>
                                            </div>
                                            </form>
                                            
                                            <!-- This is where the dynamic table will be injected -->
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>ลำดับ</th>
                                                        <th>ชื่อจังหวัด</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="province-container">
                                                    <!-- Table rows will be dynamically generated here -->
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- Previous Page Link -->
                                    @if ($maincategories->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $maincategories->previousPageUrl() }}"
                                                tabindex="-1">Previous</a>
                                        </li>
                                    @endif
    
                                    <!-- Pagination Elements -->
                                    @for ($i = 1; $i <= $maincategories->lastPage(); $i++)
                                        <li class="page-item {{ $maincategories->currentPage() === $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $maincategories->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor
    
                                    <!-- Next Page Link -->
                                    @if ($maincategories->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $maincategories->nextPageUrl() }}">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">Next</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script>
        const deleteButtons = document.querySelectorAll('.deleteUser');
        const openPopupProvince =document.querySelectorAll('.openPopupProvince');
        const addProvince =document.querySelectorAll('.add-province');
        let currentUserId = null;

        openPopupProvince.forEach(button => {
        button.addEventListener('click', () => {
            currentUserId = button.getAttribute('data-user-id');
            const userId = button.getAttribute('data-user-id');
            const name = button.getAttribute('data-name');
            const maincategories0 = @json($maincategories0);
            const provinces = maincategories0.filter((object) => parseInt(object.main_categories_id) === parseInt(userId));
            const TopicModel = document.querySelector('.topic-modal'); 
            TopicModel.innerHTML = `รายการจังหวัดทั้งหมดในภูมิภาค ${name} (รายการทั้งหมด ${provinces.length} จังหวัด)`; 
            
            let tableRows = ""; 
            provinces.forEach((province, index) => {
                tableRows += `
                    <tr>
                        <td>${index + 1}</td> <!-- Serial number -->
                        <td>${province.name}</td> <!-- Province name -->
                        <td>
                            <button 
                            class="btn btn-primary btn-sm editProvince"
                            data-province-id="${province.main_sub_categories0_id}"
                            >
                            Edit
                            </button>
                            <button 
                            class="btn btn-danger btn-sm deleteProvince"
                            data-province-id="${province.main_sub_categories0_id}"
                            >
                            Delete
                            </button>
                        </td>
                    </tr>
                `;
            });

            const provinceContainer = document.querySelector('.province-container'); 
            provinceContainer.innerHTML = tableRows; 

            var myModal = new bootstrap.Modal(document.getElementById('provinceModal'));
            myModal.show();
        });
        });

        addProvince.forEach(button => {
        button.addEventListener('click', () => {    
            const provinceName = document.querySelector('#provinceName').value;
            const userId = currentUserId;
            
            // Check if the input is empty
            if (provinceName === '') {
                Swal.fire({
                    text: 'กรุณาระบุชื่อจังหวัด',
                    icon: 'error',
                });
                return;
            }

            axios.post("{{ route('post_mainsubcategories_dashboard0_add') }}", {
                name: provinceName,
                main_categories_id: userId
            })
            .then(response => {
                Swal.fire({
                title: response.data.message,
                icon: 'success',
                showConfirmButton: false,
                showCancelButton: false,
                timer: 1500 
            });

                const newProvince = response.data.data;
                console.log(newProvince)

                // // Add the new province to the table dynamically
                const provinceContainer = document.querySelector('.province-container'); 
                const newRow = `
                    <tr>
                        <td></td> <!-- Row number will be updated dynamically -->
                        <td>${newProvince.name}</td>
                        <td>
                            <button class="btn btn-primary btn-sm editProvince" data-province-id="${newProvince.main_sub_categories0_id}">
                                Edit
                            </button>
                            <button class="btn btn-danger btn-sm deleteProvince" data-province-id="${newProvince.main_sub_categories0_id}">
                                Delete
                            </button>
                        </td>
                    </tr>
                `;

                // Append the new row at the top
                provinceContainer.insertAdjacentHTML('afterbegin', newRow);

                // Update the row numbers for all rows
                const rows = provinceContainer.querySelectorAll('tr');
                rows.forEach((row, index) => {
                    const firstCell = row.querySelector('td'); // Find the first <td> element (which holds the row number)
                    firstCell.textContent = index + 1; // Update the row number (starting from 1)
                });
            });
        });
        });

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                // ดึงค่า ID ผู้ใช้งานจากแอตทริบิวต์ของปุ่ม
                const userId = button.getAttribute('data-user-id');
                Swal.fire({
                    title: 'คุณต้องการลบ หมวดหมู่สินค้าหลัก นี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = "{{ route('delete_maincategories', ['id' => ':userId']) }}".replace(
                            ':userId', userId);
                        axios.delete(url)
                            .then(response => {
                                console.log(response);
                                Swal.fire({
                                    title: response.data.message,
                                    icon: 'success',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                                setTimeout(() => {
                                    location
                                        .reload(); // Reload the page after a certain delay
                                }, 1000);
                            })
                            .catch(error => {
                                // จัดการข้อผิดพลาดที่เกิดขึ้น
                                console.log(error);
                                Swal.fire({
                                    title: '{{ __('company.error') }}',
                                    text: error.response.data
                                        .message, // Display the error message in the Swal alert
                                    icon: 'error',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                            });
                    }
                })


            });
        });

        document.querySelector('.province-container').addEventListener('click', function(event) {
            if (event.target.classList.contains('deleteProvince')) {
                const provinceID = event.target.getAttribute('data-province-id');
                console.log(provinceID)
                Swal.fire({
                    text: 'คุณต้องการลบจังหวัดนี้หรือไม่',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'ตกลง',
                    cancelButtonText: 'ยกเลิก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = "{{ route('post_mainsubcategories_dashboard0_delete', ['id' => ':userId']) }}".replace(
                            ':userId', provinceID);
                        axios.delete(url)
                            .then(response => {
                                console.log(response);
                                Swal.fire({
                                    title: response.data.message,
                                    icon: 'success',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                                setTimeout(() => {
                                    location
                                        .reload(); // Reload the page after a certain delay
                                }, 1000);
                            })
                            .catch(error => {
                                // จัดการข้อผิดพลาดที่เกิดขึ้น
                                console.log(error);
                                Swal.fire({
                                    title: '{{ __('company.error') }}',
                                    text: error.response.data
                                        .message, // Display the error message in the Swal alert
                                    icon: 'error',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                            });
                    }
                })
            }

            if (event.target.classList.contains('editProvince')) {
                const provinceID = event.target.getAttribute('data-province-id');
                
                // Hide the Bootstrap modal when SweetAlert is open
                const myModal = bootstrap.Modal.getInstance(document.getElementById('provinceModal'));
                myModal.hide();

                // Open SweetAlert for editing province name
                Swal.fire({
                    text: `แก้ไขชื่อจังหวัดจาก "${event.target.closest('tr').querySelector('td:nth-child(2)').textContent}"`,
                    input: "text",
                    inputValue: event.target.closest('tr').querySelector('td:nth-child(2)').textContent, // Get the current province name
                    showCancelButton: true,
                    confirmButtonText: 'Save',
                    cancelButtonText: 'Cancel',
                    showLoaderOnConfirm: false,
                    didOpen: (popup) => {
                        // Focus the input element when the modal is opened
                        const input = Swal.getInput();
                        if (input) {
                            input.focus(); // Focus on the input
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const newProvinceName = result.value;
                        const url = "{{ route('post_mainsubcategories_dashboard0_edit') }}";
                        axios.post(url,{
                            main_sub_categories0_id: provinceID, 
                            name: newProvinceName
                        })
                            .then(response => {
                                console.log(response);
                                Swal.fire({
                                    title: response.data.message,
                                    icon: 'success',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                                setTimeout(() => {
                                    location
                                        .reload(); // Reload the page after a certain delay
                                }, 1000);
                            })
                            .catch(error => {
                                // จัดการข้อผิดพลาดที่เกิดขึ้น
                                console.log(error);
                                Swal.fire({
                                    title: '{{ __('company.error') }}',
                                    text: error.response.data
                                        .message, // Display the error message in the Swal alert
                                    icon: 'error',
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                });
                            });

                    }

                    // After SweetAlert is closed, show the Bootstrap modal again
                    myModal.show();
                });
            }


        });

        document.getElementById('provinceModal').addEventListener('hidden.bs.modal', function (event) {
            document.getElementById('provinceName').value = '';
        });
    </script>
@endsection
