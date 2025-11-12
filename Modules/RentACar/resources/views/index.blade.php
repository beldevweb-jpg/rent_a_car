@extends('core::layouts.master')
@php
    $page_id = 'rent_a_car';
    $page_name = 'rent_a_car';
    $page_title = 'เลือกซื้อรถ';
@endphp
@section('content')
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
    <div class="row-12">
        <section class="text-center container">
            <div class="col-lg-12 mx-auto">
                <h4 class="text-center mb-3">ค้นหารถยนต์</h4>
                <form action="{{ route('rentacar.index') }}" method="GET" id="carFilterForm">
                    <div class="row mb-4 justify-content-center">
                        <div class="col-md-2">
                            <input type="number" name="min_price" class="form-control" placeholder="ราคาตั้งแต่"
                                aria-label="ราคาตั้งแต่" value="{{ request('min_price') }}" onchange="this.form.submit();">
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="max_price" class="form-control" placeholder="ราคาสูงสุด"
                                aria-label="ราคาสูงสุด" value="{{ request('max_price') }}" onchange="this.form.submit();">
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="min_year" class="form-control" placeholder="ปีรถตั้งแต่"
                                aria-label="ปีรถตั้งแต่" value="{{ request('min_year') }}" onchange="this.form.submit();">
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="max_year" class="form-control" placeholder="ปีรถสูงสุด"
                                aria-label="ปีรถสูงสุด" value="{{ request('max_year') }}" onchange="this.form.submit();">
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center mb-6">
                        <!-- Dropdown สำหรับยี่ห้อรถ -->
                        <div class="btn-group me-2 mb-2">
                            <select class="btn btn-warning dropdown-select" name="brand"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">ยี่ห้อรถ</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->brand }}"
                                        {{ request('brand') == $brand->brand ? 'selected' : '' }}>
                                        {{ $brand->brand }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dropdown สำหรับรุ่น -->
                        <div class="btn-group me-2 mb-2">
                            <select class="btn btn-warning dropdown-select" name="model"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">รุ่น</option> <!-- แสดงตัวเลือกนี้เพียงครั้งเดียว -->
                                @foreach ($models as $model)
                                    <option value="{{ $model->model }}"
                                        {{ request('model') == $model->model ? 'selected' : '' }}>
                                        {{ $model->model }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dropdown สำหรับประเภทรถ -->
                        <div class="btn-group me-2 mb-2">
                            <select class="btn btn-warning dropdown-select" name="type"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">ประเภทรถ</option>
                                @foreach ($types as $type)
                                    <option value="{{ $type->type }}"
                                        {{ request('type') == $type->type ? 'selected' : '' }}>
                                        {{ $type->type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dropdown สำหรับสี -->
                        <div class="btn-group me-2 mb-2">
                            <select class="btn btn-warning dropdown-select" name="color"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">สี</option>
                                @foreach ($colors as $color)
                                    <option value="{{ $color->color }}"
                                        {{ request('color') == $color->color ? 'selected' : '' }}>
                                        {{ $color->color }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dropdown สำหรับระบบเกียร์ -->
                        <div class="btn-group me-2 mb-2">
                            <select class="btn btn-warning dropdown-select" name="gear"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">ระบบเกียร์</option>
                                @foreach ($gears as $gear)
                                    <option value="{{ $gear->gear }}"
                                        {{ request('gear') == $gear->gear ? 'selected' : '' }}>
                                        {{ $gear->gear }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dropdown สำหรับเชื้อเพลิง -->
                        <div class="btn-group me-2 mb-2">
                            <select class="btn btn-warning dropdown-select" name="fuel"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">เชื้อเพลิง</option>
                                @foreach ($fuels as $fuel)
                                    <option value="{{ $fuel->fuel }}"
                                        {{ request('fuel') == $fuel->fuel ? 'selected' : '' }}>
                                        {{ $fuel->fuel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dropdown สำหรับประตู -->
                        <div class="btn-group me-2 mb-2">
                            <select class="btn btn-warning dropdown-select" name="door"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">ประตู</option>
                                @foreach ($doors as $door)
                                    <option value="{{ $door->door }}"
                                        {{ request('door') == $door->door ? 'selected' : '' }}>
                                        {{ $door->door }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Dropdown สำหรับเลขไมล์ -->
                        <div class="btn-group me-2 mb-2">
                            <select class="btn btn-warning dropdown-select" name="mile"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">เลขไมล์</option>
                                <option value="10000" {{ request('mile') == 10000 ? 'selected' : '' }}>น้อยกว่า 10,000
                                    กม.
                                </option>
                                <option value="50000" {{ request('mile') == 50000 ? 'selected' : '' }}>น้อยกว่า 50,000
                                    กม.
                                </option>
                                <option value="100000" {{ request('mile') == 100000 ? 'selected' : '' }}>น้อยกว่า 100,000
                                    กม.</option>
                                <option value="150000" {{ request('mile') == 150000 ? 'selected' : '' }}>น้อยกว่า 150,000
                                    กม.</option>
                                <option value="200000" {{ request('mile') == 200000 ? 'selected' : '' }}>200,000
                                    กม.+</option>
                            </select>
                        </div>
                        <div class="btn-group me-2 mb-2 text-center">
                            <select class="btn btn-warning dropdown-select" name="identity"
                                onchange="document.getElementById('carFilterForm').submit();">
                                <option value="">สถานะรถ</option>
                                @foreach ([1 => 'ราคาพิเศษ', 2 => 'ยอดนิยม', 4 => 'หลุดจอง', 5 => 'ใหม่'] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ request('identity') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <div class="mdi mdi-account-add">
                            <button type="button" class="btn btn-warning btn-rounded"
                                onclick="resetForm()">ล้างการค้นหา</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>


        <div class="album py-3">
            <div class="container">
                <!-- Search & Add Car -->
                <div class="row mb-4 justify-content-between align-items-center">
                    <div class="col-md-6">
                        @if (auth()->Check() && auth()->user()->role_id == 1)
                            <a href="{{ route('rentacar.create') }}" class="btn btn-warning btn-rounded me-2">
                                <i class="mdi mdi-car"></i> เพิ่มรถ
                            </a>
                            @if (auth()->Check() && auth()->user()->role_id == 2)
                                <a href="{{ route('rentacar.favorite', ['id' => auth()->user()->id]) }}"
                                    class="btn btn-outline-warning btn-rounded">
                                    <i class="mdi mdi-heart"></i> รถที่ชอบ
                                </a>
                            @endif
                        @endif
                    </div>
                    <div class="col-md-6 text-end">
                        <form action="{{ route('rentacar.index') }}" method="GET" class="d-flex justify-content-end">
                            <input class="form-control w-50 me-2" type="text" name="search" placeholder="ค้นหารถ"
                                required>
                            <button class="btn btn-outline-secondary">ค้นหา</button>
                        </form>
                    </div>
                </div>

                <!-- Cars List -->
                <div class="row">
                    @forelse ($cars as $car)
                        <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
                            <div class="card shadow-sm w-100">

                                {{-- ส่วนหัวของการ์ด --}}
                                <a href="{{ route('rentacar.show', $car->id) }}"
                                    style="text-decoration: none; color: black;">
                                    <div class="card-header text-center bg-light">
                                        <h5 class="card-title mb-1">{{ $car->brand }} - {{ $car->model }}</h5>
                                        <small class="text-muted">({{ $car->text_car }})</small>
                                    </div>
                                </a>
                                {{-- แสดงภาพรถถ้ามี --}}
                                @if ($car->images->isNotEmpty())
                                    <div class="position-relative" style="height: 250px; overflow: hidden;">
                                        {{-- แสดง Favorite --}}
                                        @if (auth()->check() && $car->default == auth()->user()->id)
                                            <span
                                                class="position-absolute top-0 start-0 bg-danger text-white px-2 rounded-bottom-end">
                                                Favorite
                                            </span>
                                        @endif

                                        {{-- ปุ่มจัดการสถานะ / เพิ่มลงรายการโปรด --}}
                                        <div class="btn-group position-absolute top-0 end-0 m-1 z-1">
                                            <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST">
                                                @csrf
                                                @if (auth()->check() && auth()->user()->role_id == 1)
                                                    <button type="button" class="btn btn-danger dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        สถานะรถ
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        @foreach ([1 => 'ราคาพิเศษ', 2 => 'ยอดนิยม', 4 => 'หลุดจอง', 5 => 'ใหม่'] as $value => $label)
                                                            <li>
                                                                <button class="dropdown-item" type="submit"
                                                                    name="identity" value="{{ $value }}">
                                                                    {{ $label }}
                                                                </button>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <button type="submit" name="basket_toggle" value="1"
                                                        class="btn btn-outline-danger bi bi-suit-heart-fill fs-4"
                                                        style="border: none;"></button>
                                                @endif
                                            </form>
                                        </div>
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

                                        <a href="{{ route('rentacar.show', $car->id) }}">
                                            <img src="{{ asset($car->images->first()->path ?? 'path/to/default-car.jpg') }}"
                                                class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Car Image">
                                        </a>
                                    </div>
                                    @if (auth()->check() && auth()->user()->role_id == 1)
                                        @if ($car->default !== 1)
                                            <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST"
                                                class="position-absolute top-0 end-0 m-1 z-1">
                                                @csrf
                                                <button type="submit"
                                                    onclick="return confirm('คุณต้องการตั้งให้รถคันนี้แสดงที่หน้าแรกหรือไม่?');"
                                                    class="bi bi-suit-heart-fill text-danger fs-4 bg-transparent border-0"
                                                    name="default" value="1"></button>
                                            </form>
                                        @else
                                            <form action="{{ route('rentacar.set_default', $car->id) }}" method="POST"
                                                class="position-absolute top-0 end-0 m-1 z-1">
                                                @csrf
                                                <button type="submit"
                                                    onclick="return confirm('คุณต้องการลบรถคันนี้แสดงที่หน้าแรกหรือไม่?');"
                                                    class="bi bi-trash text-danger fs-4 bg-transparent border-0"
                                                    name="default" value="1"></button>
                                                <br>
                                            </form>
                                        @endif
                                    @endif
                                @endif

                                {{-- เนื้อหาใน card --}}
                                <div class="card-body d-flex flex-column">
                                    <a href="{{ route('rentacar.show', $car->id) }}"
                                        class="text-decoration-none text-dark">
                                        <p class="card-text fw-bold fs-5">{{ number_format($car->price) }} ฿</p>
                                        <p class="text-muted mb-0"><small>{{ number_format($car->mile) }}</small> ไมล์
                                        </p>
                                    </a>

                                    {{-- ปุ่มสำหรับผู้ดูแลระบบ --}}
                                    @if (auth()->check() && auth()->user()->role_id == 1)
                                        <div class="d-flex justify-content-between mt-auto pt-3">
                                            <a href="{{ route('rentacar.edit', $car->id) }}"
                                                class="btn btn-sm btn-outline-secondary w-100 me-1">แก้ไข</a>
                                            <form action="{{ route('rentacar.destroy', $car->id) }}" method="POST"
                                                onsubmit="return confirm('ต้องการลบรถยนต์นี้หรือไม่?');" class="w-100">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger w-100">ลบ</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted">ไม่พบรถยนต์ที่ตรงกับการค้นหา</p>
                    @endforelse
                </div>
                <!-- Pagination -->
                <div class="mt-4">
                    {{ $cars->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>
@endsection
{{-- ?CSS --}}
<style>
    .btn-warning {
        background-color: rgb(106, 70, 4);
        border-color: orange;
    }

    .btn-warning:hover {
        background-color: darkorange;
        border-color: darkorange;
    }

    .dropdown-select {
        min-width: 150px;
        width: 100%;
        text-align: left;
    }

    .dropdown-select option {
        text-align: left;
    }

    .btn-group {
        flex: 1;
    }

    .btn:active {
        background-color: #dc3545;
        /* เปลี่ยนสีพื้นหลังเมื่อกดปุ่ม */
        color: #fff;
        /* เปลี่ยนสีข้อความเมื่อกด */
    }
</style>


<script>
    function resetForm() {
        // รีเซ็ตค่าในฟอร์ม
        document.getElementById("carFilterForm").reset();
        // ส่งฟอร์มใหม่ด้วยค่าว่างๆ
        window.location.href = "{{ route('rentacar.index') }}";
    }
</script>
