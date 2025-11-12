@extends('core::layouts.master')
@php
    $page_id = 'installment';
    $page_name = 'installment';
    $page_title = 'แสดงรายรายการผ่อนชำระ';
@endphp
@section('content')
    <div class="row justify-content-center">
        @if (auth()->check() && auth()->user()->role_id == '2')
            <div class="col-lg-11 center">
                <h1 class="mb-4">รายงานแสดงรายการผ่อนชำระ</h1>
                <table class="table table-striped table-hover shadow-lg">
                    <thead class="table-dark">
                        <tr>
                            @if (auth()->user()->role_id == 2 && ($sales->contains('warn', 2) || $sales->contains('warn', 0)))
                                <th class="text-center" style="width: 30px;"></th>
                            @endif

                            <th class="text-center">ลำดับ</th>
                            <th class="text-center">วันที่</th>
                            <th class="text-center">zการชำระ</th>
                            <th class="text-center">ยอดชำระ</th>
                            @if (auth()->check() && auth()->user()->role_id == '1')
                                <th class="text-center">ลบ</th>
                            @endif
                        </tr>
                    </thead>

                    {{-- * user --}}
                    <tbody>
                        @if (!empty($sales) && $sales->isNotEmpty())
                            @php $i = $sales->firstItem(); @endphp
                            @foreach ($sales as $sale)
                                <tr style="cursor: pointer;"
                                    onclick="window.location='{{ route('booking.show_intwallment', $sale->id) }}'">
                                    @if (auth()->user()->role_id == 2)
                                        @if ($sale->warn == 2)
                                            <td class="text-center">
                                                <img src="{{ asset('storage/images/home/warn.png') }}" style="height: 15px;"
                                                    width="15px">
                                            </td>
                                        @else
                                            <td class="text-center">
                                            </td>
                                        @endif
                                    @endif
                                    <td class="text-center">{{ $i++ }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        <span
                                            class="{{ match ($sale->status ?? null) {
                                                'enable' => 'text-success',
                                                'pending' => 'text-warning',
                                                'disable' => 'text-danger',
                                                default => 'text-muted',
                                            } }}">
                                            {{ match ($sale->status ?? null) {
                                                'enable' => 'ชำระแล้ว',
                                                'pending' => 'รอดำเนินการ',
                                                'disable' => 'ยังไม่ชำระ',
                                                default => '-',
                                            } }}
                                        </span>
                                    </td>

                                    <td class="text-center">{{ number_format($sale->price) }}</td>
                                    @if (auth()->check() && auth()->user()->role_id == '1')
                                        <td class="text-center">
                                            <form action="{{ route('sales.destroy', $sale->id) }}" method="POST"
                                                onsubmit="return confirm('คุณแน่ใจว่าจะลบรายการนี้?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                            <tr class="table-warning">
                                <td colspan="4" class="text-center">ยอดค้างชำระ</td>
                                <td style="cursor: pointer;" class="text-center">{{ number_format($totalPrice) }}
                                </td>
                                @if (auth()->check() && auth()->user()->role_id == '1')
                                    <td></td>
                                @endif
                            </tr>
                        @else
                            <tr>
                                <td colspan="7" class="text-center">ไม่พบข้อมูลการผ่อนชำระ</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $sales->links('pagination::bootstrap-5') }}
                </div>
            </div>
            {{-- !แอดมิน --}}
        @else
            <div class="col-lg-11 center">
                <h1 class="mb-4">รายชื่อลูกค้าผ่อนชำระ</h1>
                <table class="table table-striped table-hover shadow-lg">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width: 30px;"></th>
                            <th style="text-align: center;">ลำดับ</th>
                            <th style="text-align: center;">ชื่อ - นามสกุล</th>
                            <th style="text-align: center;">อีเมล</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user as $index => $users)
                            @php
                                $userSales = $sale->where('user_id', $users->id); // กรองยอดขายเฉพาะของผู้ใช้
                                $hasWarn = $userSales->contains('warn', 1); // ตรวจว่ามี warn = 1 ไหม
                            @endphp
                            <tr style="cursor: pointer;"
                                onclick="window.location = '{{ route('booking.installment_admin', $users->id) }}'">
                                <td class="text-center">
                                    @if ($hasWarn)
                                        <img src="{{ asset('storage/images/home/warn.png') }}" style="height: 15px;"
                                            width="15px">
                                    @endif
                                </td>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $users->frist_name }} {{ $users->last_name }}</td>
                                <td class="text-center">{{ $users->email }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @endif
    </div>

@endsection
