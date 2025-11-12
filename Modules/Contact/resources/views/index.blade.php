@extends('core::layouts.master')
@php
    $page_id = 'contact';
    $page_name = 'contact';
    $page_title = 'ติดต่อเรา';
@endphp
@section('content')

    <body>
        <div class="container mt-5">
            @if (auth()->check() && auth()->user()->role_id == 1)
                <!-- ฟอร์มลบภาพ -->
                <a href="{{ route('contact.list') }}" class="btn d-flex align-items-center mb-4"
                    style="background-color: #FFA500; color: rgb(0, 0, 0);">
                    <i class="bi bi-chat-dots me-2"></i> รายการข้อความถึงเรา
                </a>
            @endif

            <div class="row justify-content-center">
                <!-- ข้อมูลติดต่อ -->
                <div class="col-md-6 mb-4">
                    <h1 class="fw-bold mb-4 text-center text-warning">ข้อมูลติดต่อ</h1>
                    <p class="lead text-muted text-center mb-4">
                        ติดต่อเราสำหรับข้อมูลเพิ่มเติมหรือต้องการสอบถามเกี่ยวกับบริการของเรา
                    </p>

                    <ul class="list-unstyled">
                        <li><strong>📍 ที่อยู่:</strong> {{ $address->address }}
                        </li>
                        <li><strong>⏰ เวลาเปิดบริการ:</strong> เปิดบริการทุกวัน: {{ $address->open }} - {{ $address->emd }}
                            น. (หยุดทุกวันนักขัตฤกษ์)</li>
                        <li><strong>☎️ เบอร์โทร:</strong> {{ $address->tal }} </li>
                        <li><strong>📱 LINE:</strong> {{ $address->line }}</a></li>
                    </ul>
                    @if (auth()->check() && auth()->user()->role_id == 1)
                        <div class="card p-4 shadow mt-4">
                            <h4 class="mb-3">เพิ่ม/แก้ไขข้อมูลติดต่อ</h4>

                            <form action="{{ route('contact.store1') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="address" class="form-label">ที่อยู่</label>
                                    <input type="text" class="form-control" id="address" name="address"
                                        placeholder="ที่อยู่" required value="{{ old('address') }}">
                                </div>

                                <div class="input-group mb-3">
                                    <label for="open" class="form-control">เวลาเปิดบริการ</label>
                                    <input type="time" class="form-control" id="open" name="open"
                                        placeholder="เวลาเปิดบริการ" required value="{{ old('open') }}">
                                    <span class="input-group-text">ถึง</span>
                                    <input type="time" class="form-control" id="end" name="end"
                                        placeholder="เวลาเปิดบริการ" required value="{{ old('end') }}">
                                </div>

                                <div class="mb-3">
                                    <label for="tal" class="form-label">เบอร์โทร</label>
                                    <input type="number" class="form-control" id="tal" name="tal"
                                        placeholder="เบอร์โทร" required value="{{ old('tal') }}">
                                </div>

                                <div class="mb-3">
                                    <label for="line" class="form-label">LINE</label>
                                    <input type="text" class="form-control" id="line" name="line"
                                        placeholder="LINE" required value="{{ old('line') }}">
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-primary">ยืนยัน</button>
                                    <button type="reset" class="btn btn-secondary">ยกเลิก</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- ฟอร์มติดต่อ -->
                <div class="col-md-6">
                    <div class="card shadow-lg border-0 rounded-3 border-warning">
                        <div class="card-body">
                            <h3 class="card-title fw-bold mb-4 text-center text-warning">ส่งข้อความถึงเรา</h3>
                            <form action="{{ route('contact.store') }}" method="post" aria-label="Contact form"
                                novalidate>
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">ชื่อผู้ติดต่อ</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="ชื่อผู้ติดต่อ" required value="{{ old('name') }}">
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">อีเมล*</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="name@example.com" required value="{{ old('email') }}">
                                    @error('email')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">เบอร์โทร</label>
                                    <input type="text" class="form-control" id="phone" name="phone"
                                        placeholder="เบอร์โทร" value="{{ old('phone') }}">
                                </div>

                                <div class="mb-3">
                                    <label for="message" class="form-label">ข้อความ*</label>
                                    <textarea class="form-control" id="message" name="message" rows="4" placeholder="ข้อความ*" required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-warning btn-lg w-100">ส่งข้อความ</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </body>
@endsection
