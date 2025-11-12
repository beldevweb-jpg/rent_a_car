<?php

namespace Modules\Booking\Http\Controllers;

use App\Http\Controllers\Controller;
use BcMath\Number;
use Illuminate\Http\Request;
use Modules\RentACar\Models\car;
use Modules\Booking\Models\Booking;
use Modules\RentACar\Models\Image;
use Modules\User\Models\User;
use Modules\Booking\Models\sales;
use Modules\Booking\Models\guarantor;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
use DB;
use GuzzleHttp\Psr7\Request as Psr7Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function guarantor(Request $request, $id)
    {
        // dd($request);
        // Validate ข้อมูล
        $request->validate([
            'fullname' => 'required|string|min:2|max:100',
            'card_id' => 'required|digits:13',
            'birth_date' => 'required|date|before_or_equal:' . now()->subYears(18)->toDateString(),
            'nationality' => 'required|string|max:50',
            'registered_address' => 'required|string|max:255',
            'current_address' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^0[689][0-9]{8}$/'],
        ]);

        // เรียก input ทีละตัว
        $fullname = $request->input('fullname');
        $card_id = $request->input('card_id');
        $birthDate = $request->input('birth_date');
        $nationality = $request->input('nationality');
        $registeredAddress = $request->input('registered_address');
        $currentAddress = $request->input('current_address');
        $phone = $request->input('phone');
        $email = $request->input('email');

        // รวมข้อมูลเป็น array
        $data = [
            'fullname' => $fullname,
            'card_id' => $card_id,
            'birth_date' => $birthDate,
            'nationality' => $nationality,
            'registered_address' => $registeredAddress,
            'current_address' => $currentAddress,
            'phone' => $phone,
            'email' => $email,
            'b_id' => $id,
            'user_id' => auth()->user()->id, // แก้จาก 'user_'
        ];

        // สร้าง instance ใหม่
        $guarantor = new Guarantor();

        // กำหนดค่าแต่ละฟิลด์
        $guarantor->fullname = $data['fullname'];
        $guarantor->card_id = $data['card_id'];
        $guarantor->birth_date = $data['birth_date'];
        $guarantor->nationality = $data['nationality'];
        $guarantor->registered_address = $data['registered_address'];
        $guarantor->current_address = $data['current_address'];
        $guarantor->phone = $data['phone'];
        $guarantor->email = $data['email'];
        $guarantor->b_id = $data['b_id'];
        $guarantor->user_id = $data['user_id'];

        // บันทึกข้อมูลลงฐานข้อมูล
        $guarantor->save();

        $booking = Booking::find($id);
        $booking->warn = '1';
        $booking->save();

        return redirect()->back()->with('success', 'บันทึกข้อมูลผู้ค้ำประกันเรียบร้อยแล้ว');
    }


    public function installment($id = null)
    {
        if ($id) {
            $bookings = Booking::where('user_id', $id)->get();
            $sales = Sales::whereIn('b_id', $bookings->pluck('id'))->paginate(20);
            $totalPrice = $sales->sum('price');

            return view('booking::booking.installment', compact('bookings', 'sales', 'totalPrice'));
        } else {
            $user = User::where('role_id', '2')->get();

            // ดึง user_id ทั้งหมดที่เกี่ยวข้อง
            $userIds = $user->pluck('id');

            // ดึง sale ของ user เหล่านั้นที่มี warn = 1
            $sale = Sales::whereIn('user_id', $userIds)
                ->where('warn', 1)
                ->get();

            return view('booking::booking.installment', compact('user', 'sale'));
        }
    }


    // *รายการผ่อนชำระแอดมิน
    public function installment_admin($id)
    {
        // dd($id);
        $image = Image::where('type', 'qr123')->first();
        $sales = Sales::where('user_id', $id)->paginate(20); // แสดง 10 รายการต่อหน้า

        return view('booking::booking.installment_admin', compact('sales', 'image'));
    }

    public function update_intwallment(Request $request, $id)
    {
        $sales = sales::find($id);
        // dd($sales);

        if ($request->hasFile('transfer_slip')) {
            $file = $request->file('transfer_slip');
            // dd($file);
            if ($file->isValid() && in_array(strtolower($file->extension()), ['jpeg', 'png', 'jpg', 'gif'])) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = 'images/installment_receipt';
                $file->storeAs($path, $filename, 'public');
                $filePath = 'storage/' . $path . '/' . $filename;
                // dd($filePath);

                $image = new Image();
                $image->path = $filePath;
                $image->type = 'installment_receipt';
                $image->user_id = $sales->user_id;
                $image->sales_id = $id;
                $image->save();
            }
        }

        $sales->status = $request->input('status_sales');
        $sales->price = $request->input('price');
        $sales->warn = '2';
        // dd($sales);
        $sales->save();
        return back()->with('success', 'อัพเดทข้อมูลเสร็จสิ้น');
    }

    // * รายการผ่อนชำระลูกค้า
    public function show_intwallment($id)
    {
        // dd($id);
        $images = Image::where('type', 'qr123')->first();
        // return back()->with($images);
        $sales = sales::find($id);


        // dd($sales->sales_id);
        $image = Image::where('type', 'bill')
            ->where('user_id', $sales->user_id)
            ->where(function ($query) use ($id) {
                $query->where('sales_id', $id)
                    ->orWhereNull('sales_id');
            })
            ->orderByRaw("CASE WHEN sales_id IS NOT NULL THEN 0 ELSE 1 END")
            ->first();
        if ($sales->status == 'disable') {
            $image = Image::where('type', 'qr123')->first();
        }
        if ($sales->warn == 2) {
            $sales->warn = Null;
        }

        if ($sales->warn == 1) {
            $sales->warn = Null;
        }

        if (auth()->user()->role_id == 2 && is_null($sales->warn) && $sales->id == $id) {
            $sales->warn = 1;
        }
        $sales->save();


        return view('booking::booking.show_intwallment', compact('sales', 'image', 'images'));
    }

    public function store_intwallment(Request $request, $id)
    {
        // dd($request);
        if ($request->hasFile('transfer_slip')) {
            $file = $request->file('transfer_slip');
            $sales = sales::find($id);

            if ($file->isValid() && in_array(strtolower($file->extension()), ['jpeg', 'png', 'jpg', 'gif'])) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = 'images/transfer_slip';
                $file->storeAs($path, $filename, 'public');
                $filePath = 'storage/' . $path . '/' . $filename;
                // dd($filePath);

                $image = new Image();
                $image->path = $filePath;
                $image->type = 'bill';
                $image->user_id = $sales->user_id;
                $image->sales_id = $id;
                $image->save();
            }
        }

        $sales = sales::find($id);
        $one = 1;
        if (!$sales) {
            return back()->with('error', 'ไม่พบข้อมูลการขาย');
        }
        $sales->price = $request->input('price');
        $sales->status = 'pending';
        // dd($one);
        $sales->warn = $one;
        $sales->save();

        return back()->with('success', 'อัปเดตรายการผ่อนชำระเรียบร้อยแล้ว');
    }

    // ************************* แบบเก่า *****************************
    // public function download($id = null)
    // {
    //     // ค้นหาภาพที่เกี่ยวข้องกับ user_id และ type ที่เป็น 'contract'
    //     // dd($id);
    //     $filename = Image::where('user_id', $id)->where('type', 'contract')->first();

    //     // ตรวจสอบว่าพบข้อมูลหรือไม่
    //     if (!$filename) {
    //         return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
    //     }

    //     // สร้างเส้นทางไฟล์จาก path ที่บันทึกในฐานข้อมูล
    //     $filePath = public_path($filename->path);
    //     // dd($filePath);


    //     // ตรวจสอบว่าไฟล์มีอยู่จริงในเส้นทางที่กำหนดหรือไม่
    //     if (file_exists($filePath)) {
    //         // ส่งไฟล์ให้ผู้ใช้ดาวน์โหลด
    //         return response()->download($filePath);
    //     } else {
    //         return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
    //     }

    // }
    // ************************************************************************
    // ! *******************************************************************
    // ************************* แบบใหม่ *****************************
    public function download($id, $type)
    {
        // ตรวจสอบว่า type ถูกต้อง ('contract' หรือ 'receipt')
        if (!in_array($type, ['contract', 'receipt'])) {
            return back()->with('error', 'ประเภทไฟล์ไม่ถูกต้อง');
        }

        // ค้นหาไฟล์ตาม user_id และ type
        $file = Image::where('user_id', $id)->where('type', $type)->first();

        // ตรวจสอบว่าพบข้อมูลหรือไม่
        if (!$file) {
            return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
        }

        // สร้าง path
        $filePath = public_path($file->path);

        // ตรวจสอบว่าไฟล์มีอยู่จริงไหม
        if (!file_exists($filePath)) {
            return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
        }

        // ส่งไฟล์ให้ดาวน์โหลด
        return response()->download($filePath);
    }
    // ************************************************************************


    public function intwallment_download($id)
    {
        // dd($id);
        $image = Image::where('sales_id', $id)->first();
        $sales = sales::find($id);
        // dd($image);


        if (!$image) {
            $filename = Image::where('user_id', $sales->user_id)->where('type', 'contract')->first();
            // dd($filename);
            // ตรวจสอบว่าพบข้อมูลหรือไม่
            if (!$filename) {
                return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
            }
            // dd($image);

            // สร้างเส้นทางไฟล์จาก path ที่บันทึกในฐานข้อมูล
            $filePath = public_path($filename->path);
            // dd($filePath);


            // ตรวจสอบว่าไฟล์มีอยู่จริงในเส้นทางที่กำหนดหรือไม่
            if (file_exists($filePath)) {
                // ส่งไฟล์ให้ผู้ใช้ดาวน์โหลด
                return response()->download($filePath);
            } else {
                return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
            }
        } else {

            if (!$image || empty($image->path)) {
                return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
            }

            // ลบ 'storage/' ออกจาก path เพื่อให้ตรงกับ storage disk 'public'
            $relativePath = str_replace('storage/', '', $image->path);
            // dd($relativePath);

            if (!Storage::disk('public')->exists($relativePath)) {
                return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
            }

            return Storage::disk('public')->download($relativePath);
        }
    }

    public function download_transfer_slip($id)
    {
        $sales = sales::find($id);
        // dd($sales->user_id);
        $image = Image::where('sales_id', $id)->first();
        $images = Image::where('type', 'bill')->where('user_id', $sales->user_id)->first();
        // dd($image);
        // dd($images);

        if ($image !== null) {
            $filename = Image::where('user_id', $sales->user_id)
                ->where('type', 'installment_receipt')
                ->first();
            // dd($filename);
            // ตรวจสอบว่าพบข้อมูลหรือไม่
            if (!$filename) {
                return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
            }

            // สร้างเส้นทางไฟล์จาก path ที่บันทึกในฐานข้อมูล
            $filePath = public_path($filename->path);
            // dd($filePath);


            // ตรวจสอบว่าไฟล์มีอยู่จริงในเส้นทางที่กำหนดหรือไม่
            if (file_exists($filePath)) {
                // ส่งไฟล์ให้ผู้ใช้ดาวน์โหลด
                return response()->download($filePath);
            } else {
                return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
            }
        } else {
            // dd($image);
            if (!$images || empty($images->path)) {
                return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
            }

            // ลบ 'storage/' ออกจาก path เพื่อให้ตรงกับ storage disk 'public'
            $relativePath = str_replace('storage/', '', $images->path);
            // dd($relativePath);

            if (!Storage::disk('public')->exists($relativePath)) {
                return back()->with('error', 'ไม่พบไฟล์ที่ต้องการดาวน์โหลด');
            }

            return Storage::disk('public')->download($relativePath);
        }
    }

    public function booking_car(Request $request, $id)
    {
        $car = Car::find($id);
        $image = Image::where('type', 'qr123')->first();

        if ($request->filled(['downPayment', 'installmentWithVAT', 'NumInstallment'])) {
            $inputDownPayment = $request->input('downPayment');
            $installmentWithVAT = $request->input('installmentWithVAT');
            $downPayment = $car->price - $inputDownPayment;
            $Installment = $request->input('NumInstallment') * 12;
            $price = $car->price;
        } else {
            $inputDownPayment = $request->input('downPayment');
            $installmentWithVAT = $request->input('installmentWithVAT');
            $downPayment = 0;
            $Installment = $request->input('NumInstallment') * 12;
            $price = $car->price;
            // dd($id);
        }

        return view('booking::booking.create', compact('downPayment', 'Installment', 'id', 'car', 'image', 'installmentWithVAT'));
    }


    public function index()
    {
        if (auth()->user()->role_id == 2) {
            $bookings = booking::where('user_id', auth()->user()->id)->get();
        } else {
            $bookings = booking::get();
        }
        return view('booking::index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id = null)
    {
        $car = car::find($id);
        // dd($car);
        $carTypes = Car::select('id', 'type')->get()->unique('type');

        $carBrands = Car::selectRaw('MIN(id) as id, brand')
            ->groupBy('brand')
            ->get();

        // dd($carBrands);
        return view('booking::booking.create', compact('carTypes', 'carBrands', 'id', 'car'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        // dd($id);
        $request->validate([
            'img_bill.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // เฉพาะไฟล์รูปภาพ
        ], [
            'img_bill.*.image' => 'กรุณาเลือกไฟล์รูปภาพ',
            'img_bill.*.mimes' => 'ประเภทไฟล์ที่รองรับ: jpeg, png, jpg, gif',
            'img_bill.*.max' => 'ไฟล์ต้องมีขนาดไม่เกิน 2MB',
        ]);

        // * จำนวนกี่งวด
        $installment_period = $request->input('installment_period');
        // * ราคาเงินดาว
        $downPayment = $request->input('downPayment');
        // ราคาต่องวด
        $installment_price = $request->input('installment_price');
        // dd($installment_price);


        $booking = new booking();
        $booking->car_id = $id;
        $booking->user_id = auth()->user()->id;
        $booking->installment_period = $installment_period;
        $booking->down_payment = $downPayment;
        $booking->installment_price = $installment_price;
        $booking->warn = '1';
        $booking->save();

        $car = car::where('id', $booking->car_id);
        $car->default = null;
        $car->identity = '3';

        if ($request->hasFile('img_bill')) {
            $file = $request->file('img_bill');
            if ($file->isValid() && in_array(strtolower($file->extension()), ['jpeg', 'png', 'jpg', 'gif', 'pdf'])) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = 'images/bill';
                $file->storeAs($path, $filename, 'public');
                $filePath = 'storage/' . $path . '/' . $filename;
                // dd($filename);

                DB::table('images')->insert([
                    'path' => $filePath,
                    'type' => 'bill',
                    'created_at' => now(),
                    'updated_at' => now(),
                    'user_id' => auth()->user()->id,
                ]);
            }
        }

        return redirect()->route('booking.index')->with('success', 'บันทึกเรียบร้อย');
    }

    /**
     * Show the specified resource.
     */
    public function show($id, Request $request)
    {
        //* แจ้งเตือน
        $warn = $request->input('warn');
        $booking = booking::findOrFail($id);
        // dd($booking->down_payment);
        if (auth()->user()->role_id == 1) {
            $booking->warn = 0;
            $booking->save();
        } elseif ($booking->warn == 0) {
            $booking->warn = null;
            $booking->save();
        }
        $booking->save();

        $note = $booking->note;
        $down_payment = $booking->car_r->price - $booking->down_payment;
        // dd($down_payment);
        $sales = sales::where('b_id', $id)->first();
        // dd($sales);
        // แปลง loan_amount และ installment เป็น integer
        $loanAmount = intval(str_replace(',', '', $booking->loan_amount));
        $installment = intval($booking->installment);

        // dd($loanAmount);    

        // ตรวจสอบว่า installment ไม่เป็น 0 และ loan_amount เป็นตัวเลข
        $overdue = 0;
        if ($installment != 0) {
            $overdue = $loanAmount / $installment;
            $overdue = floor($loanAmount / $installment);
        }

        // ดึงภาพที่เกี่ยวข้องกับ user_id และ type เป็น 'bill'
        $image = Image::where('type', 'bill')->where('user_id', $booking->user_id)->first();
        $contract = Image::where('user_id', $booking->user_id)
            ->where('type', 'contract')->first();
        $receipt = Image::where('user_id', $booking->user_id)
            ->where('type', 'receipt')->first();
        // dd($image);

        $guarantor = guarantor::where('b_id', $booking->id)->first();
        // dd($guarantor);

        // ส่งข้อมูลไปยัง view
        return view('booking::booking.show', compact('contract', 'receipt', 'guarantor', 'booking', 'image', 'overdue', 'sales', 'down_payment', 'note'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $booking = Booking::find($id);
        // dd($booking);
        return view('booking::booking.edit', compact('booking'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validate ฟอร์ม
        $validator = Validator::make($request->all(), [
            'contract' => 'nullable|mimes:jpeg,png,jpg,gif,svg,pdf|max:2048',
            'status' => 'required',
            'receipt' => 'nullable|mimes:jpeg,png,jpg,gif,svg,pdf|max:2048',
        ], [
            'required' => 'กรุณาเลือกสถานะ',
            'contract.mimes' => 'กรุณาเลือกไฟล์รูปหรือ PDF เท่านั้น',
            'contract.max' => 'ขนาดไฟล์ไม่เกิน 2MB',
            'receipt.mimes' => 'กรุณาเลือกไฟล์รูปหรือ PDF เท่านั้น',
            'receipt.max' => 'ขนาดไฟล์ไม่เกิน 2MB',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        // $price = $request->input('price');

        $booking = Booking::findOrFail($id);
        DB::transaction(function () use ($request, $booking) {
            // dd($booking->price);
            $booking->price = $booking->price;
            $booking->status = $request->input('status');
            $booking->note = $request->input('note');
            $booking->save();

            $filePath = null;

            // ตรวจสอบการอัปโหลดไฟล์
            if ($request->hasFile('contract')) {
                $file = $request->file('contract');

                if ($file->isValid() && in_array(strtolower($file->extension()), ['jpeg', 'png', 'jpg', 'gif', 'pdf'])) {
                    $filename = Str::uuid() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $file->getClientOriginalName());
                    // dd($filename);

                    if (auth()->user()->role_id == 2) {
                        $path = 'images/bill';
                    } else {
                        $path = 'images/contract';
                    }
                    $file->storeAs($path, $filename, 'public');
                    $filePath = 'storage/' . $path . '/' . $filename;

                    if (auth()->user()->role_id == 2) {
                        DB::table('images')->insert([
                            'path' => $filePath,
                            'type' => 'bill',
                            // 'sales_id' => 'bill',
                            'user_id' => $booking->user_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        // dd($filePath);
                        DB::table('images')->insert([
                            'path' => $filePath,
                            'type' => 'contract',
                            // 'sales_id' => 'bill',
                            'user_id' => $booking->user_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            } elseif ($request->hasFile('receipt')) {
                $file = $request->file('receipt');

                if ($file->isValid() && in_array(strtolower($file->extension()), ['jpeg', 'png', 'jpg', 'gif', 'pdf'])) {
                    $filename = Str::uuid() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '_', $file->getClientOriginalName());
                    // dd($filename);

                    if (auth()->user()->role_id == 2) {
                        $path = 'images/bill';
                    } else {
                        $path = 'images/receipt';
                    }
                    $file->storeAs($path, $filename, 'public');
                    $filePath = 'storage/' . $path . '/' . $filename;

                    if (auth()->user()->role_id == 2) {
                        DB::table('images')->insert([
                            'path' => $filePath,
                            'type' => 'bill',
                            // 'sales_id' => 'bill',
                            'user_id' => $booking->user_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        // dd($filePath);
                        DB::table('images')->insert([
                            'path' => $filePath,
                            'type' => 'receipt',
                            // 'sales_id' => 'bill',
                            'user_id' => $booking->user_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                if ($request->input('status') == 'completed') {
                    $totalPrice = floatval($booking->price);
                    $installment_period = $request->input('installment_period');
                    // dd($installment_period);
                    $today = Carbon::now();
                    $startNextMonth = $today->copy()->addMonthNoOverflow()->setDay(15);

                    for ($i = 0; $i < $installment_period; $i++) {
                        $sale = new Sales();
                        $sale->b_id = $booking->id;
                        $sale->user_id = $booking->user_id;

                        if ($i == 0) {
                            // งวดแรก: วันนี้
                            $sale->price = $totalPrice;
                            $sale->warn = '1';
                            $sale->date = $today->format('Y-m-d');
                            $sale->status = 'enable';
                        } else {
                            // งวดถัดไป: วันที่ 15 ของเดือนที่เพิ่มขึ้น
                            $installmentDate = $startNextMonth->copy()->addMonthsNoOverflow($i - 1)->setDay(15);
                            $sale->price = 0;
                            $sale->date = $installmentDate->format('Y-m-d');
                            $sale->status = 'pending'; // Add this line
                            // $sale->warn = '2'; // Uncomment if needed
                        }
                        // dd($request->input('status'));

                        try {
                            $sale->save();
                        } catch (\Exception $e) {
                            // Log the error or handle it appropriately
                            \Log::error('Failed to save sale: ' . $e->getMessage());
                            // You might want to rollback or return an error response
                        }
                    }

                    // อัปเดตสถานะรถยนต์
                    $car = Car::find($booking->car_id);
                    if ($car) {
                        $car->status = 'pending';
                        $car->save();
                    }
                }
            }
        });
        return redirect()->route('booking.index')->with('success', 'บันทึกเรียบร้อย');
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy($id)
    // {
    //     $booking = Booking::find($id);
    //     // dd($booking);
    //     $booking->delete();
    //     return redirect()->route('booking.index')->with('error', 'ลบข้อมูลเรียบร้อย');
    // }
}
