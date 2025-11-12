@extends('core::layouts.master')
@php
    $page_id = 'rent_a_car';
    $page_name = 'created';
    $page_title = 'เพิ่มข้อมูลรถ';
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
            <h1>เพิ่มข้อมูลรถ</h1>
            <div class="container">
                <form action="{{ route('rentacar.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="brand" class="form-label">ยี้ห้อรถ</label>
                            <input name="brand" type="text" class="form-control" id="brand"
                                value="{{ old('brand') }}">
                            @error('brand')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">รุ่น</label>
                            <input name="model" type="text" class="form-control" id="model"
                                value="{{ old('model') }}">
                            @error('model')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="chassis_num" class="form-label">เลขตัวถัง</label> <input name="chassis_num"
                                type="text" class="form-control" id="chassis_num" value="{{ old('chassis_num') }}">
                            @error('chassis_num')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="year" class="form-label">ปีรถ</label>
                            <input name="year" type="number" class="form-control" id="year"
                                value="{{ old('year') }}">
                            @error('year')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">ประเภทรถ</label>
                            <input name="type" type="text" class="form-control" id="type"
                                value="{{ old('type') }}">
                            @error('type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">เปลี่ยนเจ้าของ</label>
                            <input name="owner" type="text" class="form-control" id="owner"
                                value="{{ old('owner') }}">
                            @error('owner')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="mile" class="form-label">เลขไมล์</label>
                            <input name="mile" type="number" class="form-control" id="mile"
                                value="{{ old('mile') }}">
                            @error('mile')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fuel" class="form-label">เชื้อเพลิง</label>
                            <input name="fuel" type="text" class="form-control" id="fuel"
                                value="{{ old('fuel') }}">
                            @error('fuel')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="engine" class="form-label">ขนาดเครื่องยนต์</label>
                            <input name="engine" type="text" class="form-control" id="engine"
                                value="{{ old('engine') }}">
                            @error('engine')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cylinder" class="form-label">กระบอกสูบ</label>
                            <input name="cylinder" type="text" class="form-control" id="cylinder"
                                value="{{ old('cylinder') }}">
                            @error('cylinder')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="system" class="form-label">ขับเคลื่อนล้อ</label>
                            <input name="system" type="text" class="form-control" id="system"
                                value="{{ old('system') }}">
                            @error('system')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="gear" class="form-label">ระบบเกียร์</label>
                            <input name="gear" type="text" class="form-control" id="gear"
                                value="{{ old('gear') }}">
                            @error('gear')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label">สี</label>
                            <input name="color" type="text" class="form-control" id="color"
                                value="{{ old('color') }}">
                            @error('color')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="door" class="form-label">ประตู</label>
                            <input name="door" type="number" class="form-control" id="door"
                                value="{{ old('door') }}" pattern="\d*" inputmode="numeric"
                                title="กรุณากรอกตัวเลขเท่านั้น">
                            @error('door')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="model" class="form-label">ตำหนิ</label>
                            <textarea class="form-control" id="mark" name="mark" rows="4" placeholder="ข้อความ" required>{{ old('mark') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="text_car" class="form-label">ทะเบียนรถ</label>
                            <input name="text_car" type="text" class="form-control" id="text_car"
                                value="{{ old('text_car') }}">
                            @error('text_car')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">ราคา</label>
                            <input name="price" type="text" class="form-control" id="price"
                                value="{{ old('price') }}">
                            @error('price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-outline mb-4">
                            <div class="col-12">
                                <label for="province" class="form-label">จังหวัดทะเบียนรถ</label>
                                <select name="province" class="form-select">
                                    <option>กรุณาเลือกจังหวัด</option>
                                    <option value="นครราชสีมา"> นครราชสีมา </option>
                                    <option value="กาญจนบุรี"> กาญจนบุรี </option>
                                    <option value="ตาก"> ตาก </option>
                                    <option value="อุบลราชธานี"> อุบลราชธานี </option>
                                    <option value="สุราษฎร์ธานี"> สุราษฎร์ธานี </option>
                                    <option value="ชัยภูมิ"> ชัยภูมิ </option>
                                    <option value="แม่ฮ่องสอน"> แม่ฮ่องสอน </option>
                                    <option value="เพชรบูรณ์"> เพชรบูรณ์ </option>
                                    <option value="ลำปาง"> ลำปาง </option>
                                    <option value="อุดรธานี"> อุดรธานี </option>
                                    <option value="เชียงราย"> เชียงราย </option>
                                    <option value="น่าน"> น่าน </option>
                                    <option value="เลย"> เลย </option>
                                    <option value="ขอนแก่น"> ขอนแก่น </option>
                                    <option value="พิษณุโลก"> พิษณุโลก </option>
                                    <option value="บุรีรัมย์"> บุรีรัมย์ </option>
                                    <option value="นครศรีธรรมราช "> นครศรีธรรมราช </option>
                                    <option value="สกลนคร"> สกลนคร </option>
                                    <option value="นครสวรรค์"> นครสวรรค์ </option>
                                    <option value="ศรีสะเกษ"> ศรีสะเกษ </option>
                                    <option value="กำแพงเพชร"> กำแพงเพชร </option>
                                    <option value="ร้อยเอ็ด"> ร้อยเอ็ด </option>
                                    <option value="สุรินทร์"> สุรินทร์ </option>
                                    <option value="อุตรดิตถ์"> อุตรดิตถ์ </option>
                                    <option value="สงขลา"> สงขลา </option>
                                    <option value="สระแก้ว"> สระแก้ว </option>
                                    <option value="กาฬสินธุ์"> กาฬสินธุ์ </option>
                                    <option value="อุทัยธานี"> อุทัยธานี </option>
                                    <option value="สุโขทัย"> สุโขทัย </option>
                                    <option value="แพร่"> แพร่ </option>
                                    <option value="ประจวบคีรีขันธ์"> ประจวบคีรีขันธ์ </option>
                                    <option value="จันทบุรี"> จันทบุรี </option>
                                    <option value="พะเยา"> พะเยา </option>
                                    <option value="เพชรบุรี"> เพชรบุรี </option>
                                    <option value="ลพบุรี"> ลพบุรี </option>
                                    <option value="ชุมพร"> ชุมพร </option>
                                    <option value="นครพนม"> นครพนม </option>
                                    <option value="สุพรรณบุรี"> สุพรรณบุรี </option>
                                    <option value="มหาสารคาม"> มหาสารคาม </option>
                                    <option value="ฉะเชิงเทรา"> ฉะเชิงเทรา </option>
                                    <option value="ราชบุรี"> ราชบุรี </option>
                                    <option value="ตรัง"> ตรัง </option>
                                    <option value="ปราจีนบุรี"> ปราจีนบุรี </option>
                                    <option value="กระบี่"> กระบี่ </option>
                                    <option value="พิจิตร"> พิจิตร </option>
                                    <option value="ยะลา"> ยะลา </option>
                                    <option value="ลำพูน"> ลำพูน </option>
                                    <option value="นราธิวาส"> นราธิวาส </option>
                                    <option value="ชลบุรี"> ชลบุรี </option>
                                    <option value="มุกดาหาร"> มุกดาหาร </option>
                                    <option value="บึงกาฬ"> บึงกาฬ </option>
                                    <option value="พังงา"> พังงา </option>
                                    <option value="ยโสธร"> ยโสธร </option>
                                    <option value="หนองบัวลำภู"> หนองบัวลำภู </option>
                                    <option value="สระบุรี"> สระบุรี </option>
                                    <option value="ระยอง"> ระยอง </option>
                                    <option value="พัทลุง"> พัทลุง </option>
                                    <option value="ระนอง"> ระนอง </option>
                                    <option value="อำนาจเจริญ"> อำนาจเจริญ </option>
                                    <option value="หนองคาย"> หนองคาย </option>
                                    <option value="ตราด"> ตราด </option>
                                    <option value="พระนครศรีอยุธยา"> พระนครศรีอยุธยา </option>
                                    <option value="สตูล"> สตูล </option>
                                    <option value="ชัยนาท"> ชัยนาท </option>
                                    <option value="นครปฐม"> นครปฐม </option>
                                    <option value="นครนายก"> นครนายก </option>
                                    <option value="ปัตตานี"> ปัตตานี </option>
                                    <option value="กรุงเทพมหานคร"> กรุงเทพมหานคร </option>
                                    <option value="ปทุมธานี"> ปทุมธานี </option>
                                    <option value="สมุทรปราการ"> สมุทรปราการ </option>
                                    <option value="อ่างทอง"> อ่างทอง </option>
                                    <option value="สมุทรสาคร"> สมุทรสาคร </option>
                                    <option value="สิงห์บุรี"> สิงห์บุรี </option>
                                    <option value="นนทบุรี"> นนทบุรี </option>
                                    <option value="ภูเก็ต"> ภูเก็ต </option>
                                    <option value="สมุทรสงคราม"> สมุทรสงคราม </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="sales" class="form-label">ประเภทการขาย</label>
                            <div>
                                <div class="form-check">
                                    <input type="checkbox" name="sales[]" id="sales1" value="ผ่อน"
                                        class="form-check-input"
                                        @if (is_array(old('sales')) && in_array('ผ่อน', old('sales'))) checked 
                                        @elseif(old('sales') === 'ผ่อน') checked @endif>
                                    <label for="sales1" class="form-check-label">ผ่อน</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="sales[]" id="sales2" value="ขายสด"
                                        class="form-check-input"
                                        @if (is_array(old('sales')) && in_array('ขายสด', old('sales'))) checked 
                                        @elseif(old('sales') === 'ขายสด') checked @endif>
                                    <label for="sales2" class="form-check-label">ขายสด</label>
                                </div>
                            </div>
                            @error('sales')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="img" class="form-label">รูปรถ (อัปโหลดหลายรูป)</label>
                            <input name="img[]" class="form-control" type="file" id="img" multiple required>
                            @error('img')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">ยืนยัน</button>
                    <button type="reset" class="btn btn-secondary">ยกเลิก</button>
                </form>
            @endsection
