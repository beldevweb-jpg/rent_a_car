@extends('core::layouts.master')
@php
    $page_id = 'user';
    $page_name = 'show';
    $page_title = 'รายละเอียดผู้ใช้';
@endphp
@section('content')
    <div class="container mt-5">
        <div class="row justify-content">
            <div class="col-md-6 text">
                <h1 class="fw-light">รายละเอียดผู้ใช้</h1>
                <p class="lead text-body-secondary">ชื่อ - นามสกุล {{ $user->name }}</p>
                <p class="lead text-body-secondary">Email {{ $user->email }}</p>
                <p class="lead text-body-secondary">บทบาทผู้ใช้ #</p>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="fw-light">ข้อมูลส่วนตัว</h3>
                        <form action="/contact-us/#wpcf7-f18047-o1" method="post" aria-label="Contact form"
                            novalidate="novalidate" data-status="init">
                            <div class="mb-3">
                                <label for="your-name" class="form-label">เบอร์โทร</label>
                                <input type="text" class="form-control" id="your-name" name="your-name"
                                    placeholder="0000000000" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">ที่อยู๋</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                              </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </body>
@endsection
