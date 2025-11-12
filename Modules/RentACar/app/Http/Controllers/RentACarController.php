<?php

namespace Modules\RentACar\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\RentACar\Models\car;
use Modules\User\Models\basket;
use Modules\RentACar\Models\Image;
use Illuminate\Support\Facades\Storage;
use DB;

class RentACarController extends Controller
{

    /**
     * Display a listing of the resource.
     */

    public function basket($id, Request $request)
    {
        $cars = basket::where('user_id', auth()->user()->id)->get();
        if ($cars->isEmpty()) {
            return redirect()->route('rentacar.basket');
        }

        return view('rentacar::rentacar.basket', compact('cars'));
    }

    public function basket_set($id, Request $request)
    {
        // ค้นหารถจาก ID
        $car = Car::find($id);

        if (!$car) {
            return redirect()->back()->withErrors(['ไม่พบรถที่ระบุ']);
        }

        // ค้นหาตะกร้าปัจจุบันของผู้ใช้
        $basket = Basket::where('user_id', auth()->user()->id)->where('car_id', $car->id)->first();
        // dd($basket->car_id);

        if ($basket) {
            // ถ้ามีรถในตะกร้าแล้ว (ต้องการลบ)
            $basket->delete();
            $message = 'ลบรายการตะกร้าสินค้าเสร็จสิ้น';
        } else {
            // ถ้ายังไม่มีรถในตะกร้า (ต้องการเพิ่ม)
            $basket = new Basket;
            $basket->user_id = auth()->user()->id;
            $basket->car_id = $car->id;
            $basket->save();
            $message = 'เพิ่มในตะกร้าสินค้าเสร็จสิ้น';
        }

        // ดึงรถทั้งหมดในตะกร้าปัจจุบันมาแสดง
        $cars = Basket::where('user_id', auth()->user()->id)->get();

        // ส่งข้อมูลไปยัง view พร้อมข้อความสำเร็จ
        return view('rentacar::rentacar.basket', compact('cars', 'basket'))->with('success', $message);
    }



    public function favorite($id)
    {
        $cars = Car::where('default_user', auth()->user()->id)->get();
        // dd($car);
        return view('rentacar::rentacar.favorite', compact('cars'));
    }

    public function set_default($id, Request $request)
    {
        $car = Car::findOrFail($id);
        // dd($request->input('identity'));
        if (auth()->user()->role_id == 1) {
            if ($request->has('identity')) {
                $car->identity = $request->input('identity');
                $message = 'ตั้งค่าสถานะรถสำเร็จ';
            } elseif ($request->has('default')) {
                $car->default = $request->input('default');
                $message = 'ตั้งค่ารถให้แสดงที่หน้าแรกสำเร็จ';
            } else {
                $message = 'ไม่มีการเปลี่ยนแปลงข้อมูล';
            }
        } else {
            // dd($car);
            $car->default_user = $car->default_user != auth()->user()->id ? auth()->user()->id : null;
            $message = $car->default_user ? 'เพิ่มรายการที่ชอบเสร็จสิ้น' : 'ยกเลิกรายการที่ชอบเสร็จสิ้น';
        }

        $car->save();

        return redirect()->back()->with('success', $message);
    }

    public function index(Request $request)
    {
        // dd($request);
        // * ค้นหา keyword
        $search = $request->input('search');
        // ใช้ paginate ก่อนและยังคงทำ eager loading ของ images
        $cars = Car::with([
            'images' => function ($query) {
                $query->orderBy('created_at', 'asc') // เรียงลำดับภาพตามวันที่จากเก่าสุดไปใหม่สุด
                    ->take(1); // ดึงแค่รูปแรกของแต่ละ Car
            }
        ])
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('brand', 'LIKE', '%' . $search . '%')
                        ->orWhere('model', 'LIKE', '%' . $search . '%')
                        ->orWhere('text_car', 'LIKE', '%' . $search . '%');
                }
            });

        // * ค้นหาโดยใช้ toon

        $brands = Car::select('brand')->distinct()->get();
        // dd($brands);

        if ($brands->isNotEmpty()) {
            // กำหนดค่าเริ่มต้นของ brand จาก request หรือใช้ brand แรกในฐานข้อมูล
            // $brand = $request->input('brand') ?? $brands->first()->brand;

            // กรอง model ตาม brand
            // $models = Car::where('brand', $brand)->select('model')->distinct()->get();
            $models = Car::select('model')->distinct()->get();
            // $types = Car::where('brand', $brand)->select('type')->distinct()->get();
            $types = Car::select('type')->distinct()->get();
            // $colors = Car::where('brand', $brand)->select('color')->distinct()->get();
            $colors = Car::select('color')->distinct()->get();
            // $gears = Car::where('brand', $brand)->select('gear')->distinct()->get();
            $gears = Car::select('gear')->distinct()->get();
            // $fuels = Car::where('brand', $brand)->select('fuel')->distinct()->get();
            $fuels = Car::select('fuel')->distinct()->get();
            // $doors = Car::where('brand', $brand)->select('door')->distinct()->get();
            $doors = Car::select('door')->distinct()->get();
            // dd($models);
            // $miles = Car::where('brand', $brand)->select('mile')->distinct()->get();
            $miles = Car::select('mile')->distinct()->get();

            $identity = Car::select('identity')->distinct()->get();
            // dd($identity);
        } else {
            // กรณีไม่มีข้อมูลในฐานข้อมูล
            $brand = null;
            $models = collect(); // ค่าว่าง
            $types = collect();
            $colors = collect();
            $gears = collect();
            $fuels = collect();
            $doors = collect();
            $miles = collect();
            $identity = collect();
        }

        // Apply filters to the query
        $cars->when($request->filled('min_price'), function ($query) use ($request) {
            return $query->where('price', '>=', $request->input('min_price', 0));
        });

        $cars->when($request->filled('max_price'), function ($query) use ($request) {
            return $query->where('price', '<=', $request->input('max_price', 99999999));
        });
        // dd($cars);

        $cars->when($request->filled('min_year'), function ($query) use ($request) {
            return $query->where('year', '>=', $request->input('min_year', 0));
        });

        $cars->when($request->filled('max_year'), function ($query) use ($request) {
            return $query->where('year', '<=', $request->input('max_year', 99999999));
        });

        if ($request->filled('brand')) {
            $cars->where('brand', $request->input('brand'));
        }

        if ($request->filled('model')) {
            $cars->where('model', $request->input('model'));
        }

        if ($request->filled('type')) {
            $cars->where('type', $request->input('type'));
        }

        if ($request->filled('color')) {
            $cars->where('color', $request->input('color'));
        }

        if ($request->filled('gear')) {
            $cars->where('gear', $request->input('gear'));
        }

        if ($request->filled('fuel')) {
            $cars->where('fuel', $request->input('fuel'));
        }

        if ($request->filled('door')) {
            $cars->where('door', $request->input('door'));
        }

        if ($request->filled('mile')) {
            $cars->where('mile', '<=', $request->input('mile'));
        }

        if ($request->filled('identity')) {
            $cars->where('identity', $request->input('identity'));
        }
        // Paginate the final query
        $cars = $cars->paginate(6);
        // dd($cars);

        // Pass variables to the view
        return view('rentacar::index', compact('cars', 'brands', 'models', 'types', 'colors', 'gears', 'fuels', 'doors', 'miles'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view(view: 'rentacar::rentacar.created');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|max:255',
            'type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'mile' => 'required|numeric|min:0',
            'fuel' => 'required|string|max:255',
            'engine' => 'required|string|max:255',
            'cylinder' => 'required|integer|min:1',
            'system' => 'required|string|max:255',
            'gear' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'door' => 'required|integer|min:1',
            'year' => 'required|integer|digits:4|between:1886,' . date('Y'),
            'sales' => 'required|max:255',
            'img.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'text_car' => 'required|string|'
        ], [
            'brand.required' => 'กรุณากรอกยี่ห้อรถ',
            'brand.string' => 'ยี่ห้อรถต้องเป็นข้อความ',
            'brand.max' => 'ยี่ห้อรถต้องไม่เกิน :max ตัวอักษร',

            'model.required' => 'กรุณากรอกแบบรถ',
            'model.string' => 'แบบรถต้องเป็นข้อความ',
            'model.max' => 'แบบรถต้องไม่เกิน :max ตัวอักษร',

            'type.required' => 'กรุณากรอกประเภท',
            'type.string' => 'ประเภทต้องเป็นข้อความ',
            'type.max' => 'ประเภทต้องไม่เกิน :max ตัวอักษร',

            'price.required' => 'กรุณากรอกราคา',
            'price.numeric' => 'กรอกเฉพาะตัวเลข',
            'price.min' => 'ราคาต้องไม่น้อยกว่า :min',

            'mile.required' => 'กรุณากรอกจำนวนไมล์',
            'mile.numeric' => 'กรอกได้แค่ตัวเลข',
            'mile.min' => 'จำนวนไมล์ต้องไม่น้อยกว่า :min',

            'fuel.required' => 'กรุณากรอกประเภทน้ำมัน',
            'fuel.string' => 'ประเภทน้ำมันต้องเป็นข้อความ',
            'fuel.max' => 'ประเภทน้ำมันต้องไม่เกิน :max ตัวอักษร',

            'engine.required' => 'กรุณากรอกข้อมูลเครื่องยนต์',
            'engine.string' => 'ข้อมูลเครื่องยนต์ต้องเป็นข้อความ',
            'engine.max' => 'ข้อมูลเครื่องยนต์ต้องไม่เกิน :max ตัวอักษร',

            'cylinder.required' => 'กรุณากรอกจำนวนกระบอกสูบ',
            'cylinder.integer' => 'จำนวนกระบอกสูบต้องเป็นจำนวนเต็ม',
            'cylinder.min' => 'จำนวนกระบอกสูบต้องไม่น้อยกว่า :min',

            'system.required' => 'กรุณากรอกระบบ',
            'system.string' => 'ระบบต้องเป็นข้อความ',
            'system.max' => 'ระบบต้องไม่เกิน :max ตัวอักษร',

            'gear.required' => 'กรุณากรอกข้อมูลเกียร์',
            'gear.string' => 'ข้อมูลเกียร์ต้องเป็นข้อความ',
            'gear.max' => 'ข้อมูลเกียร์ต้องไม่เกิน :max ตัวอักษร',

            'color.required' => 'กรุณากรอกสีรถ',
            'color.string' => 'สีรถต้องเป็นข้อความ',
            'color.max' => 'สีรถต้องไม่เกิน :max ตัวอักษร',

            'door.required' => 'กรุณากรอกจำนวนประตู',
            'door.integer' => 'จำนวนประตูต้องเป็นจำนวนเต็ม',
            'door.min' => 'จำนวนประตูต้องไม่น้อยกว่า :min',

            'year.required' => 'กรุณากรอกปี',
            'year.integer' => 'ปีต้องเป็นจำนวนเต็ม',
            'year.digits' => 'ปีต้องมี 4 หลัก',
            'year.between' => 'ปีต้องอยู่ระหว่าง 1886 ถึง ' . date('Y'),

            'sales.required' => 'กรุณากรอกข้อมูลการขาย',
            'sales.string' => 'ข้อมูลการขายต้องเป็นข้อความ',
            'sales.max' => 'ข้อมูลการขายต้องไม่เกิน :max ตัวอักษร',

            'img.*.required' => 'กรุณาแนบรูปภาพ',
            'img.*.image' => 'ไฟล์ต้องเป็นรูปภาพ',
            'img.*.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: :values',
            'img.*.max' => 'ขนาดรูปภาพต้องไม่เกิน :max กิโลไบต์',

            'text_car.required' => 'กรุณากรอกรเลขทะเบียนรถ',
        ]);
        try {
            DB::beginTransaction();

            // ข้อมูลทั่วไปของรถ
            $car = new car();
            $car->brand = $request->input('brand');
            $car->model = $request->input('model');
            $car->type = $request->input('type');
            $car->price = $request->input('price');
            $car->mile = $request->input('mile');
            $car->fuel = $request->input('fuel');
            $car->engine = $request->input('engine');
            $car->cylinder = $request->input('cylinder');
            $car->system = $request->input('system');
            $car->gear = $request->input('gear');
            $car->color = $request->input('color');
            $car->door = $request->input('door');
            $car->year = $request->input('year');
            $car->province = $request->input('province');
            $car->owner = $request->input('owner');
            $car->mark = $request->input('mark');
            $car->chassis_num = $request->input('chassis_num');
            $car->sales = implode(',', $request->input('sales', []));
            $car->text_car = $request->input('text_car');

            // $car->img = $request->input('img'); // คอมเมนต์หรือเอาบรรทัดนี้ออก
            $car->save();

            // การอัพโหลดหลายรูปภาพ
            if ($request->hasFile('img')) {
                // dd($request);
                foreach ($request->file('img') as $file) {
                    // สร้างชื่อไฟล์และเส้นทางจัดเก็บ
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $destinationPath = 'images/rentacar';
                    $file->storeAs($destinationPath, $filename, 'public');
                    $filePath = 'storage/images/rentacar/' . $filename;

                    // บันทึกข้อมูล path ของรูปในตาราง images
                    $car->images()->create(['path' => $filePath]);
                }
            }
            DB::commit();

            return redirect()->route('rentacar.index')->with('success', 'บันทึกข้อมูลรถแล้ว');
        } catch (\Throwable $th) {
            // dd($th);
            DB::rollBack();
            return back()->with('error', 'ไม่สามารถบันทึกข้อมูล');
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        if (auth()->check()) {
            $car = car::find($id);
            $basket = basket::where('user_id', auth()->user()->id)
                ->where('car_id', $id)
                ->first();
            return view('rentacar::rentacar.show', compact('basket','car'));
        } else {
            $car = car::find($id);
        }
        return view('rentacar::rentacar.show', compact('car'));
        // dd($car);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // dd($id);
        $car = car::find($id);
        return view('rentacar::rentacar.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($id);
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'mile' => 'required|numeric|min:0',
            'fuel' => 'required|string|max:255',
            'engine' => 'required|string|max:255',
            'cylinder' => 'required|integer|min:1',
            'system' => 'required|string|max:255',
            'gear' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'door' => 'required|integer|min:1',
            'year' => 'required|integer|digits:4|between:1886,' . date('Y'),
            'sales' => 'required|max:255',
            'img.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'text_car' => 'required|string|'
        ], [
            'brand.required' => 'กรุณากรอกยี่ห้อรถ',
            'brand.string' => 'ยี่ห้อรถต้องเป็นข้อความ',
            'brand.max' => 'ยี่ห้อรถต้องไม่เกิน :max ตัวอักษร',

            'model.required' => 'กรุณากรอกแบบรถ',
            'model.string' => 'แบบรถต้องเป็นข้อความ',
            'model.max' => 'แบบรถต้องไม่เกิน :max ตัวอักษร',

            'type.required' => 'กรุณากรอกประเภท',
            'type.string' => 'ประเภทต้องเป็นข้อความ',
            'type.max' => 'ประเภทต้องไม่เกิน :max ตัวอักษร',

            'price.required' => 'กรุณากรอกราคา',
            'price.numeric' => 'กรอกเฉพาะตัวเลข',
            'price.min' => 'ราคาต้องไม่น้อยกว่า :min',

            'mile.required' => 'กรุณากรอกจำนวนไมล์',
            'mile.numeric' => 'กรอกได้แค่ตัวเลข',
            'mile.min' => 'จำนวนไมล์ต้องไม่น้อยกว่า :min',

            'fuel.required' => 'กรุณากรอกประเภทน้ำมัน',
            'fuel.string' => 'ประเภทน้ำมันต้องเป็นข้อความ',
            'fuel.max' => 'ประเภทน้ำมันต้องไม่เกิน :max ตัวอักษร',

            'engine.required' => 'กรุณากรอกข้อมูลเครื่องยนต์',
            'engine.string' => 'ข้อมูลเครื่องยนต์ต้องเป็นข้อความ',
            'engine.max' => 'ข้อมูลเครื่องยนต์ต้องไม่เกิน :max ตัวอักษร',

            'cylinder.required' => 'กรุณากรอกจำนวนกระบอกสูบ',
            'cylinder.integer' => 'จำนวนกระบอกสูบต้องเป็นจำนวนเต็ม',
            'cylinder.min' => 'จำนวนกระบอกสูบต้องไม่น้อยกว่า :min',

            'system.required' => 'กรุณากรอกระบบ',
            'system.string' => 'ระบบต้องเป็นข้อความ',
            'system.max' => 'ระบบต้องไม่เกิน :max ตัวอักษร',

            'gear.required' => 'กรุณากรอกข้อมูลเกียร์',
            'gear.string' => 'ข้อมูลเกียร์ต้องเป็นข้อความ',
            'gear.max' => 'ข้อมูลเกียร์ต้องไม่เกิน :max ตัวอักษร',

            'color.required' => 'กรุณากรอกสีรถ',
            'color.string' => 'สีรถต้องเป็นข้อความ',
            'color.max' => 'สีรถต้องไม่เกิน :max ตัวอักษร',

            'door.required' => 'กรุณากรอกจำนวนประตู',
            'door.integer' => 'จำนวนประตูต้องเป็นจำนวนเต็ม',
            'door.min' => 'จำนวนประตูต้องไม่น้อยกว่า :min',

            'year.required' => 'กรุณากรอกปี',
            'year.integer' => 'ปีต้องเป็นจำนวนเต็ม',
            'year.digits' => 'ปีต้องมี 4 หลัก',
            'year.between' => 'ปีต้องอยู่ระหว่าง 1886 ถึง ' . date('Y'),

            'sales.required' => 'กรุณากรอกข้อมูลการขาย',
            'sales.string' => 'ข้อมูลการขายต้องเป็นข้อความ',
            'sales.max' => 'ข้อมูลการขายต้องไม่เกิน :max ตัวอักษร',

            'img.*.required' => 'กรุณาแนบรูปภาพ',
            'img.*.image' => 'ไฟล์ต้องเป็นรูปภาพ',
            'img.*.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท: :values',
            'img.*.max' => 'ขนาดรูปภาพต้องไม่เกิน :max กิโลไบต์',

            'text_car.required' => 'กรุณากรอกรเลขทะเบียนรถ',
        ]);

        try {
            DB::beginTransaction();

            // ข้อมูลทั่วไปของรถ
            $car = car::find($id);
            $car->brand = $request->input('brand');
            $car->model = $request->input('model');
            $car->type = $request->input('type');
            $car->price = $request->input('price');
            $car->mile = $request->input('mile');
            $car->fuel = $request->input('fuel');
            $car->engine = $request->input('engine');
            $car->cylinder = $request->input('cylinder');
            $car->system = $request->input('system');
            $car->gear = $request->input('gear');
            $car->color = $request->input('color');
            $car->door = $request->input('door');
            $car->year = $request->input('year');
            $car->province = $request->input('province');
            $car->owner = $request->input('owner');
            $car->mark = $request->input('mark');
            $car->chassis_num = $request->input('chassis_num');
            $car->sales = implode(',', $request->input('sales', []));
            $car->text_car = $request->input('text_car');
            $car->save();

            // การอัพโหลดหลายรูปภาพ
            if ($request->hasFile('img')) {
                // dd($request);
                foreach ($request->file('img') as $file) {
                    // สร้างชื่อไฟล์และเส้นทางจัดเก็บ
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $destinationPath = 'images/rentacar';
                    $file->storeAs($destinationPath, $filename, 'public');
                    $filePath = 'storage/images/rentacar/' . $filename;

                    // บันทึกข้อมูล path ของรูปในตาราง images
                    $car->images()->create(['path' => $filePath]);
                }
            }

            DB::commit();
            return redirect()->route('rentacar.index')->with('success', 'บันทึกข้อมูลรถแล้ว');
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return back()->with('error', 'ไม่สามารถบันทึกข้อมูล');
        }
    }

    // public function destroy_booking($id) {
    //     $booking = booking::find($id);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // dd($id);
        $car = Car::find($id);
        $images = Image::where('car_id', $id)->get();

        foreach ($images as $image) {
            // ตัด 'storage/' ออกจาก path
            $filePath = str_replace('storage/', '', $image->path);

            // dd($filePath);
            Storage::disk('public')->delete($filePath);

            // ลบข้อมูลของรูปจากฐานข้อมูล
            $image->delete();
        }

        // ลบข้อมูลรถจากฐานข้อมูล
        $car->delete();

        return back()->with('success', 'ลบข้อมูลรถเรียบร้อย');
    }


    public function destroyimgcar($id)
    {
        // dd($id);
        $image = Image::findOrfail($id);
        // $images = Image::findOrfail($id);

        if (file_exists(public_path($image->path))) {
            unlink(public_path($image->path));
        }

        $image->delete();
        return back()->with('success', 'ลบรูปภาพเรียบร้อยแล้ว');
    }
}
