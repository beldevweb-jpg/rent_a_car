@extends('core::layouts.master')
@php
    $page_id = 'basket';
    $page_name = 'basket';
    $page_title = 'เลือกซื้อรถ';
@endphp
@section('content')
    @if (session('success'))
        <div class="alert alert-info">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- @if ($cars->count()) --}}
    <div class="row">
        @foreach ($cars as $basket)
            @foreach ($basket->car_r as $car)
                <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
                    <div class="card shadow-sm w-100">
                        <a href="{{ route('rentacar.show', $car->id) }}" style="text-decoration: none; color: black;">
                            <div class="card-header text-center">
                                <h5 class="card-title">{{ $car->brand ?? 'ไม่มีข้อมูล' }} -
                                    {{ $car->model ?? 'ไม่มีข้อมูล' }}
                                </h5>
                                <h6 class="card-subtitle text-muted">({{ $car->text_car ?? 'ไม่มีข้อมูล' }})</h6>
                            </div>
                        </a>
                        @if ($car->images && $car->images->isNotEmpty())
                            <div class="position-relative" style="height: 200px; overflow: hidden;">
                                <form action="{{ route('rentacar.basket_set', $car->id) }}" method="POST"
                                    style="position: absolute; top: 10px; right: 10px; z-index: 1;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm" style="background: white;">
                                        <i class="bi bi-x-circle-fill"></i> ลบ
                                    </button>
                                </form>

                                <img src="{{ asset('storage/images/home/1.png') }}" class="position-absolute top-0 start-0"
                                    style="z-index: 2; width: 50px; height: 50px; object-fit: contain; margin: 10px;">
                                <a href="{{ route('rentacar.show', $car->id) }}"
                                    style="text-decoration: none; color: black;">
                                    <img src="{{ asset($car->images->first()->path ?? 'storage/images/default-image.png') }}"
                                        alt="Car Image" class="img-fluid w-100 h-100" style="object-fit: cover;">
                                </a>
                            </div>
                        @else
                            <div class="position-relative" style="height: 200px; overflow: hidden;">
                                <img src="{{ asset('storage/images/default-image.png') }}" alt="Default Image"
                                    class="img-fluid w-100 h-100" style="object-fit: cover;">
                            </div>
                        @endif
                        <a href="{{ route('rentacar.show', $car->id) }}" style="text-decoration: none; color: black;">
                            <div class="card-body d-flex flex-column">
                                <p class="card-text">{{ number_format($car->price ?? 0) }}฿</p>
                                <p class="text-muted small">{{ number_format($car->mile ?? 0) }} ไมล์</p>

                                <div class="mt-auto">
                                    @if (auth()->check() && auth()->user()->role_id == 1)
                                        <a href="{{ route('rentacar.edit', $car->id) }}"
                                            class="btn btn-sm btn-outline-secondary w-100 mb-2">แก้ไข</a>

                                        <form action="{{ route('rentacar.destroy', $car->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                                onclick="return confirm('ต้องการลบรถยนต์นี้หรือไม่?');">ลบ</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>

    {{-- @endif --}}
@endsection
