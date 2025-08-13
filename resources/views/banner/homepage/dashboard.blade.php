@extends('layouts')

<style>
    .form-with-border {
        border: 1px dashed gray;
        padding: 15px;
        border-radius: 5px;
    }

    .modal-body img,
    .modal-body video {
        width: 100%;
        max-height: 400px;
        object-fit: contain;
    }
</style>

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-4">รายการหน้าแรก (Home Page)</h4>
                    </div>
                    <div class="card-body my-4">
                        <div class="mb-4">
                            <div class="table-responsive border">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>ชื่อ</th>
                                            <th>ประเภท</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><a href="{{route('home_page_dashboard_banner_1')}}">1</a></td>
                                            <td><a href="{{route('home_page_dashboard_banner_1')}}">แบนเนอร์หลัก ลำดับที่1</a></td>
                                            <td>รูปภาพ</td>
                                        </tr>
                                        <tr>
                                            <td><a href="{{route('home_page_dashboard_banner_2')}}">2</a></td>
                                            <td><a href="{{route('home_page_dashboard_banner_2')}}">แบนเนอร์หลัก ลำดับที่2</a></td>
                                            <td>รูปภาพ</td>
                                        </tr>
                                        <!-- <tr>
                                            <td><a href="{{route('home_page_dashboard_banner_promotions')}}">3</a></td>
                                            <td><a href="{{route('home_page_dashboard_banner_promotions')}}">แบนเนอร์โปรโมชั่น</a></td>
                                            <td>รูปภาพ</td>
                                        </tr> -->
                                        <tr>
                                            <td><a href="{{route('home_page_dashboard_banner_youtube_playlist')}}">5</a></td>
                                            <td><a href="{{route('home_page_dashboard_banner_youtube_playlist')}}">Youtube playlist</a></td>
                                            <td>Playlist_id</td>
                                        </tr>
                                        <tr>
                                            <td><a href="{{route('home_page_dashboard_discounts')}}">6</a></td>
                                            <td><a href="{{route('home_page_dashboard_discounts')}}">โค้ดส่วนลด</a></td>
                                            <td>ตัวเลิอก</td>
                                        </tr>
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
@endsection
@section('javascript')
@endsection