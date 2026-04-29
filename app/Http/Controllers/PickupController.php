<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use App\Models\Student;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function addPickup(Request $request)
    {
        $request->validate(['npm' => 'required|exists:students,npm']);

        $npm = $request->npm;

        if (Pickup::where('student_id', $npm)->whereDate('created_at', today())->exists()) {
            return redirect('/')->with('alert', [$npm, 'Sudah dijemput hari ini', 'bg-red-50', 'text-red-800']);
        } else {
            Pickup::create([
                'user_id' => '1',
                'student_id' => $npm
            ]);
        }

        return redirect('/')->with('alert', [$npm, 'Berhasil ditambahkan', 'bg-green-50', 'text-green-800']);
    }

    public function update($npm)
    {
        Pickup::where('student_id', $npm)->update([
            'picked_up' => true
        ]);
        return redirect('/')->with('alert', [$npm, 'Sudah dijemput', 'bg-green-50', 'text-green-800']);
    }
}
