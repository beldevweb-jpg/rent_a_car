<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="row-12">
        <div class="row col-lg-12 mx-auto">
            <header
                class="d-flex flex-wrap align-items-center justify-content-center py-3 mb-4 border-bottom bg-warning">
                <ul class="nav nav-pills align-items-center">
                    <img src="{{ asset('storage/images/home/logo.png') }}" width="100" height="40" alt="Logo"
                        class="me-3">

                    <li class="nav-item">
                        <a href="/home"
                            class="nav-link {{ $page_id == 'home_core' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">หน้าหลัก</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about.index') }}"
                            class="nav-link {{ $page_id == 'about' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">เกี่ยวกับเรา</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('rentacar.index') }}"
                            class="nav-link {{ $page_id == 'rent_a_car' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">เลือกซื้อรถ</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact.index') }}"
                            class="nav-link {{ $page_id == 'contact' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">ติดต่อเรา</a>
                    </li>

                    @if (auth()->check() && auth()->user()->role_id == 1)
                        <li class="nav-item">
                            <a href="{{ route('user.index') }}"
                                class="nav-link {{ $page_id == 'user' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">รายชื่อผู้ใช้</a>
                        </li>
                    @endif

                    @if (auth()->check())
                        <li class="nav-item position-relative">
                            <a href="{{ route('booking.index') }}"
                                class="nav-link {{ $page_id == 'booking' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">
                                ตรวจสอบการจอง
                            </a>

                            @if (auth()->user()->role_id == 1)
                                @if (isset($count) && $count > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $count }}
                                    </span>
                                @endif
                            @endif

                            @if (auth()->user()->role_id == 2)
                                @if (isset($count) && $count > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $count }}
                                    </span>
                                @endif
                            @endif
                        </li>

                        @if (auth()->user()->role_id == 1)
                            <li class="nav-item">
                                <a href="{{ route('booking.installment') }}"
                                    class="nav-link {{ $page_id == 'installment' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">รายการผ่อนชำระ</a>
                            </li>
                        @endif


                        @if (auth()->user()->role_id == 2)

                            <li class="nav-item">
                                <a href="{{ route('booking.installment', auth()->user()->id) }}"
                                    class="nav-link {{ $page_id == 'installment' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">
                                    รายการผ่อนชำระ
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('rentacar.basket', auth()->user()->id) }}"
                                    class="nav-link {{ $page_id == 'basket' ? 'btn btn-outline-warning text-dark' : 'text-white' }}">
                                    ตะกร้าสินค้า
                                </a>
                            </li>
                        @endif


                        <li class="nav-item">
                            <a href="{{ route('auth.logout') }}" class="nav-link text-dark">Logout</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('auth.login') }}" class="nav-link text-white">เข้าสู่ระบบ</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('auth.register') }}" class="nav-link text-white">สมัครสมาชิก</a>
                        </li>
                    @endif
                </ul>

            </header>
        </div>
    </div>

</body>

</html>
