@extends('core::layouts.master')
@php
    $page_id = 'contact';
    $page_name = 'list';
    $page_title = 'แสดรายการข้อความถึงเรา';
@endphp
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <table class="table table-striped table-hover shadow-lg">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align: center;">ลำดับ</th>
                        <th style="text-align: center;">ชื่อผู้ติดต่อ</th>
                        <th style="text-align: center;">อีเมล</th>
                        <th style="text-align: center;">เบอร์โทร</th>
                        <th style="text-align: center;">สถาณะ</th>
                        <th style="text-align: center;">ลบ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contacts as $contact)
                        <tr onclick="window.location='{{ route('contact.show', $contact->id) }}'">
                            <td class="text-center">
                                {{ $loop->iteration }}</td>
                            <td class="text-center">
                                <a href="{{ route('contact.show', $contact->id) }}"
                                    class="link-body-emphasis text-decoration-none">
                                    {{ $contact->name }}
                                </a>
                            </td>
                            <td class="text-center">{{ $contact->email }}</td>
                            <td class="text-center">
                                {{ $contact->phone }} </td>
                            <td class="text-center {{ $contact->status == 'enabled' ? 'text-success' : 'text-warning' }}">
                                {{ $contact->status == 'enabled' ? 'ตรวจสอบแล้ว' : 'รอดำเนินการ' }}
                            </td>
                            <td class="text-center">
                                <form id="check-delete-list" action="{{ route('contact.destroy', $contact->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="confirmDeleteList(event)">
                                        <i class="mdi mdi-alert-circle"></i> ลบ
                                    </button>

                                </form>
                            </td>
                    @endforeach

                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    {{-- {{ dd(auth()->user()) }} --}}
@endsection

<script>
    function confirmDeleteList(event) {
        // แสดงกล่องยืนยัน
        const userConfirmed = confirm('คุณแน่ใจว่าต้องการลบรายการนี้?');

        if (userConfirmed) {
            // กรณีที่ผู้ใช้กด "ยืนยัน" ส่งฟอร์มไปยัง route ที่กำหนด
            event.target.closest('form').submit(); // ฟอร์มจะถูกส่งไปยัง action ที่กำหนด
        } else {
            // กรณีที่ผู้ใช้กด "ยกเลิก" จะไม่ทำอะไร (ฟอร์มไม่ถูกส่ง)
            event.preventDefault(); // หยุดการส่งฟอร์ม และยังคงอยู่หน้าเดิม
        }
    }
</script>
