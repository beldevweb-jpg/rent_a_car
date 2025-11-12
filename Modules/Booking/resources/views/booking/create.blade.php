@extends('core::layouts.master')
@php
    $page_id = 'booking';
    $page_name = 'booking_create';
    $page_title = 'การจองรถ';
@endphp
@section('content')
    <div class="row-12">
        <div class="container justify-content-center align-items-center col-6">
            @if (session()->has('success'))
                <div class="alert alert-info" role="alert">
                    <strong>{{ session()->get('success') }}</strong>
                </div>
                @php session()->forget('success') @endphp
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </div>
            @endif
            <form action="{{ route('booking.store', $id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($id)
                    <div class="container my-5">
                        <h2 class="text-center text-primary mb-4">รายละเอียดการยื่นขอสินเชื่อ</h2>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="car" class="form-label">รถยนต์ที่คุณเลือก</label>
                                <input name="car" class="form-control bg-light border-0 shadow-sm" id="car"
                                    value="{{ $car->brand }} {{ $car->model }} (สี{{ $car->color }})" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="seller" class="form-label">ชื่อผู้ขาย / ชื่อเต็นท์</label>
                                <input name="seller" class="form-control bg-light border-0 shadow-sm" id="seller"
                                    value="ไอคาร์สยาม" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="downPayment" class="form-label">เงินดาวที่ต้องการ (บาท)</label>
                                <input class="form-control bg-light border-0 shadow-sm" id="downPayment" name="downPayment"
                                    value="{{ $downPayment !== null ? number_format($downPayment) : number_format($car->price, 2) }}"
                                    readonly>
                            </div>
                            <input type="hidden" name="downPayment" value="{{ $downPayment }}">

                            <div class="col-md-6 mb-3">
                                <label for="car_price" class="form-label">ราคารถยนต์</label>
                                <input name="car_price" class="form-control bg-light border-0 shadow-sm" id="car_price"
                                    value="{{ number_format(floatval($car->price)) ?? '' }} บาท" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="installment_period" class="form-label">ระยะเวลาผ่อน</label>
                                <input class="form-control bg-light border-0 shadow-sm" id="installment_period"
                                    value="{{ number_format($Installment) ?? '' }} งวด" readonly>
                                <input name="installment_period" type="hidden" value="{{ number_format($Installment) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="installment_price" class="form-label">ราคาต่องวด</label>
                                <input class="form-control bg-light border-0 shadow-sm" id="installment_price"
                                    value="{{ number_format($installmentWithVAT) ?? '' }} บาท" readonly>
                                {{-- {{ dd($installmentWithVAT); }} --}}
                                <input type="hidden" name="installment_price" value="{{ $installmentWithVAT }}">
                            </div>
                        </div>
                        <input name="type" type="hidden" value="">
                    </div>

        </div>
        <div class="text-center">
            <p class="h4 mb-4">สลิปเงินโอน</p>
            @if ($image)
                <div class="mb-3 position-relative">
                    @if (auth()->check() && auth()->user()->role_id == 1)
                        <!-- ฟอร์มลบภาพ -->
                        <form action="{{ route('core.destroy_bill', $image->id) }}" method="POST"
                            style="position: absolute; top: 5px; right: 5px; z-index: 9999;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('ต้องการลบภาพนี้หรือไม่?');">
                                ลบ
                            </button>
                        </form>
                    @endif
                    <!-- รูปภาพ -->
                    <img style="width: 20%" src="{{ asset($image->path) }}" class="rounded shadow-sm border"
                        alt="รูปสลิปเงินโอน">
                </div>
            @else
                <p class="text-muted">ยังไม่มีรูปภาพ</p>
            @endif

            <!-- ปุ่มเพิ่มรูปสลิป -->
            @if (!$image)
                @if (auth()->check() && auth()->user()->role_id == 1)
                    <div class="btn-group d-flex justify-content-end mt-4">
                        <a href="{{ route('core.edit', ['id' => 1]) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-upload"></i> เพิ่มรูปสลิป
                        </a>
                    </div>
                @endif
            @endif
        </div>

        <br>

        <div class="text-center mb-4">
            <h4 class="mb-2">แนบไฟล์สลิปเงินโอน</h4>
            @if ($downPayment != 0)
                <p class="text-danger mb-3">*มัดจำขั้นต่ำ 1,000 บาท</p>
            @endif
            <div class="col-md-8 mx-auto mb-4">
                <label for="img_bill" class="form-label h5">อัปโหลดสลิปเงินโอน</label>
                <input name="img_bill" class="form-control form-control-lg" type="file" id="img_bill" required>
                @error('img_bill')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="text-center mt-4">
            <!-- ปุ่มยืนยันและยกเลิก -->
            <button type="submit" class="btn btn-primary">
                ยืนยัน
            </button>
            <button type="reset" class="btn btn-secondary">
                ยกเลิก
            </button>
        </div>
        </form>
    </div>
@else
    <h1>ข้อมูลการจอง</h1>
    <h3>ข้อมูลรถ</h3>
    <input type="hidden" name="hidden" value="1">

    <div class="mb-3">
        <label for="seller" class="form-label">ชื่อผู้ขาย / ชื่อเต็นท์</label>
        <input name="seller" class="form-control bg-light border-0 shadow-sm" id="seller"
            value="{{ old('seller') }}" readonly>
    </div>

    <div class="mb-3">
        <label for="type" class="form-label">ประเภทรถ</label>
        <select class="form-select" name="type" id="type">
            @foreach ($carTypes as $carType)
                <option value="{{ $carType->id }}">
                    {{ $carType->type }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="brand" class="form-label">ยี่ปห้อรถ</label>
        <select class="form-select" name="brand" id="brand">
            @foreach ($carBrands as $carBrand)
                <option value="{{ $carBrand->id }}">
                    {{ $carBrand->brand }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="model" class="form-label">รุ่นรถ</label>
        <select class="form-select" name="model" id="model">
            <option value="รุ่นรถ">
                รุ่นรถ
            </option>
            @foreach ($carBrands as $carBrand)
                <option value="{{ $carBrand->id }}">
                    {{ $carBrand->model }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="mile" class="form-label">เลขไมล์</label>
        <input name="mile" class="form-control" id="mile" value="{{ old('mile') }}">
        @error('mile')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">ราคา</label>
        <input name="price" type="text" class="form-control" id="price" value="{{ old('price') }}">
        @error('price')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <h3>ข้อมูลผู้จอง</h3>
    <div class="mb-3">
        <label for="name" class="form-label">ชื่อ - นามสกุล</label>
        <input name="name" type="text" class="form-control" id="name" value="{{ old('name') }}">
        @error('mile')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">เบอร์โทร</label>
        <input name="phone" type="tel" class="form-control" id="phone" value="{{ old('phone') }}">
        @error('phone')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">อีเมล</label>
        <input name="email" type="email" class="form-control" id="email" value="{{ old('email') }}">
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="cont" class="form-label">จำนวน</label>
        <input name="cont" type="text" class="form-control" id="cont" value="{{ old('cont') }}">
        @error('unm')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">ยืนยัน</button>
    <button type="button" class="btn btn-secondary" onclick="window.history.back();">ยกเลิก</button>
    @endif
    </div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const today = new Date();

        // ตั้งค่าให้ input วันที่เป็นวันที่ปัจจุบัน
        const formattedDate = today.toISOString().split("T")[0];
        document.getElementById("date").value = formattedDate;
        document.getElementById("date").setAttribute("min", formattedDate);

        // ตั้งค่าให้ input เวลาเป็นเวลาปัจจุบัน
        const formattedTime = today.toTimeString().split(" ")[0].slice(0, 5);
        document.getElementById("time").value = formattedTime;
    });
</script>
