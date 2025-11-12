@extends('core::layouts.master')
@php
    $page_id = 'user';
    $page_name = 'edit';
    $page_title = 'แก้ไขข้อมูลผู้ใช้';
@endphp
@section('content')
    <div class="center">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('auth.registerpost', $user->id ?? 0) }}">
                    @csrf

                    <div class="row mb-3">
                        <label for="frist_name" class="col-md-4 col-form-label text-md-end">ชื่อ</label>
                        <div class="col-md-6">
                            <input id="frist_name" type="text"
                                class="form-control @error('frist_name') is-invalid @enderror" name="frist_name"
                                value="{{ old('frist_name', $user->frist_name ?? '') }}" autofocus>
                            @error('frist_name')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="last_name" class="col-md-4 col-form-label text-md-end">นามสกุล</label>
                        <div class="col-md-6">
                            <input id="last_name" type="text"
                                class="form-control @error('last_name') is-invalid @enderror" name="last_name"
                                value="{{ old('last_name', $user->last_name ?? '') }}">
                            @error('last_name')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="username" class="col-md-4 col-form-label text-md-end">ชื่อผู้ใช้</label>
                        <div class="col-md-6">
                            <input id="username" type="text"
                                class="form-control @error('username') is-invalid @enderror" name="username"
                                value="{{ old('username', $user->username ?? '') }}">
                            @error('username')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="email" class="col-md-4 col-form-label text-md-end">อีเมล</label>
                        <div class="col-md-6">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email', $user->email ?? '') }}">
                            @error('email')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="password" class="col-md-4 col-form-label text-md-end">รหัสผ่าน</label>
                        <div class="col-md-6">
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password">
                            @error('password')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="password_confirmation"
                            class="col-md-4 col-form-label text-md-end">ยืนยันรหัสผ่าน</label>
                        <div class="col-md-6">
                            <input id="password_confirmation" type="password" class="form-control"
                                name="password_confirmation">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="role_id" class="col-md-4 col-form-label text-md-end">บทบาท</label>
                        <div class="col-md-6">
                            <select class="form-select" name="role_id" id="role_id">
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id ?? '') == $role->id)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="status" class="col-md-4 col-form-label text-md-end">สถานะ</label>
                        <div class="col-md-6">
                            <select class="form-select" name="status" id="status">
                                <option value="enabled" @selected(old('status', $user->status ?? '') == 'enabled')>ใช้งาน</option>
                                <option value="disable" @selected(old('status', $user->status ?? '') == 'disable')>ยกเลิกใช้งาน</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="btn btn-primary">ยืนยัน</button>
                        <button type="reset" class="btn btn-secondary">ยกเลิก</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
