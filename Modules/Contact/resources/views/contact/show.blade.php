@extends('core::layouts.master')
@php
    $page_id = 'contact';
    $page_name = 'show';
    $page_title = 'แสดรายการข้อความถึงเรา';
@endphp
@section('content')
    <div class="container my-4">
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
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-black">
                <h5 class="card-title mb-0">ข้อมูลติดต่อ</h5>
            </div>
            <div class="card-body">
                @if ($contact->name || $contact->phone)
                    <div class="mb-3">
                        <label for="contact-name" class="form-label">ชื่อ - นามสกุล</label>
                        <input id="contact-name" value="{{ $contact->name }}" type="text" class="form-control"
                            placeholder="ชื่อ - นามสกุล" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="contact-phone" class="form-label">เบอร์โทรศัพท์</label>
                        <input id="contact-phone" value="{{ $contact->phone }}" type="tel" class="form-control"
                            placeholder="เบอร์โทรศัพท์" readonly>
                    </div>
                @endif

                <div class="mb-3">
                    <label for="contact-email" class="form-label">อีเมล</label>
                    <input id="contact-email" value="{{ $contact->email }}" type="email" class="form-control"
                        placeholder="name@example.com" readonly>
                </div>

                <div class="mb-3">
                    <label for="contact-status" class="form-label">สถานะ</label>
                    <input id="contact-status" value="{{ $contact->status == 'enabled' ? 'ตรวจสอบแล้ว' : 'รอดำเนินการ' }}"
                        type="text"
                        class="form-control {{ $contact->status == 'enabled' ? 'text-success' : 'text-warning' }}"
                        placeholder="สถานะ" readonly>
                </div>


                <div class="mb-3">
                    <label for="contact-message" class="form-label">ข้อความ</label>
                    <textarea id="contact-message" class="form-control" rows="3" placeholder="ข้อความจากผู้ติดต่อ" readonly>{{ $contact->message }}</textarea>
                </div>

                <form id="check-status-form" action="{{ route('contact.update', $contact->id) }}" method="POST"
                    style="display: inline;">
                    @csrf
                    @method('PUT')
                    <button id="enabled" class="btn btn-success btn-sm" type="button"
                        onclick="confirmStatusUpdate(event)">
                        <i class="mdi mdi-alert-circle"></i> ตรวจสอบแล้ว
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

<script>
    function confirmStatusUpdate(event) {
        if (confirm('ยืนยันการตรวจสอบสถานะหรือไม่?')) {
            // หากผู้ใช้กด "ตกลง" ส่งฟอร์ม
            document.getElementById('check-status-form').submit();
        } else {
            // หากผู้ใช้กด "ยกเลิก" หยุดการทำงาน
            event.preventDefault();
        }
    }
</script>
