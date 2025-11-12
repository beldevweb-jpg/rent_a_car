<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- <link rel="stylesheet" href="css/auth.css"> --}}
    <title>Login</title>
</head>

<body>
    <div class="container">
        <h3 class="text-center pt-5" style="color: #ff9500;">ลงชื่อเข้าใช้</h3>
        <div id="login-row" class="row justify-content-center align-items-center">
            <div id="login-column" class="col-md-6">
                <div id="login-box" class="col-md-12">
                    <form id="login-form" class="form" action="{{ route('auth.loginpost') }}" method="post">
                        @csrf <!-- ใส่ CSRF Token เพื่อความปลอดภัย -->
                        <h3 class="text-center mb-4">iCar Siam Lock</h3>

                        <!-- แสดงข้อความสำเร็จ -->
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- แสดงข้อความข้อผิดพลาด -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="email">อีเมล</label>
                            <input type="email" name="email" id="email" class="form-control" required
                                placeholder="อีเมล" value="{{ old('email') }}">
                        </div>
                        <div class="form-group">
                            <label for="password">รหัสผ่าน</label>
                            <input type="password" name="password" id="password" class="form-control" required
                                placeholder="รหัสผ่าน">
                        </div>
                        <div class="form-group">
                            <input type="submit" name="submit" class="btn btn-md custom-btn" value="ยืนยัน">
                            <input type="reset" name="reset" class="btn btn-md custom-btn" value="ยกเลิก">
                        </div>
                        <div class="form-group text-center">
                            <p class="mt-3">
                                ยังไม่มีบัญชี?
                                <a href="{{ route('auth.register') }}">สมัครสมาชิก</a>
                            </p>
                            <p class="mt-3">หากพบปัญหาในการเข้าสู่ระบบ กรุณาติดต่อเจ้าหน้าที่</p>
                            <p class="mt-3">Line ID: <strong>@yourlineid</strong></p>
                            <p class="mt-3">Email: <strong>support@example.com</strong></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
