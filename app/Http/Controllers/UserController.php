<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DangerZone;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Cập nhật vị trí của người dùng.
     */
    public function updateLocation(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user) {
            $user->latitude = $request->latitude;
            $user->longitude = $request->longitude;
            $user->save();

            return response()->json([
                'message' => 'Đã cập nhật vị trí'
            ]);
        }

        return response()->json(['message' => 'Chưa đăng nhập'], 401);
    }
    private function pointInPolygon($lat, $lng, $polygon)
    {

        $inside = false;

        $j = count($polygon) - 1;

        for ($i = 0; $i < count($polygon); $i++) {

            $xi = $polygon[$i][0];
            $yi = $polygon[$i][1];

            $xj = $polygon[$j][0];
            $yj = $polygon[$j][1];

            $intersect = (($yi > $lng) != ($yj > $lng)) &&
                ($lat < ($xj - $xi) * ($lng - $yi) / ($yj - $yi) + $xi);

            if ($intersect) $inside = !$inside;

            $j = $i;
        }

        return $inside;
    }
    public function checkDanger()
    {
        $user = Auth::user();

        $zones = DangerZone::all();

        foreach ($zones as $zone) {

            $polygon = json_decode($zone->coordinates, true);

            if ($this->pointInPolygon($user->latitude, $user->longitude, $polygon)) {

                return response()->json([
                    'danger' => true,
                    'message' => '⚠ Bạn đang ở trong khu vực nguy hiểm!'
                ]);
            }
        }

        return response()->json([
            'danger' => false
        ]);
    }
    public function saveLocation(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->latitude = $request->latitude;
        $user->longitude = $request->longitude;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật vị trí thành công'
        ]);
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
