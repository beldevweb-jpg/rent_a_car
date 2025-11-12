@extends('core::layouts.master')
@php
    $page_id = 'home_core';
    $page_name = 'Home';
    $page_title = 'หน้าแรก';
@endphp
@section('content')
    <div class="row-12 justify-content-center">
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

        <div class="container-fluid p-0">
            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @if ($imagesWithoutCarId && count($imagesWithoutCarId) > 0)
                        @foreach ($imagesWithoutCarId as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ asset($image->path) }}" alt="Image without car_id"
                                    class="img-fluid d-block w-100" style="max-height: 500px; object-fit: cover;">
                            </div>
                        @endforeach
                    @else
                        <div class="carousel-item active">
                            <p>ไม่มีรูป</p>
                        </div>
                    @endif
                </div>
                @if (isset($image))
                    @if (auth()->check() && auth()->user()->role_id == 1)
                        <form action="{{ route('image.delete', $image->id) }}" method="POST"
                            style="position: absolute; top: 10px; right: 10px; z-index: 9999;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('ต้องการลบภาพนี้หรือไม่?');">
                                ลบ
                            </button>
                        </form>
                    @endif
                @endif

                <!-- Carousel Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <style>
            #carouselExampleIndicators {
                position: relative;
                top: -20px;
                /* ปรับค่า -20px เพื่อให้ย้ายขึ้นไปข้างบน */
            }
        </style>
        @if (auth()->check() && auth()->user()->role_id == 1)
            <div class="btn-group d-flex justify-content-end">
                <a href="{{ route('core.edit') }}" class="btn btn-sm btn-outline-secondary">เพิ่มรูปหน้าปก</a>
            </div>
        @endif
    </div>
    <br>

    {{-- ! button ค้นหารถ --}}
    <div class="container">
        <div class="row mb-4">
            @foreach ($searchs as $search)
                <div class="col-md-2">
                    <form action="{{ route('core.type_car') }}" method="POST" class="car-form">
                        @csrf
                        <button name="type" value="{{ $search->type }}" type="submit"
                            class="btn btn-outline-warning w-100 car-button" data-type="{{ $search->type }}">
                            {{ $search->type }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
        {{-- ADMIN --}}
        @if ($cars_5->isNotEmpty())
            <h1 class="mt-2">รถใหม่</h1>
            <div class="row mb-4">
                {{-- ปุ่ม "รถที่ชอบ" สำหรับผู้ใช้ role_id = 2 --}}
                @if (auth()->check() && auth()->user()->role_id == 2)
                    <div class="mb-3">
                        <a href="{{ route('rentacar.favorite', ['id' => auth()->user()->id]) }}"
                            class="btn btn-warning shadow">
                            <i class="mdi mdi-heart fs-5 me-2"></i> รถที่ชอบ
                        </a>
                    </div>
                @endif

                {{-- * รายการรถใหม่ --}}
                @foreach ($cars_5 as $car)
                    <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
                        <div class="card shadow-sm w-100">

                            {{-- ส่วนหัว --}}
                            <a href="{{ route('rentacar.show', $car->id) }}" style="text-decoration: none; color: black;">
                                <div class="card-header text-center bg-light">
                                    <h5 class="card-title mb-1">{{ $car->brand }} - {{ $car->model }}</h5>
                                    <small class="text-muted">({{ $car->text_car }})</small>
                                </div>
                            </a>
                            {{-- รูปภาพรถ --}}
                            @if ($car->images->isNotEmpty())
                                @foreach ($car->images as $image)
                                    <div class="position-relative" style="height: 250px; overflow: hidden;">

                                        {{-- ตั้งค่ารูปภาพสถานะ --}}
                                        @php
                                            $statusImages = [
                                                'pending' => '3.png',
                                                // ตัวอย่างเพิ่ม: 'enable' => '1.png'
                                            ];
                                            $statusImage = $statusImages[$car->status] ?? null;
                                            // dd($statusImage);

                                            $identity = [
                                                '1' => '1.png',
                                                '2' => '2.png',
                                                '4' => '4.png',
                                                '5' => '5.png',
                                            ];

                                            // dd($car->identity);
                                            $identityImage = $identity[$car->identity] ?? null;
                                            // dd($identityImage);
                                        @endphp

                                        {{-- แสดงไอคอนสถานะ --}}
                                        @if ($statusImage)
                                            <img src="{{ asset('storage/images/home/' . $statusImage) }}" alt="Status"
                                                class="position-absolute top-0 start-0"
                                                style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                        @elseif ($identityImage)
                                            <img src="{{ asset('storage/images/home/' . $identityImage) }}" alt="Identity"
                                                class="position-absolute top-0 start-0"
                                                style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                        @endif

                                        {{-- รูปรถ --}}
                                        <a href="{{ route('rentacar.show', $car->id) }}">
                                            <img src="{{ asset($image->path) }}" class="img-fluid w-100 h-100"
                                                style="object-fit: cover;" alt="Car Image">
                                        </a>
                                    </div>
                                @endforeach
                            @endif


                            {{-- เนื้อหาในการ์ด --}}
                            <div class="card-body d-flex flex-column">
                                <a href="{{ route('rentacar.show', $car->id) }}" class="text-decoration-none text-dark">
                                    <p class="card-text fw-bold fs-5">{{ number_format($car->price) }} ฿</p>
                                    <p class="text-muted mb-0"><small>{{ number_format($car->mile) }}</small> ไมล์</p>
                                </a>

                                {{-- ปุ่มแก้ไข/ลบ สำหรับ admin --}}
                                @if (auth()->check() && auth()->user()->role_id == 1)
                                    <div class="d-flex justify-content-between mt-auto pt-3">
                                        <a href="{{ route('rentacar.edit', $car->id) }}"
                                            class="btn btn-sm btn-outline-secondary w-100 me-1">แก้ไข</a>
                                        <form action="{{ route('rentacar.destroy', $car->id) }}" method="POST"
                                            onsubmit="return confirm('ต้องการลบรถยนต์นี้หรือไม่?');" class="w-100">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">ลบ</button>
                                        </form>
                                    </div>
                                @endif
                                @if (auth()->check() && auth()->user()->role_id == 1)
                                    <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST"
                                        class="position-absolute top-0 end-0 m-1 z-1">
                                        @csrf
                                        <button type="submit" name="default" value="0"
                                            class="bi bi-suit-heart-fill text-danger fs-4 bg-transparent border-0"
                                            onclick="return confirm('คุณต้องการลบรถออกจากหน้าแรกหรือไม่?');">
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <nav aria-label="Page navigation example">
                {{ $cars_5->appends(request()->except('cars5_page'))->links('pagination::simple-bootstrap-4') }}
            </nav>
        @endif

        @if ($cars_2->isNotEmpty())
        <ddiv class="row mb-4">
            <h1 class="mt-2">ยอดนิยม</h1>
            @foreach ($cars_2 as $car)
                    <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
                        <div class="card shadow-sm w-100">

                            {{-- ส่วนหัว --}}
                            <a href="{{ route('rentacar.show', $car->id) }}"
                                style="text-decoration: none; color: black;">
                                <div class="card-header text-center bg-light">
                                    <h5 class="card-title mb-1">{{ $car->brand }} - {{ $car->model }}</h5>
                                    <small class="text-muted">({{ $car->text_car }})</small>
                                </div>
                            </a>
                            {{-- รูปภาพรถ --}}
                            @if ($car->images->isNotEmpty())
                                @foreach ($car->images as $image)
                                    <div class="position-relative" style="height: 250px; overflow: hidden;">

                                        {{-- ตั้งค่ารูปภาพสถานะ --}}
                                        @php
                                            $statusImages = [
                                                'pending' => '3.png',
                                                // ตัวอย่างเพิ่ม: 'enable' => '1.png'
                                            ];
                                            $statusImage = $statusImages[$car->status] ?? null;
                                            // dd($statusImage);

                                            $identity = [
                                                '1' => '1.png',
                                                '2' => '2.png',
                                                '4' => '4.png',
                                                '5' => '5.png',
                                            ];

                                            // dd($car->identity);
                                            $identityImage = $identity[$car->identity] ?? null;
                                            // dd($identityImage);
                                        @endphp

                                        {{-- แสดงไอคอนสถานะ --}}
                                        @if ($statusImage)
                                            <img src="{{ asset('storage/images/home/' . $statusImage) }}" alt="Status"
                                                class="position-absolute top-0 start-0"
                                                style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                        @elseif ($identityImage)
                                            <img src="{{ asset('storage/images/home/' . $identityImage) }}"
                                                alt="Identity" class="position-absolute top-0 start-0"
                                                style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                        @endif

                                        {{-- รูปรถ --}}
                                        <a href="{{ route('rentacar.show', $car->id) }}">
                                            <img src="{{ asset($image->path) }}" class="img-fluid w-100 h-100"
                                                style="object-fit: cover;" alt="Car Image">
                                        </a>
                                    </div>
                                @endforeach
                            @endif


                            {{-- เนื้อหาในการ์ด --}}
                            <div class="card-body d-flex flex-column">
                                <a href="{{ route('rentacar.show', $car->id) }}" class="text-decoration-none text-dark">
                                    <p class="card-text fw-bold fs-5">{{ number_format($car->price) }} ฿</p>
                                    <p class="text-muted mb-0"><small>{{ number_format($car->mile) }}</small> ไมล์</p>
                                </a>

                                {{-- ปุ่มแก้ไข/ลบ สำหรับ admin --}}
                                @if (auth()->check() && auth()->user()->role_id == 1)
                                    <div class="d-flex justify-content-between mt-auto pt-3">
                                        <a href="{{ route('rentacar.edit', $car->id) }}"
                                            class="btn btn-sm btn-outline-secondary w-100 me-1">แก้ไข</a>
                                        <form action="{{ route('rentacar.destroy', $car->id) }}" method="POST"
                                            onsubmit="return confirm('ต้องการลบรถยนต์นี้หรือไม่?');" class="w-100">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">ลบ</button>
                                        </form>
                                    </div>
                                @endif
                                @if (auth()->check() && auth()->user()->role_id == 1)
                                    <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST"
                                        class="position-absolute top-0 end-0 m-1 z-1">
                                        @csrf
                                        <button type="submit" name="default" value="0"
                                            class="bi bi-suit-heart-fill text-danger fs-4 bg-transparent border-0"
                                            onclick="return confirm('คุณต้องการลบรถออกจากหน้าแรกหรือไม่?');">
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </div>
                    </div>
                @endforeach
                <nav aria-label="Page navigation example">
                    {{ $cars_2->appends(request()->except('cars2_page'))->links('pagination::simple-bootstrap-4') }}
                </nav>
        @endif
    </ddiv>
    @if ($cars_1->isNotEmpty())
    <div class="row mb-4">
        <h1 class="mt-2">ราคาพิเศษ</h1>
        @foreach ($cars_1 as $car)
        
                <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
                    <div class="card shadow-sm w-100">

                        {{-- ส่วนหัว --}}
                        <a href="{{ route('rentacar.show', $car->id) }}" style="text-decoration: none; color: black;">
                            <div class="card-header text-center bg-light">
                                <h5 class="card-title mb-1">{{ $car->brand }} - {{ $car->model }}</h5>
                                <small class="text-muted">({{ $car->text_car }})</small>
                            </div>
                        </a>
                        {{-- รูปภาพรถ --}}
                        @if ($car->images->isNotEmpty())
                            @foreach ($car->images as $image)
                                <div class="position-relative" style="height: 250px; overflow: hidden;">

                                    {{-- ตั้งค่ารูปภาพสถานะ --}}
                                    @php
                                        $statusImages = [
                                            'pending' => '3.png',
                                            // ตัวอย่างเพิ่ม: 'enable' => '1.png'
                                        ];
                                        $statusImage = $statusImages[$car->status] ?? null;
                                        // dd($statusImage);

                                        $identity = [
                                            '1' => '1.png',
                                            '2' => '2.png',
                                            '4' => '4.png',
                                            '5' => '5.png',
                                        ];

                                        // dd($car->identity);
                                        $identityImage = $identity[$car->identity] ?? null;
                                        // dd($identityImage);
                                    @endphp

                                    {{-- แสดงไอคอนสถานะ --}}
                                    @if ($statusImage)
                                        <img src="{{ asset('storage/images/home/' . $statusImage) }}" alt="Status"
                                            class="position-absolute top-0 start-0"
                                            style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                    @elseif ($identityImage)
                                        <img src="{{ asset('storage/images/home/' . $identityImage) }}" alt="Identity"
                                            class="position-absolute top-0 start-0"
                                            style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                    @endif

                                    {{-- รูปรถ --}}
                                    <a href="{{ route('rentacar.show', $car->id) }}">
                                        <img src="{{ asset($image->path) }}" class="img-fluid w-100 h-100"
                                            style="object-fit: cover;" alt="Car Image">
                                    </a>
                                </div>
                            @endforeach
                        @endif


                        {{-- เนื้อหาในการ์ด --}}
                        <div class="card-body d-flex flex-column">
                            <a href="{{ route('rentacar.show', $car->id) }}" class="text-decoration-none text-dark">
                                <p class="card-text fw-bold fs-5">{{ number_format($car->price) }} ฿</p>
                                <p class="text-muted mb-0"><small>{{ number_format($car->mile) }}</small> ไมล์</p>
                            </a>

                            {{-- ปุ่มแก้ไข/ลบ สำหรับ admin --}}
                            @if (auth()->check() && auth()->user()->role_id == 1)
                                <div class="d-flex justify-content-between mt-auto pt-3">
                                    <a href="{{ route('rentacar.edit', $car->id) }}"
                                        class="btn btn-sm btn-outline-secondary w-100 me-1">แก้ไข</a>
                                    <form action="{{ route('rentacar.destroy', $car->id) }}" method="POST"
                                        onsubmit="return confirm('ต้องการลบรถยนต์นี้หรือไม่?');" class="w-100">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">ลบ</button>
                                    </form>
                                </div>
                            @endif
                            @if (auth()->check() && auth()->user()->role_id == 1)
                                <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST"
                                    class="position-absolute top-0 end-0 m-1 z-1">
                                    @csrf
                                    <button type="submit" name="default" value="0"
                                        class="bi bi-suit-heart-fill text-danger fs-4 bg-transparent border-0"
                                        onclick="return confirm('คุณต้องการลบรถออกจากหน้าแรกหรือไม่?');">
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
            <nav aria-label="Page navigation example">
                {{ $cars_2->appends(request()->except('cars2_page'))->links('pagination::simple-bootstrap-4') }}
            </nav>
        </div>
    @endif

    @if ($cars_4->isNotEmpty())
    <div class="row mb-4">
        <h1 class="mt-2">หลุดจอง</h1>
        {{-- {{ dd($cars_4) }} --}}
        @foreach ($cars_4 as $car)
                <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
                    <div class="card shadow-sm w-100">

                        {{-- ส่วนหัว --}}
                        <a href="{{ route('rentacar.show', $car->id) }}" style="text-decoration: none; color: black;">
                            <div class="card-header text-center bg-light">
                                <h5 class="card-title mb-1">{{ $car->brand }} - {{ $car->model }}</h5>
                                <small class="text-muted">({{ $car->text_car }})</small>
                            </div>
                        </a>
                        {{-- รูปภาพรถ --}}
                        @if ($car->images->isNotEmpty())
                            @foreach ($car->images as $image)
                                <div class="position-relative" style="height: 250px; overflow: hidden;">

                                    {{-- ตั้งค่ารูปภาพสถานะ --}}
                                    @php
                                        $statusImages = [
                                            'pending' => '3.png',
                                            // ตัวอย่างเพิ่ม: 'enable' => '1.png'
                                        ];
                                        $statusImage = $statusImages[$car->status] ?? null;
                                        // dd($statusImage);

                                        $identity = [
                                            '1' => '1.png',
                                            '2' => '2.png',
                                            '4' => '4.png',
                                            '5' => '5.png',
                                        ];

                                        // dd($car->identity);
                                        $identityImage = $identity[$car->identity] ?? null;
                                        // dd($identityImage);
                                    @endphp

                                    {{-- แสดงไอคอนสถานะ --}}
                                    @if ($statusImage)
                                        <img src="{{ asset('storage/images/home/' . $statusImage) }}" alt="Status"
                                            class="position-absolute top-0 start-0"
                                            style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                    @elseif ($identityImage)
                                        <img src="{{ asset('storage/images/home/' . $identityImage) }}" alt="Identity"
                                            class="position-absolute top-0 start-0"
                                            style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                    @endif

                                    {{-- รูปรถ --}}
                                    <a href="{{ route('rentacar.show', $car->id) }}">
                                        <img src="{{ asset($image->path) }}" class="img-fluid w-100 h-100"
                                            style="object-fit: cover;" alt="Car Image">
                                    </a>
                                </div>
                            @endforeach
                        @endif


                        {{-- เนื้อหาในการ์ด --}}
                        <div class="card-body d-flex flex-column">
                            <a href="{{ route('rentacar.show', $car->id) }}" class="text-decoration-none text-dark">
                                <p class="card-text fw-bold fs-5">{{ number_format($car->price) }} ฿</p>
                                <p class="text-muted mb-0"><small>{{ number_format($car->mile) }}</small> ไมล์</p>
                            </a>

                            {{-- ปุ่มแก้ไข/ลบ สำหรับ admin --}}
                            @if (auth()->check() && auth()->user()->role_id == 1)
                                <div class="d-flex justify-content-between mt-auto pt-3">
                                    <a href="{{ route('rentacar.edit', $car->id) }}"
                                        class="btn btn-sm btn-outline-secondary w-100 me-1">แก้ไข</a>
                                    <form action="{{ route('rentacar.destroy', $car->id) }}" method="POST"
                                        onsubmit="return confirm('ต้องการลบรถยนต์นี้หรือไม่?');" class="w-100">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">ลบ</button>
                                    </form>
                                </div>
                            @endif
                            @if (auth()->check() && auth()->user()->role_id == 1)
                                <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST"
                                    class="position-absolute top-0 end-0 m-1 z-1">
                                    @csrf
                                    <button type="submit" name="default" value="0"
                                        class="bi bi-suit-heart-fill text-danger fs-4 bg-transparent border-0"
                                        onclick="return confirm('คุณต้องการลบรถออกจากหน้าแรกหรือไม่?');">
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
            <nav aria-label="Page navigation example">
                {{ $cars_2->appends(request()->except('cars2_page'))->links('pagination::simple-bootstrap-4') }}
            </nav>
        </div>
    @endif
    <a href="{{ route('rentacar.index') }}" class="btn btn-primary">ดูทั้งหมด</a>
    </div>

@endsection

<style>
    .small-mile {
        font-size: 0.85em;
        color: #6c757d;
    }

    .carousel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1;
    }
</style>
