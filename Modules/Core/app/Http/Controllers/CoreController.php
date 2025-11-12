<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\RentACar\Models\car;
use Modules\Booking\Models\Booking;
use Modules\RentACar\Models\Image;
use Illuminate\Support\Facades\Storage;

class CoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $searchs = Car::select('type')->distinct()->get();

        $imagesWithoutCarId = Image::whereNull('car_id')
            ->whereNull('type')
            ->whereNull('user_id')
            ->get();
        // dd($searchs);

        $cars_5 = Car::with(['images' => fn($q) => $q->orderBy('created_at')->take(1)])
            ->where('default', 1)->where('identity', 5)
            ->paginate(3, ['*'], 'cars5_page');

        $cars_2 = Car::with(['images' => fn($q) => $q->orderBy('created_at')->take(1)])
            ->where('default', 1)->where('identity', 2)
            ->paginate(3, ['*'], 'cars2_page');

        $cars_1 = Car::with(['images' => fn($q) => $q->orderBy('created_at')->take(1)])
            ->where('default', 1)->where('identity', 1)
            ->paginate(3, ['*'], 'cars1_page');

        $cars_4 = Car::with(['images' => fn($q) => $q->orderBy('created_at')->take(1)])
            ->where('default', 1)->where('identity', 4)
            ->paginate(3, ['*'], 'cars4_page');

        return view('core::index', compact('imagesWithoutCarId', 'searchs', 'cars_5', 'cars_2', 'cars_1', 'cars_4'));
    }



    public function type_car(Request $request)
    {
        $type = $request->input('type');
        // dd($type);   
        session(['selected_type' => $type]);
        $searchs = Car::select('type')->distinct()->get();
        // ดึงข้อมูลรถพร้อมกับภาพที่สัมพันธ์กัน
        if ($request) {
            // dd($request);
            $cars_5 = Car::with([
                'images' => function ($query) {
                    $query->orderBy('created_at', 'asc') // จัดเรียงรูปตามวันที่จากน้อยไปหามาก
                        ->take(1); // เลือกรูปแค่ 1 รูปที่มีวันที่น้อยที่สุด
                }
            ])->where('type', $type)
                ->where('default', 1)
                ->where('identity', 5)
                ->paginate(9);
            // dd($cars_5);
            $cars_4 = Car::with([
                'images' => function ($query) {
                    $query->orderBy('created_at', 'asc') // จัดเรียงรูปตามวันที่จากน้อยไปหามาก
                        ->take(1); // เลือกรูปแค่ 1 รูปที่มีวันที่น้อยที่สุด
                }
            ])->where('type', $type)
                ->where('default', 1)
                ->where('identity', 4)
                ->paginate(9);

            // dd($cars_4);
            $cars_2 = Car::with([
                'images' => function ($query) {
                    $query->orderBy('created_at', 'asc') // จัดเรียงรูปตามวันที่จากน้อยไปหามาก
                        ->take(1); // เลือกรูปแค่ 1 รูปที่มีวันที่น้อยที่สุด
                }
            ])->where('type', $type)
                ->where('default', 1)
                ->where('identity', 2)
                ->paginate(9);
            $cars_1 = Car::with([
                'images' => function ($query) {
                    $query->orderBy('created_at', 'asc') // จัดเรียงรูปตามวันที่จากน้อยไปหามาก
                        ->take(1); // เลือกรูปแค่ 1 รูปที่มีวันที่น้อยที่สุด
                }
            ])->where('type', $type)
                ->where('default', 1)
                ->where('identity', 1)
                ->paginate(9);
        }
        $allImages = Image::all();

        $imagesWithoutCarId = Image::whereNull('car_id')->whereNull('type')->whereNull('user_id')->get();

        // ส่งข้อมูลไปยัง View เพื่อแสดงผล
        return view('core::index', compact('cars_4', 'cars_5', 'cars_2', 'cars_1', 'type', 'imagesWithoutCarId', 'searchs'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('core::create');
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
        return view('core::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id = NUll)
    {
        return view('core::core.edit', compact('id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update_QR(Request $request)
    {
        if ($request->hasFile('img_qr')) {
            $file = $request->file('img_qr');

            $qr_code = 'qr';
            // ตั้งชื่อไฟล์ใหม่เพื่อไม่ให้ซ้ำ
            $filename = time() . '-' . $file->getClientOriginalName();
            // dd($filename);   
            $destinationPath = 'images/qr';

            // อัปโหลดไฟล์ไปยังที่เก็บ
            $file->storeAs($destinationPath, $filename, 'public');

            // สร้าง path ของไฟล์
            $filePath = 'storage/images/qr/' . $filename;

            // สร้างข้อมูลในฐานข้อมูล
            Image::create([
                'path' => $filePath,
                'type' => $qr_code, // คุณอาจจะต้องปรับให้เหมาะสมตามข้อมูลของคุณ
            ]);

            // ส่งผู้ใช้กลับไปยังหน้าก่อนพร้อมข้อความสำเร็จ
            return redirect()->route('booking.show')->with('success', 'เพิ่มสรีปรับเงินแล้ว');
        }
    }

    public function update(Request $request)
    {
        // dd($request);
        // ตรวจสอบว่ามีการอัปโหลดไฟล์หรือไม่
        if ($request->hasFile('img')) {
            $files = $request->file('img'); // เข้าถึงไฟล์ที่อัปโหลด

            // วนลูปผ่านไฟล์ทั้งหมด
            foreach ($files as $file) {
                // สร้างชื่อไฟล์และเส้นทางจัดเก็บ
                $filename = time() . '_' . $file->getClientOriginalName();
                $destinationPath = 'images/home';

                // อัปโหลดไฟล์ไปยังที่เก็บ
                $file->storeAs($destinationPath, $filename, 'public');

                // สร้างเส้นทางไฟล์ที่บันทึกในฐานข้อมูล
                $filePath = 'storage/images/home/' . $filename;

                // บันทึกข้อมูล path ของรูปลงในตาราง images
                Image::create(['path' => $filePath]);
            }

            // รีไดเรคหลังจากบันทึกไฟล์
            return redirect()->route('core.index')->with('success', 'บันทึกเรียบร้อย');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // dd($id);
        // ค้นหาภาพจาก ID ที่ต้องการลบ
        $image = Image::findOrFail($id);

        // ลบไฟล์ภาพจาก storage (เช่น public/images/)
        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        // ลบข้อมูลภาพจากฐานข้อมูล
        $image->delete();

        // ส่งกลับไปยังหน้าเดิมพร้อมข้อความสำเร็จ
        return redirect()->back()->with('success', 'ลบภาพเรียบร้อยแล้ว');
    }

    public function destroy_bill($id)
    {
        // dd($id);
        $image = Image::findOrFail($id);
        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();
        return redirect()->back()->with('success', 'ลบภาพเรียบร้อยแล้ว');
    }
}
