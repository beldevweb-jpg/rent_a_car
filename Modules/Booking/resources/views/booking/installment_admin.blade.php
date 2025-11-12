@extends('core::layouts.master')
@php
    $page_id = 'installment';
    $page_name = 'installment';
    $page_title = 'แสดงรายรายการผ่อนชำระ';
@endphp
@section('content')
    {{-- * admid --}}
    <div class="container">
        <div class="row justify-content-center">

            {{-- แสดงข้อความแจ้งเตือน --}}
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>{{ session('success') }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @php session()->forget('success') @endphp
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- หัวเรื่อง --}}
            <h2 class="text-center my-4">รายงานแสดงรายการผ่อนชำระ</h2>

            {{-- ตารางรายการ --}}
            <div class="table-responsive">
                <table class="table table-striped table-hover shadow">
                    <thead class="table-dark text-center">
                        <tr>
                            @if (auth()->user()->role_id == 1)
                                <th style="width: 30px;"></th>
                            @endif
                            <th>ลำดับ</th>
                            <th>วันที่</th>
                            <th>สถานะการชำระ</th>
                            <th>ยอดชำระ (บาท)</th>
                            <th>สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($sales->isNotEmpty())
                            @php $i = $sales->firstItem(); @endphp
                            @foreach ($sales as $sale)
                                <tr onclick="window.location='{{ route('booking.show_intwallment', $sale->id) }}'"
                                    style="cursor: pointer;">
                                    @if (auth()->user()->role_id == 1)
                                        <td class="text-center">
                                            @if ($sale->warn == 1)
                                                <img src="{{ asset('storage/images/home/warn.png') }}" alt="warning"
                                                    style="height: 15px; width: 15px;">
                                            @endif
                                        </td>
                                    @endif

                                    <td class="text-center">{{ $i++ }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        {{ match ($sale->status ?? null) {
                                            'enable' => 'ชำระแล้ว',
                                            'pending' => 'รอดำเนินการ',
                                            'disable' => 'ยังไม่ชำระ',
                                            default => '-',
                                        } }}
                                    </td>
                                    <td class="text-center">{{ number_format($sale->price, 2) }}</td>
                                    <td
                                        class="text-center 
                                    {{ $sale->status == 'enable' ? 'text-success' : ($sale->status == 'pending' ? 'text-warning' : 'text-danger') }}">
                                        {{ $sale->status == 'enable' ? 'ชำระสำเร็จ' : ($sale->status == 'pending' ? 'รอดำเนินการ' : 'ค้างชำระ') }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="{{ auth()->user()->role_id == 1 ? 6 : 5 }}" class="text-center text-muted">
                                    ไม่พบข้อมูลการผ่อนชำระ
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-4">
                    {{ $sales->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>
@endsection
