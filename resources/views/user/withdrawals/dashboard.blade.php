@php
$GlobalModel = new \App\Models\GlobalModel();
@endphp
@extends('layouts')

@section('content')
    <!-- ส่วน HTML ของคุณ -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการถอน ทั้งหมด {{ $countwithdrawals }} รายการ </h4>
                        <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>
                    <form id="form_search" action="{{ route('withdrawals_dashboard') }}" method="GET" class="card-header">
                        @csrf

                        <div class="d-flex justify-content-between flex-wrap" style="gap: 16px;">
                            <div class="d-flex gap-3 flex-wrap">
                                <!-- Left-side buttons -->
                                <div>
                                    <a class="btn btn-light d-flex align-items-center justify-content-center" style="min-height: 37.6px;" href="{{ route('withdrawals_dashboard') }}">All</a>
                                </div>
                                <div>
                                    <a class="btn btn-light d-flex align-items-center justify-content-center" style="min-height: 37.6px;" href="{{ route('withdrawals_dashboard', ['source' => 'completed']) }}">Completed</a>
                                </div>
                                <div>
                                    <a class="btn btn-light d-flex align-items-center justify-content-center" style="min-height: 37.6px;" href="{{ route('withdrawals_dashboard', ['source' => 'pending']) }}">Pending</a>
                                </div>
                                <div>
                                    <a class="btn btn-light d-flex align-items-center justify-content-center" style="min-height: 37.6px;" href="{{ route('withdrawals_dashboard', ['source' => 'failed']) }}">Failed</a>
                                </div>
                            </div>
                            <div class="d-flex gap-3 flex-wrap">
                                <div>
                                    <input type="text" class="form-control" name="search" placeholder="ค้นหา..." value="{{ $search }}" style="width: auto; flex-grow: 1; min-width: 200px;">
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary" style="height: 100%;">ค้นหา</button>
                                </div>
                                <div>
                                    <button type="button" id="clearBtn" class="btn btn-light" style="height: 100%;">ล้าง</button>
                                </div>
                            </div>
                        </div>

                    </form>
                    <!-- ตาราง -->
                    <div class="table-responsive add-project">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>Username</th>
                                    <th>Fullname</th>
                                    <th>Number withdrawals</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Withdrawal date</th>
                                    <th>Bank</th>
                                    <th>Account</th>
                                    <th>Total</th>
                                    <th>Note</th>

                                    {{-- <th>Point</th> --}}
                                    <th>created_at</th>
                                    <th>updated_at</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($withdrawals as $item)
                                <tr>
                                    <td>{{ $withdrawals->firstItem() + $loop->index }}</td>
                                    <td class="text-truncate">{{ $GlobalModel->get_name_users_applications($item->user_id) }}</td>
                                    <td class="text-truncate">{{ $GlobalModel->get_name_users_applications_transfers($item->users_applications_transfers_id) }}</td>
                                    <td class="text-truncate">{{ $item->number_withdrawals }}</td>
                                    <td class="text-truncate">{{ $item->amount }}</td>
                                    <td>
                                        <button
                                            class="btn btn-pill"
                                            style="background-color: {{ $item->status == 'completed' ? '#8FBF26' : ($item->status == 'pending' ? '#F28444' : '#FF0000') }};
                                                   {{ $item->status == 'completed' ? 'opacity: 0.65; pointer-events: none;' : '' }}"
                                            onclick="togglePopupTar('{{ $item->withdrawals_id }}', '{{ $item->status }}', '{{ $item->user_id }}', '{{ $item->users_applications_transfers_id }}', '{{ $item->number_withdrawals }}', '{{ $item->amount }}', '{{ $item->withdrawal_date }}', '{{ $item->note }}')"
                                            {{ $item->status == 'completed' ? 'disabled' : '' }}>
                                            {{ $item->status == 'completed' ? 'Completed' : ($item->status == 'pending' ? 'Pending' : 'Failed') }}
                                        </button>
                                    </td>
                                    <td class="text-truncate">{{ $item->withdrawal_date }}</td>
                                    <td class="text-truncate">{{ $GlobalModel->get_name_bank_name($item->bank_name) }}</td>
                                    <td class="text-truncate">{{ $item->account_number }}</td>
                                    <td class="text-truncate">{{ $item->amount / $rate_to_baht }}</td> <!-- คำนวณ Total -->
                                    <td class="text-truncate">{{ $item->note ?? '-' }}</td>
                                    {{-- <td class="text-truncate">{{ $item->point }}</td> --}}
                                    {{-- <<td style="max-width: 600px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: inline-block;">
                                        {{ \Illuminate\Support\Str::limit($item->note, 100, '...') }}
                                        <button type="button" class="btn btn-link" onclick="showFullText('{{ $item->id }}', @json($item->note))">อ่านต่อ</button>
                                    </td> --}}

                                    <td class="text-truncate">{{ $item->created_at }}</td>
                                    <td class="text-truncate">{{ $item->updated_at }}</td>
                                    {{-- <td class="text-end">
                                        <a class="btn btn-primary btn-sm" href="{{ route('withdrawals_edit', ['id' => $item->withdrawals_id]) }}"><i class="fa fa-pencil"></i> Edit</a>
                                        <button class="btn btn-danger btn-sm deletewithdrawals" data-user-id="{{ $item->withdrawals_id }}"><i class="fa fa-trash"></i> Delete</button>
                                    </td> --}}
                                </tr>
                                @endforeach


                            </tbody>
                        </table>
                        <div class="card-body">
                            {{ $withdrawals->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="statusPopup" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="statusModalLabel">Change Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="statusDropdown" class="form-label">Status</label>
                        <select id="statusDropdown" class="form-select">
                            {{-- <option value="pending">Pending</option> --}}
                            <option value="completed">Completed</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="noteField" class="form-label">Note</label>
                        <textarea id="noteField" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveStatus()">Save</button>
                </div>
            </div>
        </div>
    </div>


@endsection

<!-- วางโค้ด JavaScript ที่นี่ -->
@section('javascript')
<script>
function togglePopupTar(withdrawalsId, status, userId, users_applications_transfers_id, number_withdrawals, amount, withdrawal_date, note) {
    var popup = new bootstrap.Modal(document.getElementById('statusPopup'), {});

    // ตั้งค่า dropdown ให้ตรงกับสถานะปัจจุบัน
    document.getElementById('statusDropdown').value = status;
    document.getElementById('noteField').value = note;

    // เก็บข้อมูลที่จำเป็นใน global object
    window.currentWithdrawalId = withdrawalsId;
    window.currentUserId = userId;
    window.currentTransfersId = users_applications_transfers_id;
    window.currentNumberWithdrawals = number_withdrawals;
    window.currentAmount = amount;
    window.currentWithdrawalDate = withdrawal_date;

    // เปิด Modal Popup
    popup.show();
}


function saveStatus() {
    const status = document.getElementById('statusDropdown').value;
    const note = document.getElementById('noteField').value;
    const url = "{{ route('store_withdrawals') }}"; // URL สำหรับการเพิ่มข้อมูลใหม่

    const data = {
        withdrawals_id: window.currentWithdrawalId,
        status,
        user_id: window.currentUserId,
        users_applications_transfers_id: window.currentTransfersId,
        number_withdrawals: window.currentNumberWithdrawals,
        amount: window.currentAmount,
        withdrawal_date: window.currentWithdrawalDate,
        note,
        _token: "{{ csrf_token() }}" // CSRF Token สำหรับ Laravel
    };

    axios.post(url, data)
        .then(function(response) {
            Swal.fire({
                title: 'Status Updated',
                icon: 'success',
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                location.reload(); // รีโหลดหน้าเว็บหลังจากการเปลี่ยนแปลงสำเร็จ
            });
        })
        .catch(function(error) {
            console.error(error);
            Swal.fire({
                title: 'Error',
                text: error.response ? error.response.data.message : 'Failed to update status',
                icon: 'error',
                showConfirmButton: true
            });
        });
}


</script>
@endsection
