@extends('core::layouts.master')
@php
    $page_id = 'booking';
    $page_name = 'edit';
    $page_title = 'แก้ไขรายการจอง';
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
            <h1>อัพเดทสถานณะมูลการจอง</h1>
            <form action="{{ route('booking.update', $booking->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                sss
            </form>
            {{-- <script>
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
            </script> --}}
        </div>
    </div>

@endsection
