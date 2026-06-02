<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Appointment;

abstract class Controller
{
    public function search(Request $request)
    {
        $appointments = Appointment::with([
            'user',
            'service'
    ])
        ->where(
            'status',
            'like',
            '%' . $request->search . '%'
    )
        ->get();
        return response()->json($appointments);
}
}
