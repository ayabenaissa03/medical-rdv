<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use App\Mail\AppointmentConfirmed;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $appointments = Appointment::with([
            'user',
            'service'
        ])->get();

        $services = Service::all();

        return view(
            'appointments.index',
            compact('appointments', 'services')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $services = Service::all();
        return view(
            'appointments.create',
            compact('services')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        // Normalize time to H:i:s for consistent comparison
        $data['appointment_time'] = \Carbon\Carbon::parse($data['appointment_time'])->format('H:i:s');

        // Check for conflicting appointment (same date, time and service)
        $conflict = Appointment::where('appointment_date', $data['appointment_date'])
            ->where('appointment_time', $data['appointment_time'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->with('error', __('messages.slot_taken'))
                ->withInput();
        }

        $user = auth()->user() ?? User::find($request->input('user_id', 1));
        $userId = $user ? $user->id : 1;

        $appointment = Appointment::create([
            'user_id' => $userId,
            'service_id' => $data['service_id'],
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'status' => 'pending'
        ]);

        if ($user && filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($user->email)->send(new AppointmentConfirmed($appointment));
        }

        return redirect()->route('appointments.index')
            ->with('success', __('messages.appointment_created'));
    }

    /**
     * API: list appointments as JSON.
     */
    public function apiIndex()
    {
        $appointments = Appointment::with(['user', 'service'])->get();
        return response()->json($appointments);
    }

    /**
     * API: create a new appointment from JSON request.
     */
    public function apiStore(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'nullable|in:pending,confirmed,cancelled',
        ]);

        // Normalize time for API requests as well
        $data['appointment_time'] = \Carbon\Carbon::parse($data['appointment_time'])->format('H:i:s');

        // Check for conflicting appointment
        $conflict = Appointment::where('appointment_date', $data['appointment_date'])
            ->where('appointment_time', $data['appointment_time'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($conflict) {
            return response()->json([
                'message' => __('messages.slot_taken')
            ], 422);
        }

        $appointment = Appointment::create([
            'user_id' => $data['user_id'],
            'service_id' => $data['service_id'],
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'status' => $data['status'] ?? 'pending',
        ]);

        return response()->json($appointment->load(['user', 'service']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        $services = Service::all();
        return view(
            'appointments.edit',
            compact('appointment', 'services')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'appointment_date' => 'required',
            'appointment_time' => 'required',
            'service_id' => 'required|exists:services,id',
        ]);
        $date = $request->appointment_date;
        $time = \Carbon\Carbon::parse($request->appointment_time)->format('H:i:s');
        $serviceId = $request->service_id;

        // Check for conflict with other appointments (exclude current)
        $conflict = Appointment::where('appointment_date', $date)
            ->where('appointment_time', $time)
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $appointment->id)
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->with('error', __('messages.slot_taken'))
                ->withInput();
        }

        $appointment->update([
            'appointment_date' => $date,
            'appointment_time' => $time,
            'service_id' => $serviceId,
        ]);

        return redirect()->route('appointments.index')
            ->with('success', __('messages.appointment_updated'));
                
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()
        ->route('appointments.index')
        ->with('success', 'Appointment deleted successfully.');
    }

    public function cancel(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('appointments.index')
            ->with('success', __('messages.appointment_cancelled'));
    }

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
