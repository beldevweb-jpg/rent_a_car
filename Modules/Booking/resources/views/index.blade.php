@extends('core::layouts.master')
@php
    $page_id = 'booking';
    $page_name = 'booking';
    $page_title = 'แสดงรายการจอง';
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
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <h1>แสดงรายการจอง</h1>
            <table class="table table-striped table-hover shadow-lg">
                <thead class="table-dark">
                    <tr>
                        {{-- เงื่อนไขแสดงคอลัมน์แจ้งเตือน --}}
                        @if (
                            $bookings->first() &&
                                ((auth()->user()->role_id == 1 && $bookings->contains('warn', 1)) ||
                                    (auth()->user()->role_id == 2 && $bookings->contains('warn', 2))))
                            <th style="text-align: center;"></th>
                        @endif

                        <th style="text-align: center;">ลำดับ</th>
                        <th style="text-align: center;">ชื่อ - นามสกุล</th>
                        <th style="text-align: center;">ยี่ห้อรถ</th>
                        <th style="text-align: center;">เบอร์โทรศัพท์</th>
                        @if (auth()->check() && auth()->user()->role_id == 1)
                            <th style="text-align: center;">อีเมล</th>
                        @endif
                        <th style="text-align: center;">สถานะ</th>
                    </tr>
                </thead>

                <tbody>
                    @if (!empty($bookings) && $bookings->isNotEmpty())
                        @foreach ($bookings as $booking)
                            <tr onclick="window.location='{{ route('booking.show', $booking->id) }}'">

                                {{-- แสดงไอคอนแจ้งเตือนถ้าตรงตามเงื่อนไข --}}
                                @if ((auth()->user()->role_id == 1 && $booking->warn == 1) || (auth()->user()->role_id == 2 && $booking->warn == 2))
                                    <td style="text-align: center;">
                                        <img src="{{ asset('storage/images/home/warn.png') }}" alt="warn" width="15"
                                            height="15">
                                    </td>
                                @elseif (
                                    (auth()->user()->role_id == 1 && $bookings->contains('warn', 1)) ||
                                        (auth()->user()->role_id == 2 && $bookings->contains('warn', 2)))
                                    {{-- ช่องว่างสำหรับความสม่ำเสมอ --}}
                                    <td></td>
                                @endif

                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td style="text-align: center;">{{ $booking->user_r->last_name ?? '' }}
                                    {{ $booking->user_r->frist_name ?? '' }}</td>
                                <td style="text-align: center;">{{ $booking->car_r->model ?? '' }}</td>
                                <td style="text-align: center;">{{ $booking->user_r->phone ?? '' }}</td>
                                @if (auth()->check() && auth()->user()->role_id == 1)
                                    <td style="text-align: center;">{{ $booking->user_r->email ?? '' }}</td>
                                @endif
                                <td
                                    class="text-center 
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
                                            ? 'รอการตรวจสอบ'
                                            : ($booking->status == 'completed'
                                                ? 'ทำสัญญาสำเร็จ'
                                                : 'ไม่ผ่าน')) }}
                                </td>

                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" style="text-align: center;">ไม่มีข้อมูลการจอง</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection