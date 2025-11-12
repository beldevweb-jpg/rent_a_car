@extends('core::layouts.master')

@php
    $page_id = 'booking';
    $page_name = 'show';
    $page_title = 'แสดงรายละเอียดการจอง';
@endphp

@section('content')
    <div class="row-12 container">
        <div class="card shadow-lg border-0 rounded">

            {{-- Alert success --}}
            @if (session()->has('success'))
                <div class="alert alert-info" role="alert">
                    <strong>{{ session()->get('success') }}</strong>
                </div>
                @php session()->forget('success'); @endphp
            @endif

            {{-- Alert errors --}}
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Header --}}
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h4 class="card-title m-0">
                    <i class="fas fa-info-circle"></i> รายละเอียดการจอง
                </h4>
                <a href="{{ route('booking.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> กลับสู่รายการทั้งหมด
                </a>
            </div>

            {{-- Body --}}
            <div class="card-body">
                <div class="row align-items-start">
                    @php
                        $user = $booking->user_r;
                        $car = $booking->car_r;
                        $isAdmin = auth()->user()->role_id == 1;
                        $isUser = auth()->user()->role_id == 2;
                        $isEditable = $isUser && $booking->status == 'enable';
                    @endphp

                    {{-- ข้อมูลการจอง --}}
                    <div class="col-lg-8 col-md-12">
                        <div class="mb-3">
                            <h5><i class="fas fa-user"></i> <strong>ชื่อ - นามสกุล:</strong></h5>
                            <p class="text-muted">{{ $user->first_name }} {{ $user->last_name }}</p>
                        </div>

                        <div class="mb-3">
                            <h5><i class="fas fa-car"></i> <strong>ยี่ห้อรถ:</strong></h5>
                            <p class="text-muted">{{ $car->model }}</p>
                        </div>

                        <div class="mb-3">
                            <h5><i class="fas fa-phone-alt"></i> <strong>เบอร์โทรศัพท์:</strong></h5>
                            <p class="text-muted">{{ $user->phone }}</p>
                        </div>

                        <div class="mb-3">
                            <h5><i class="fas fa-envelope"></i> <strong>อีเมล:</strong></h5>
                            <p class="text-muted">{{ $user->email }}</p>
                        </div>

                        <div class="mb-3">
                            <h5><i class="fas fa-coins"></i> <strong>ยอดเงินดาวน์:</strong></h5>
                            <p class="text-muted">{{ number_format($down_payment ?? 0) }} บาท</p>
                        </div>

                        <div class="mb-3">
                            <h5><i class="fas fa-money-check-alt"></i> <strong>ยอดจัดไฟแนนซ์:</strong></h5>
                            <p class="text-muted">{{ number_format($booking->down_payment ?? 0) }} บาท</p>
                        </div>

                        <div class="mb-3">
                            <h5><i class="fas fa-calendar-alt"></i> <strong>จำนวนงวด:</strong></h5>
                            <p class="text-muted">{{ $booking->installment_period }} งวด</p>
                        </div>

                        <div class="mb-3">
                            <h5><i class="fas fa-money-bill-wave"></i> <strong>ยอดชำระต่องวด:</strong></h5>
                            <p class="text-muted">{{ number_format($booking->installment_price) }} บาท</p>
                        </div>

                        @if ($booking->status == 'enable' || $isAdmin)
                            <div class="mb-3">
                                <h5><i class="fas fa-hand-holding-usd"></i> <strong>ยอดชำระ:</strong></h5>
                                <p class="text-muted">{{ number_format(optional($sales)->price ?? 0) }} บาท</p>
                            </div>
                        @endif

                        <div class="mb-3">
                            <h5><i class="fas fa-check-circle"></i> <strong>สถานะ:</strong></h5>
                            <p
                                class="fw-bold 
                            {{ $booking->status == 'enable'
                                ? 'text-primary'
                                : ($booking->status == 'pending'
                                    ? 'text-warning'
                                    : ($booking->status == 'completed'
                                        ? 'text-success'
                                        : 'text-danger')) }}">
                                {{ $booking->status == 'enable'
                                    ? 'จองรถสำเร็จ'
                                    : ($booking->status == 'pending'
                                        ? 'รอการดำเนินการ'
                                        : ($booking->status == 'completed'
                                            ? 'ทำสัญญาสำเร็จ'
                                            : 'ยอดการจองไม่ครบ')) }}
                            </p>
                        </div>
                        {{-- ทำให้สามารถโหลดได้ทีละไฟล์เช่น ถ้าเราอัพโหลด --}}
                        @if (in_array($booking->status, ['enable', 'disable']))
                            @if ($contract)
                                <div class="mb-3">
                                    <h5><i class="fas fa-file-download"></i> <strong>โหลดไฟล์หลักฐานการจอง:</strong></h5>
                                    <a href="{{ route('booking.download', ['id' => $booking->user_id, 'type' => 'contract']) }}"
                                        class="btn btn-primary">
                                        <i class="fas fa-download"></i> ดาวน์โหลดไฟล์
                                    </a>
                                </div>
                            @endif

                            @if ($receipt)
                                <div class="mb-3">
                                    <h5><i class="fas fa-file-download"></i> <strong>โหลดไฟล์ใบเสร็จรับเงิน:</strong></h5>
                                    <a href="{{ route('booking.download', ['id' => $booking->user_id, 'type' => 'receipt']) }}"
                                        class="btn btn-primary">
                                        <i class="fas fa-download"></i> ดาวน์โหลดไฟล์
                                    </a>
                                </div>
                            @endif
                        @endif

                        @if ($booking->status == 'enable')
                            <div class="mb-3">
                                <h5><i class="fas fa-calendar-alt"></i> <strong>หมายเหตุ:</strong></h5>
                                <textarea class="form-control" rows="3" readonly>{{ $note }}</textarea>
                            </div>
                        @endif
                    </div>

                    {{-- หลักฐานการโอน --}}
                    <div class="col-lg-4 col-md-12 text-center">
                        <h5 class="mb-3"><i class="fas fa-image"></i> หลักฐานการโอน</h5>
                        <img src="{{ asset($image->path ?? 'images/no-image.png') }}" alt="หลักฐานการโอน"
                            class="img-fluid rounded shadow-sm mb-3" style="max-height: 300px; object-fit: cover;">
                    </div>

                    {{-- ข้อมูลผู้ค้ำประกัน --}}
                    @if (in_array($booking->status, ['enable', 'completed']))
                        <div>
                            <form action="{{ route('booking.guarantor', $booking->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <h4 class="mb-4"><i class="fas fa-user-shield"></i> ข้อมูลผู้ค้ำประกัน</h4>

                                {{-- ชื่อ-นามสกุล --}}
                                <div class="mb-3">
                                    <label for="fullname" class="form-label fw-semibold">
                                        <i class="fas fa-user"></i> ชื่อ - นามสกุล
                                    </label>
                                    <input type="text" id="fullname" name="fullname"
                                        class="form-control rounded-3 shadow-sm @error('fullname') is-invalid @enderror"
                                        value="{{ old('fullname', $guarantor->fullname ?? '') }}"
                                        @if ($isEditable) required @else readonly @endif
                                        pattern="^[ก-๙a-zA-Z\s]{2,100}$" placeholder="กรอกชื่อ-นามสกุลผู้ค้ำประกัน"
                                        title="กรอกชื่อเป็นภาษาไทยหรืออังกฤษ ความยาว 2-100 ตัวอักษร">
                                    @error('fullname')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- บัตรประชาชน --}}
                                <div class="mb-3">
                                    <label for="card_id" class="form-label fw-semibold">
                                        <i class="fas fa-id-card"></i> เลขบัตรประชาชน
                                    </label>
                                    <input type="text" id="card_id" name="card_id"
                                        class="form-control rounded-3 shadow-sm @error('card_id') is-invalid @enderror"
                                        value="{{ old('card_id', $guarantor->card_id ?? '') }}" pattern="^\d{13}$"
                                        maxlength="13" placeholder="กรอกเลขบัตร 13 หลัก"
                                        @if ($isEditable) required @else readonly @endif
                                        title="กรุณากรอกเลขบัตรประชาชน 13 หลัก">
                                    @error('card_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- วันเกิด --}}
                                <div class="mb-3">
                                    <label for="birth_date" class="form-label fw-semibold">
                                        <i class="fas fa-birthday-cake"></i> วันเดือนปีเกิด
                                    </label>
                                    <input type="date" id="birth_date" name="birth_date"
                                        class="form-control rounded-3 shadow-sm @error('birth_date') is-invalid @enderror"
                                        value="{{ old('birth_date', $guarantor->birth_date ?? '') }}"
                                        max="{{ now()->subYears(18)->toDateString() }}"
                                        @if ($isEditable) required @else readonly @endif
                                        title="ต้องมีอายุอย่างน้อย 18 ปี">
                                    @error('birth_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- สัญชาติ --}}
                                <div class="mb-3">
                                    <label for="nationality" class="form-label fw-semibold">
                                        <i class="fas fa-flag"></i> สัญชาติ
                                    </label>
                                    <input type="text" id="nationality" name="nationality"
                                        class="form-control rounded-3 shadow-sm @error('nationality') is-invalid @enderror"
                                        value="{{ old('nationality', $guarantor->nationality ?? '') }}"
                                        pattern="^[ก-๙a-zA-Z\s]{2,50}$" placeholder="เช่น ไทย"
                                        @if ($isEditable) required @else readonly @endif
                                        title="กรอกสัญชาติเป็นภาษาไทยหรืออังกฤษ ความยาวไม่เกิน 50 ตัวอักษร">
                                    @error('nationality')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- ที่อยู่ตามทะเบียนบ้าน --}}
                                <div class="mb-3">
                                    <label for="registered_address" class="form-label fw-semibold">
                                        <i class="fas fa-home"></i> ที่อยู่ตามทะเบียนบ้าน
                                    </label>
                                    <textarea id="registered_address" name="registered_address"
                                        class="form-control rounded-3 shadow-sm @error('registered_address') is-invalid @enderror" rows="2"
                                        minlength="5" maxlength="255" placeholder="กรอกที่อยู่ตามทะเบียนบ้าน"
                                        @if ($isEditable) required @else readonly @endif title="ที่อยู่ต้องไม่เกิน 255 ตัวอักษร">{{ old('registered_address', $guarantor->registered_address ?? '') }}</textarea>
                                    @error('registered_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- ที่อยู่ปัจจุบัน --}}
                                <div class="mb-3">
                                    <label for="current_address" class="form-label fw-semibold">
                                        <i class="fas fa-map-marker-alt"></i> ที่อยู่ปัจจุบัน
                                    </label>
                                    <textarea id="current_address" name="current_address"
                                        class="form-control rounded-3 shadow-sm @error('current_address') is-invalid @enderror" rows="2"
                                        minlength="5" maxlength="255" placeholder="กรอกที่อยู่ปัจจุบัน"
                                        @if ($isEditable) required @else readonly @endif title="ที่อยู่ต้องไม่เกิน 255 ตัวอักษร">{{ old('current_address', $guarantor->current_address ?? '') }}</textarea>
                                    @error('current_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- เบอร์โทรศัพท์ --}}
                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-semibold">
                                        <i class="fas fa-phone-alt"></i> เบอร์โทรศัพท์
                                    </label>
                                    <input type="tel" id="phone" name="phone"
                                        class="form-control rounded-3 shadow-sm @error('phone') is-invalid @enderror"
                                        value="{{ old('phone', $guarantor->phone ?? '') }}" pattern="^0[689]\d{8}$"
                                        maxlength="10" placeholder="เช่น 0891234567"
                                        @if ($isEditable) required @else readonly @endif
                                        title="เบอร์โทรต้องขึ้นต้นด้วย 06, 08, หรือ 09 และมี 10 หลัก">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- อีเมล --}}
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">
                                        <i class="fas fa-envelope"></i> อีเมล (ถ้ามี)
                                    </label>
                                    <input type="email" id="email" name="email"
                                        class="form-control rounded-3 shadow-sm @error('email') is-invalid @enderror"
                                        value="{{ old('email', $guarantor->email ?? '') }}" maxlength="100"
                                        placeholder="example@email.com" @if (!$isEditable) readonly @endif
                                        title="กรุณากรอกอีเมลให้ถูกต้อง (ถ้ามี)">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- ปุ่มส่งข้อมูล --}}
                                @if ($isUser)
                                    <button type="submit" class="btn btn-primary mt-3">
                                        <i class="fas fa-save"></i> ส่งข้อมูล
                                    </button>
                                @endif
                            </form>
                        </div>
                    @endif

                    {{-- แอดมินตอบกลับ --}}
                    @if (auth()->user()->role_id == 1)
                        @if (in_array($booking->status, ['pending', 'enable']))
                            <div>
                                <form action="{{ route('booking.update', $booking->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    {{-- สถานะการจอง --}}
                                    <div class="form-outline mb-3">
                                        <label for="status" class="form-label fw-bold">สถานะการจอง</label>
                                        <select name="status" class="form-select">
                                            <option value="enable" {{ $booking->status == 'enable' ? 'selected' : '' }}>
                                                จองรถสำเร็จ</option>
                                            <option value="completed"
                                                {{ $booking->status == 'completed' ? 'selected' : '' }}>
                                                ทำสัญญาสำเร็จ</option>
                                            <option value="disable" {{ $booking->status == 'disable' ? 'selected' : '' }}>
                                                ยกเลิกรายการ</option>
                                        </select>
                                    </div>

                                    @if ($booking->status == 'enable')
                                        {{-- อัปโหลดเอกสารสัญญา --}}
                                        <div class="mb-3">
                                            <label for="contract" class="form-label fw-bold">อัปโหลดเอกสารสัญญา</label>
                                            <input type="file" name="contract" class="form-control"
                                                @if ($booking->status == 'pending') required @endif>
                                        </div>
                                    @else
                                        {{-- ยอดชำระ --}}
                                        <div class="mb-3">
                                            <label for="price" class="form-label fw-bold">ยอดชำระ</label>
                                            <input name="price" type="number" class="form-control"
                                                value="{{ $booking->price ?? 1000 }}"
                                                @if ($booking->status == 'pending') required @endif>
                                        </div>
                                        {{-- อัปโหลดใบเสร็จรับเงิน --}}
                                        <div class="mb-3">
                                            <label for="receipt" class="form-label fw-bold">อัปโหลดใบเสร็จรับเงิน</label>
                                            <input type="file" name="receipt" class="form-control"
                                                @if ($booking->status == 'pending') required @endif>
                                        </div>
                                    @endif
                                    {{-- หมายเหตุ --}}
                                    <div class="mb-3">
                                        <label for="note" class="form-label fw-bold">หมายเหตุ</label>
                                        <textarea class="form-control" name="note" rows="3">{{ old('note', $booking->note ?? '') }}</textarea>
                                    </div>

                                    <div class="d-flex justify-content-center gap-2">
                                        <button type="submit" class="btn btn-warning"
                                            onclick="return confirm('คุณแน่ใจที่จะยืนยันการทำรายการนี้?')">ยืนยัน</button>
                                        <button type="reset" class="btn btn-secondary">ยกเลิก</button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
