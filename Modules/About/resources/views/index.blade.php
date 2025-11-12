@extends('core::layouts.master')
@php
    $page_id = 'about';
    $page_name = 'about';
    $page_title = 'เกี่ยวกับเรา';
@endphp
@section('content')
    <div class="container my-5">
        {{-- แสดงข้อความแจ้งเตือนเมื่อสำเร็จ --}}
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ session()->get('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @php session()->forget('success') @endphp
        @endif

        {{-- แสดงข้อผิดพลาด --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ส่วนข้อมูลเกี่ยวกับเรา --}}
        <div class="row align-items-center mb-5">
            <div class="col-md-6 mb-4 mb-md-0">
                <h1 class="fw-bold text-center mb-3">เกี่ยวกับเรา</h1>
                <p class="lead text-body-secondary" style="text-align: justify">
                    {{ $about->content }}
                </p>
            </div>
            <div class="col-md-6 text-center">
                <img src="{{ asset('storage/images/home/456.jpg') }}" alt="เกี่ยวกับเรา"
                    class="img-fluid rounded shadow-sm">
            </div>
        </div>

        @if (auth()->check() && auth()->user()->role_id == 1)
            <div class="card p-4 shadow mt-4">
                <h4 class="mb-3">เพิ่ม/แก้ไขข้อมูลเกี่ยวกับเรา</h4>
                <form action="{{ route('about.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="about" class="form-label">รายละเอียดเพิ่มเติม</label>
                        <textarea class="form-control @error('about') is-invalid @enderror" id="about" name="about" rows="5"
                            placeholder="กรอกข้อมูลเกี่ยวกับเรา..." required>{{ old('about') }}</textarea>

                        @error('about')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-primary" type="submit" onclick="return confirmEdit()">ยืนยัน</button>
                        <button class="btn btn-secondary" type="reset">ยกเลิก</button>
                    </div>
                </form>
            </div>

            <script>
                function confirmEdit() {
                    return confirm('คุณแน่ใจหรือไม่ว่าต้องการแก้ไขข้อมูล?');
                }
            </script>
        @endif
        บัญชีโอนเงิน
        ธนาคาร
        1234567890
    </div>
@endsection
