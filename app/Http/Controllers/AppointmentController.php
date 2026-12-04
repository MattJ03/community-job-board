<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{

    public function storeAppointment(Request $request) {
        $user = auth('sanctum')->user();

        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'purpose' => 'required|string',
            'starts_at' => 'required|date|after:today',
            'ends_at' => 'required|date|after:starts_at',
            'notes' => 'nullable|text',
        ]);

    }
}
