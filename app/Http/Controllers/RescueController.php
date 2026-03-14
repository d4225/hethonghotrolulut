<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RescueRequest;

class RescueController extends Controller
{

    public function create()
    {
        return view('rescue.create');
    }

    public function store(Request $request)
    {

        RescueRequest::create([

            'user_id' => Auth::id(),

            'latitude' => $request->latitude,

            'longitude' => $request->longitude,

            'personal_status' => $request->personal_status,

            'disaster_status' => $request->disaster_status,

        ]);

        return redirect()->back()->with('success','Đã gửi tín hiệu cứu hộ thành công!');
    }
    

}