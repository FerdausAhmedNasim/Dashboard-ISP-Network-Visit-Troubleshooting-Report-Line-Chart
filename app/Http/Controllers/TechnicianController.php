<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Technician;
use App\Mail\TechnicianMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = Technician::paginate(50); // প্রতি পেজে 25টি রেকর্ড
        return view('technicians.index', compact('technicians'));
    }


    public function create()
    {
        return view('technicians.create');
    }

    public function store(Request $request)
    {
        Technician::create($request->all());
        return redirect()->route('technicians.index')->with('success', 'Technician added successfully!');
    }

    public function show(Technician $technician)
    {
        return view('technicians.show', compact('technician'));
    }

    public function edit(Technician $technician)
    {
        return view('technicians.edit', compact('technician'));
    }

    public function update(Request $request, Technician $technician)
    {
        $technician->update($request->all());
        return redirect()->route('technicians.index')->with('success', 'Technician updated successfully!');
    }

    public function destroy(Technician $technician)
    {
        $technician->delete();
        return redirect()->route('technicians.index')->with('success', 'Technician deleted successfully!');
    }

    // public function sendMail($id)
    // {
    //     try {
    //         // ✅ Technician তথ্য বের করা
    //         $technician = Technician::find($id);

    //         if (!$technician) {
    //             return response()->json(['error' => 'Technician not found!'], 404);
    //         }

    //         // ✅ মেইল পাঠানো (demo content)
    //         Mail::raw("Dear {$technician->technician_name}, your status has been updated successfully.", function ($message) use ($technician) {
    //             $message->to($technician->email)
    //                 ->subject('Status Update Notification');
    //         });

    //         // ✅ সফল বার্তা রিটার্ন
    //         return response()->json(['success' => 'Mail sent successfully to ' . $technician->technician_name . '!']);
    //     } catch (\Exception $e) {
    //         // ❌ ব্যর্থ হলে এরর রিটার্ন
    //         return response()->json(['error' => 'Mail sending failed: ' . $e->getMessage()], 500);
    //     }
    // }
}
