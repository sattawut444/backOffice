@extends('layouts')

<style>
    .form-with-border {
        border: 1px dashed gray;
        padding: 15px; /* เพิ่ม padding ภายในฟอร์ม */
        border-radius: 5px; /* ให้กรอบมีความโค้งมน */
    }
</style>

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">รายการผู้ใช้งานทั้งหมดที่กำลังเข้าสู่ระบบ</h4>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                            data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                            class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                            class="fe fe-x"></i></a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Email</th>
                                    <th>User ID</th>
                                    <th>Login Channel</th>
                                    <th>Session Expires</th>
                                    <th>Session ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sessionData as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item['user']['user'] ?? 'N/A' }}</td>
                                        <td>{{ $item['user']['profile_id'] ?? 'N/A' }}</td>
                                        @if ($item['user']['login_channel'] === "nooxs")
                                            <td>Nooxs | Japan All Pass</td>
                                        @else
                                            <td>{{ isset($item['user']['login_channel']) ? ucfirst($item['user']['login_channel']) : 'N/A' }}</td>
                                        @endif
                                        <td>{{ \Carbon\Carbon::parse($item['user']['cookie']['expires'])->setTimezone('Asia/Bangkok')->format('d-m-Y H:i:s') }}</td>
                                        <td>{{ $item['session_id'] ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Display Pagination Links -->
                        <div class="card-body">
                            <nav aria-label="...">
                                <ul class="pagination pagination-warning pagin-border-warning justify-content-end">
                                    <!-- First Page Link -->
                                    @if ($sessionData->currentPage() != 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sessionData->url(1) }}">First</a>
                                    </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if ($sessionData->currentPage() > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sessionData->previousPageUrl() }}" tabindex="-1">Previous</a>
                                    </li>
                                    @endif

                                    <!-- Pagination Elements -->
                                    @php
                                    // Calculate the range of pages to show
                                    $start = max($sessionData->currentPage() - 1, 1);
                                    $end = min($sessionData->currentPage() + 1, $sessionData->lastPage());
                                    @endphp

                                    @for ($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $sessionData->currentPage() === $i ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $sessionData->url($i) }}">{{ $i }}</a>
                                    </li>
                                    @endfor

                                    <!-- Next Page Link -->
                                    @if ($sessionData->currentPage() < $sessionData->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sessionData->nextPageUrl() }}">Next</a>
                                    </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if ($sessionData->currentPage() != $sessionData->lastPage())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sessionData->url($sessionData->lastPage()) }}">Last</a>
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
</div>
@endsection
@section('javascript')
<script>
</script>
@endsection
