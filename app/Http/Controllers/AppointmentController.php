<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use App\Services\AppointmentService;

class AppointmentController extends Controller
{
    use DispatchesJobs;
    public function storeAppointment(Request $request, AppointmentService $appointmentService) {
        $user = auth('sanctum')->user();
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'purpose' => 'required|string|max:150',
            'starts_at' => 'required|date|after:today',
            'ends_at' => 'required|date|after:starts_at',
            'status' => 'nullable|string',
            'notes' => 'nullable|max:2048',
        ]);

        $appointment = $appointmentService->createAppointment($user->id, $validatedData);
        $appointment->load('user');

        return response()->json([
            'appointment' => $appointment,
            'message' => 'appointment created successfully',
        ], 201);
    }
}
