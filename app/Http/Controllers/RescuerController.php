<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RescueRequest;
use Illuminate\Support\Facades\Auth;

class RescuerController extends Controller
{

    // Dashboard rescuer
    public function dashboard()
    {
        return view('dashboard.rescuer');
    }


    // API lấy tín hiệu cứu hộ đã duyệt
    public function getApprovedRescues()
    {
        $requests = RescueRequest::with('user')
            ->where('status', 'approved')
            ->where('mission_status', 'waiting')
            ->get();

        return response()->json($requests);
    }


    // Nhận nhiệm vụ
    public function acceptMission($id)
    {
        $rescue = RescueRequest::findOrFail($id);

        $rescue->rescuer_id = Auth::id();
        $rescue->mission_status = 'accepted';

        $rescue->save();

        return redirect()->back()->with('success', 'Bạn đã nhận nhiệm vụ');
    }
    public function rescueList()
    {
        $requests = RescueRequest::with('user')
            ->where('status', 'approved')
            ->where('mission_status', 'waiting')
            ->get();

        return view('rescuer.rescue_list', compact('requests'));
    }
    public function missions()
    {
        $accepted = RescueRequest::with('user')
            ->where('rescuer_id', Auth::id())
            ->where('mission_status', 'accepted')
            ->get();

        $completed = RescueRequest::with('user')
            ->where('rescuer_id', Auth::id())
            ->where('mission_status', 'completed')
            ->get();

        return view('rescuer.missions', compact('accepted', 'completed'));
    }
    public function completeMission($id)
    {
        $rescue = RescueRequest::findOrFail($id);

        $rescue->mission_status = 'completed';

        $rescue->save();

        return redirect()->back()->with('success', 'Đã hoàn thành nhiệm vụ');
    }
    public function myMapData()
    {
        $missions = RescueRequest::with('user')
            ->where('rescuer_id', Auth::id())
            ->get();

        return response()->json($missions);
    }
    public function rescuedashboard()
    {
        $total = RescueRequest::where('rescuer_id', Auth::id())->count();

        $accepted = RescueRequest::where('rescuer_id', Auth::id())
            ->where('mission_status', 'accepted')
            ->count();

        $completed = RescueRequest::where('rescuer_id', Auth::id())
            ->where('mission_status', 'completed')
            ->count();

        return view('dashboard.rescuer', compact(
            'total',
            'accepted',
            'completed'
        ));
    }
    public function navigation($id)
    {

        $mission = RescueRequest::with('user')->findOrFail($id);

        return view('rescuer.navigation', compact('mission'));
    }
}
