@extends('core::layouts.master')
@php
    $page_id = 'home_core';
    $page_name = 'edit';
    $page_title = 'แก้ไขหน้ารูปปก';
@endphp
@section('content')
    @if ($id != '1')
        <form action="{{ route('core.update') }}" method="POST" enctype="multipart/form-data"
            class="p-4 border rounded bg-light shadow-sm">
            @csrf
            @method('PUT')
            <div class="text-center mb-4">
                <h2 class="form-label">เพิ่มรูปหน้าปก</h2>
            </div>
            <div class="mb-4">
                <input name="img[]" class="form-control form-control-lg" id="formFileLg" type="file" accept="image/*"
                    multiple>
            </div>

            <div class="d-flex justify-content-center gap-2">
                <button type="submit" class="btn btn-primary">ยืนยัน</button>
                <a href="#" onclick="window.history.back(); return false;" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </form>
    @else
        <form action="{{ route('core.update_QR') }}" method="POST" enctype="multipart/form-data"
            class="p-4 border rounded bg-light shadow-sm">
            @csrf
            @method('PUT')
            <div class="text-center mb-4">
                <h2 class="form-label">เพิ่มรูปสรีป</h2>
            </div>

            <div class="mb-4">
                <input name="img_qr" class="form-control form-control-lg" id="formFileLg" type="file" accept="image/*">
            </div>

            <div class="d-flex justify-content-center gap-2">
                <button type="submit" class="btn btn-primary">ยืนยัน</button>
                <a href="#" onclick="window.history.back(); return false;" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </form>
    @endif
@endsection
