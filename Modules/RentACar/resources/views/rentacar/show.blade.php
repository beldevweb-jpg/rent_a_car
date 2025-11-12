@extends('core::layouts.master')
@php
    $page_id = 'rent_a_car';
    $page_name = 'show';
    $page_title = 'แสดงรายละเอียดรถ';
@endphp
@section('content')
    <h2 class="mt-4 text-center text-uppercase font-weight-bold text-primary" style="letter-spacing: 1px;">
        🚗 แสดงรายละเอียดรถ
    </h2>

    <div class="row">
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
        <!-- Car Images Section -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    @if ($car->images->isNotEmpty())
                        <div id="carImageCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach ($car->images as $index => $image)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        <img src="{{ asset($image->path) }}" alt="Car Image"
                                            class="d-block w-100 rounded shadow-sm">

                                        <button class="carousel-control-prev" type="button"
                                            data-bs-target="#carImageCarousel" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button"
                                            data-bs-target="#carImageCarousel" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row mt-3">
                                @foreach ($car->images as $index => $image)
                                    <div class="col-3" style="position: relative;">

                                        <form action="{{ route('rentacar.destroyimgcar', $image->id) }}" method="POST"
                                            onsubmit="return confirm('คุณแน่ใจว่าต้องการลบรายการนี้?');">
                                            @csrf
                                            @method('DELETE')

                                            <!-- Delete button positioned on top of the image -->
                                            @if (auth()->check() && auth()->user()->role_id == '1')
                                                <button class="btn btn-outline-light" type="submit"
                                                    style="position: absolute; top: 10px; right: 25px; z-index: 10; padding: 0px; font-size: 16px; border: none; background-color: transparent;">
                                                    <i class="bi bi-x-lg" style="font-size: 16px;"></i>
                                                </button>
                                            @endauth

                                            <img src="{{ asset($image->path) }}" alt="Car Thumbnail"
                                                class="img-thumbnail"
                                                style="cursor: pointer; width: 100%; height: auto;"
                                                data-bs-target="#carImageCarousel"
                                                data-bs-slide-to="{{ $index }}">
                                    </form>

                                </div>
                            @endforeach
                        </div>
                        <!-- Carousel controls -->

                    </div>
                @else
                    <img src="{{ asset('path/to/default-image.jpg') }}" alt="Default Car Image"
                        class="img-fluid rounded mb-3 shadow-sm">
                @endif
            </div>
        </div>
    </div>

    <!-- Car Details Section -->
    <div class="col-md-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title text-primary font-weight-bold">{{ $car->brand }} - {{ $car->model }}
                    {{ $car->year }}
                    ({{ $car->taxt_car }})</h5>

                <table class="table table-borderless mt-3">
                    <tbody>
                        @php
                            $details = [
                                'ราคา' => number_format(floatval($car->price)) . '฿',
                                'ระบบขับเคลื่อน' => $car->system,
                                'ระบบเกียร์' => $car->gear,
                                'เลขไมล์' => number_format(floatval($car->mile)) . ' กม.',
                                'ปีรถ' => $car->year,
                                'เชื้อเพลิง' => $car->fuel,
                                'ขนาดเครื่องยนต์' => $car->engine,
                                'ประตู' => $car->door . ' ประตู',
                                'กระบอกสูบ' => $car->cylinder . ' สูบ',
                                'ประเภทการขาย' => $car->sales,
                                'ทะเบียนรถ' => $car->taxt_car,
                            ];
                        @endphp
                        @foreach ($details as $label => $value)
                            <tr>
                                <th scope="row"><i class="fas fa-info-circle text-primary"></i> {{ $label }}:
                                </th>
                                <td>{{ $value }}</td>
                            </tr>
                        @endforeach
                        @if (!auth()->check())
                            <tr>
                                <td colspan="2" class="text-center">
                                    <a href="{{ route('auth.login') }}" class="btn btn-primary">
                                        <i class="bi bi-car-front-fill"></i>
                                    </a>
                                    <a href="{{ route('auth.login') }}" class="btn btn-secondary">
                                        <i class="bi bi-cart"></i>
                                    </a>
                                    <a href="{{ route('auth.login') }}" class="btn btn-danger">
                                        <i class="bi bi-heart-fill"></i>
                                    </a>
                                </td>
                            </tr>
                        @endif

                    </tbody>
                </table>

                <!-- Contact Information Section -->
                <div class="mt-4 p-4 rounded text-center bg-light shadow-sm text-end">
                    {{-- Add favorite button --}}
                    @if (auth()->check() && auth()->user()->role_id == 2)
                        <div class="d-flex justify-content-end gap-2 mb-3">
                            {{-- ปุ่มรายการโปรด --}}
                            {{-- {{ dd(auth()->user()->id); }} --}}
                            @if ($car->default_user != auth()->user()->id)
                                <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger fs-4"
                                        title="เพิ่มเป็นรายการโปรด">
                                        <i class="bi bi-suit-heart-fill"></i>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('rentacar.favorite', $car->id) }}" method="GET"
                                    class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success">
                                        เพิ่มในรายการที่ชอบแล้ว
                                    </button>
                                </form>
                            @endif
                            {{-- ปุ่มเพิ่มในตะกร้าหรืออยู่ในตะกร้าแล้ว --}}
                            @if (auth()->check())
                                @if ($basket)
                                    <a href="{{ route('rentacar.basket', $car->id) }}" class="btn btn-outline-primary">
                                        อยู่ในตะกร้าแล้ว
                                    </a>
                                @else
                                    <form action="{{ route('rentacar.basket_set', $car->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success"
                                            style="width: 50px; height: 40px;">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>

                                    </form>
                                @endif
                            @endif
                        </div>
                    @else
                        {{-- <div class="btn-group" style="position: absolute; top: 10px; right: 10px; z-index: 1;">
                            @if (auth()->check() && auth()->user()->role_id == 1)
                                <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST">
                                    @csrf
                                    // ปุ่ม dropdown สำหรับ admin
                                    <button type="button" class="btn btn-danger dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        สถานะรถ
                                    </button>
                                    <ul class="dropdown-menu">
                                        @foreach ([1 => 'ราคาพิเศษ', 2 => 'หลุดจอง', 3 => 'ใหม่', 4 => 'ยอดนิยม'] as $value => $label)
                                            <li>
                                                <button class="dropdown-item" type="submit" name="identity"
                                                    value="{{ $value }}">
                                                    {{ $label }}
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </form>
                            @endif
                        </div> --}}
                    @endif

                    <h2 class="text-center text-primary mb-4">คำนวณค่างวดรถ</h2>

                    <div class="d-flex align-items-start py-4 shadow-sm border-0 mb-4 container">

                        <!-- รายละเอียดรถ -->
                        <div class="ms-4">
                            <p class="card-title text-primary fw-bold mb-1">
                                {{ $car->brand }} - {{ $car->model }} {{ $car->year }} ({{ $car->taxt_car }})
                            </p>
                            <p class="text-muted fst-italic mb-3">
                                ราคา: {{ number_format($car->price, 2) }} บาท
                            </p>
                            <form action="{{ route('booking.booking_car', $car->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row align-items-center">
                                    <!-- อัตราดอกเบี้ย -->
                                    <div class="col-md-5 mb-2">
                                        <label for="InterestRate" class="form-label text-muted">อัตราดอกเบี้ย</label>
                                        <input type="text" id="InterestRate" name="interest_rate"
                                            class="form-control" readonly>
                                    </div>

                                    <div class="col-auto text-center">
                                        <span class="text-secondary">และ</span>
                                    </div>

                                    <!-- จำนวนเงิน (บาท) -->
                                    <div class="col-md-5 mb-2">
                                        <label for="downPayment" class="form-label text-muted">(VAT 7%)</label>
                                        <input type="text" id="downPayments" name="downPayments"
                                            class="form-control" aria-label="เงินดาวน์" maxlength="5"
                                            value="7%" readonly>
                                    </div>
                                </div>

                                <div class="row align-items-center">
                                    <!-- จำนวนเงิน (%) -->
                                    <div class="col-md-5 mb-2">
                                        <label for="filterPercent" class="form-label text-muted">จำนวนเงิน (15%)

                                        </label>
                                        <input type="text" id="filterPercentInput" name="filterPercent"
                                            class="form-control" aria-label="ยอดจัดสินเชื่อ" maxlength="2"
                                            value="15" oninput="validateInput(this)">
                                        <div id="error-message" class="text-danger" style="display:none;">
                                            มัดจำขึ้นต่ำ 15%</div>
                                    </div>

                                    <script>
                                        function validateInput(input) {
                                            // เอาเฉพาะตัวเลข
                                            let value = input.value.replace(/[^0-9]/g, '').slice(0, 2);

                                            // ตรวจสอบค่า ถ้าค่าน้อยกว่า 10 แสดงข้อความเตือน
                                            if (parseInt(value) < 15 && value !== '') {
                                                document.getElementById('error-message').style.display = 'block'; // แสดงข้อความเตือน
                                                input.value = '10'; // ตั้งค่าเป็น 10
                                            } else {
                                                document.getElementById('error-message').style.display = 'none'; // ซ่อนข้อความเตือน
                                            }

                                            // อัปเดตค่าของ input
                                            input.value = value;
                                        }
                                    </script>


                                    <div class="col-auto text-center">
                                        <span class="text-secondary">หรือ</span>
                                    </div>

                                    <!-- จำนวนเงิน (บาท) -->
                                    <div class="col-md-5 mb-2">
                                        <label for="downPayment" class="form-label text-muted">จำนวนเงิน
                                            (บาท)</label>
                                        <input type="text" id="downPayment" name="downPayment"
                                            class="form-control" aria-label="เงินดาวน์" maxlength="5"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    </div>

                                    <!-- จำนวนงวด -->
                                    <div class="col-md-12 mb-2">
                                        <div class="col-12">
                                            <label for="NumInstallment" class="form-label">จำนวนงวด</label>
                                            <select id="NumInstallment" name="NumInstallment" class="form-select"
                                                onchange="CarInstallment()">
                                                <option value="4" selected>48</option>
                                                <option value="5">60</option>
                                                <option value="6">72</option>
                                                <option value="7">84</option>
                                            </select>

                                        </div>
                                        @if ($car->status == 'enable')
                                            @auth
                                                <a
                                                    href="{{ route('booking.full', ['id' => $car->id, 'type' => 'cash']) }}">จ่ายเต็มจำนวน</a>
                                            @endauth
                                        @endif
                                    </div>
                                </div>


                                <script>
                                    // * ดึงค่าราคารถจาก PHP
                                    let price = parseFloat("<?php echo $car->price; ?>");

                                    // * คำนวน % ให้เป็นเงินดาว
                                    function calculateDownPaymentFromPercent() {
                                        const filterPercent = parseInt(document.getElementById("filterPercentInput").value);
                                        // const installmentElement = document.getElementById("NumInstallment");
                                        // const selectedValue = parseInt(installmentElement.value);

                                        if (!isNaN(filterPercent)) {
                                            const downPayment = (filterPercent * price) / 100;
                                            document.getElementById("downPayment").value = downPayment.toFixed(2);
                                        } else {
                                            document.getElementById("downPayment").value = "";
                                        }
                                    }


                                    // * คำนวนเงินดาวให้เป็น %
                                    function calculatePercentFromDownPayment() {
                                        const downPaymentInput = document.getElementById("downPayment");
                                        const percentInput = document.getElementById("filterPercentInput");

                                        let downPayment = parseFloat(downPaymentInput.value);
                                        if (isNaN(downPayment) || downPayment <= 0) {
                                            percentInput.value = "";
                                            return;
                                        }
                                        let percent = (downPayment / price) * 100;
                                        // console.log(percent);
                                        percentInput.value = percent.toFixed(0);
                                        // เรียกฟังก์ชันคำนวณค่างวดด้วย
                                        // calculateInstallment();
                                    }

                                    function updateInterestRate() {
                                        const percentValue = parseInt(document.getElementById("filterPercentInput").value);
                                        const interestInput = document.getElementById("InterestRate");
                                        // console.log(percentValue);

                                        if (!isNaN(percentValue) && percentValue >= 50) {
                                            interestInput.value = "3.0";
                                        } else if (!isNaN(percentValue) && percentValue >= 40) {
                                            interestInput.value = "3.5";
                                        } else if (!isNaN(percentValue) && percentValue >= 30) {
                                            interestInput.value = "4.5";
                                        } else if (!isNaN(percentValue) && percentValue >= 25) {
                                            interestInput.value = "5.0";
                                        } else if (!isNaN(percentValue) && percentValue >= 20) {
                                            interestInput.value = "5.5";
                                        } else if (!isNaN(percentValue) && percentValue >= 15) {
                                            interestInput.value = "6.5";
                                        } else {
                                            interestInput.value = "";
                                        }
                                    }

                                    function CarInstallment() {
                                        const downPaymentInput = document.getElementById("downPayment");
                                        const installmentElement = document.getElementById("NumInstallment");
                                        const interestInputElement = document.getElementById("InterestRate");

                                        const downPayment = parseFloat(downPaymentInput.value);
                                        const selectedValue = parseInt(installmentElement.value);
                                        const interestRate = parseFloat(interestInputElement.value);
                                        const selectedNumber = parseInt(selectedValue);

                                        // console.log(selectedValue);

                                        if (
                                            !isNaN(downPayment) &&
                                            downPayment > 0 &&
                                            !isNaN(selectedValue) &&
                                            selectedValue > 0 &&
                                            price > 0
                                        ) {
                                            // คำนวณยอดเงินกู้
                                            const loan = price - downPayment;

                                            const annualInterest = (interestRate / 100) * loan;

                                            const totalWithInterest = loan + annualInterest;

                                            // * เปลี่ยนงวดให้เป็นเดือน
                                            const totalMonths = selectedNumber * 12;

                                            const monthlyInstallment = totalWithInterest / totalMonths;
                                            const installmentWithVAT = monthlyInstallment + 1.07;

                                            document.getElementById("installmentWithVAT").value = installmentWithVAT.toFixed(0);


                                            document.getElementById("installment4").innerHTML = '';
                                            document.getElementById("installment5").innerHTML = '';
                                            document.getElementById("installment6").innerHTML = '';
                                            document.getElementById("installment7").innerHTML = '';

                                            // แสดงผลลัพธ์ไปยัง element ตามงวดที่เลือก
                                            if (selectedValue == 4) {
                                                document.getElementById("installment4").innerHTML = installmentWithVAT.toLocaleString(undefined, {
                                                    maximumFractionDigits: 0
                                                });
                                            } else if (selectedValue == 5) {
                                                document.getElementById("installment5").innerHTML = installmentWithVAT.toLocaleString(undefined, {
                                                    maximumFractionDigits: 0
                                                });
                                            } else if (selectedValue == 6) {
                                                document.getElementById("installment6").innerHTML = installmentWithVAT.toLocaleString(undefined, {
                                                    maximumFractionDigits: 0
                                                });
                                            } else {
                                                document.getElementById("installment7").innerHTML = installmentWithVAT.toLocaleString(undefined, {
                                                    maximumFractionDigits: 0
                                                });
                                            }
                                            document.getElementById("installment").innerHTML = installmentWithVAT.toLocaleString(undefined, {
                                                maximumFractionDigits: 0
                                            });

                                        } else {
                                            clearDownPayment();
                                        }
                                    }

                                    // รันฟังก์ชันเมื่อหน้าโหลดเสร็จ
                                    document.addEventListener('DOMContentLoaded', function() {
                                        calculateDownPaymentFromPercent(); // คำนวณเงินดาวน์จากเปอร์เซ็นต์
                                        updateInterestRate(); // อัปเดตดอกเบี้ย
                                        CarInstallment(); // คำนวณค่างวด
                                    });

                                    function handlePercentInput() {
                                        calculateDownPaymentFromPercent(); // คำนวณจาก % ที่กรอก
                                        calculatePercentFromDownPayment(); // คำนวณย้อนกลับ % จากยอดเงิน
                                        updateInterestRate(); // อัปเดตดอกเบี้ยใหม่
                                    }

                                    // * ผูก event input
                                    document.getElementById("filterPercentInput").addEventListener('input', calculateDownPaymentFromPercent);
                                    document.getElementById("downPayment").addEventListener('input', calculatePercentFromDownPayment);
                                    document.getElementById("filterPercentInput").addEventListener('input', handlePercentInput);
                                </script>


                                <input type="hidden" id="installmentWithVAT" name="installmentWithVAT"
                                    value="">
                                <div class="mt-3 text-center">
                                    @if ($car->status == 'enable')
                                        @auth
                                            <button type="submit" class="btn btn-primary">สนใจ</button>
                                        @endauth
                                    @endif
                                </div>
                            </form>
                            @auth

                            @endauth

                        </div>

                        <div class="container">
                            ยอดจัดสินเชื่อทั้งหมด
                            (หลังหักเงินดาวน์)
                            <br>
                            ค่างวดผ่อนชำระต่อเดือนราคาที่ต้องจ่ายต่องวด (เมื่อรวมภาษีแล้ว)

                            {{-- @if (selectedValue == 4) --}}
                            <h1 id="installment"></h1>
                            <div class="d-flex align-items-center">
                                <div
                                    class="w-25 p-4 m-3 bg-warning text-dark text-center border border-dark rounded shadow-sm">
                                    <strong>48 งวด</strong>
                                </div>
                                <div id="installment4" class="m-3 fs-4"></div>
                            </div>
                            {{-- @elseif (selectedValue == 5) --}}
                            <div class="d-flex align-items-center">
                                <div
                                    class="w-50 p-4 m-3 bg-warning text-dark text-center border border-dark rounded shadow-sm">
                                    <strong>60 งวด</strong>
                                </div>
                                <div id="installment5" class="m-3 fs-4"></div>
                            </div>
                            {{-- @elseif (selectedValue == 6) --}}
                            <div class="d-flex align-items-center">
                                <div
                                    class="w-75 p-4 m-3 bg-warning text-dark text-center border border-dark rounded shadow-sm">
                                    <strong>72 งวด </strong>
                                </div>
                                <div id="installment6" class="m-3 fs-4"></div>
                            </div>
                            {{-- @elseif (selectedValue == 7) --}}
                            <div class="d-flex align-items-center">
                                <div
                                    class="w-100 p-4 m-3 bg-warning text-dark text-center border border-dark rounded shadow-sm">
                                    <strong>84 งวด </strong>
                                </div>
                                <div id="installment7" class="m-3 fs-4"></div>
                            </div>
                            {{-- @endif --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    function resetForm() {
        // รีเซ็ตค่าในฟอร์ม
        document.getElementById("carFilterForm").reset();
        // ส่งฟอร์มใหม่ด้วยค่าว่างๆ
        window.location.href = "{{ route('rentacar.index') }}";
    }
</script>
