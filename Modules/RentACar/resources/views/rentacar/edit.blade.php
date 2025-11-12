@extends('core::layouts.master')
@php
    $page_id = 'rent_a_car';
    $page_name = 'edit';
    $page_title = 'แก้ไขข้อมูลรถ';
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
                <form action="{{ route('rentacar.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- @method('PUT') --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="years" class="form-label">ยี้ห้อรถ</label>
                            <input name="brand" type="text" class="form-control" id="brand"
                                value="{{ $car->brand }}">
                            @error('brand')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- <div class="col-md-6 mb-3">
                        <label for="brand" class="form-label">ยี้ห้อรถ</label>
                        <input name="brand" type="text" class="form-control" id="brand"
                            value="{{ old('brand') }}">
                        @error('brand')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div> --}}

                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">รุ่น</label>
                            <input name="model" type="text" class="form-control" id="model"
                                value="{{ $car->model }}">
                            @error('model')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="chassis_num" class="form-label">เลขตัวถัง</label> <input name="chassis_num"
                                type="text" class="form-control" id="chassis_num" value="{{ $car->chassis_num }}">
                            @error('chassis_num')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="year" class="form-label">ปีรถ</label>
                            <input name="year" type="number" class="form-control" id="year"
                                value="{{ $car->year }}">
                            @error('year')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">ประเภทรถ</label>
                            <input name="type" type="text" class="form-control" id="type"
                                value="{{ $car->type }}">
                            @error('type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">เปลี่ยนเจ้าของ</label>
                            <input name="owner" type="text" class="form-control" id="owner"
                                value="{{ $car->owner }}">
                            @error('owner')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="mile" class="form-label">เลขไมล์</label>
                            <input name="mile" type="number" class="form-control" id="mile"
                                value="{{ $car->mile }}">
                            @error('mile')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fuel" class="form-label">เชื้อเพลิง</label>
                            <input name="fuel" type="text" class="form-control" id="fuel"
                                value="{{ $car->fuel }}">
                            @error('fuel')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="engine" class="form-label">ขนาดเครื่องยนต์</label>
                            <input name="engine" type="text" class="form-control" id="engine"
                                value="{{ $car->engine }}">
                            @error('engine')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cylinder" class="form-label">กระบอกสูบ</label>
                            <input name="cylinder" type="text" class="form-control" id="cylinder"
                                value="{{ $car->cylinder }}">
                            @error('cylinder')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="system" class="form-label">ขับเคลื่อนล้อ</label>
                            <input name="system" type="text" class="form-control" id="system"
                                value="{{ $car->system }}">
                            @error('system')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="gear" class="form-label">ระบบเกียร์</label>
                            <input name="gear" type="text" class="form-control" id="gear"
                                value="{{ $car->gear }}">
                            @error('gear')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label">สี</label>
                            <input name="color" type="text" class="form-control" id="color"
                                value="{{ $car->color }}">
                            @error('color')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="door" class="form-label">ประตู</label>
                            <input name="door" type="number" class="form-control" id="door"
                                value="{{ $car->door }}" pattern="\d*" inputmode="numeric"
                                title="กรุณากรอกตัวเลขเท่านั้น">
                            @error('door')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="model" class="form-label">ตำหนิ</label>
                            <textarea class="form-control" id="mark" name="mark" rows="4" placeholder="ข้อความ" required>{{ $car->mark }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="text_car" class="form-label">ทะเบียนรถ</label>
                            <input name="text_car" type="text" class="form-control" id="text_car"
                                value="{{ $car->text_car }}">
                            @error('text_car')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">ราคา</label>
                            <input name="price" type="text" class="form-control" id="price"
                                value="{{ $car->price }}">
                            @error('price')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-outline mb-4">
                            <div class="col-12">
                                <label for="province" class="form-label">จังหวัดทะเบียนรถ</label>
                                <select name="province" class="form-select">
                                    @php
                                        $provinces = [
                                            'กรุงเทพมหานคร',
                                            'กระบี่',
                                            'กาญจนบุรี',
                                            'กาฬสินธุ์',
                                            'กำแพงเพชร',
                                            'ขอนแก่น',
                                            'จันทบุรี',
                                            'ฉะเชิงเทรา',
                                            'ชลบุรี',
                                            'ชัยนาท',
                                            'ชัยภูมิ',
                                            'ชุมพร',
                                            'เชียงราย',
                                            'เชียงใหม่',
                                            'ตรัง',
                                            'ตราด',
                                            'ตาก',
                                            'นครนายก',
                                            'นครปฐม',
                                            'นครพนม',
                                            'นครราชสีมา',
                                            'นครศรีธรรมราช',
                                            'นครสวรรค์',
                                            'นนทบุรี',
                                            'นราธิวาส',
                                            'น่าน',
                                            'บึงกาฬ',
                                            'บุรีรัมย์',
                                            'ปทุมธานี',
                                            'ประจวบคีรีขันธ์',
                                            'ปราจีนบุรี',
                                            'ปัตตานี',
                                            'พระนครศรีอยุธยา',
                                            'พะเยา',
                                            'พังงา',
                                            'พัทลุง',
                                            'พิจิตร',
                                            'พิษณุโลก',
                                            'เพชรบุรี',
                                            'เพชรบูรณ์',
                                            'แพร่',
                                            'ภูเก็ต',
                                            'มหาสารคาม',
                                            'มุกดาหาร',
                                            'แม่ฮ่องสอน',
                                            'ยโสธร',
                                            'ยะลา',
                                            'ร้อยเอ็ด',
                                            'ระนอง',
                                            'ระยอง',
                                            'ราชบุรี',
                                            'ลพบุรี',
                                            'ลำปาง',
                                            'ลำพูน',
                                            'เลย',
                                            'ศรีสะเกษ',
                                            'สกลนคร',
                                            'สงขลา',
                                            'สตูล',
                                            'สมุทรปราการ',
                                            'สมุทรสงคราม',
                                            'สมุทรสาคร',
                                            'สระแก้ว',
                                            'สระบุรี',
                                            'สิงห์บุรี',
                                            'สุโขทัย',
                                            'สุพรรณบุรี',
                                            'สุราษฎร์ธานี',
                                            'สุรินทร์',
                                            'หนองคาย',
                                            'หนองบัวลำภู',
                                            'อ่างทอง',
                                            'อำนาจเจริญ',
                                            'อุดรธานี',
                                            'อุตรดิตถ์',
                                            'อุทัยธานี',
                                            'อุบลราชธานี',
                                            'อำนาจเจริญ',
                                        ];
                                    @endphp

                                    @foreach ($provinces as $province)
                                        <option value="{{ $province }}"
                                            @if (old('province', $car->province) == $province) selected @endif>
                                            {{ $province }}
                                        </option>
                                    @endforeach
                                </select>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="sales" class="form-label">ประเภทการขาย</label>
                            <div>
                                <div class="form-check">
                                    <input type="checkbox" name="sales[]" id="sales1" value="ผ่อน"
                                        class="form-check-input" @if (strpos(old('sales', $car->sales), 'ผ่อน') !== false) checked @endif>
                                    <label for="sales1" class="form-check-label">ผ่อน</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="sales[]" id="sales2" value="ขายสด"
                                        class="form-check-input" @if (strpos(old('sales', $car->sales), 'ขายสด') !== false) checked @endif>
                                    <label for="sales2" class="form-check-label">ขายสด</label>
                                </div>
                            </div>
                            @error('sales')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="img" class="form-label">รูปรถ (อัปโหลดหลายรูป)</label>
                            <input name="img[]" class="form-control" type="file" id="img" multiple>
                        </div>
                </form>

                <div class="mt-2">
                    <h5>รูปภาพที่มีอยู่:</h5>
                    @foreach ($car->images as $image)
                        <div class="position-relative d-inline-block me-2">
                            <img src="{{ asset($image->path) }}" alt="Car Image"
                                style="width: 100px; height: auto; border-radius: 5px; margin-bottom: 10px;">
                            <form action="{{ route('rentacar.destroyimgcar', $image->id) }}" method="POST"
                                onsubmit="return confirm('คุณแน่ใจว่าต้องการลบรายการนี้?');">
                                @csrf
                                @method('DELETE')

                                <!-- Delete button positioned on top of the image -->
                                <button class="btn btn-outline-light" type="submit"
                                    style="position: absolute; top: 1px; right: 4px; z-index: 10; padding: 0px; font-size: 10px; border: none; background-color: transparent;">
                                    <i class="bi bi-x-lg" style="font-size: 16px;"></i>
                                </button>
                            </form>

                        </div>
                    @endforeach
                    @error('img')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">ยืนยัน</button>
                    <button type="button" class="btn btn-secondary">ยกเลิก</button>
                </div>
            </div>

        @endsection
