<?php

namespace Modules\Contact\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Booking\Models\Booking;
use Modules\Contact\Models\Contact;
use Modules\Contact\Models\address;
use DB;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    //  public function 
    public function index()
    {
        $address = address::first();
        // dd($address);
        return view('contact::index', compact('address'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store1(Request $request)
    {
        $address = new address;

        $address->address = $request->input('address');
        $address->open = $request->input('open');
        $address->end = $request->input('end');
        $address->tal = $request->input('tal');
        $address->line = $request->input('line');
        $address->save();

        $addresss = address::first();
        return redirect()->back()->with('success', 'เพิ่ม/แก้ไขข้อมูลติดต่อเรียบร้อย');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'message' => 'required|max:255',
            'email' => 'required|max:255',
        ], [
            'message.required' => 'กรุณากรอกข้อความ',
            'email.required' => 'กรุณากรอกอีเมล',
        ]);
        try {
            DB::beginTransaction();

            $contact = new Contact();
            // dd($contact);        
            $contact->name = $request->input('name');
            $contact->email = $request->input('email');
            $contact->phone = $request->input('phone');
            $contact->message = $request->input('message');
            $contact->save();

            DB::commit();
            return redirect()->route('contact.index')->with('success', 'ส่งข้อมูลได้');
        } catch (\Throwable $th) {
            dd($th);

            DB::rollBack();
            return back()->with('error', 'ไม่สามารถส่งข้อมูลได้');
        }
    }

    /**
     * Show the specified resource.
     */
    public function list()
    {
        $contacts = contact::get();
        return view('contact::contact.list', compact('contacts'));
    }

    public function show($id)
    {
        $contact = contact::find($id);
        // dd($contact);
        return view('contact::contact.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('contact::contact.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($id);
        $contact = Contact::find($id);

        $contact->status = "enabled";
        $contact->save();

        return redirect()->back()->with('success', 'สถานะถูกอัปเดตเรียบร้อยแล้ว!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $contact = Contact::find($id);
        dd($contact);

        $contact->delete();

        return redirect()->back()->with('success', 'ลบข้อมูลเรียบร้อย');
    }
}
