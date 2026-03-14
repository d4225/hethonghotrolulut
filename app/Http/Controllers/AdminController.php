<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RescueRequest;
use App\Models\DangerZone;
use App\Models\User;
class AdminController extends Controller
{

    // hiển thị các yêu cầu chưa duyệt
    public function rescueRequests()
    {
        $requests = RescueRequest::where('status', 'pending')
            ->with('user')
            ->get();

        return view('admin.rescue_requests', compact('requests'));
    }

    // admin duyệt yêu cầu
    public function approve(Request $request, $id)
    {
        $rescue = RescueRequest::findOrFail($id);

        $rescue->status = 'approved';   // đổi từ approved=true
        $rescue->severity = $request->severity;

        $rescue->save();

        return redirect()->back()->with('success', 'Đã duyệt yêu cầu');
    }
    public function dangerMap()
    {
        return view('admin.danger_map');
    }
    public function saveDangerZone(Request $request)
    {

        DangerZone::create([

            'name' => $request->name,
            'coordinates' => json_encode($request->coordinates)

        ]);

        return response()->json([
            'message' => 'Đã lưu vùng nguy hiểm'
        ]);
    }
    public function rescueMapData()
    {
        return RescueRequest::with('user')
            ->where('status', 'approved')
            ->get();
    }
    public function citizens()
    {
        $citizens = User::where('role', 'citizen')->get();

        return view('admin.citizens', compact('citizens'));
    }


    public function deleteCitizen($id)
    {
        User::findOrFail($id)->delete();

        return back()->with('success', 'Đã xóa tài khoản');
    }
}
