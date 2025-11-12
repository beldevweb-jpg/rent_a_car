@extends('core::layouts.master')
@php
    $page_id = 'user';
    $page_name = 'user';
    $page_title = 'ติดต่อเรา';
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
            <h1>แสดงรายชื่อผู้ใช้</h1>
            <table class="table table-striped table-hover shadow-lg">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align: center;">ลำดับ</th>
                        <th style="text-align: center;">ชื่อ - นามสกุล</th>
                        <th style="text-align: center;">อีเมล</th>
                        <th style="text-align: center;">บทบาท</th>
                        <th style="text-align: center;">สถานะ</th>
                        <th style="text-align: center;">แก้ไข</th>
                        <th style="text-align: center;">ลบ</th>
                    </tr>
                </thead>
                <tbody>
                    @if (auth()->user())
                        <a href="{{ route('auth.register') }}" class="btn btn-primary mb-3">เพิ่มรายชื่อผู้ใช้</a>
                    @endif
                    @foreach ($user as $users)
                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>
                            <td class="text-center">
                                {{ $users->username }}
                            </td>
                            <td class="text-center">{{ $users->email }}</td>
                            <td class="text-center">
                                @if ($users->role_id == 1)
                                    Admin
                                @else
                                    User
                                @endif
                            </td>
                            <td class="text-center {{ $users->status == 'enabled' ? 'text-success' : 'text-danger' }}">
                                {{ $users->status == 'enabled' ? 'ใช้งาน' : 'ไม่ใช้งาน' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('users.edit', $users->id) }}" class="btn btn-warning btn-sm text-dark">
                                    แก้ไข
                                </a>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('users.destroy', $users->id) }}" method="POST"
                                    onsubmit="return confirm('คุณแน่ใจว่าต้องการลบรายการนี้?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">
                                        <i class="mdi mdi-alert-circle"></i> ลบ
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
