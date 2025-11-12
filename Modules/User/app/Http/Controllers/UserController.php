<?php

namespace Modules\User\Http\Controllers;
use App\Models\User;
use Modules\User\Models\role;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Booking\Models\Booking;
use DB; 

class UserController extends Controller
{

    // public function __construct()
    // {
    //     $this->middleware('role:1');
    // }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::get();
        // dd($user);
        return view('user::index',compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view('user::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $user = User::find($id);
        return view('user::user.show',compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // dd($id);
        $roles = role::get();
        $user = User::find($id);
        // dd($user);
        return view('user::user.edit',compact('user','roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = user::find($id);
        $user->delete();
        return redirect()->route('user.index')->with('error','ลบข้อมูลเรียบร้อย');
    }
}
