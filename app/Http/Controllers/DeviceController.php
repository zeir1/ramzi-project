<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;

class DeviceController extends Controller
{
    // لوحة الإدارة
 public function index(Request $request)
{
    $search = $request->search;

    $devices = Device::query()

        ->when($search, function ($query) use ($search) {

            $query->where('ticket_number', 'like', "%{$search}%")

                  ->orWhere('customer_name', 'like', "%{$search}%");

        })

        ->latest()

        ->get();

    return view('admin.devices', compact('devices'));
}
    // حفظ جهاز
    public function store(Request $request)
    {
        $request->validate([
            'ticket_number' => 'required|unique:devices',
            'customer_name' => 'required',
            'phone' => 'required',
            'device_name' => 'required',
            'problem' => 'required',
            'receive_date' => 'required|date',
        ]);

        Device::create([
            'ticket_number' => $request->ticket_number,
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'device_name' => $request->device_name,
            'problem' => $request->problem,
            'cost' => $request->cost,
            'status' => $request->status,
            'receive_date' => $request->receive_date,
        ]);

        return redirect()->back()->with('success', 'تم إضافة الجهاز بنجاح');
    }

    // البحث عن جهاز
    public function search(Request $request)
    {





    
        $device = Device::where(
            'ticket_number',
            $request->ticket_number
        )->first();

        // إذا غير موجود
        if (!$device) {

            return response()->json([
                'success' => false,
                'message' => 'هذا الرقم غير موجود بالنظام'
            ]);
        }

        // إذا موجود
        return response()->json([
            'success' => true,
            'customer_name' => $device->customer_name,
            'device_name' => $device->device_name,
            'problem' => $device->problem,
            'status' => $device->status,
            'cost' => $device->cost,
            'phone' => $device->phone,
            'receive_date' => $device->receive_date,
        ]);


    }

// صفحة التعديل
public function edit($id)
{
    $device = Device::findOrFail($id);

    return view('admin.edit-device', compact('device'));
}


// حفظ التعديل
public function update(Request $request, $id)
{
    $device = Device::findOrFail($id);

    $device->update([
        'customer_name' => $request->customer_name,
        'phone' => $request->phone,
        'device_name' => $request->device_name,
        'problem' => $request->problem,
        'cost' => $request->cost,
        'status' => $request->status,
        'receive_date' => $request->receive_date,
    ]);

    return redirect('/admin/devices')
        ->with('success', 'تم تعديل الجهاز');
}


// حذف الجهاز
public function destroy($id)
{
    $device = Device::findOrFail($id);

    $device->delete();

    return redirect()->back()
        ->with('success', 'تم حذف الجهاز');
}
}