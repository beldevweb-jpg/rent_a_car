@extends('core::layouts.master')
@php
    $page_id = 'installment';
    $page_name = 'show_intwallment';
    $page_title = 'แสดงรายละเอียดการผ่อนชำระ';
@endphp
@section('content')
    <div class="container mt-5">
        <h1 class="mb-4">แสดงรายละเอียดการผ่อนชำระ</h1>
        @if (session('success'))
            <div class="alert alert-info" role="alert">
                <strong>{{ session('success') }}</strong>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </div>
        @endif
        <div class="card shadow-lg border-0 rounded">
            <div class="card-body row">

                {{-- ซ้าย: รายละเอียด + ปุ่มดาวน์โหลด / อัปโหลด --}}
                <div class="col-lg-8 col-md-12 mb-4">

                    <h5 class="mb-2">
                        <i class="fas fa-calendar-alt"></i> <strong>วันที่:</strong>
                    </h5>
                    <p class="text-muted">{{ \Carbon\Carbon::parse($sales->date)->format('d/m/Y') }}</p>

                    <h5 class="mb-2">
                        <i class="fas fa-money-bill"></i> <strong>ยอดชำระต่องวด:</strong>
                    </h5>
                    <p class="text-muted">{{ number_format($sales->booking_r->installment_price, 2) }} บาท</p>
                    <h5 class="mb-2">
                        <i class="fas fa-money-bill"></i> <strong>ยอดชำระ:</strong>
                    </h5>
                    <p class="text-muted">{{ number_format($sales->price, 2) }} บาท</p>
                    <h5 class="mb-2">
                        <i class="fas fa-money-bill"></i> <strong>สถานะ:</strong>
                    </h5>
                    <p
                        class="fw-bold {{ $sales->status == 'enable' ? 'text-success' : ($sales->status == 'pending' ? 'text-warning' : 'text-danger') }}">
                        {{ $sales->status == 'enable' ? 'ชำระสำเร็จ' : ($sales->status == 'pending' ? 'รอการดำเนินการ' : 'ยังไม่ชำระ') }}
                    </p>
                    @if ($sales->status == 'enable')
                    <i class="fas fa-money-bill"></i> <strong>แก้ไข้ข้อมูลการชำระ</strong>
                        <p class="text-muted"></p>
                        
                    @endif
                    {{-- เงื่อนไขแสดงปุ่มดาวน์โหลด หรือ input อัปโหลด --}}
                    {{-- ! ลูกค้า --}}
                    @if (auth()->check() && auth()->user()->role_id == '2')
                        <form action="{{ route('booking.store_intwallment', $sales->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            {{-- @if ($sales->status == 'enable' || $sales->status == 'pending') --}}
                            @if ($sales->status == 'disable')
                                <i class="fas fa-money-bill"></i> <strong>ระบุยอดที่ชำระ:</strong>
                                {{-- {{ dd($sales->price) }} --}}
                                <input value="{{ $sales->booking_r->installment_price }}" name="price" type="number" class="form-control" id="price">
                                <div class="mb-3 mt-4">
                                    <i class="fas fa-check-circle"></i> <strong>อัปโหลดหลักฐานชำระเงิน</strong>
                                    <input type="file" name="transfer_slip" class="form-control" id="inputGroupFile02"
                                        required>
                                </div>
                                <div class="mb-3 mt-4">
                                    <button type="submit" class="btn btn-warning"
                                        onclick="return confirm('ต้องอัพเดทนี้หรือไม่?');">ยืนยัน</button>
                                    <button type="reset" class="btn btn-danger">ยกเลิก</button>
                                </div>
                            @else
                                <h5 class="mb-2 mt-4">
                                    <i class="fas fa-check-circle"></i> <strong>หลักฐานการโอน</strong>
                                </h5>
                                <p class="fw-bold">
                                    <a href="{{ route('booking.intwallment_download', $sales->id) }}"
                                        class="btn btn-primary">
                                        ดาวน์โหลดไฟล์
                                    </a>
                                </p>
                                @if ($sales->status == 'enable')
                                    <h5 class="mb-2 mt-4">
                                        <i class="fas fa-check-circle"></i> <strong>โหลดไฟล์ใบเสร็จชำระเงิน</strong>
                                    </h5>
                                    <p class="fw-bold">
                                        <a href="{{ route('booking.download_transfer_slip', $sales->id) }}"
                                            class="btn btn-primary">
                                            ดาวน์โหลดไฟล์
                                        </a>
                                    </p>
                                @endif
                            @endif
                        </form>
                        {{-- <p class="fw-bold">
                        <a href="{{ route('sales.download',$sales->user_id) }}" class="btn btn-primary">
                            ดาวน์โหลดไฟล์
                        </a>
                    </p> --}}

                        {{-- ! แอดมิน --}}
                    @else
                        <form action="{{ route('booking.update_intwallment', $sales->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            @if ($sales->status == 'pending' || $sales->status == 'enable')
                                <div class="mb-3 mt-4">
                                    <i class="fas fa-money-bill"></i> <strong>ระบุยอดที่ชำระ:</strong>
                                    <input value="{{ $sales->booking_r->installment_price }}" name="price" type="number" class="form-control" id="text_car"  value="{{ $sales->price }}">
                                </div>
                                <div class="mb-3 mt-4">
                                    <label for="inputGroupFile02" class="form-label fw-bold">อัปโหลดใบเสร็จรับเงิน</label>
                                    <input type="file" name="transfer_slip" class="form-control" id="inputGroupFile02"
                                        required>
                                </div>
                                <div class="mb-2">
                                    <label for="status_sales" class="form-label">เลือกสถานะ</label>
                                    <select name="status_sales" id="status_sales" class="form-select">
                                        <option value="enable">ชำระแล้ว</option>
                                        <option value="pending">รอการตรวจสอบ</option>
                                        <option value="disable">ยกเลิกรายการ</option>
                                    </select>
                                </div>
                                <div class="mb-3 mt-4">
                                    <button type="submit" class="btn btn-warning"
                                        onclick="return confirm('ต้องอัพเดทนี้หรือไม่?');">ยืนยัน</button>
                                    <button type="reset" class="btn btn-danger">ยกเลิก</button>
                                </div>
                            @endif
                        </form>
                    @endif
                    @if (auth()->check() && auth()->user()->role_id == '1' && in_array($sales->status, ['enable', 'pending']))
                        @if ($sales->status == 'enable')
                            <h5 class="mb-2 mt-4">
                                <i class="fas fa-check-circle"></i> <strong>โหลดไฟล์ใบเสร็จชำระเงิน</strong>
                            </h5>
                            <p class="fw-bold">
                                <a href="{{ route('booking.intwallment_download', $sales->id) }}" class="btn btn-primary">
                                    ดาวน์โหลดไฟล์
                                </a>
                            </p>
                        @endif
                        @if (auth()->user()->role_id == 2 || $sales->status == 'enable')
                            <h5 class="mb-2 mt-4">
                                <i class="fas fa-check-circle"></i> <strong>หลักฐานการโอน</strong>
                            </h5>

                            <p class="fw-bold">
                                <a href="{{ route('booking.download_transfer_slip', $sales->id) }}"
                                    class="btn btn-primary">
                                    ดาวน์โหลดไฟล์
                                </a>
                            </p>
                        @endif
                    @endif
                </div>

                @if (auth()->user()->role_id == 2)
                    <div class="col-lg-4 col-md-12 text-center">
                        <h5 class="mb-3">QR Code</h5>
                        <img src="{{ asset($images->path) }}" alt="QR Code" class="img-fluid rounded shadow-sm"
                            style="max-height: 300px; object-fit: cover;">

                        <div class="mt-3 text-start bg-light p-3 rounded shadow-sm small">
                            <p class="mb-1">- หลังจากที่ท่านชำระเงินเรียบร้อยแล้ว กรุณาเข้ารับรถภายใน <strong>15
                                    วัน</strong></p>
                            <p class="mb-1">- พร้อมนำหลักฐานการชำระเงินตัวจริงมาด้วย</p>
                            <p class="mb-0 text-danger"># หากเกิน 15 วัน ทางศูนย์ขอสงวนสิทธิ์ในการยกเลิกสัญญา</p>
                        </div>
                    </div>
                @else
                    <div class="col-lg-4 col-md-12 text-center">
                        <h5 class="mb-3">หลักฐานการโอน</h5>
                        <img src="{{ asset($image->path) }}" alt="หลักฐานการโอน" class="img-fluid rounded shadow-sm"
                            style="max-height: 300px; object-fit: cover;">
                    </div>
                    {{-- @elseif () --}}
                @endif
            </div>
        </div>
    </div>

@endsection
