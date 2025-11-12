<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
{{-- <link rel="stylesheet" href="css/auth.css"> --}}
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<body>
    <div id="login">
        <div class="container">
            <div id="login-row" class="row justify-content-center align-items-center">
                <div id="login-column" class="col-md-6">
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
                    <div id="login-box" class="col-md-12">
                        <h3 class="text-center pt-5" style="color: #ff9500;">สมัครสมาชิก</h3>
                        <form id="login-form" class="form" action="{{ route('auth.registerpost') }}" method="post">
                            @csrf <!-- เพิ่ม CSRF token เพื่อป้องกันการโจมตี CSRF -->
                            <h3 class="text-center mb-4">iCar Siam Lock</h3>

                            <div class="form-group">
                                <label for="Username">ชื่อผู้ใช้</label>
                                <input type="text" name="username" id="Username" class="form-control" required
                                    placeholder="ชื่อผู้ใช้" value="{{ old('username') }}">
                                <!-- แสดงข้อผิดพลาดสำหรับ Username -->
                                @if ($errors->has('username'))
                                    <span class="text-danger">{{ $errors->first('username') }}</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="email">อีเมล</label>
                                <input type="email" name="email" id="email" class="form-control" required
                                    placeholder="อีเมล" value="{{ old('email') }}">
                                <!-- แสดงข้อผิดพลาดสำหรับ Email -->
                                @if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="password">รหัสผ่าน</label>
                                <input type="password" name="password" id="password" class="form-control" required
                                    placeholder="รหัสผ่าน">
                                <!-- แสดงข้อผิดพลาดสำหรับ Password -->
                                @if ($errors->has('password'))
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="confirm-password">ตรวจสอบ รหัสผ่าน</label>
                                <input type="password" name="password_confirmation" id="confirm-password"
                                    class="form-control" required placeholder="ตรวจสอบ รหัสผ่าน">
                                <!-- แสดงข้อผิดพลาดสำหรับ Confirm Password -->
                                @if ($errors->has('password_confirmation'))
                                    <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name">ชื่อ</label>
                                    <input type="text" name="first_name" id="first_name" class="form-control"
                                        required placeholder="ชื่อ" value="{{ old('first_name') }}">
                                    <!-- แสดงข้อผิดพลาดสำหรับ first_name -->
                                    @if ($errors->has('first_name'))
                                        <span class="text-danger">{{ $errors->first('first_name') }}</span>
                                    @endif
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="last_name">นามสกุล</label>
                                    <input type="text" name="last_name" id="last_name" class="form-control" required
                                        placeholder="นามสกุล" value="{{ old('last_name') }}">
                                    <!-- แสดงข้อผิดพลาดสำหรับ last_name -->
                                    @if ($errors->has('last_name'))
                                        <span class="text-danger">{{ $errors->first('last_name') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="phone">เบอร์โทร</label>
                                <input type="text" name="phone" id="phone" class="form-control" required
                                    placeholder="เบอร์โทร" value="{{ old('phone') }}" maxlength="10" pattern="\d{10}">
                                <!-- แสดงข้อผิดพลาดสำหรับ phone -->
                                @if ($errors->has('phone'))
                                    <span class="text-danger">{{ $errors->first('phone') }}</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <input type="submit" name="submit" class="btn btn-md custom-btn" value="ยืนยัน">
                                <input type="reset" name="reset" class="btn btn-md custom-btn" value="ยกเลิก">
                            </div>

                            <div class="form-group text-center">
                                <p class="mt-3">มีรหัสผ่านแล้วหรือยัง?
                                    <a href="{{ route('auth.login') }}">ลงชื่อเข้าใช้</a>
                                </p>
                            </div>

                            <input type="hidden" name="stauts" value="enable">

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
