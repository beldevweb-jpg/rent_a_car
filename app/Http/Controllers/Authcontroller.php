<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Modules\Usergroup\Models\role;
use Illuminate\Support\Facades\Hash;
use Modules\Contact\Models\Contact;
use DB;

class Authcontroller extends Controller
{

    // register
    public function register()
    {
        $role = role::get();
        return view('auth.register', compact('role'));
    }

    public function registerpost(Request $request, $id = null)
    {
        // dd($request);
        // ตรวจสอบว่ากำลัง "สร้าง" หรือ "แก้ไข"
        $user = $id ? User::findOrFail($id) : new User();
        // dd($user);

        // กำหนดกฎการตรวจสอบข้อมูล
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username' . ($id ? ",$id" : ''),
            'email' => 'nullable|email|unique:users,email' . ($id ? ",$id" : ''),
            'password' => $id ? 'nullable|string|min:8|confirmed' : 'required|string|min:8|confirmed',
            // 'role_id' => 'required|exists:role,id',
            // 'status' => 'required|in:enabled,disable',
        ];

        // กำหนดข้อความแสดงข้อผิดพลาด
        $messages = [
            'first_name.required' => 'กรุณากรอกชื่อ',
            'last_name.required' => 'กรุณากรอกนามสกุล',
            'username.required' => 'กรุณากรอกชื่อผู้ใช้',
            'username.unique' => 'ชื่อผู้ใช้นี้ถูกใช้งานแล้ว',
            'email.email' => 'กรุณากรอกอีเมลให้ถูกต้อง',
            'email.unique' => 'อีเมลนี้ถูกใช้งานแล้ว',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'password.confirmed' => 'รหัสผ่านไม่ตรงกัน',
            // 'role_id.required' => 'กรุณาเลือกบทบาท',
            // 'role_id.exists' => 'บทบาทที่เลือกไม่ถูกต้อง',
            // 'status.required' => 'กรุณาเลือกสถานะ',
        ];

        // ตรวจสอบข้อมูล
        $request->validate($rules, $messages);

        // ใช้ DB Transaction
        DB::beginTransaction();

        try {
            // อัปเดตหรือสร้างข้อมูลผู้ใช้
            $user->fill([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'username' => $request->input('username'),
                'email' => $request->filled('email') ? $request->input('email') : optional($user)->email,
                // 'status' => $request->input('status'),
                // 'role_id' => $request->input('role_id'),
                'phone' => $request->input('phone'),
            ]);

            // ถ้ามีการเปลี่ยนรหัสผ่านให้เข้ารหัสใหม่
            if ($request->filled('password')) {
                $user->password = Hash::make($request->input('password'));
            }

            $user->save();

            // ยืนยันการทำงาน (บันทึกข้อมูล)
            DB::commit();
            return redirect()->route('auth.login')->with('success', $id ? 'อัปเดตข้อมูลสำเร็จ' : 'สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ');
        } catch (\Exception $e) {
            dd($e);
            // หากเกิดข้อผิดพลาดให้ยกเลิกการทำงาน
            DB::rollback();
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }


    // login 
    public function login()
    {
        return view('auth.login');
    }


    public function loginpost(Request $request)
    {
        // ตรวจสอบข้อมูลที่ป้อน
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ], [
            'email.required' => 'กรุณากรอกอีเมล์',
            'email.email' => 'กรุณากรอกอีเมล์ให้ถูกต้อง',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // ตรวจสอบสถานะของผู้ใช้หลังล็อกอินสำเร็จ
            if (auth()->user()->status === 'disable') {
                Auth::logout(); // ออกจากระบบทันที
                return back()->withErrors(['error' => 'บัญชีของคุณถูกปิดใช้งาน กรุณาติดต่อผู้ดูแลระบบ']);
            }

            $request->session()->regenerate();
            return redirect()->intended('home')->with('message', 'เข้าสู่ระบบสำเร็จ');
        } else {
            return back()->withErrors(['error' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
        }
    }



    // Dashbord
    public function dashbord() {}

    // profile
    public function profile() {}

    // logout
    public function logout()
    {
        // dd(auth());
        Auth::logout(); // ใช้ Auth::logout() เพื่อออกจากระบบ
        return redirect('/home'); // เปลี่ยนเส้นทางไปยังหน้าหลักหรือหน้าที่ต้องการ
    }
}
